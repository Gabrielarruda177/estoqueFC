<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight flex items-center gap-2">
            📦 Gestão de Estoque
        </h2>
    </x-slot>

    <style>
        /* Variáveis de Cor Ajustadas */
        :root {
            /* Roxo "Açaí" mais bonito e vibrante */
            --brand-purple: #7c3aed; 
            --brand-purple-dark: #6d28d9;
            
            --danger-bg: #fee2e2;
            --danger-border: #ef4444;
            --warning-bg: #fef3c7;
            --warning-border: #f59e0b;
            --text-main: #1e293b;
            --border-color: #cbd5e1;
        }

        /* PAINEL DE FILTROS */
        .filter-panel {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            border: 2px solid #e0e7ff; 
            box-shadow: 0 10px 25px -5px rgba(124, 58, 237, 0.1); /* Sombra roxa suave */
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .filter-input {
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
            color: #334155;
            background-color: #f8fafc;
        }
        .filter-input:focus { 
            border-color: var(--brand-purple) !important; 
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1) !important; 
        }

        /* BOTÃO FILTRAR (CORRIGIDO - FORÇANDO COR) */
        .btn-filter-custom {
            background-color: #1f2937 !important; /* Cinza Escuro/Preto */
            color: #ffffff !important; /* Texto Branco */
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 700;
            border: 1px solid #1f2937 !important;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s, background-color 0.2s;
        }
        .btn-filter-custom:hover {
            background-color: #000000 !important; /* Preto absoluto no hover */
            transform: translateY(-2px);
        }

        /* Botão Novo Produto */
        .btn-new {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); /* Gradiente Roxo */
            color: white !important;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 10px rgba(124, 58, 237, 0.3);
            transition: transform 0.2s;
            text-decoration: none;
        }
        .btn-new:hover { transform: translateY(-2px); }

        /* TABELA */
        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid var(--border-color); 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .inventory-table { width: 100%; border-collapse: collapse; }

        /* CABEÇALHO (AGORA ROXO BONITO) */
        .inventory-table th {
            background-color: var(--brand-purple) !important; /* ROXO VIBRANTE */
            color: white !important;
            text-align: left;
            padding: 18px 24px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--brand-purple-dark) !important;
        }

        .inventory-table td {
            padding: 16px 24px;
            border-bottom: 1px solid #d1d5db; 
            color: var(--text-main);
            vertical-align: middle;
            font-size: 15px;
        }
        
        .inventory-table tr:last-child td { border-bottom: none; }

        /* --- CORES DE ESTOQUE (FORÇADAS) --- */
        
        /* Esgotado (Vermelho) */
        tr.row-danger { background-color: rgba(254, 226, 226, 0.9) !important; }
        tr.row-danger td { border-bottom: 1px solid #fca5a5 !important; }
        tr.row-danger td:first-child { border-left: 6px solid var(--danger-border); }
        tr.row-danger:hover { background-color: #fecaca !important; } 

        /* Baixo (Amarelo) */
        tr.row-warning { background-color: rgba(254, 243, 199, 0.8) !important; }
        tr.row-warning td { border-bottom: 1px solid #fcd34d !important; }
        tr.row-warning td:first-child { border-left: 6px solid var(--warning-border); }
        tr.row-warning:hover { background-color: #fde68a !important; }

        /* Normal */
        tr.row-normal:hover { background-color: #f8fafc; }
        tr.row-normal td:first-child { border-left: 6px solid transparent; } 

        /* Badges e Textos */
        .stock-number { font-size: 18px; font-weight: 800; }
        .text-danger { color: #b91c1c !important; } 
        .text-warning { color: #b45309 !important; }
        .text-success { color: #15803d !important; }

        .category-badge {
            background: #f1f5f9; color: #475569;
            padding: 4px 10px; border-radius: 6px;
            font-size: 12px; font-weight: 700;
            border: 1px solid #cbd5e1;
        }

        /* Ações */
        .action-btn {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 5px;
        }
        .btn-move { background: #fff; border: 2px solid #e2e8f0; color: #334155; }
        .btn-move:hover { background: #f8fafc; border-color: var(--brand-purple); color: var(--brand-purple); }
        
        .btn-edit { color: var(--brand-purple); font-weight: 600; }
        .btn-edit:hover { text-decoration: underline; }

    </style>

    <div class="py-10 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded shadow-sm flex items-center gap-2 mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="font-bold">{{ session('success') }}</span>
                </div>
            @endif

            {{-- PAINEL DE CONTROLE --}}
            <div class="filter-panel">
                <form method="GET" class="flex flex-wrap gap-4 flex-1 items-center">
                    
                    <div class="relative group">
                        <svg class="w-5 h-5 absolute left-3 top-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar produto..." class="filter-input pl-10 w-full md:w-64">
                    </div>

                    <select name="category_id" class="filter-input cursor-pointer">
                        <option value="">Todas Categorias</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="status" class="filter-input cursor-pointer">
                        <option value="">Status do Estoque</option>
                        <option value="low" {{ request('status') === 'low' ? 'selected' : '' }}>⚠️ Estoque Baixo</option>
                        <option value="out" {{ request('status') === 'out' ? 'selected' : '' }}>🚨 Esgotado</option>
                    </select>

                    <button type="submit" class="btn-filter-custom">
                        Filtrar
                    </button>
                    
                    @if(request()->has('search') || request()->has('status') || request()->has('category_id'))
                        <a href="{{ route('products.index') }}" class="text-gray-500 underline hover:text-red-600 text-sm font-bold ml-2">Limpar</a>
                    @endif
                </form>

                @if(Auth::user()->isManagerOrAdmin())
                    <a href="{{ route('products.create') }}" class="btn-new">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Novo Produto
                    </a>
                @endif
            </div>

            {{-- TABELA --}}
            <div class="table-container">
                @if($products->isEmpty())
                    <div class="p-16 text-center">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-700">Nenhum produto encontrado</h3>
                        <p class="text-gray-500 mt-1">Tente ajustar os filtros ou cadastre um novo item.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="inventory-table">
                            <thead>
                                <tr>
                                    <th width="30%">Produto</th>
                                    <th>Categoria</th>
                                    <th>Preço Venda</th>
                                    <th>Estoque Atual</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    @php
                                        // Lógica de Classes
                                        $rowClass = 'row-normal';
                                        $stockClass = 'text-success';
                                        $statusLabel = 'NORMAL';
                                        $statusBadge = 'bg-green-100 text-green-700 border-green-200';

                                        if($product->current_stock <= 0) {
                                            $rowClass = 'row-danger'; 
                                            $stockClass = 'text-danger';
                                            $statusLabel = 'ESGOTADO';
                                            $statusBadge = 'bg-red-100 text-red-700 border-red-200';
                                        } 
                                        elseif($product->current_stock <= $product->min_stock) {
                                            $rowClass = 'row-warning';
                                            $stockClass = 'text-warning';
                                            $statusLabel = 'BAIXO';
                                            $statusBadge = 'bg-yellow-100 text-yellow-700 border-yellow-200';
                                        }
                                    @endphp

                                    <tr class="{{ $rowClass }} transition-colors">
                                        <td>
                                            <div class="flex flex-col">
                                                <span class="font-bold text-gray-800 text-base">{{ $product->name }}</span>
                                                @if($product->description)
                                                    <span class="text-xs text-gray-600 truncate max-w-xs">{{ $product->description }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="category-badge">{{ $product->category->name ?? 'Geral' }}</span>
                                        </td>
                                        <td>
                                            <span class="font-bold text-gray-700">R$ {{ number_format($product->sale_price, 2, ',', '.') }}</span>
                                        </td>
                                        <td>
                                            <span class="stock-number {{ $stockClass }}">{{ $product->current_stock }}</span>
                                            <span class="text-xs text-gray-500 font-bold uppercase ml-1">{{ $product->unit }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $statusBadge }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <div class="flex items-center justify-end gap-3">
                                                <a href="{{ route('products.stock', $product->id) }}" class="action-btn btn-move">⚡ Mover</a>
                                                @if(Auth::user()->isManagerOrAdmin())
                                                    <a href="{{ route('products.edit', $product->id) }}" class="action-btn btn-edit">Editar</a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            
            <div class="mt-4">
                {{-- $products->links() --}} 
            </div>

        </div>
    </div>
</x-app-layout>