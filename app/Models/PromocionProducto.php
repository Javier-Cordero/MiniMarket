<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromocionProducto extends Model
{
    protected $table = 'promocion_producto';

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'id_promocion',
        'id_producto',
    ];

    public function promocion(): BelongsTo
    {
        return $this->belongsTo(Promocion::class, 'id_promocion');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto');
    }
}
