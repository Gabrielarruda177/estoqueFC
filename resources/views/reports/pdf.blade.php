<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Relatório Financeiro Detalhado</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #333; background-color: #ffffff; }
        
        /* Cabeçalho Geral */
        .header { text-align: center; margin-bottom: 25px; border-bottom: 3px solid #6b21a8; padding-bottom: 15px; }
        .brand { font-size: 26px; font-weight: bold; color: #6b21a8; text-transform: uppercase; letter-spacing: 1px; }
        .subtitle { font-size: 12px; color: #666; margin-top: 5px; text-transform: uppercase; }
        
        /* Resumo Financeiro (Topo) */
        .kpi-container { width: 100%; margin-bottom: 30px; border: 2px solid #e2e8f0; background-color: #f8fafc; padding: 15px; border-radius: 5px; }
        .kpi-box { display: inline-block; width: 32%; text-align: center; }
        .kpi-label { font-size: 9px; color: #64748b; text-transform: uppercase; font-weight: bold; }
        .kpi-value { font-size: 18px; font-weight: bold; margin-top: 5px; display: block; }
        
        .text-green { color: #16a34a; }
        .text-red { color: #dc2626; }
        .text-blue { color: #2563eb; }

        /* === AJUSTES VISUAIS NOS BLOCOS === */

        /* BLOCO DE VENDA (A caixa principal) */
        .sale-block { 
            margin-bottom: 25px; /* Mais espaço entre os blocos */
            border: 2px solid #cbd5e1; /* Borda mais grossa e mais escura */
            border-radius: 8px; 
            background-color: #ffffff;
            page-break-inside: avoid; 
            overflow: hidden; /* Garante que as cores internas não vazem as bordas arredondadas */
        }
        
        /* Cabeçalho do Pedido (Onde diz data/cliente) */
        .sale-header { 
            /* MUDANÇA PRINCIPAL: Fundo Roxo bem clarinho para destacar o início */
            background-color: #f3e8ff; 
            padding: 10px 15px; 
            border-bottom: 2px solid #d8b4fe; /* Linha roxa mais forte abaixo do cabeçalho */
            color: #581c87;
        }
        .sale-info { display: inline-block; width: 32%; font-size: 10px; }
        .sale-info strong { color: #3b0764; font-weight: 900; }

        /* Tabela de Itens do Pedido */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 9px; color: #64748b; padding: 8px 15px; font-weight: bold; text-transform: uppercase; background-color: #fafafa; border-bottom: 1px solid #e2e8f0; }
        
        /* Linhas dos itens */
        td { 
            padding: 8px 15px; 
            /* Linha separadora mais visível entre os produtos */
            border-top: 1px solid #e2e8f0; 
            font-size: 10px; color: #334155; 
        }
        .right { text-align: right; }
        
        /* Totais do Pedido (Rodapé do bloco) */
        .sale-footer { 
            /* Fundo cinza mais definido para fechar o bloco */
            background-color: #f1f5f9; 
            padding: 12px 15px; 
            border-top: 2px solid #cbd5e1; /* Linha superior mais forte */
            text-align: right;
        }
        .footer-value { display: inline-block; margin-left: 25px; font-size: 11px; color: #334155; }

        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 8px; color: #cbd5e1; padding-top: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <div class="brand">🍇 Tropical Açaí</div>
        <div class="subtitle">
            Relatório de {{ $type == 'saida' ? 'Vendas Consolidadas (Pedidos)' : ($type == 'entrada' ? 'Produção e Entradas' : 'Movimentação Geral') }}
        </div>
        <small>Período: <strong>{{ $start->format('d/m/Y') }}</strong> até <strong>{{ $end->format('d/m/Y') }}</strong></small>
    </div>

    @if(Auth::user()->isManagerOrAdmin())
    <div class="kpi-container">
        @if($type == 'saida' || $type == null)
            <div class="kpi-box" style="border-right: 2px solid #e2e8f0;">
                <span class="kpi-label">Faturamento Total</span>
                <span class="kpi-value text-blue">R$ {{ number_format($totalVendido, 2, ',', '.') }}</span>
            </div>
            <div class="kpi-box">
                <span class="kpi-label">Lucro Líquido</span>
                <span class="kpi-value text-green">R$ {{ number_format($totalLucro, 2, ',', '.') }}</span>
            </div>
        @endif
        
        @if($type == 'entrada' || $type == null)
            <div class="kpi-box" style="{{ $type == null ? 'border-left: 2px solid #e2e8f0;' : '' }}">
                <span class="kpi-label">Custo Reposição</span>
                <span class="kpi-value text-red">R$ {{ number_format($totalCusto, 2, ',', '.') }}</span>
            </div>
        @endif
    </div>
    @endif

    <div style="margin-bottom: 25px; font-size: 11px; color: #475569; border-bottom: 2px dashed #cbd5e1; padding-bottom: 10px; font-weight: bold; text-transform: uppercase;">
        Detalhamento dos Pedidos
    </div>

    @forelse($groupedMovements as $groupCode => $items)
        @php 
            $first = $items->first();
            $isVenda = $first->type == 'saida';
            
            // Cálculos Totais DESTE Pedido específico
            $totalPedido = 0;
            $lucroPedido = 0;

            foreach($items as $item) {
                if($isVenda) {
                    $totalPedido += ($item->quantity * $item->product->sale_price);
                    $lucroPedido += (($item->product->sale_price - $item->product->cost_price) * $item->quantity);
                }
            }
        @endphp

        <div class="sale-block">
            <div class="sale-header">
                <div class="sale-info">
                    Data: <strong>{{ $first->created_at->format('d/m/Y H:i') }}</strong>
                </div>
                <div class="sale-info" style="text-align: center;">
                    Responsável: <strong>{{ explode(' ', $first->user->name)[0] }}</strong>
                </div>
                <div class="sale-info" style="text-align: right;">
                    {{ $isVenda ? 'Cliente/Destino:' : 'Motivo:' }} 
                    <strong>{{ $first->reason ?? 'Balcão' }}</strong>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th width="40%">Produto</th>
                        <th width="10%" class="right">Qtd</th>
                        @if($isVenda)
                            <th width="20%" class="right">Preço Un.</th>
                            <th width="20%" class="right">Subtotal</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td style="font-weight: bold;">{{ $item->product->name }}</td>
                        <td class="right">{{ $item->quantity }}</td>
                        @if($isVenda)
                            <td class="right">R$ {{ number_format($item->product->sale_price, 2, ',', '.') }}</td>
                            <td class="right" style="font-weight: bold; color: #334155;">
                                R$ {{ number_format($item->quantity * $item->product->sale_price, 2, ',', '.') }}
                            </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @if($isVenda && Auth::user()->isManagerOrAdmin())
            <div class="sale-footer">
                <div class="footer-value">
                    Total do Pedido: <strong class="text-blue" style="font-size: 13px;">R$ {{ number_format($totalPedido, 2, ',', '.') }}</strong>
                </div>
                <div class="footer-value" style="border-left: 2px solid #cbd5e1; padding-left: 25px;">
                    Margem de Lucro: <strong class="text-green" style="font-size: 13px;">R$ {{ number_format($lucroPedido, 2, ',', '.') }}</strong>
                </div>
            </div>
            @endif
        </div>

    @empty
        <div style="text-align: center; padding: 50px; color: #999; border: 2px dashed #cbd5e1; border-radius: 8px;">
            Nenhuma movimentação encontrada para o período selecionado.
        </div>
    @endforelse

    <div class="footer">
        Relatório gerado em {{ now()->format('d/m/Y H:i') }} • Documento Confidencial
    </div>

</body>
</html>