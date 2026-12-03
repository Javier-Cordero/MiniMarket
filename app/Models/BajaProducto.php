<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BajaProducto extends Model
{
    protected $table = 'baja_producto';

    protected $primaryKey = 'id_baja';

    public $timestamps = false;

    protected $fillable = [
        'id_producto',
        'id_lote',
        'id_usuario',
        'cantidad',
        'motivo',
        'ubicacion',
        'costo_unitario',
        'observacion',
        'fecha_hora',
    ];

    protected $casts = [
        'cantidad' => 'decimal:3',
        'costo_unitario' => 'decimal:2',
        'costo_total' => 'decimal:2',
        'fecha_hora' => 'datetime',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class, 'id_lote');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
}
