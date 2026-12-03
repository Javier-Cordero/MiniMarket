<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Promocion extends Model
{
    protected $table = 'promocion';

    protected $primaryKey = 'id_promocion';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'nombre',
        'tipo_descuento',
        'valor',
        'fecha_inicio',
        'fecha_fin',
        'condiciones',
        'activo',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'promocion_producto', 'id_promocion', 'id_producto');
    }
}
