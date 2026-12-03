<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrdenCompra extends Model
{
    protected $table = 'orden_compra';

    protected $primaryKey = 'id_orden_compra';

    public $timestamps = false;

    protected $fillable = [
        'id_proveedor',
        'id_usuario',
        'numero',
        'fecha_emision',
        'fecha_estimada',
        'estado',
        'total',
        'observacion',
        'motivo_anulacion',
    ];

    protected $casts = [
        'fecha_emision' => 'datetime',
        'fecha_estimada' => 'date',
        'total' => 'decimal:2',
    ];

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
        return $this->hasMany(DetalleOrdenCompra::class, 'id_orden_compra');
    }

    public function recepciones(): HasMany
    {
        return $this->hasMany(Recepcion::class, 'id_orden_compra');
    }
}
