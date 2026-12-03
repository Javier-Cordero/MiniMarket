<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TurnoCaja extends Model
{
    protected $table = 'turno_caja';

    protected $primaryKey = 'id_turno';

    public $timestamps = false;

    protected $fillable = [
        'id_caja',
        'id_usuario',
        'fecha_apertura',
        'monto_inicial',
        'fecha_cierre',
        'monto_declarado',
        'observacion',
        'estado',
    ];

    protected $casts = [
        'fecha_apertura' => 'datetime',
        'monto_inicial' => 'decimal:2',
        'fecha_cierre' => 'datetime',
        'monto_declarado' => 'decimal:2',
    ];

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class, 'id_caja');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'id_turno');
    }

    public function devoluciones(): HasMany
    {
        return $this->hasMany(Devolucion::class, 'id_turno');
    }
}
