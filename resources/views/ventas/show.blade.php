@extends('layouts.app')

@section('title', 'Detalle de venta')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>{{ $venta->numero_comprobante }}</h1>
                <p class="muted">Comprobante de venta · {{ $venta->fecha_hora?->format('d/m/Y H:i') }}</p>
            </div>
            <span class="badge {{ $venta->estado === 'CONFIRMADA' ? 'badge-on' : ($venta->estado === 'PENDIENTE' ? 'badge-warning' : 'badge-off') }}">
                {{ $venta->estado }}
            </span>
        </div>

        @if (session('cambio') !== null && (float) session('cambio') > 0)
            <div class="note">Cambio entregado: <strong>{{ number_format((float) session('cambio'), 2) }}</strong></div>
        @endif

        <dl class="detail-list">
            <dt>Cliente</dt>
            <dd>{{ $venta->cliente?->nombre ?? 'Cliente ocasional' }}</dd>

            <dt>Cajero</dt>
            <dd>{{ $venta->usuario?->nombre }} {{ $venta->usuario?->apellido }}</dd>

            <dt>Caja</dt>
            <dd>{{ $venta->turno?->caja?->nombre ?? '—' }}</dd>

            <dt>Tipo de confirmación</dt>
            <dd>{{ $venta->tipo_confirmacion ?? 'Pendiente' }}</dd>

            <dt>Observación</dt>
            <dd>{{ $venta->observacion ?? '—' }}</dd>

            @if ($venta->motivo_cancelacion)
                <dt>Motivo de cancelación</dt>
                <dd>{{ $venta->motivo_cancelacion }}</dd>
            @endif
        </dl>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Descuento</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($venta->detalles as $detalle)
                        <tr>
                            <td>
                                <strong>{{ $detalle->producto?->nombre }}</strong>
                                <div class="muted">{{ $detalle->producto?->codigo }}</div>
                            </td>
                            <td>
                                {{ number_format((float) $detalle->cantidad, 3) }}
                                {{ $detalle->producto?->unidadMedida?->abreviatura }}
                            </td>
                            <td>{{ number_format((float) $detalle->precio_unitario, 2) }}</td>
                            <td>{{ number_format((float) $detalle->descuento, 2) }}</td>
                            <td>{{ number_format((float) $detalle->cantidad * (float) $detalle->precio_unitario - (float) $detalle->descuento, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="summary-box">
            <div class="summary-row">
                <span>Subtotal</span>
                <span>{{ number_format((float) $venta->subtotal, 2) }}</span>
            </div>
            <div class="summary-row">
                <span>Descuento</span>
                <span>{{ number_format((float) $venta->descuento, 2) }}</span>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <span>{{ number_format((float) $venta->total, 2) }}</span>
            </div>
        </div>

        <h2>Pagos</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Medio</th>
                        <th>Monto</th>
                        <th>Referencia</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($venta->pagos as $pago)
                        <tr>
                            <td>{{ $pago->medioPago?->nombre }}</td>
                            <td>{{ number_format((float) $pago->monto, 2) }}</td>
                            <td>{{ $pago->referencia ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $pago->estado === 'CONFIRMADO' ? 'badge-on' : ($pago->estado === 'PENDIENTE' ? 'badge-warning' : 'badge-off') }}">
                                    {{ $pago->estado }}
                                </span>
                            </td>
                            <td>{{ $pago->fecha_hora?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="form-actions">
            <button class="btn btn-secondary" type="button" onclick="window.print()">Imprimir comprobante</button>
            <a class="btn btn-secondary" href="{{ route('ventas.index') }}">Volver al listado</a>

            @if ($tienePagoQrPendiente)
                <form method="POST" action="{{ route('ventas.confirmar-pago', $venta) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn" type="submit">Confirmar pago QR</button>
                </form>
            @endif
        </div>
    </div>

    @if ($venta->estado === 'PENDIENTE')
        <div class="card">
            <h2>Cancelar venta pendiente</h2>
            <p class="muted">La venta no ha descontado stock porque todavía no está confirmada.</p>

            <form method="POST" action="{{ route('ventas.cancelar', $venta) }}">
                @csrf
                @method('PATCH')

                <div class="field">
                    <label for="motivo_cancelacion">Motivo de cancelación</label>
                    <textarea id="motivo_cancelacion" name="motivo_cancelacion" required maxlength="255">{{ old('motivo_cancelacion') }}</textarea>
                </div>

                <div class="form-actions">
                    <button class="btn btn-danger" type="submit">Cancelar venta</button>
                </div>
            </form>
        </div>
    @endif
@endsection
