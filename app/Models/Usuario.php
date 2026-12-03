<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuario';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    protected $fillable = [
        'id_rol',
        'nombre',
        'apellido',
        'nombre_usuario',
        'correo',
        'telefono',
        'password_hash',
        'requiere_2fa',
        'intentos_fallidos',
        'bloqueado_hasta',
        'ultimo_acceso',
        'activo',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected $authPasswordName = 'password_hash';

    protected $rememberTokenName = '';

    protected $casts = [
        'requiere_2fa' => 'boolean',
        'intentos_fallidos' => 'integer',
        'bloqueado_hasta' => 'datetime',
        'ultimo_acceso' => 'datetime',
        'activo' => 'boolean',
        'password_hash' => 'hashed',
    ];

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    public function accesos(): HasMany
    {
        return $this->hasMany(Acceso::class, 'id_usuario');
    }

    public function auditorias(): HasMany
    {
        return $this->hasMany(Auditoria::class, 'id_usuario');
    }

    public function respaldos(): HasMany
    {
        return $this->hasMany(Respaldo::class, 'id_usuario');
    }

    public function historialPrecios(): HasMany
    {
        return $this->hasMany(HistorialPrecio::class, 'id_usuario');
    }

    public function promociones(): HasMany
    {
        return $this->hasMany(Promocion::class, 'id_usuario');
    }

    public function ordenesCompra(): HasMany
    {
        return $this->hasMany(OrdenCompra::class, 'id_usuario');
    }

    public function recepciones(): HasMany
    {
        return $this->hasMany(Recepcion::class, 'id_usuario');
    }

    public function movimientosInventario(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'id_usuario');
    }

    public function bajasProducto(): HasMany
    {
        return $this->hasMany(BajaProducto::class, 'id_usuario');
    }

    public function cuentasQr(): HasMany
    {
        return $this->hasMany(CuentaQr::class, 'id_usuario');
    }

    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'id_usuario');
    }

    public function turnosCaja(): HasMany
    {
        return $this->hasMany(TurnoCaja::class, 'id_usuario');
    }

    public function devoluciones(): HasMany
    {
        return $this->hasMany(Devolucion::class, 'id_usuario');
    }

    public function devolucionesAutorizadas(): HasMany
    {
        return $this->hasMany(Devolucion::class, 'id_usuario_autoriza');
    }
}
