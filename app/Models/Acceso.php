<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Acceso extends Model
{
    protected $table = 'acceso';

    protected $primaryKey = 'id_acceso';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'fecha_hora',
        'ip',
        'dispositivo',
        'ubicacion',
        'desde_fuera',
        'segundo_factor',
        'resultado',
        'detalle',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'desde_fuera' => 'boolean',
        'segundo_factor' => 'boolean',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
}
