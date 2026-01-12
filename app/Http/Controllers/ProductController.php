<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB; // Necessário para Transaction

class ProductController extends Controller implements HasMiddleware
{
    /**
     * Define os Middlewares (Proteção) do Controlador
     */
    public static function middleware(): array
    {
        return [
            new Middleware(function ($request, $next) {
                if (!Auth::user()->isManagerOrAdmin()) {
                    abort(403, 'Acesso negado. Apenas Gerentes ou Admins podem gerenciar produtos.');
                }
                return $next($request);
            }, only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    // 1. Listar Produtos com FILTROS
    public function index(Request $request)
    {
        $query = \App\Models\Product::with('category');

        // Filtros
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            if ($request->status == 'low') {
                $query->whereColumn('current_stock', '<=', 'min_stock');
            } elseif ($request->status == 'out') {
                $query->where('current_stock', '<=', 0);
            }
        }

        $products = $query->orderBy('name')->get();
        $categories = \App\Models\Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    // 2. Tela de Criação
    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('products.create', compact('categories'));
    }

    // 3. Salvar Novo Produto
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'cost_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'current_stock' => 'required|integer',
            'min_stock' => 'required|integer',
            'description' => 'nullable|string',
        ]);

        \App\Models\Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Produto criado com sucesso!');
    }

    // 4. Edição
    public function edit(string $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $categories = \App\Models\Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // 5. Atualizar
    public function update(Request $request, string $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'cost_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
            'current_stock' => 'required|integer',
            'min_stock' => 'required|integer',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Produto atualizado!');
    }

    // 6. Excluir
    public function destroy(string $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produto excluído!');
    }

    // 7. Tela Movimentação Individual
    public function stock(string $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        return view('products.stock', compact('product'));
    }

    // 8. Processar Movimentação Individual (COM CÓDIGO DE GRUPO)
    public function updateStock(Request $request, string $id)
    {
        $product = \App\Models\Product::findOrFail($id);

        $request->validate([
            'type' => 'required|in:entrada,saida',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string'
        ]);

        if ($request->type == 'entrada') {
            $product->increment('current_stock', $request->quantity);
        } else {
            if ($product->current_stock < $request->quantity) {
                return back()->withErrors(['quantity' => 'Quantidade insuficiente!']);
            }
            $product->decrement('current_stock', $request->quantity);
        }

        // Gera código único para agrupar (mesmo sendo 1 item, ajuda na padronização)
        $groupCode = 'SINGLE_' . strtoupper(uniqid());

        \App\Models\StockMovement::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'type' => $request->type,
            'quantity' => $request->quantity,
            'reason' => $request->reason ?? ($request->type == 'entrada' ? 'Reposição' : 'Venda'),
            'group_code' => $groupCode,
        ]);

        return redirect()->route('products.index')->with('success', 'Estoque atualizado!');
    }

    // 9. Tela de Lote / PDV
    public function batch()
    {
        $products = \App\Models\Product::orderBy('name')->get();
        return view('products.batch', compact('products'));
    }

    // 10. Salvar Lote (ATUALIZADO: Lógica de Venda e Entrega)
    public function saveBatch(Request $request)
    {
        $request->validate([
            'type' => 'required|in:entrada,saida',
            'sale_type' => 'nullable|string', // balcao, entrega, producao
            'client_name' => 'nullable|string',
            'client_address' => 'nullable|string',
            'reason' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // Gera o código do grupo (Pedido)
        $groupCode = 'BATCH_' . strtoupper(uniqid());

        DB::transaction(function () use ($request, $groupCode) {
            
            foreach ($request->items as $item) {
                $product = \App\Models\Product::find($item['product_id']);
                $qtd = $item['quantity'];

                // Atualiza o Estoque
                if ($request->type == 'entrada') {
                    $product->increment('current_stock', $qtd);
                } else {
                    $product->decrement('current_stock', $qtd);
                }

                // Lógica Inteligente para o "Motivo"
                $reason = $request->reason;
                if(!$reason) {
                    if($request->sale_type == 'balcao') {
                        $reason = 'Venda Balcão';
                    } elseif($request->sale_type == 'entrega') {
                        // Se tem nome do cliente, usa ele
                        $nome = $request->client_name ?? 'Cliente';
                        $reason = $nome . ' (Entrega)';
                    } elseif($request->type == 'entrada') {
                        $reason = 'Produção Diária';
                    }
                }

                // Salva a Movimentação
                \App\Models\StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => $request->type,
                    'quantity' => $qtd,
                    'reason' => $reason,
                    'group_code' => $groupCode,
                    // Novos campos de venda
                    'sale_type' => $request->sale_type ?? 'producao',
                    'client_name' => $request->client_name,
                    'client_address' => $request->client_address,
                ]);
            }
        });

        // SE FOR VENDA (SAÍDA), REDIRECIONA PARA IMPRESSÃO
        if ($request->type == 'saida') {
            return redirect()->route('sales.print', $groupCode);
        }

        return redirect()->route('products.index')->with('success', 'Lote processado com sucesso!');
    }

    // 11. Tela de Impressão do Cupom (NOVO)
    public function printReceipt($groupCode)
    {
        // Busca os itens desse grupo
        $movements = \App\Models\StockMovement::with(['product', 'user'])
            ->where('group_code', $groupCode)
            ->get();

        if ($movements->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Venda não encontrada.');
        }

        // Calcula totais
        $total = 0;
        foreach($movements as $mov) {
            $total += ($mov->quantity * $mov->product->sale_price);
        }

        return view('products.receipt', compact('movements', 'total', 'groupCode'));
    }
}