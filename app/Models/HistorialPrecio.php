<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialPrecio extends Model
{
    protected $table = 'historial_precio';

    protected $primaryKey = 'id_historial';

    public $timestamps = false;

    protected $fillable = [
        'id_producto',
        'id_usuario',
        'precio_compra_anterior',
        'precio_venta_anterior',
        'precio_compra_nuevo',
        'precio_venta_nuevo',
        'motivo',
        'fecha_hora',
    ];

    protected $casts = [
        'precio_compra_anterior' => 'decimal:2',
        'precio_venta_anterior' => 'decimal:2',
        'precio_compra_nuevo' => 'decimal:2',
        'precio_venta_nuevo' => 'decimal:2',
        'fecha_hora' => 'datetime',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
}
