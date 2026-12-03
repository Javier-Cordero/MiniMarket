<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $table = 'producto';

    protected $primaryKey = 'id_producto';

    public $timestamps = false;

    protected $fillable = [
        'id_categoria',
        'id_marca',
        'id_unidad',
        'codigo',
        'codigo_barras',
        'nombre',
        'descripcion',
        'precio_compra',
        'precio_venta',
        'stock_almacen',
        'stock_estante',
        'stock_minimo',
        'dias_aviso_vencimiento',
        'perecedero',
        'activo',
    ];

    protected $casts = [
        'precio_compra' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'stock_almacen' => 'decimal:3',
        'stock_estante' => 'decimal:3',
        'stock_minimo' => 'decimal:3',
        'dias_aviso_vencimiento' => 'integer',
        'perecedero' => 'boolean',
        'activo' => 'boolean',
    ];

    public function getStockTotalAttribute(): float
    {
        return round((float) $this->stock_almacen + (float) $this->stock_estante, 3);
    }

    public function getEstadoStockAttribute(): string
    {
        $stock = $this->stock_total;

        if ($stock <= 0) {
            return 'AGOTADO';
        }

        if ($stock <= (float) $this->stock_minimo) {
            return 'BAJO_MINIMO';
        }

        return 'DISPONIBLE';
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class, 'id_marca');
    }

    public function unidadMedida(): BelongsTo
    {
        return $this->belongsTo(UnidadMedida::class, 'id_unidad');
    }

    public function historialPrecios(): HasMany
    {
        return $this->hasMany(HistorialPrecio::class, 'id_producto');
    }

    public function detallesOrdenCompra(): HasMany
    {
        return $this->hasMany(DetalleOrdenCompra::class, 'id_producto');
    }

    public function detallesRecepcion(): HasMany
    {
        return $this->hasMany(DetalleRecepcion::class, 'id_producto');
    }

    public function lotes(): HasMany
    {
        return $this->hasMany(Lote::class, 'id_producto');
    }

    public function movimientosInventario(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'id_producto');
    }

    public function bajasProducto(): HasMany
    {
        return $this->hasMany(BajaProducto::class, 'id_producto');
    }

    public function detallesVenta(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'id_producto');
    }

    public function detallesDevolucion(): HasMany
    {
        return $this->hasMany(DetalleDevolucion::class, 'id_producto');
    }

    public function promociones(): BelongsToMany
    {
        return $this->belongsToMany(Promocion::class, 'promocion_producto', 'id_producto', 'id_promocion');
    }

    public function proveedores(): BelongsToMany
    {
        return $this->belongsToMany(Proveedor::class, 'proveedor_producto', 'id_producto', 'id_proveedor')
            ->withPivot('codigo_proveedor', 'precio_compra');
    }
}
