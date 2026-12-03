<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recepcion extends Model
{
    protected $table = 'recepcion';

    protected $primaryKey = 'id_recepcion';

    public $timestamps = false;

    protected $fillable = [
        'id_orden_compra',
        'id_proveedor',
        'id_usuario',
        'numero',
        'fecha_hora',
        'estado',
        'total',
        'observacion',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'total' => 'decimal:2',
    ];

    public function ordenCompra(): BelongsTo
    {
        return $this->belongsTo(OrdenCompra::class, 'id_orden_compra');
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleRecepcion::class, 'id_recepcion');
    }

    public function lotes(): HasMany
    {
        return $this->hasMany(Lote::class, 'id_recepcion');
    }
}
