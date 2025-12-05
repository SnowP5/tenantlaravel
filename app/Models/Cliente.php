<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Cashier\Billable;

class Cliente extends Model
{
    use Billable;

    protected $table = 'clientes';

    protected $fillable = [
        'tipo_documento',
        'numero_documento',
        'nombreCompleto',
        'telefono',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the name of the foreign key column for the model.
     */
    public function getForeignKey(): string
    {
        return 'cliente_id';
    }

    /**
     * Get the name of the "stripe_id" column.
     */
    public function stripeIdColumn(): string
    {
        return 'stripe_id';
    }
}
