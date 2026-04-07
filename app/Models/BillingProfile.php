<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillingProfile extends Model
{
    protected $fillable = [
        'user_id',
        'rfc',
        'razon_social',
        'regimen_fiscal',
        'uso_cfdi',
        'calle',
        'numero_exterior',
        'numero_interior',
        'colonia',
        'codigo_postal',
        'ciudad',
        'estado',
        'email_facturacion',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
