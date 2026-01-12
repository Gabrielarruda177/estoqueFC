<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon; // Importante para datas

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Corrige erro de chave muito longa em alguns bancos MySQL antigos
        Schema::defaultStringLength(191);

        // Força datas em Português
        Carbon::setLocale('pt_BR');
    }
}