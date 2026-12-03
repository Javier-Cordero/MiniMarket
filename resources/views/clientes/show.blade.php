@extends('layouts.app')

@section('title', 'Detalle de cliente')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>{{ $cliente->nombre }}</h1>
                <p class="muted">Datos de contacto y ventas asociadas.</p>
            </div>
            <span class="badge {{ $cliente->activo ? 'badge-on' : 'badge-off' }}">
                {{ $cliente->activo ? 'Activo' : 'Inactivo' }}
            </span>
        </div>

        <dl class="detail-list">
            <dt>Documento</dt>
            <dd>{{ $cliente->documento ?? '—' }}</dd>

            <dt>Teléfono</dt>
            <dd>{{ $cliente->telefono ?? '—' }}</dd>

            <dt>Correo</dt>
            <dd>{{ $cliente->correo ?? '—' }}</dd>

            <dt>Dirección</dt>
            <dd>{{ $cliente->direccion ?? '—' }}</dd>

            <dt>Creado</dt>
            <dd>{{ $cliente->creado_en?->format('d/m/Y H:i') ?? '—' }}</dd>
        </dl>

        <div class="form-actions">
            <a class="btn" href="{{ route('clientes.edit', $cliente) }}">Editar</a>
            <a class="btn btn-secondary" href="{{ route('clientes.index') }}">Volver al listado</a>
        </div>
    </div>

    <div class="card">
        <h2>Últimas ventas</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Comprobante</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cliente->ventas as $venta)
                        <tr>
                            <td>{{ $venta->numero_comprobante }}</td>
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
                            <td colspan="5" class="muted">El cliente todavía no tiene ventas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
