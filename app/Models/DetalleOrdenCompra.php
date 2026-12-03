<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleOrdenCompra extends Model
{
    protected $table = 'detalle_orden_compra';

    protected $primaryKey = 'id_detalle_oc';

    public $timestamps = false;

    protected $fillable = [
        'id_orden_compra',
        'id_producto',
        'cantidad',
        'precio_unitario',
        'cantidad_recibida',
    ];

    protected $casts = [
        'cantidad' => 'decimal:3',
        'precio_unitario' => 'decimal:2',
        'cantidad_recibida' => 'decimal:3',
        'subtotal' => 'decimal:2',
    ];

    public function ordenCompra(): BelongsTo
    {
        return $this->belongsTo(OrdenCompra::class, 'id_orden_compra');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }
}
