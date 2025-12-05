<?php

namespace App\Providers;

use App\Models\Cliente;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Cashier\Cashier;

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
        Cashier::useCustomerModel(Cliente::class);
        // Configurar URL de assets para tenants
        if (app()->bound('tenant')) {
            // Forzar que los assets se carguen desde el dominio central
            URL::forceRootUrl('http://contasoft.test');
        }
    }
}
