@extends('layouts.app')

@section('title', 'Detalle de recepción')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>{{ $recepcion->numero }}</h1>
                <p class="muted">Recepción de mercadería · {{ $recepcion->proveedor?->nombre }}</p>
            </div>
            <span class="badge {{ $recepcion->estado === 'COMPLETA' ? 'badge-on' : 'badge-warning' }}">
                {{ $recepcion->estado }}
            </span>
        </div>

        <dl class="detail-list">
            <dt>Proveedor</dt>
            <dd>{{ $recepcion->proveedor?->nombre }} · {{ $recepcion->proveedor?->documento }}</dd>

            <dt>Orden de compra</dt>
            <dd>
                @if ($recepcion->ordenCompra)
                    <a href="{{ route('compras.show', $recepcion->ordenCompra) }}">{{ $recepcion->ordenCompra->numero }}</a>
                @else
                    Recepción directa
                @endif
            </dd>

            <dt>Registrada por</dt>
            <dd>{{ $recepcion->usuario?->nombre }} {{ $recepcion->usuario?->apellido }}</dd>

            <dt>Fecha y hora</dt>
            <dd>{{ $recepcion->fecha_hora?->format('d/m/Y H:i') }}</dd>

            <dt>Observación</dt>
            <dd>{{ $recepcion->observacion ?? '—' }}</dd>
        </dl>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Subtotal</th>
                        <th>Lote</th>
                        <th>Vencimiento</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recepcion->detalles as $detalle)
                        <tr>
                            <td>
                                <strong>{{ $detalle->producto?->nombre }}</strong>
                                <div class="muted">{{ $detalle->producto?->codigo }}</div>
                            </td>
                            <td>
                                {{ number_format((float) $detalle->cantidad_recibida, 3) }}
                                {{ $detalle->producto?->unidadMedida?->abreviatura }}
                            </td>
                            <td>{{ number_format((float) $detalle->precio_unitario, 2) }}</td>
                            <td>{{ number_format((float) $detalle->cantidad_recibida * (float) $detalle->precio_unitario, 2) }}</td>
                            <td>{{ $detalle->numero_lote ?? '—' }}</td>
                            <td>{{ $detalle->fecha_vencimiento?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="summary-box">
            <div class="summary-row total">
                <span>Total recibido</span>
                <span>{{ number_format((float) $recepcion->total, 2) }}</span>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-secondary" href="{{ route('recepciones.index') }}">Volver al listado</a>
            @if ($recepcion->proveedor)
                <a class="btn btn-secondary" href="{{ route('proveedores.show', $recepcion->proveedor) }}">Ver proveedor</a>
            @endif
        </div>
    </div>

    <div class="card">
        <h2>Lotes generados</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Lote</th>
                        <th>Cantidad inicial</th>
                        <th>Cantidad actual</th>
                        <th>Vencimiento</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recepcion->lotes as $lote)
                        <tr>
                            <td>{{ $lote->producto?->nombre }}</td>
                            <td>{{ $lote->numero_lote }}</td>
                            <td>{{ number_format((float) $lote->cantidad_inicial, 3) }}</td>
                            <td>{{ number_format((float) $lote->cantidad_actual, 3) }}</td>
                            <td>{{ $lote->fecha_vencimiento?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="muted">No se generaron lotes para esta recepción.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
