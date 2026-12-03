<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedioPago extends Model
{
    protected $table = 'medio_pago';

    protected $primaryKey = 'id_medio_pago';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'codigo',
        'requiere_referencia',
        'activo',
    ];

    protected $casts = [
        'requiere_referencia' => 'boolean',
        'activo' => 'boolean',
    ];

    public function cuentasQr(): HasMany
    {
        return $this->hasMany(CuentaQr::class, 'id_medio_pago');
    }

    public function pagosVenta(): HasMany
    {
        return $this->hasMany(PagoVenta::class, 'id_medio_pago');
    }

    public function devoluciones(): HasMany
    {
        return $this->hasMany(Devolucion::class, 'id_medio_pago');
    }
}
