<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// GRUPO DE SEGURANÇA
Route::middleware('auth')->group(function () {

    // --- 🚨 ATENÇÃO: ROTAS ESPECÍFICAS PRIMEIRO! ---
    
    // 1. Rota de Lote (TEM QUE VIR ANTES DE TUDO DE PRODUTO)
    // Se ficar embaixo, o Laravel acha que "batch" é o ID de um produto.
    Route::get('/products/batch', [ProductController::class, 'batch'])->name('products.batch');
    Route::post('/products/batch', [ProductController::class, 'saveBatch'])->name('products.batch.save');

    // 2. Movimentação de Estoque Individual (Específica)
    Route::get('/products/{id}/stock', [ProductController::class, 'stock'])->name('products.stock');
    Route::post('/products/{id}/stock', [ProductController::class, 'updateStock'])->name('products.stock.update');

    // 3. Produtos (Genérico - Resource vem por último)
    Route::resource('products', ProductController::class);

    // ------------------------------------------------

    // Categorias
    Route::resource('categories', CategoryController::class);

    // Relatórios
    Route::get('/reports/pdf', [ReportController::class, 'generatePdf'])->name('reports.pdf');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/sales/print/{groupCode}', [ProductController::class, 'printReceipt'])->name('sales.print');
});

require __DIR__ . '/auth.php';