@extends('layouts.app')

@section('title', 'Detalle de producto')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>{{ $producto->nombre }}</h1>
                <p class="muted">Código {{ $producto->codigo }} · {{ $producto->categoria?->nombre ?? 'Sin categoría' }}</p>
            </div>
            <span class="badge {{ $producto->activo ? 'badge-on' : 'badge-off' }}">
                {{ $producto->activo ? 'Activo' : 'Inactivo' }}
            </span>
        </div>

        @php($estadoStock = $producto->estado_stock)

        <div class="stat-grid">
            <div class="stat">
                <span>Stock almacén</span>
                <strong>{{ number_format((float) $producto->stock_almacen, 3) }}</strong>
            </div>
            <div class="stat">
                <span>Stock estante</span>
                <strong>{{ number_format((float) $producto->stock_estante, 3) }}</strong>
            </div>
            <div class="stat">
                <span>Stock total</span>
                <strong>{{ number_format($producto->stock_total, 3) }}</strong>
            </div>
            <div class="stat">
                <span>Estado de stock</span>
                <strong>
                    @if ($estadoStock === 'DISPONIBLE')
                        <span class="badge badge-on">Disponible</span>
                    @elseif ($estadoStock === 'BAJO_MINIMO')
                        <span class="badge badge-warning">Bajo mínimo</span>
                    @else
                        <span class="badge badge-off">Agotado</span>
                    @endif
                </strong>
            </div>
        </div>

        <dl class="detail-list">
            <dt>Código de barras</dt>
            <dd>{{ $producto->codigo_barras ?? '—' }}</dd>

            <dt>Marca</dt>
            <dd>{{ $producto->marca?->nombre ?? 'Sin marca' }}</dd>

            <dt>Unidad</dt>
            <dd>{{ $producto->unidadMedida?->nombre ?? '—' }}{{ $producto->unidadMedida?->abreviatura ? ' ('.$producto->unidadMedida->abreviatura.')' : '' }}</dd>

            <dt>Precio de compra</dt>
            <dd>{{ number_format((float) $producto->precio_compra, 2) }}</dd>

            <dt>Precio de venta</dt>
            <dd>{{ number_format((float) $producto->precio_venta, 2) }}</dd>

            <dt>Stock mínimo</dt>
            <dd>{{ number_format((float) $producto->stock_minimo, 3) }}</dd>

            <dt>Días de aviso</dt>
            <dd>{{ $producto->dias_aviso_vencimiento }} días</dd>

            <dt>Perecedero</dt>
            <dd>{{ $producto->perecedero ? 'Sí' : 'No' }}</dd>

            <dt>Descripción</dt>
            <dd>{{ $producto->descripcion ?? '—' }}</dd>
        </dl>

        <div class="form-actions">
            <a class="btn" href="{{ route('productos.edit', $producto) }}">Editar</a>
            <a class="btn btn-secondary" href="{{ route('inventario.show', $producto) }}">Ver inventario</a>
            <a class="btn btn-secondary" href="{{ route('inventario.create', $producto) }}">Registrar movimiento</a>

            @if ($producto->activo)
                <form method="POST" action="{{ route('productos.destroy', $producto) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Desactivar</button>
                </form>
            @else
                <form method="POST" action="{{ route('productos.activar', $producto) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn" type="submit">Activar</button>
                </form>
            @endif

            <a class="btn btn-secondary" href="{{ route('productos.index') }}">Volver al listado</a>
        </div>
    </div>

    <div class="card" style="margin-top: 20px;">
        <h2>Historial de precios</h2>
        <p class="muted">Cambios registrados automáticamente por la base de datos.</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Compra anterior</th>
                        <th>Compra nueva</th>
                        <th>Venta anterior</th>
                        <th>Venta nueva</th>
                        <th>Responsable</th>
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($producto->historialPrecios as $historial)
                        <tr>
                            <td>{{ $historial->fecha_hora?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td>{{ number_format((float) $historial->precio_compra_anterior, 2) }}</td>
                            <td>{{ number_format((float) $historial->precio_compra_nuevo, 2) }}</td>
                            <td>{{ number_format((float) $historial->precio_venta_anterior, 2) }}</td>
                            <td>{{ number_format((float) $historial->precio_venta_nuevo, 2) }}</td>
                            <td>{{ $historial->usuario?->nombre_usuario ?? 'Sistema' }}</td>
                            <td>{{ $historial->motivo ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="muted">Este producto aún no tiene cambios de precio registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
