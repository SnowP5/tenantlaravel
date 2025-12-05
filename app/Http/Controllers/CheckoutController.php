<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Plan;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function register($plan)
    {
        $plan = Plan::where('name', $plan)->firstOrFail();
        return view('checkout.register', compact('plan'));
    }

    public function processRegister(Request $request)
    {
        $validated = $request->validate([
            'tipo_documento' => 'required|string',
            'numero_documento' => 'required|numeric|unique:clientes,numero_documento',
            'nombreCompleto' => 'required|string|max:255',
            'telefono' => 'required|string',
            'email' => 'required|email|unique:clientes,email',
            'email_confirmation' => 'required|email|same:email',
            'password' => 'required|string|min:8|confirmed',
            'domain' => 'required|string|unique:domains,domain|regex:/^[a-z0-9-]+$/',
            'plan_id' => 'required|exists:plans,id',
        ]);

        try {
            // 1. Crear cliente en la base central (dentro de transacción)
            DB::beginTransaction();

            $cliente = Cliente::create([
                'tipo_documento' => $validated['tipo_documento'],
                'numero_documento' => $validated['numero_documento'],
                'nombreCompleto' => $validated['nombreCompleto'],
                'telefono' => $validated['telefono'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            DB::commit();

            // 2. Obtener el plan y redirigir a Stripe Checkout
            $plan = Plan::findOrFail($validated['plan_id']);

            // Guardar datos en sesión para usarlos después del pago
            session([
                'pending_registration' => [
                    'domain' => $validated['domain'],
                    'nombreCompleto' => $validated['nombreCompleto'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'cliente_id' => $cliente->id,
                ]
            ]);

            // Redirigir a Stripe Checkout
            return $cliente
                ->newSubscription('default', $plan->stripe_price_id)
                ->allowPromotionCodes()
                ->checkout([
                    'success_url' => route('checkout.success'),
                    'cancel_url' => route('checkout.register', $plan->name),
                ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Hubo un error al procesar tu registro: ' . $e->getMessage()])->withInput();
        }
    }

    public function success(Request $request)
    {
        try {
            // Recuperar datos de la sesión
            $data = session('pending_registration');

            if (!$data) {
                return redirect()->route('landing')->withErrors(['error' => 'No se encontraron datos de registro.']);
            }

            // 2. Crear tenant con el subdominio
            $tenant = Tenant::create([
                'id' => $data['domain'],
            ]);

            // 3. Crear dominio para el tenant
            $tenant->domains()->create([
                'domain' => $data['domain'] . '.contasoft.test',
            ]);

            // 4. Crear usuario en la base de datos del tenant
            tenancy()->initialize($tenant);

            User::create([
                'name' => $data['nombreCompleto'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            tenancy()->end();
            // Limpiar sesión
            session()->forget('pending_registration');

            return view('checkout.success');

        } catch (\Exception $e) {
            return redirect()->route('landing')->withErrors(['error' => 'Hubo un error al completar tu registro: ' . $e->getMessage()]);
        }
    }
}
