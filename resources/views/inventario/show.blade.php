@extends('layouts.app')

@section('title', 'Detalle de inventario')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>{{ $producto->nombre }}</h1>
                <p class="muted">{{ $producto->codigo }} · {{ $producto->categoria?->nombre ?? 'Sin categoría' }}</p>
            </div>
            <span class="badge {{ $producto->activo ? 'badge-on' : 'badge-off' }}">
                {{ $producto->activo ? 'Activo' : 'Inactivo' }}
            </span>
        </div>

        @if (! $producto->activo)
            <div class="note">Este producto está inactivo. Su historial de stock y movimientos se conserva.</div>
        @endif

        @php($estadoStock = $producto->estado_stock)

        <div class="stat-grid">
            <div class="stat">
                <span>Almacén</span>
                <strong>{{ number_format((float) $producto->stock_almacen, 3) }}</strong>
            </div>
            <div class="stat">
                <span>Estante</span>
                <strong>{{ number_format((float) $producto->stock_estante, 3) }}</strong>
            </div>
            <div class="stat">
                <span>Total</span>
                <strong>{{ number_format($producto->stock_total, 3) }}</strong>
            </div>
            <div class="stat">
                <span>Mínimo</span>
                <strong>{{ number_format((float) $producto->stock_minimo, 3) }}</strong>
            </div>
            <div class="stat">
                <span>Estado</span>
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
            <dt>Marca</dt>
            <dd>{{ $producto->marca?->nombre ?? 'Sin marca' }}</dd>

            <dt>Unidad</dt>
            <dd>{{ $producto->unidadMedida?->nombre ?? '—' }}{{ $producto->unidadMedida?->abreviatura ? ' ('.$producto->unidadMedida->abreviatura.')' : '' }}</dd>

            <dt>Precio de compra</dt>
            <dd>{{ number_format((float) $producto->precio_compra, 2) }}</dd>

            <dt>Precio de venta</dt>
            <dd>{{ number_format((float) $producto->precio_venta, 2) }}</dd>

            <dt>Perecedero</dt>
            <dd>{{ $producto->perecedero ? 'Sí' : 'No' }}</dd>

            <dt>Días de aviso</dt>
            <dd>{{ $producto->dias_aviso_vencimiento }} días</dd>
        </dl>

        <div class="form-actions">
            <a class="btn" href="{{ route('inventario.create', $producto) }}">Registrar movimiento</a>

            @if (in_array(auth()->user()->rol?->nombre, ['PROPIETARIO', 'ADMINISTRADOR'], true))
                <a class="btn btn-secondary" href="{{ route('productos.show', $producto) }}">Ver producto</a>
            @endif

            <a class="btn btn-secondary" href="{{ route('inventario.index') }}">Volver al inventario</a>
        </div>
    </div>

    <div class="card" style="margin-top: 20px;">
        <h2>Lotes</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Lote</th>
                        <th>Ingreso</th>
                        <th>Vencimiento</th>
                        <th>Cantidad inicial</th>
                        <th>Disponible</th>
                        <th>Costo unitario</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lotes as $lote)
                        <tr>
                            <td>{{ $lote->numero_lote ?? 'Sin número' }}</td>
                            <td>{{ $lote->fecha_ingreso?->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ $lote->fecha_vencimiento?->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ number_format((float) $lote->cantidad_inicial, 3) }}</td>
                            <td>{{ number_format((float) $lote->cantidad_disponible, 3) }}</td>
                            <td>{{ number_format((float) $lote->costo_unitario, 2) }}</td>
                            <td>{{ $lote->ubicacion }}</td>
                            <td>
                                <span class="badge {{ $lote->activo ? 'badge-on' : 'badge-off' }}">
                                    {{ $lote->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="muted">Este producto aún no tiene lotes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="margin-top: 20px;">
        <h2>Historial de movimientos</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Ubicación</th>
                        <th>Stock anterior</th>
                        <th>Stock nuevo</th>
                        <th>Motivo</th>
                        <th>Usuario</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movimientos as $movimiento)
                        <tr>
                            <td>{{ $movimiento->fecha_hora?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td><span class="badge badge-neutral">{{ $movimiento->tipo }}</span></td>
                            <td>{{ number_format((float) $movimiento->cantidad, 3) }}</td>
                            <td>{{ $movimiento->ubicacion ?? '—' }}</td>
                            <td>{{ number_format((float) $movimiento->stock_anterior, 3) }}</td>
                            <td>{{ number_format((float) $movimiento->stock_nuevo, 3) }}</td>
                            <td>{{ $movimiento->motivo ?? '—' }}</td>
                            <td>{{ $movimiento->usuario?->nombre_usuario ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="muted">Este producto aún no tiene movimientos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $movimientos->links() }}
        </div>
    </div>
@endsection
