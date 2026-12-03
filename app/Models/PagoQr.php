<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PagoQr extends Model
{
    protected $table = 'pago_qr';

    protected $primaryKey = 'id_pago_qr';

    public $timestamps = false;

    protected $fillable = [
        'id_venta',
        'id_cuenta_qr',
        'codigo_qr',
        'monto_esperado',
        'monto_pagado',
        'estado',
        'tipo_confirmacion',
        'referencia_externa',
        'fecha_generacion',
        'fecha_vencimiento',
        'fecha_acreditacion',
    ];

    protected $casts = [
        'monto_esperado' => 'decimal:2',
        'monto_pagado' => 'decimal:2',
        'fecha_generacion' => 'datetime',
        'fecha_vencimiento' => 'datetime',
        'fecha_acreditacion' => 'datetime',
    ];

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class, 'id_venta');
    }

    public function cuentaQr(): BelongsTo
    {
        return $this->belongsTo(CuentaQr::class, 'id_cuenta_qr');
    }
}
