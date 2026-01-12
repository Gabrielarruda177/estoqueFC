<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Carbon\Carbon;

class TropicalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. LIMPEZA GERAL (Apaga tudo para não duplicar e evitar erros)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        Category::truncate();
        Product::truncate();
        StockMovement::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('🧹 Banco limpo! Começando a povoar o Sistema Tropical...');

        // 2. USUÁRIOS (Hierarquia)
        $admin = User::create([
            'name' => 'Dono Tropical',
            'email' => 'admin@loja.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $gerente = User::create([
            'name' => 'Gerente Carlos',
            'email' => 'gerente@loja.com',
            'password' => Hash::make('loja123'),
            'role' => 'gerente',
        ]);

        $caixa = User::create([
            'name' => 'Ana do Caixa',
            'email' => 'vendas@loja.com',
            'password' => Hash::make('vendas123'),
            'role' => 'funcionario',
        ]);

        // 3. CATEGORIAS
        $catMassas = Category::create(['name' => 'Massas & Cremes']);
        $catPicole = Category::create(['name' => 'Picolés']);
        $catSorvete = Category::create(['name' => 'Sorvetes de Massa']);
        $catBomboniere = Category::create(['name' => 'Adicionais & Bomboniere']);
        $catEmbalagem = Category::create(['name' => 'Embalagens & Descartáveis']);

        // 4. PRODUTOS (Com Código de Barras para Teste!)
        
        // --- AÇAÍS E CUPUAÇU ---
        $acai10kg = Product::create([
            'name' => 'Balde Açaí Tradicional 10kg',
            'category_id' => $catMassas->id,
            'description' => 'Açaí puro para produção',
            'cost_price' => 120.00,
            'sale_price' => 250.00,
            'current_stock' => 15,
            'min_stock' => 5,
            'unit' => 'un',
            'barcode' => '789001' // TESTE: Digite isso no PDV
        ]);

        $acaiCremoso = Product::create([
            'name' => 'Cx Açaí Cremoso 5kg',
            'category_id' => $catMassas->id,
            'description' => 'Açaí com xarope e banana',
            'cost_price' => 75.00,
            'sale_price' => 140.00,
            'current_stock' => 8,
            'min_stock' => 3,
            'unit' => 'un',
            'barcode' => '789002'
        ]);

        $cupuacu = Product::create([
            'name' => 'Balde Cupuaçu 5kg',
            'category_id' => $catMassas->id,
            'description' => 'Polpa de Cupuaçu especial',
            'cost_price' => 90.00,
            'sale_price' => 180.00,
            'current_stock' => 4, // Alerta Amarelo
            'min_stock' => 5,
            'unit' => 'un',
            'barcode' => '789003'
        ]);

        // --- PICOLÉS (Loop para gerar sabores) ---
        $sabores = ['Coco', 'Uva', 'Limão', 'Chocolate', 'Morango', 'Milho Verde'];
        $picoles = [];
        $i = 10;
        
        foreach($sabores as $sabor) {
            $picoles[] = Product::create([
                'name' => "Picolé de $sabor",
                'category_id' => $catPicole->id,
                'description' => 'Fruta natural',
                'cost_price' => 0.80,
                'sale_price' => 3.50,
                'current_stock' => rand(20, 100),
                'min_stock' => 20,
                'unit' => 'un',
                'barcode' => '7890' . $i // Gera 789010, 789011, etc.
            ]);
            $i++;
        }

        // --- SORVETES DE MASSA ---
        $poteFlocos = Product::create([
            'name' => 'Pote Sorvete Flocos 2L',
            'category_id' => $catSorvete->id,
            'cost_price' => 12.00,
            'sale_price' => 28.00,
            'current_stock' => 30,
            'min_stock' => 10,
            'unit' => 'un',
            'barcode' => '789020'
        ]);

        // --- BOMBONIERE / ADICIONAIS ---
        $nutella = Product::create([
            'name' => 'Pote Nutella 3kg',
            'category_id' => $catBomboniere->id,
            'description' => 'Usado para adicionais',
            'cost_price' => 140.00,
            'sale_price' => 0.00,
            'current_stock' => 1, // Crítico (Vermelho)
            'min_stock' => 3,
            'unit' => 'un',
            'barcode' => '789030'
        ]);

        $granola = Product::create([
            'name' => 'Saco Granola Crocante 1kg',
            'category_id' => $catBomboniere->id,
            'cost_price' => 15.00,
            'sale_price' => 35.00,
            'current_stock' => 20,
            'min_stock' => 5,
            'unit' => 'un',
            'barcode' => '789031'
        ]);
        
        $mms = Product::create([
            'name' => 'Pacote M&M 1kg',
            'category_id' => $catBomboniere->id,
            'cost_price' => 45.00,
            'sale_price' => 90.00,
            'current_stock' => 12,
            'min_stock' => 4,
            'unit' => 'un',
            'barcode' => '789032'
        ]);

        // --- EMBALAGENS ---
        $copo300 = Product::create([
            'name' => 'Copo PP 300ml (Fardo)',
            'category_id' => $catEmbalagem->id,
            'description' => 'Fardo com 50 un',
            'cost_price' => 8.00,
            'sale_price' => 0.00,
            'current_stock' => 50,
            'min_stock' => 10,
            'unit' => 'un',
            // Sem barcode (uso interno) ou pode por um codigo interno
            'barcode' => 'INT001'
        ]);

        $colher = Product::create([
            'name' => 'Colherzinha Colorida (Milheiro)',
            'category_id' => $catEmbalagem->id,
            'cost_price' => 25.00,
            'sale_price' => 0.00,
            'current_stock' => 0, // Esgotado
            'min_stock' => 2,
            'unit' => 'un',
            'barcode' => 'INT002'
        ]);

        // 5. MOVIMENTAÇÕES (HISTÓRICO)
        $productsList = Product::all();
        $usersList = [$admin, $gerente, $caixa];

        $this->command->info('⏳ Gerando histórico de vendas...');

        // Cria 50 movimentações
        for ($i = 0; $i < 50; $i++) {
            $randomProduct = $productsList->random();
            $randomUser = $usersList[array_rand($usersList)];
            $type = rand(0, 10) > 3 ? 'saida' : 'entrada';
            
            $date = Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 24));

            StockMovement::create([
                'product_id' => $randomProduct->id,
                'user_id' => $randomUser->id,
                'type' => $type,
                'quantity' => rand(1, 5),
                'reason' => $type == 'entrada' ? 'Reposição de Estoque' : 'Venda Balcão',
                'created_at' => $date,
                'updated_at' => $date,
            ]);
        }
        
        // Vendas específicas de Picolé de Uva para gráfico
        for ($i = 0; $i < 10; $i++) {
            StockMovement::create([
                'product_id' => $picoles[1]->id, // Uva
                'user_id' => $caixa->id,
                'type' => 'saida',
                'quantity' => rand(5, 10),
                'reason' => 'Venda Combo',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ]);
        }

        $this->command->info('🍇 Açaí Tropical Povoado com Sucesso! (Barcodes Ativos)');
    }
}