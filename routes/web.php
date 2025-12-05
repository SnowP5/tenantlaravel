<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\UsuarioController;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// Ruta del webhook de Stripe (debe estar fuera del domain group)
Route::post('/stripe/webhook', [\Laravel\Cashier\Http\Controllers\WebhookController::class, 'handleWebhook']);

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        // Volt::route('/', 'pages.auth.login')->name('login');
        Route::get('/', function () {
            $plans = Plan::all();
            return view('landing', compact('plans'));
        })->name('landing');

        Route::view('dashboard', 'dashboard')
            ->middleware(['auth', 'verified'])
            ->name('dashboard');

        Route::view('profile', 'profile')
            ->middleware(['auth'])
            ->name('profile');

        Route::get('/checkout-register/{plan}', [CheckoutController::class, 'register'])
            ->name('checkout.register');

        Route::post('/checkout-process', [CheckoutController::class, 'processRegister'])
            ->name('checkout.process');

        Route::get('/api/check-domain', function (Request $request) {
            $domain = $request->query('domain');
            $appUrl = parse_url(config('app.url'), PHP_URL_HOST);
            $fullDomain = $domain . '.' . $appUrl;
            $exists = DB::table('domains')->where('domain', $fullDomain)->exists();
            return response()->json(['available' => !$exists]);
        });

        Route::get('/checkout-success', [CheckoutController::class, 'success'])
            ->name('checkout.success');

        Route::get('/checkout/{name}', [CheckoutController::class, 'checkout'])
            ->name('checkout');

        Route::resource('dominios', TenantController::class)
            ->middleware(['auth'])
            ->names('dominios');

        Route::resource('clientes', ClienteController::class)
            ->middleware(['auth'])
            ->names('clientes');

        require __DIR__.'/auth.php';
    });
}
