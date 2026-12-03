<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{
    protected $table = 'proveedor';

    protected $primaryKey = 'id_proveedor';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'documento',
        'telefono',
        'correo',
        'direccion',
        'contacto',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function ordenesCompra(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'id_proveedor');
    }

    public function recepciones(): HasMany
    {
        return $this->hasMany(Recepcion::class, 'id_proveedor');
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'proveedor_producto', 'id_proveedor', 'id_producto')
            ->withPivot('codigo_proveedor', 'precio_compra');
    }
}
