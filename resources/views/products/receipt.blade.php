<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cupom #{{ substr($groupCode, -6) }}</title>
    <style>
        /* CSS para Impressão Térmica (80mm) */
        body {
            font-family: 'Courier New', Courier, monospace; 
            margin: 0;
            padding: 10px;
            width: 80mm;
            font-size: 12px;
            color: #000;
        }
        
        .header { text-align: center; margin-bottom: 10px; border-bottom: 1px dashed #000; padding-bottom: 10px; }
        .title { font-size: 16px; font-weight: bold; text-transform: uppercase; margin-bottom: 5px; }
        .info { font-size: 11px; margin-bottom: 2px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th { text-align: left; border-bottom: 1px solid #000; font-size: 10px; padding-bottom: 2px;}
        td { padding: 4px 0; font-size: 11px; }
        .qty { width: 15%; text-align: center; }
        .price { text-align: right; }
        
        .total-box { border-top: 1px dashed #000; padding-top: 8px; text-align: right; font-size: 16px; font-weight: bold; }
        .footer { text-align: center; margin-top: 20px; font-size: 10px; }
        
        /* CAIXA DE TIPO DE VENDA */
        .type-box {
            font-weight: bold; 
            font-size: 14px; 
            border: 2px solid #000; 
            padding: 8px; 
            margin: 10px 0;
            text-transform: uppercase;
        }

        @media print {
            .no-print { display: none; }
            body { padding: 0; margin: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 12px 24px; background: #000; color: #fff; border: none; cursor: pointer; font-size: 16px; font-weight:bold; border-radius: 5px;">🖨️ IMPRIMIR CUPOM</button>
        <br><br>
        <a href="{{ route('products.batch') }}" style="color: blue; text-decoration: none; font-size: 14px;">← Voltar para Vendas</a>
    </div>

    <div class="header">
        <div class="title">AÇAÍ TROPICAL LIMA</div>
        <div class="info">Rua Márcio Beck Machado, 107</div>
        <div class="info">Tel/Zap: (11) 98172-5172</div>
        
        @if($movements->first()->sale_type == 'entrega')
            <div class="type-box">
                🛵 PEDIDO DE ENTREGA
            </div>
        @elseif($movements->first()->sale_type == 'balcao')
            <div class="type-box">
                🛒 VENDA BALCÃO
            </div>
        @else
            <div class="type-box">
                📄 COMPROVANTE
            </div>
        @endif
        
        <div style="text-align: left; font-size: 10px;">
            Data: {{ $movements->first()->created_at->format('d/m/Y H:i') }}<br>
            Vendedor: {{ explode(' ', $movements->first()->user->name)[0] }}
        </div>
    </div>

    @if($movements->first()->client_name)
    <div style="margin-bottom: 10px; border-bottom: 1px solid #000; padding-bottom: 5px; font-size: 12px;">
        <strong>CLIENTE:</strong> {{ strtoupper($movements->first()->client_name) }}<br>
        
        @if($movements->first()->client_address)
        <div style="margin-top: 5px; background: #eee; padding: 5px; -webkit-print-color-adjust: exact;">
            <strong>📍 ENDEREÇO DE ENTREGA:</strong><br>
            {{ $movements->first()->client_address }}
        </div>
        @endif
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ITEM</th>
                <th class="qty">QTD</th>
                <th class="price">VALOR</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td class="qty">{{ $item->quantity }}</td>
                <td class="price">{{ number_format($item->quantity * $item->product->sale_price, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-box">
        TOTAL: R$ {{ number_format($total, 2, ',', '.') }}
    </div>

    <div class="footer">
        Obrigado pela preferência!<br>
        Volte sempre.
        <br><br>
        <small>ID: {{ substr($groupCode, -6) }}</small>
    </div>

</body>
</html>