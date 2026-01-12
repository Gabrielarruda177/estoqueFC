<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-100 leading-tight">
            ⚡ Terminal de Vendas & Estoque
        </h2>
    </x-slot>

    <style>
        /* --- Variáveis de Tema (Controladas via JS) --- */
        :root {
            --color-primary: #4f46e5; /* Roxo (Padrão) */
            --color-bg-light: #f3f4f6;
            --color-card: #ffffff;
            --color-text: #1f2937;
            --color-border: #e5e7eb;
        }

        /* Classes de Tema */
        .theme-balcao { --active-color: #4f46e5; --active-bg: #eef2ff; --btn-grad: linear-gradient(135deg, #4f46e5, #4338ca); }
        .theme-entrega { --active-color: #ea580c; --active-bg: #fff7ed; --btn-grad: linear-gradient(135deg, #ea580c, #c2410c); }
        .theme-producao { --active-color: #16a34a; --active-bg: #f0fdf4; --btn-grad: linear-gradient(135deg, #16a34a, #15803d); }

        /* --- Layout Base --- */
        .pos-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 30px 20px;
            font-family: 'Inter', sans-serif;
        }

        /* --- Cards de Seleção (Radio) --- */
        .mode-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }
        @media(min-width: 768px) { .mode-grid { grid-template-columns: repeat(3, 1fr); } }

        .mode-card {
            background: #fff;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
            position: relative;
        }
        
        .mode-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        
        /* Input Radio Selecionado */
        input[type="radio"]:checked + .mode-card {
            border-color: var(--active-color);
            background-color: var(--active-bg);
            box-shadow: 0 0 0 1px var(--active-color);
        }
        
        .card-icon { font-size: 28px; margin-bottom: 10px; display: block; }
        .card-title { font-weight: 800; font-size: 16px; color: #374151; display: block; }
        .card-desc { font-size: 12px; color: #6b7280; display: block; margin-top: 4px; }

        /* --- Inputs e Seções --- */
        .pos-section {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            border: 1px solid #e5e7eb;
            margin-bottom: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: opacity 0.3s;
        }

        .pos-label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            color: #4b5563;
            margin-bottom: 8px;
        }

        .pos-input {
            width: 100%;
            padding: 12px 15px;
            font-size: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            background-color: #fff;
            color: #1f2937;
            outline: none;
            transition: border-color 0.2s;
        }
        .pos-input:focus { border-color: var(--active-color); }

        /* --- TABELA ROBUSTA E ACESSÍVEL --- */
        .pos-table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #e5e7eb;
        }
        
        .btn-add {
            background-color: #111827; /* Preto Profissional */
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            transition: background 0.2s;
        }
        .btn-add:hover { background-color: #000; transform: translateY(-1px); }

        .pos-table-wrapper {
            background: #fff;
            border-radius: 8px;
            border: 2px solid #d1d5db; /* Borda grossa para delimitação */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .pos-table { width: 100%; border-collapse: collapse; }
        
        .pos-table th {
            background: #f3f4f6;
            color: #374151;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 12px;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #d1d5db;
        }

        .pos-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e5e7eb;
            color: #1f2937;
            font-size: 15px;
            vertical-align: middle;
        }

        /* Listrado (Zebra) para leitura fácil */
        .pos-table tr:nth-child(even) { background-color: #f9fafb; }
        .pos-table tr:hover { background-color: #eef2ff; }

        /* Botão Remover (X) */
        .btn-remove {
            background: transparent;
            border: 1px solid #fee2e2;
            color: #ef4444;
            width: 30px; height: 30px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            display: flex; align-items: center; justify-content: center;
        }
        .btn-remove:hover { background: #fee2e2; }

        /* --- QUANTIDADE (CAIXA VISÍVEL ATUALIZADA) --- */
        .qty-wrapper { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            gap: 5px; /* Espaço entre botões e input */
        }

        /* Botões de + e - */
        .btn-qty {
            width: 42px; /* Maior área de clique */
            height: 42px;
            background: #f3f4f6; 
            border: 2px solid #d1d5db; /* Borda visível */
            border-radius: 8px; 
            cursor: pointer; 
            color: #374151;
            font-weight: 900;
            font-size: 20px;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
        }
        .btn-qty:hover { 
            background: #e5e7eb; 
            border-color: #9ca3af;
            color: #000;
        }

        /* O INPUT (A CAIXINHA DO NÚMERO) */
        .qty-input {
            width: 80px; /* Bem mais largo e visível */
            height: 42px; /* Mesma altura dos botões */
            text-align: center; 
            border: 2px solid #d1d5db; /* Borda cinza sólida */
            border-radius: 8px;
            font-weight: 800; 
            background-color: #fff; /* Fundo Branco (importante!) */
            color: #1f2937;
            font-size: 18px; /* Fonte maior */
            outline: none;
            /* Remove as setinhas padrão do navegador */
            -moz-appearance: textfield; 
        }
        /* Remove setinhas no Chrome/Safari */
        .qty-input::-webkit-outer-spin-button,
        .qty-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        
        .qty-input:focus {
            border-color: var(--active-color); /* Fica colorido quando clica */
            box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        }

        /* --- Estado Vazio --- */
        .empty-state { padding: 40px; text-align: center; background-color: #f9fafb; color: #6b7280; }
        .empty-icon { font-size: 40px; margin-bottom: 10px; display: block; opacity: 0.5; }
        .empty-text { font-size: 16px; font-weight: 600; margin-bottom: 5px; display: block; color: #374151; }
        .empty-hint { font-size: 13px; color: #9ca3af; }

        /* --- Rodapé (Botão Final) --- */
        .pos-footer { margin-top: 30px; display: flex; justify-content: flex-end; }
        .btn-submit {
            background: var(--btn-grad);
            border: none;
            padding: 16px 40px;
            font-size: 18px;
            font-weight: 700;
            color: white;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 10px 20px -10px rgba(0,0,0,0.4);
            display: flex; align-items: center; gap: 10px;
            width: 100%; justify-content: center;
            transition: transform 0.2s;
        }
        .btn-submit:hover { transform: translateY(-2px); filter: brightness(1.1); }
        @media(min-width: 768px) { .btn-submit { width: auto; } }

    </style>

    <div class="py-10 bg-gray-100 dark:bg-gray-900 min-h-screen">
        
        <div id="posWrapper" class="pos-container theme-balcao">
            
            <form action="{{ route('products.batch.save') }}" method="POST" id="batchForm">
                @csrf
                
                <div class="mode-grid">
                    <label>
                        <input type="radio" name="sale_mode" value="balcao" class="hidden" checked onchange="setTheme('balcao')">
                        <div class="mode-card">
                            <span class="card-icon">🛒</span>
                            <span class="card-title">Venda Balcão</span>
                            <span class="card-desc">Cliente local / Rápido</span>
                        </div>
                    </label>

                    <label>
                        <input type="radio" name="sale_mode" value="entrega" class="hidden" onchange="setTheme('entrega')">
                        <div class="mode-card">
                            <span class="card-icon">🛵</span>
                            <span class="card-title">Entrega / Delivery</span>
                            <span class="card-desc">Requer dados do cliente</span>
                        </div>
                    </label>

                    <label>
                        <input type="radio" name="sale_mode" value="producao" class="hidden" onchange="setTheme('producao')">
                        <div class="mode-card">
                            <span class="card-icon">🏭</span>
                            <span class="card-title">Entrada / Produção</span>
                            <span class="card-desc">Repor estoque fabricado</span>
                        </div>
                    </label>
                </div>

                <input type="hidden" name="type" id="realType" value="saida">
                <input type="hidden" name="sale_type" id="realSaleType" value="balcao">

                <div id="clientSection" class="pos-section">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div style="grid-column: span 2; @media(min-width: 768px){ grid-column: span 1; }">
                            <label class="pos-label">Nome do Cliente / Loja</label>
                            <input type="text" name="client_name" id="inputClientName" class="pos-input" placeholder="Opcional para balcão">
                        </div>
                        <div id="addressBox" style="display: none; grid-column: span 2; @media(min-width: 768px){ grid-column: span 1; }">
                            <label class="pos-label">Endereço Completo</label>
                            <input type="text" name="client_address" id="inputAddress" class="pos-input" placeholder="Rua, Número, Bairro...">
                        </div>
                    </div>
                </div>

                <div class="pos-section" style="border: none; padding: 0; background: transparent; box-shadow: none;">
                    
                    <div class="pos-table-header">
                        <div>
                            <h3 style="margin: 0; font-weight: 800; color: #374151; font-size: 18px;">ITENS DO PEDIDO</h3>
                            <p style="margin: 0; font-size: 13px; color: #6b7280; margin-top: 4px;">Confira os produtos abaixo.</p>
                        </div>
                        <button type="button" onclick="addItem()" class="btn-add">
                            <span style="font-size: 18px; line-height: 0;">+</span> 
                            ADICIONAR ITEM
                        </button>
                    </div>

                    <div class="pos-table-wrapper">
                        <table class="pos-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px; text-align: center;" scope="col">#</th>
                                    <th scope="col">PRODUTO SELECIONADO</th>
                                    <th style="width: 180px; text-align: center;" scope="col">QTD</th>
                                    <th style="width: 60px; text-align: center;" scope="col">AÇÃO</th>
                                </tr>
                            </thead>
                            <tbody id="itemsContainer"></tbody>
                        </table>
                        
                        <div id="emptyState" class="empty-state" style="display: none;">
                            <span class="empty-icon">🛒</span>
                            <span class="empty-text">O carrinho está vazio</span>
                            <span class="empty-hint">Clique no botão preto "ADICIONAR ITEM" acima para começar.</span>
                        </div>
                    </div>
                </div>

                <div class="pos-footer">
                    <button type="submit" id="btnSubmit" class="btn-submit">
                        <span id="btnIcon">🛒</span>
                        <span id="btnText">FINALIZAR VENDA</span>
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        let rowCount = 0;
        const products = @json($products);

        // Define o estado visual e lógico da tela
        function setTheme(mode) {
            const wrapper = document.getElementById('posWrapper');
            const clientSection = document.getElementById('clientSection');
            const addressBox = document.getElementById('addressBox');
            const inputName = document.getElementById('inputClientName');
            
            const btnText = document.getElementById('btnText');
            const btnIcon = document.getElementById('btnIcon');
            
            // Atualiza inputs hidden para o backend
            document.getElementById('realSaleType').value = mode;
            document.getElementById('realType').value = (mode === 'producao') ? 'entrada' : 'saida';

            // Muda a classe do container pai (Isso atualiza as cores CSS Variables)
            wrapper.className = 'pos-container theme-' + mode;

            // Lógica de Exibição
            if (mode === 'balcao') {
                clientSection.style.opacity = '1';
                clientSection.style.pointerEvents = 'auto';
                addressBox.style.display = 'none';
                
                inputName.placeholder = 'Nome do Cliente (Opcional)';
                inputName.required = false;
                
                btnText.textContent = "FINALIZAR VENDA";
                btnIcon.textContent = "🛒";
            } 
            else if (mode === 'entrega') {
                clientSection.style.opacity = '1';
                clientSection.style.pointerEvents = 'auto';
                addressBox.style.display = 'block';
                
                inputName.placeholder = 'Nome do Cliente / Loja (Obrigatório)';
                inputName.required = true;

                btnText.textContent = "GERAR ENTREGA";
                btnIcon.textContent = "🛵";
            } 
            else if (mode === 'producao') {
                clientSection.style.opacity = '0.4'; // Visualmente desabilitado
                clientSection.style.pointerEvents = 'none';
                
                btnText.textContent = "CONFIRMAR ENTRADA";
                btnIcon.textContent = "🏭";
            }
        }

        function addItem() {
            const container = document.getElementById('itemsContainer');
            document.getElementById('emptyState').style.display = 'none';

            const tr = document.createElement('tr');
            tr.id = `row-${rowCount}`;
            
            let options = '<option value="">Selecione um produto...</option>';
            products.forEach(p => {
                options += `<option value="${p.id}">${p.name} (Disp: ${p.current_stock})</option>`;
            });

            tr.innerHTML = `
                <td style="text-align: center; color: #999; font-weight: bold;">${rowCount + 1}</td>
                <td>
                    <select name="items[${rowCount}][product_id]" required class="pos-input" style="border-color: #eee;">
                        ${options}
                    </select>
                </td>
                <td>
                    <div class="qty-wrapper">
                        <button type="button" class="btn-qty" onclick="qty(${rowCount}, -1)">-</button>
                        <input type="number" id="qty-${rowCount}" name="items[${rowCount}][quantity]" required min="1" value="1" class="qty-input">
                        <button type="button" class="btn-qty" onclick="qty(${rowCount}, 1)">+</button>
                    </div>
                </td>
                <td style="text-align: center;">
                    <button type="button" onclick="removeItem(${rowCount})" class="btn-remove" title="Remover">✕</button>
                </td>
            `;
            container.appendChild(tr);
            rowCount++;
        }

        function qty(id, amount) {
            const input = document.getElementById(`qty-${id}`);
            let val = parseInt(input.value) + amount;
            if(val < 1) val = 1;
            input.value = val;
        }

        function removeItem(id) {
            document.getElementById(`row-${id}`).remove();
            if(document.getElementById('itemsContainer').children.length === 0) {
                document.getElementById('emptyState').style.display = 'block';
            }
        }

        // Inicialização
        window.onload = function() {
            addItem(); // Adiciona a primeira linha automaticamente
            setTheme('balcao'); // Define estado inicial
        }
    </script>
</x-app-layout>