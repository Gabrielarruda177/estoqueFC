<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // --- DADOS GERAIS (Para Admin e Gerente) ---
        $totalProducts = Product::count();
        $lowStockProducts = Product::whereColumn('current_stock', '<=', 'min_stock')->get();
        $lowStockCount = $lowStockProducts->count();
        
        // --- DADOS FINANCEIROS (Só calcula se for Admin para economizar processamento) ---
        $stockCost = 0;
        $potentialProfit = 0;
        
        if (Auth::user()->isAdmin()) {
            $stockCost = Product::sum(DB::raw('cost_price * current_stock'));
            $potentialProfit = Product::sum(DB::raw('(sale_price - cost_price) * current_stock'));
        }

        // --- DADOS OPERACIONAIS (Para Gerente) ---
        // Quantos itens saíram HOJE na loja toda
        $soldTodayGlobal = StockMovement::where('type', 'saida')
            ->whereDate('created_at', Carbon::today())
            ->sum('quantity');

        // --- DADOS PESSOAIS (Para Vendedor) ---
        // Quantos itens EU vendi hoje
        $mySoldItemsToday = StockMovement::where('type', 'saida')
            ->where('user_id', Auth::id())
            ->whereDate('created_at', Carbon::today())
            ->sum('quantity');

        // Quantos atendimentos (pedidos/grupos) EU fiz hoje
        $mySalesCountToday = StockMovement::where('type', 'saida')
            ->where('user_id', Auth::id())
            ->whereDate('created_at', Carbon::today())
            ->select('group_code')
            ->distinct() // Conta quantos códigos de grupo únicos
            ->count();

        // --- GRÁFICOS E TABELAS (Mantém igual) ---
        $topProducts = StockMovement::where('type', 'saida')
            ->select('product_id', DB::raw('sum(quantity) as total_sold'))
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->with('product')
            ->get();

        $topProductsLabels = $topProducts->map(fn($item) => $item->product->name ?? 'Excluído')->toArray();
        $topProductsValues = $topProducts->pluck('total_sold')->toArray();

        $categoriesData = Category::withCount('products')->get();
        $catLabels = $categoriesData->pluck('name')->toArray();
        $catValues = $categoriesData->pluck('products_count')->toArray();

        $recentActivities = StockMovement::with(['product', 'user'])->latest()->take(5)->get();

        // Tabela Azul (Vendas Agrupadas)
        $rawSales = StockMovement::with(['product', 'user'])
            ->where('type', 'saida')
            ->latest()
            ->take(50) 
            ->get();

        $groupedSales = $rawSales->groupBy(function($item) {
            return $item->group_code ?? $item->created_at->format('Y-m-d H:i:s');
        });
        $recentSales = $groupedSales->take(10);

        return view('dashboard', compact(
            'totalProducts', 
            'lowStockCount', 
            'lowStockProducts',
            'stockCost',
            'potentialProfit',
            'soldTodayGlobal', // Novo
            'mySoldItemsToday', // Novo
            'mySalesCountToday', // Novo
            'recentActivities',
            'recentSales',
            'topProductsLabels',
            'topProductsValues',
            'catLabels',
            'catValues'
        ));
    }
}