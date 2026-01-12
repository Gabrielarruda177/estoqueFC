<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 
public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Liga com Categoria
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('cost_price', 10, 2); // Preço de Custo (importante para lucro)
        $table->decimal('sale_price', 10, 2); // Preço de Venda
        $table->integer('current_stock')->default(0); // Quanto tem na prateleira agora
        $table->integer('min_stock')->default(5); // O GATILHO: Abaixo disso, fica vermelho!
        $table->string('unit')->default('un'); // un, kg, lt (para o açaí)
        $table->string('barcode')->nullable()->unique();
        $table->timestamps();
    });
}


  public function down(): void{Schema::dropIfExists('products');}
};