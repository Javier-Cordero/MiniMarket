<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CuentaQr extends Model
{
    protected $table = 'cuenta_qr';

    protected $primaryKey = 'id_cuenta_qr';

    public $timestamps = false;

    protected $fillable = [
        'id_medio_pago',
        'banco',
        'numero_cuenta',
        'titular',
        'credenciales_cifradas',
        'habilitado',
        'id_usuario',
        'fecha_configuracion',
    ];

    protected $hidden = [
        'credenciales_cifradas',
    ];

    protected $casts = [
        'habilitado' => 'boolean',
        'fecha_configuracion' => 'datetime',
        'actualizado_en' => 'datetime',
    ];

    public function medioPago(): BelongsTo
    {
        return $this->belongsTo(MedioPago::class, 'id_medio_pago');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    public function pagosQr(): HasMany
    {
        return $this->hasMany(PagoQr::class, 'id_cuenta_qr');
    }
}
