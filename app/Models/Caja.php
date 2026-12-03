<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Caja extends Model
{
    protected $table = 'caja';

    protected $primaryKey = 'id_caja';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'ubicacion',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function turnos(): HasMany
    {
        return $this->hasMany(TurnoCaja::class, 'id_caja');
    }
}
