# Configuración de Webhooks de Stripe para desarrollo local

## ¿Por qué las tablas `subscriptions` y `subscription_items` están vacías?

Las suscripciones **NO se crean automáticamente** cuando el usuario completa el pago en Stripe. Laravel Cashier espera recibir **webhooks de Stripe** para sincronizar los datos.

### Flujo completo:
1. Usuario completa el pago en Stripe Checkout ✅
2. Stripe redirige al usuario a tu `success_url` ✅
3. **Stripe envía webhooks a tu servidor** ⚠️ (Esto no ocurre en local sin configuración)
4. Laravel Cashier recibe el webhook y crea el registro en `subscriptions` ❌

## Solución: Usar Stripe CLI para escuchar webhooks localmente

### Paso 1: Iniciar el listener de webhooks

En una **nueva terminal**, ejecuta:

```powershell
stripe listen --forward-to localhost/stripe/webhook
```

Esto te dará un **webhook signing secret** que empieza con `whsec_...`

### Paso 2: Actualizar el .env

Copia el nuevo secreto y actualízalo en tu `.env`:

```env
STRIPE_WEBHOOK_SECRET=whsec_... (el que te dio stripe listen)
```

### Paso 3: Reiniciar tu servidor

Después de cambiar el `.env`:

```powershell
php artisan config:clear
```

### Paso 4: Hacer un pago de prueba

1. Ve a tu landing page
2. Selecciona un plan
3. Completa el registro
4. En Stripe Checkout, usa la tarjeta de prueba:
   - Número: `4242 4242 4242 4242`
   - Fecha: Cualquier fecha futura
   - CVC: Cualquier 3 dígitos
   - Código postal: Cualquier código

### Paso 5: Verificar los webhooks

En la terminal donde ejecutaste `stripe listen`, verás los eventos:

```
✔ Webhooks ready
✔ Received event: checkout.session.completed
✔ Received event: customer.subscription.created
✔ Received event: invoice.created
✔ Received event: invoice.finalized
✔ Received event: invoice.paid
✔ Received event: payment_intent.succeeded
```

### Paso 6: Verificar la base de datos

```powershell
php artisan tinker --execute="echo 'Subscriptions: ' . \DB::table('subscriptions')->count();"
```

Deberías ver **1 suscripción** creada.

## Eventos importantes de Stripe

Laravel Cashier maneja automáticamente estos webhooks:

- `customer.subscription.created` → Crea registro en `subscriptions`
- `customer.subscription.updated` → Actualiza la suscripción
- `customer.subscription.deleted` → Marca la suscripción como cancelada
- `invoice.payment_succeeded` → Confirma el pago
- `invoice.payment_failed` → Maneja fallos de pago

## Para producción

Cuando subas a producción:

1. Ve a tu [Dashboard de Stripe](https://dashboard.stripe.com/webhooks)
2. Crea un nuevo webhook endpoint con la URL: `https://tudominio.com/stripe/webhook`
3. Selecciona estos eventos:
   - `customer.subscription.created`
   - `customer.subscription.updated`
   - `customer.subscription.deleted`
   - `invoice.payment_succeeded`
   - `invoice.payment_failed`
4. Copia el **signing secret** y actualiza `STRIPE_WEBHOOK_SECRET` en producción

## Verificar configuración actual

```powershell
# Ver rutas de webhooks
php artisan route:list --path=stripe

# Ver logs de webhooks en tiempo real
php artisan tail

# Ver contenido de las tablas
php artisan tinker --execute="
echo 'Clientes: ' . \App\Models\Cliente::count() . PHP_EOL;
echo 'Subscriptions: ' . \DB::table('subscriptions')->count() . PHP_EOL;
echo 'Subscription Items: ' . \DB::table('subscription_items')->count() . PHP_EOL;
"
```

## Troubleshooting

### Error: "No signatures found matching the expected signature"
- Verifica que el `STRIPE_WEBHOOK_SECRET` en `.env` coincida con el de `stripe listen`
- Ejecuta `php artisan config:clear`

### Los webhooks no llegan
- Asegúrate de que `stripe listen` esté corriendo
- Verifica que la URL sea correcta: `localhost/stripe/webhook`
- Revisa los logs: `php artisan tail`

### La suscripción no se crea
- Verifica que el modelo `Cliente` tenga el trait `Billable`
- Verifica que la columna `stripe_id` exista en la tabla `clientes`
- Revisa los logs de Stripe CLI para ver qué evento está fallando
