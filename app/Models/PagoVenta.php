<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PagoVenta extends Model
{
    protected $table = 'pago_venta';

    protected $primaryKey = 'id_pago_venta';

    public $timestamps = false;

    protected $fillable = [
        'id_venta',
        'id_medio_pago',
        'monto',
        'referencia',
        'estado',
        'fecha_hora',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_hora' => 'datetime',
    ];

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class, 'id_venta');
    }

    public function medioPago(): BelongsTo
    {
        return $this->belongsTo(MedioPago::class, 'id_medio_pago');
    }
}
