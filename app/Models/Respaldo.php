<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Respaldo extends Model
{
    protected $table = 'respaldo';

    protected $primaryKey = 'id_respaldo';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'fecha_hora',
        'tipo',
        'ruta_archivo',
        'tamano_bytes',
        'estado',
        'observacion',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'tamano_bytes' => 'integer',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
}
