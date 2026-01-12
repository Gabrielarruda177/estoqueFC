<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
                    Painel Gerencial
                </h2>
                <p class="text-sm text-gray-500 mt-1">Visão geral do desempenho da loja.</p>
            </div>
            
            <div class="flex flex-col sm:flex-row items-center gap-3">
                
                <span class="date-badge">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    {{ now()->translatedFormat('d \d\e F') }}
                </span>
                
                <a href="{{ route('products.batch') }}" class="btn-premium-pdv">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <span>PDV & Estoque</span>
                </a>

                @if(Auth::user()->isManagerOrAdmin())
                <a href="{{ route('products.create') }}" class="btn-secondary">
                    <div class="icon-circle">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    </div>
                    <span class="hidden md:inline">Novo Produto</span>
                </a>
                @endif

            </div>
        </div>
    </x-slot>

    <style>
        /* --- Botões do Cabeçalho (Correção do "Invisível") --- */
        .date-badge {
            display: flex; align-items: center; gap: 8px;
            background: #fff; color: #6b7280;
            padding: 8px 16px; border-radius: 50px;
            font-size: 12px; font-weight: 700;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }
        .date-badge svg { color: #6366f1; }

        .btn-premium-pdv {
            background: linear-gradient(135deg, #4f46e5 0%, #7e22ce 100%); /* Roxo Vibrante */
            color: white;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            display: flex; align-items: center; gap: 8px;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.4);
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
        }
        .btn-premium-pdv:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(79, 70, 229, 0.6);
            filter: brightness(1.1);
        }

        .btn-secondary {
            background: #fff;
            color: #374151;
            padding: 10px 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            display: flex; align-items: center; gap: 8px;
            border: 1px solid #e5e7eb;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-secondary:hover { background: #f9fafb; border-color: #d1d5db; }
        .icon-circle {
            width: 20px; height: 20px;
            background: #dcfce7; color: #16a34a;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }

        /* --- Tabela Profissional --- */
        .dash-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        .dash-header {
            padding: 20px 25px;
            background: linear-gradient(to right, #f8fafc, #ffffff);
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }
        .dash-title {
            font-size: 16px;
            font-weight: 800;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Filtro de Data */
        .filter-box {
            display: flex;
            align-items: center;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 5px 10px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            
        }
        /* Adicione isso junto aos outros estilos da dashboard */
        .avatar-img {
            width: 32px; 
            height: 32px; 
            border-radius: 50%; 
            object-fit: cover;
            border: 1px solid #e0e7ff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .date-input {
            border: none;
            font-size: 13px;
            color: #475569;
            padding: 5px;
            outline: none;
            background: transparent;
            font-weight: 500;
        }
        .btn-pdf {
            background-color: #4f46e5;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            box-shadow: 0 2px 5px rgba(79, 70, 229, 0.3);
            border: none; cursor: pointer;
        }
        .btn-pdf:hover { background-color: #4338ca; transform: translateY(-1px); }

        /* Tabela */
        .dash-table { width: 100%; border-collapse: collapse; }
        .dash-table th {
            background: #f1f5f9;
            text-align: left;
            padding: 15px 25px;
            font-size: 11px;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            border-bottom: 2px solid #e2e8f0;
        }
        .dash-table td {
            padding: 16px 25px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 14px;
            vertical-align: middle;
        }
        .dash-table tr:last-child td { border-bottom: none; }
        .dash-table tr:hover { background-color: #f8fafc; }

        /* Badges */
        .badge-user { display: flex; align-items: center; gap: 8px; }
        .avatar-circle {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            font-weight: bold;
            font-size: 12px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 2px 5px rgba(99, 102, 241, 0.3);
        }
        .badge-pill {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-flex; align-items: center; gap: 5px;
        }
        .pill-gray { background: #f3f4f6; color: #64748b; border: 1px solid #e2e8f0; }
        .pill-blue { background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; }
        
        /* Lista de Itens */
        .item-list {
            background: #f8fafc;
            border-radius: 8px;
            padding: 10px;
            border: 1px dashed #cbd5e1;
        }
        .item-row {
            display: flex; justify-content: space-between;
            font-size: 13px; margin-bottom: 4px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 4px;
        }
        .item-row:last-child { border: none; margin: 0; padding: 0; }
    </style>

    <div class="py-8 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                {{-- PERFIL: ADMIN --}}
                @if(Auth::user()->isAdmin())
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border-l-4 border-acai-500 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-acai-600 uppercase tracking-wide">Valor em Estoque</p>
                                <h3 class="text-2xl font-extrabold text-gray-800 dark:text-white mt-1">
                                    R$ {{ number_format($stockCost, 2, ',', '.') }}
                                </h3>
                                <p class="text-xs text-gray-400 mt-2">Custo total investido</p>
                            </div>
                            <div class="p-3 bg-purple-50 dark:bg-purple-900/20 rounded-lg text-acai-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border-l-4 border-green-500 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-green-600 uppercase tracking-wide">Lucro Projetado</p>
                                <h3 class="text-2xl font-extrabold text-green-600 mt-1">
                                    R$ {{ number_format($potentialProfit, 2, ',', '.') }}
                                </h3>
                                <p class="text-xs text-gray-400 mt-2">Margem de lucro total</p>
                            </div>
                            <div class="p-3 bg-green-50 dark:bg-green-900/20 rounded-lg text-green-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            </div>
                        </div>
                    </div>

                {{-- PERFIL: GERENTE --}}
                @elseif(Auth::user()->isManager())
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border-l-4 border-blue-500 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-blue-600 uppercase tracking-wide">Mix de Produtos</p>
                                <h3 class="text-2xl font-extrabold text-gray-800 dark:text-white mt-1">
                                    {{ $totalProducts }} <span class="text-sm font-normal text-gray-400">cadastrados</span>
                                </h3>
                            </div>
                            <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border-l-4 border-orange-500 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-orange-600 uppercase tracking-wide">Saídas Hoje</p>
                                <h3 class="text-2xl font-extrabold text-gray-800 dark:text-white mt-1">
                                    {{ $soldTodayGlobal }} <span class="text-sm font-normal text-gray-400">itens</span>
                                </h3>
                            </div>
                            <div class="p-3 bg-orange-50 dark:bg-orange-900/20 rounded-lg text-orange-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                        </div>
                    </div>

                {{-- PERFIL: VENDEDOR --}}
                @else
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border-l-4 border-cyan-500 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-cyan-600 uppercase tracking-wide">Meus Clientes</p>
                                <h3 class="text-2xl font-extrabold text-gray-800 dark:text-white mt-1">
                                    {{ $mySalesCountToday }} <span class="text-sm font-normal text-gray-400">hoje</span>
                                </h3>
                            </div>
                            <div class="p-3 bg-cyan-50 dark:bg-cyan-900/20 rounded-lg text-cyan-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border-l-4 border-pink-500 hover:shadow-md transition-all duration-300 hover:-translate-y-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs font-bold text-pink-600 uppercase tracking-wide">Volume Vendido</p>
                                <h3 class="text-2xl font-extrabold text-gray-800 dark:text-white mt-1">
                                    {{ $mySoldItemsToday }} <span class="text-sm font-normal text-gray-400">unidades</span>
                                </h3>
                            </div>
                            <div class="p-3 bg-pink-50 dark:bg-pink-900/20 rounded-lg text-pink-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- CARD 3: ALERTA DE ESTOQUE (COMUM A TODOS) --}}
                <div class="relative rounded-xl p-6 shadow-sm border-l-4 border-red-500 transition-all duration-300 hover:-translate-y-1 {{ $lowStockCount > 0 ? 'bg-red-50 dark:bg-red-900/10' : 'bg-white dark:bg-gray-800' }}">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold text-red-600 uppercase tracking-wide flex items-center gap-1">
                                @if($lowStockCount > 0) 🚨 @endif Atenção Necessária
                            </p>
                            <h3 class="text-2xl font-extrabold text-red-600 mt-1">
                                {{ $lowStockCount }} <span class="text-base text-gray-500 font-normal">itens</span>
                            </h3>
                            <p class="text-xs text-gray-500 mt-2 font-medium">Abaixo do estoque mínimo</p>
                        </div>
                        <div class="relative">
                            @if($lowStockCount > 0)
                                <span class="absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75 animate-ping"></span>
                            @endif
                            <div class="relative p-3 bg-red-100 dark:bg-red-900/30 rounded-lg text-red-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                        </div>
                    </div>
                    @if($lowStockCount > 0)
                    <div class="mt-3 pt-3 border-t border-red-100 dark:border-red-900/20">
                        <a href="#lista-reposicao" class="text-xs font-bold text-red-700 hover:underline flex items-center gap-1">
                            Ver lista de compras <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-700 dark:text-gray-200 flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-acai-100 text-acai-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            </div>
                            Top 5 Mais Vendidos
                        </h3>
                    </div>
                    <div class="relative h-64">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-700 dark:text-gray-200 flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path></svg>
                            </div>
                            Mix de Categorias
                        </h3>
                    </div>
                    <div class="relative h-64 flex justify-center">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="dash-card">
                <div class="dash-header">
                    <div class="dash-title">
                        <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </span>
                        Registro de Vendas Recentes
                    </div>
                    
                    <form action="{{ route('reports.pdf') }}" method="GET" target="_blank" class="flex items-center gap-3">
                        <input type="hidden" name="type" value="saida">
                        <div class="filter-box">
                            <span class="text-xs font-bold text-gray-400 mr-2 uppercase">Período:</span>
                            <input type="date" name="start_date" required class="date-input">
                            <span class="text-gray-300">|</span>
                            <input type="date" name="end_date" required class="date-input">
                        </div>
                        <button class="btn-pdf">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2"></path></svg>
                            Gerar PDF
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th width="15%">Data/Hora</th>
                                <th width="20%">Vendedor</th>
                                <th width="20%">Destino / Motivo</th>
                                <th>Resumo do Pedido</th> 
                                <th width="10%" style="text-align: right;">Qtd</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSales as $groupCode => $items)
                                @php 
                                    $firstItem = $items->first(); 
                                    $totalItems = $items->sum('quantity');
                                @endphp

                                <tr>
                                    <td>
                                        <div class="flex flex-col">
                                            <span class="font-bold text-base text-gray-700 dark:text-gray-200">{{ $firstItem->created_at->format('d/m/Y') }}</span>
                                            <span class="text-xs text-gray-400 font-medium">às {{ $firstItem->created_at->format('H:i') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="badge-user">
                                            
                                            @if($firstItem->user->profile_photo)
                                                <img src="{{ asset('storage/' . $firstItem->user->profile_photo) }}" 
                                                     alt="{{ $firstItem->user->name }}" 
                                                     class="avatar-img">
                                            @else
                                                <div class="avatar-circle">
                                                    {{ substr($firstItem->user->name, 0, 1) }}
                                                </div>
                                            @endif

                                            <div>
                                                <p class="font-bold text-gray-700 dark:text-gray-300 text-sm leading-tight">
                                                    {{ explode(' ', $firstItem->user->name)[0] }}
                                                </p>
                                                <p class="text-[10px] text-gray-400 uppercase tracking-wide">
                                                    Responsável
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($firstItem->reason)
                                            <span class="badge-pill pill-blue">👤 {{ Str::limit($firstItem->reason, 20) }}</span>
                                        @else
                                            <span class="badge-pill pill-gray">🛒 Balcão</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="item-list">
                                            @foreach($items->take(3) as $item)
                                                <div class="item-row">
                                                    <span class="font-medium text-gray-600">{{ $item->product->name }}</span>
                                                    <span class="font-bold text-indigo-600">x{{ $item->quantity }}</span>
                                                </div>
                                            @endforeach
                                            @if($items->count() > 3)
                                                <div class="text-[10px] text-gray-400 text-center mt-1">+ mais {{ $items->count() - 3 }} itens...</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td style="text-align: right;">
                                        <div class="flex flex-col items-end">
                                            <span class="text-2xl font-black text-indigo-900 dark:text-white leading-none">{{ $totalItems }}</span>
                                            <span class="text-[10px] uppercase font-bold text-gray-400">Itens</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: 40px; text-align: center;">
                                        <div class="flex flex-col items-center justify-center text-gray-400">
                                            <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                            <p>Nenhuma venda registrada hoje.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>    
                    </table>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <div id="lista-reposicao" class="xl:col-span-1 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-red-100 dark:border-gray-700 flex flex-col h-full overflow-hidden">
                    <div class="p-4 bg-gradient-to-r from-red-600 to-orange-500 flex justify-between items-center shadow-md z-10">
                        <h3 class="font-bold text-white flex items-center gap-2 text-lg">
                            <div class="p-1.5 bg-white/20 rounded-lg backdrop-blur-sm">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            Reposição Urgente
                        </h3>
                        <button onclick="window.print()" class="text-xs bg-white text-red-600 hover:bg-gray-50 px-3 py-1.5 rounded-full shadow-sm font-bold transition flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2"></path></svg>
                            Imprimir
                        </button>
                    </div>
                    <div class="p-4 flex-1 overflow-y-auto max-h-[400px] bg-gray-50 dark:bg-gray-900/50">
                        @if($lowStockProducts->isEmpty())
                            <div class="flex flex-col items-center justify-center h-full text-center py-10">
                                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mb-3 shadow-sm">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <h4 class="text-gray-800 font-bold text-lg">Estoque Saudável!</h4>
                                <p class="text-sm text-gray-500 mt-1">Nenhum produto crítico no momento.</p>
                            </div>
                        @else
                            <ul class="space-y-3">
                                @foreach($lowStockProducts as $product)
                                    <li class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border-l-4 border-red-500 flex justify-between items-center transform transition hover:scale-[1.02] hover:shadow-md cursor-default group">
                                        <div>
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="text-xs font-bold text-red-600 bg-red-100 px-2 py-0.5 rounded border border-red-200">🚨 Crítico</span>
                                            </div>
                                            <p class="font-extrabold text-gray-800 dark:text-gray-100 text-sm md:text-base leading-tight">{{ $product->name }}</p>
                                            <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">Mínimo seguro: <span class="font-bold">{{ $product->min_stock }}</span></p>
                                        </div>
                                        <div class="text-right pl-3 border-l border-gray-100 dark:border-gray-700">
                                            <span class="block text-[10px] text-gray-400 uppercase tracking-wider font-bold mb-[-4px]">Restam</span>
                                            <span class="block font-black text-red-600 text-3xl leading-none group-hover:text-red-700 transition-colors">{{ $product->current_stock }}</span>
                                            <span class="text-[10px] text-gray-400 font-bold uppercase">{{ $product->unit }}</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    @if(!$lowStockProducts->isEmpty())
                        <div class="p-3 bg-red-50 dark:bg-red-900/20 text-center border-t border-red-100 dark:border-red-900/30">
                            <span class="text-[10px] uppercase font-bold text-red-500 tracking-widest flex justify-center items-center gap-1">
                                <svg class="w-3 h-3 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Contatar Fornecedor
                            </span>
                        </div>
                    @endif
                </div>

                <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col">
                    <div class="p-5 border-b border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <h3 class="font-bold text-gray-800 dark:text-gray-200 flex items-center gap-2">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Auditoria Geral (Tudo)
                        </h3>
                    </div>
                    <div class="overflow-x-auto flex-1">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs text-gray-500 uppercase bg-gray-50/80 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                                <tr>
                                    <th class="px-6 py-3 font-semibold">Quando</th>
                                    <th class="px-6 py-3 font-semibold text-center">Tipo</th>
                                    <th class="px-6 py-3 font-semibold">Produto</th>
                                    <th class="px-6 py-3 font-semibold text-right">Qtd</th>
                                    <th class="px-6 py-3 font-semibold">Resp.</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @forelse($recentActivities as $index => $activity)
                                <tr class="transition-colors group {{ $index % 2 == 0 ? 'bg-white dark:bg-gray-800' : 'bg-purple-50/50 dark:bg-gray-700/30' }}">
                                    <td class="px-6 py-3 whitespace-nowrap text-gray-500">
                                        <div class="flex flex-col">
                                            <span class="font-bold text-gray-700 dark:text-gray-300">{{ $activity->created_at->format('d/m') }}</span>
                                            <span class="text-[10px] text-gray-400">{{ $activity->created_at->format('H:i') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 text-center">
                                        @if($activity->type == 'entrada')
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700 border border-green-200 uppercase tracking-wide">Entrada</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500 border border-gray-200 uppercase tracking-wide">Saída</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 font-medium text-gray-900 dark:text-white">{{ $activity->product->name }}</td>
                                    <td class="px-6 py-3 text-right font-bold text-gray-700 dark:text-gray-300">{{ $activity->quantity }}</td>
                                    <td class="px-6 py-3"><span class="text-xs text-gray-500">{{ explode(' ', $activity->user->name)[0] }}</span></td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="px-6 py-10 text-center text-gray-400">Nenhuma atividade recente.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        Chart.defaults.font.family = "'Figtree', sans-serif";
        Chart.defaults.color = '#6b7280';
        const ctxTop = document.getElementById('topProductsChart');
        if(ctxTop) {
            let gradient = ctxTop.getContext('2d').createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, '#9333ea'); 
            gradient.addColorStop(1, '#c084fc'); 
            new Chart(ctxTop, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($topProductsLabels) !!},
                    datasets: [{
                        label: 'Vendas',
                        data: {!! json_encode($topProductsValues) !!},
                        backgroundColor: gradient,
                        borderRadius: 6,
                        barThickness: 40,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#f3f4f6' }, border: { display: false } }, x: { grid: { display: false }, border: { display: false } } }
                }
            });
        }
        const ctxCat = document.getElementById('categoryChart');
        if(ctxCat) {
            new Chart(ctxCat, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($catLabels) !!},
                    datasets: [{
                        data: {!! json_encode($catValues) !!},
                        backgroundColor: ['#9333ea', '#10b981', '#f59e0b', '#3b82f6', '#ec4899'],
                        borderWidth: 0,
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: { legend: { position: 'right', labels: { boxWidth: 12, usePointStyle: true, padding: 15 } } }
                }
            });
        }
    </script>
</x-app-layout>