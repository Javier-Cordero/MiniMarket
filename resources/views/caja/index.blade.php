@extends('layouts.app')

@section('title', 'Caja')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Caja</h1>
                <p class="muted">Abra su turno para vender y realice el cierre al finalizar.</p>
            </div>
            @if ($turnoAbierto)
                <span class="badge badge-on">Turno abierto</span>
            @else
                <span class="badge badge-off">Sin turno abierto</span>
            @endif
        </div>

        @if (! $turnoAbierto)
            <form method="POST" action="{{ route('caja.store') }}">
                @csrf

                <div class="form-grid">
                    <div class="field">
                        <label for="id_caja">Caja</label>
                        <select id="id_caja" name="id_caja" required>
                            <option value="">Seleccione una caja</option>
                            @foreach ($cajas as $caja)
                                <option value="{{ $caja->id_caja }}" @selected((string) old('id_caja') === (string) $caja->id_caja)>
                                    {{ $caja->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="monto_inicial">Monto inicial</label>
                        <input id="monto_inicial" name="monto_inicial" type="number" value="{{ old('monto_inicial', '0.00') }}" required min="0" max="9999999999.99" step="0.01">
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn" type="submit">Abrir caja</button>
                </div>
            </form>
        @else
            <div class="stat-grid">
                <div class="stat">
                    <span>Caja</span>
                    <strong>{{ $turnoAbierto->caja?->nombre }}</strong>
                </div>
                <div class="stat">
                    <span>Monto inicial</span>
                    <strong>{{ number_format((float) $turnoAbierto->monto_inicial, 2) }}</strong>
                </div>
                <div class="stat">
                    <span>Ventas confirmadas</span>
                    <strong>{{ $resumen['ventasConfirmadas'] }}</strong>
                </div>
                <div class="stat">
                    <span>Total vendido</span>
                    <strong>{{ number_format($resumen['totalVentas'], 2) }}</strong>
                </div>
                <div class="stat">
                    <span>Efectivo esperado</span>
                    <strong>{{ number_format($resumen['efectivoEsperado'], 2) }}</strong>
                </div>
                <div class="stat">
                    <span>Ventas pendientes</span>
                    <strong>{{ $resumen['ventasPendientes'] }}</strong>
                </div>
            </div>

            <div class="form-actions">
                <a class="btn" href="{{ route('ventas.create') }}">Registrar venta</a>
                <a class="btn btn-secondary" href="{{ route('ventas.index') }}">Ver ventas</a>
            </div>

            <h2>Pagos del turno</h2>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Medio de pago</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($resumen['pagos'] as $pago)
                            <tr>
                                <td>{{ $pago['nombre'] }}</td>
                                <td>{{ number_format($pago['total'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="muted">Todavía no hay pagos confirmados en este turno.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="note">
                Devoluciones registradas en el turno: {{ number_format($resumen['devoluciones'], 2) }}.
                El efectivo esperado descuenta las devoluciones en efectivo.
            </div>

            <h2>Últimas ventas del turno</h2>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Comprobante</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ventasTurno as $venta)
                            <tr>
                                <td>{{ $venta->numero_comprobante }}</td>
                                <td>{{ $venta->cliente?->nombre ?? 'Cliente ocasional' }}</td>
                                <td>{{ $venta->fecha_hora?->format('d/m/Y H:i') }}</td>
                                <td>{{ number_format((float) $venta->total, 2) }}</td>
                                <td>
                                    <span class="badge {{ $venta->estado === 'CONFIRMADA' ? 'badge-on' : ($venta->estado === 'PENDIENTE' ? 'badge-warning' : 'badge-off') }}">
                                        {{ $venta->estado }}
                                    </span>
                                </td>
                                <td>
                                    <a class="btn btn-secondary btn-small" href="{{ route('ventas.show', $venta) }}">Ver</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="muted">No hay ventas registradas en este turno.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <h2>Cerrar caja</h2>
            <p class="muted">Debe confirmar o cancelar las ventas pendientes antes del cierre.</p>

            <form method="POST" action="{{ route('caja.cerrar', $turnoAbierto) }}">
                @csrf
                @method('PATCH')

                <div class="form-grid">
                    <div class="field">
                        <label for="monto_declarado">Efectivo declarado</label>
                        <input id="monto_declarado" name="monto_declarado" type="number" value="{{ old('monto_declarado', $resumen['efectivoEsperado']) }}" required min="0" max="9999999999.99" step="0.01">
                    </div>

                    <div class="field full">
                        <label for="observacion">Observación</label>
                        <textarea id="observacion" name="observacion" maxlength="255">{{ old('observacion') }}</textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button class="btn btn-danger" type="submit">Cerrar caja</button>
                </div>
            </form>
        @endif
    </div>

    <div class="card">
        <h2>Últimos cierres</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Caja</th>
                        <th>Apertura</th>
                        <th>Cierre</th>
                        <th>Monto inicial</th>
                        <th>Monto declarado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ultimosCierres as $turno)
                        <tr>
                            <td>{{ $turno->caja?->nombre }}</td>
                            <td>{{ $turno->fecha_apertura?->format('d/m/Y H:i') }}</td>
                            <td>{{ $turno->fecha_cierre?->format('d/m/Y H:i') }}</td>
                            <td>{{ number_format((float) $turno->monto_inicial, 2) }}</td>
                            <td>{{ number_format((float) $turno->monto_declarado, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="muted">Todavía no hay cierres de caja.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
