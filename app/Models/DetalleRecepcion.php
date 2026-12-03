<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleRecepcion extends Model
{
    protected $table = 'detalle_recepcion';

    protected $primaryKey = 'id_detalle_recepcion';

    public $timestamps = false;

    protected $fillable = [
        'id_recepcion',
        'id_producto',
        'cantidad_recibida',
        'precio_unitario',
        'numero_lote',
        'fecha_vencimiento',
    ];

    protected $casts = [
        'cantidad_recibida' => 'decimal:3',
        'precio_unitario' => 'decimal:2',
        'fecha_vencimiento' => 'date',
        'subtotal' => 'decimal:2',
    ];

    public function recepcion(): BelongsTo
    {
        return $this->belongsTo(Recepcion::class, 'id_recepcion');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }
}
