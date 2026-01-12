<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            // sale_type: 'producao', 'balcao', 'entrega'
            $table->string('sale_type')->default('producao')->after('type'); 
            $table->string('client_name')->nullable()->after('sale_type');
            $table->text('client_address')->nullable()->after('client_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            //
        });
    }
};
