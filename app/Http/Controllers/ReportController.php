<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function generatePdf(Request $request)
    {
        $start = Carbon::parse($request->start_date)->startOfDay();
        $end = Carbon::parse($request->end_date)->endOfDay();
        $type = $request->type; // 'entrada', 'saida' ou null

        // 1. Busca os dados brutos (Item a Item)
        $query = StockMovement::with(['product', 'user'])
            ->whereBetween('created_at', [$start, $end]);

        if ($type) {
            $query->where('type', $type);
        }

        // Ordena por data (do mais recente para o mais antigo)
        $rawMovements = $query->latest()->get();

        // 2. CÁLCULO FINANCEIRO (Precisão Total)
        // Calculamos antes de agrupar para garantir que nenhum centavo se perca
        $totalVendido = 0;
        $totalLucro = 0;
        $totalCusto = 0;

        foreach ($rawMovements as $mov) {
            if ($mov->type == 'saida') {
                $subtotalVenda = $mov->quantity * $mov->product->sale_price;
                $subtotalCusto = $mov->quantity * $mov->product->cost_price;
                
                $totalVendido += $subtotalVenda;
                $totalLucro += ($subtotalVenda - $subtotalCusto);
            } elseif ($mov->type == 'entrada') {
                $totalCusto += ($mov->quantity * $mov->product->cost_price);
            }
        }

        // 3. AGRUPAMENTO (Transforma lista de itens em "Pedidos")
        // Agrupa pelo código ou, se for antigo e não tiver código, pela data exata
        $groupedMovements = $rawMovements->groupBy(function($item) {
            return $item->group_code ?? $item->created_at->format('Y-m-d H:i:s');
        });

        // 4. Gera o PDF
        $pdf = Pdf::loadView('reports.pdf', compact(
            'groupedMovements', // Mandamos os grupos, não os itens soltos
            'start', 
            'end', 
            'totalVendido', 
            'totalLucro',
            'totalCusto',
            'type'
        ));

        return $pdf->stream('relatorio_tropical.pdf');
    }
}