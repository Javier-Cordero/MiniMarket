@extends('layouts.app')

@section('title', 'Detalle de orden de compra')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>{{ $compra->numero }}</h1>
                <p class="muted">Orden de compra · {{ $compra->proveedor?->nombre }}</p>
            </div>
            <span class="badge {{ in_array($compra->estado, ['RECIBIDA'], true) ? 'badge-on' : (in_array($compra->estado, ['PENDIENTE', 'ENVIADA', 'PARCIAL'], true) ? 'badge-warning' : 'badge-off') }}">
                {{ $compra->estado }}
            </span>
        </div>

        <dl class="detail-list">
            <dt>Proveedor</dt>
            <dd>{{ $compra->proveedor?->nombre }} · {{ $compra->proveedor?->documento }}</dd>

            <dt>Registrada por</dt>
            <dd>{{ $compra->usuario?->nombre }} {{ $compra->usuario?->apellido }}</dd>

            <dt>Fecha de emisión</dt>
            <dd>{{ $compra->fecha_emision?->format('d/m/Y H:i') }}</dd>

            <dt>Fecha estimada</dt>
            <dd>{{ $compra->fecha_estimada?->format('d/m/Y') ?? '—' }}</dd>

            <dt>Observación</dt>
            <dd>{{ $compra->observacion ?? '—' }}</dd>

            @if ($compra->motivo_anulacion)
                <dt>Motivo de anulación</dt>
                <dd>{{ $compra->motivo_anulacion }}</dd>
            @endif
        </dl>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Recibido</th>
                        <th>Precio unitario</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($compra->detalles as $detalle)
                        <tr>
                            <td>
                                <strong>{{ $detalle->producto?->nombre }}</strong>
                                <div class="muted">{{ $detalle->producto?->codigo }}</div>
                            </td>
                            <td>
                                {{ number_format((float) $detalle->cantidad, 3) }}
                                {{ $detalle->producto?->unidadMedida?->abreviatura }}
                            </td>
                            <td>{{ number_format((float) $detalle->cantidad_recibida, 3) }}</td>
                            <td>{{ number_format((float) $detalle->precio_unitario, 2) }}</td>
                            <td>{{ number_format((float) $detalle->cantidad * (float) $detalle->precio_unitario, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="summary-box">
            <div class="summary-row total">
                <span>Total de la orden</span>
                <span>{{ number_format((float) $compra->total, 2) }}</span>
            </div>
        </div>

        <div class="form-actions">
            @if ($compra->estado === 'PENDIENTE')
                <a class="btn" href="{{ route('compras.edit', $compra) }}">Editar orden</a>

                <form method="POST" action="{{ route('compras.enviar', $compra) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-secondary" type="submit">Marcar como enviada</button>
                </form>
            @endif

            @if (in_array($compra->estado, ['ENVIADA', 'PARCIAL'], true))
                <a class="btn" href="{{ route('recepciones.create', ['orden' => $compra->id_orden_compra]) }}">Registrar recepción</a>
            @endif

            <a class="btn btn-secondary" href="{{ route('compras.index') }}">Volver al listado</a>
        </div>
    </div>

    <div class="card">
        <h2>Recepciones asociadas</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Fecha</th>
                        <th>Total recibido</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($compra->recepciones as $recepcion)
                        <tr>
                            <td>{{ $recepcion->numero }}</td>
                            <td>{{ $recepcion->fecha_hora?->format('d/m/Y H:i') }}</td>
                            <td>{{ number_format((float) $recepcion->total, 2) }}</td>
                            <td>{{ $recepcion->estado }}</td>
                            <td>
                                <a class="btn btn-secondary btn-small" href="{{ route('recepciones.show', $recepcion) }}">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="muted">No hay recepciones asociadas a esta orden.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (in_array($compra->estado, ['PENDIENTE', 'ENVIADA'], true))
        <div class="card">
            <h2>Anular orden</h2>
            <p class="muted">La orden no puede anularse si ya tiene mercadería recibida.</p>

            <form method="POST" action="{{ route('compras.anular', $compra) }}">
                @csrf
                @method('PATCH')

                <div class="field">
                    <label for="motivo_anulacion">Motivo de anulación</label>
                    <textarea id="motivo_anulacion" name="motivo_anulacion" required maxlength="255">{{ old('motivo_anulacion') }}</textarea>
                </div>

                <div class="form-actions">
                    <button class="btn btn-danger" type="submit">Anular orden</button>
                </div>
            </form>
        </div>
    @endif
@endsection
