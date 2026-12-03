@extends('layouts.app')

@section('title', 'Órdenes de compra')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Órdenes de compra</h1>
                <p class="muted">Planifique compras a proveedores y controle su recepción.</p>
            </div>
            <a class="btn" href="{{ route('compras.create') }}">Nueva orden</a>
        </div>

        <form class="search" method="GET" action="{{ route('compras.index') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Número, proveedor o documento">

            <select name="id_proveedor">
                <option value="">Todos los proveedores</option>
                @foreach ($proveedores as $proveedor)
                    <option value="{{ $proveedor->id_proveedor }}" @selected($proveedorId === $proveedor->id_proveedor)>
                        {{ $proveedor->nombre }}
                    </option>
                @endforeach
            </select>

            <select name="estado">
                <option value="">Todos los estados</option>
                @foreach (['PENDIENTE', 'ENVIADA', 'PARCIAL', 'RECIBIDA', 'ANULADA'] as $opcion)
                    <option value="{{ $opcion }}" @selected($estado === $opcion)>{{ $opcion }}</option>
                @endforeach
            </select>

            <button class="btn btn-secondary" type="submit">Buscar</button>

            @if ($busqueda !== '' || $proveedorId > 0 || $estado !== '')
                <a href="{{ route('compras.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Proveedor</th>
                        <th>Fechas</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ordenes as $orden)
                        <tr>
                            <td>
                                <strong>{{ $orden->numero }}</strong>
                                <div class="muted">{{ $orden->usuario?->nombre }}</div>
                            </td>
                            <td>
                                <div>{{ $orden->proveedor?->nombre }}</div>
                                <div class="muted">{{ $orden->proveedor?->documento }}</div>
                            </td>
                            <td>
                                <div>Emisión: {{ $orden->fecha_emision?->format('d/m/Y') }}</div>
                                <div class="muted">Estimada: {{ $orden->fecha_estimada?->format('d/m/Y') ?? '—' }}</div>
                            </td>
                            <td>{{ number_format((float) $orden->total, 2) }}</td>
                            <td>
                                <span class="badge {{ in_array($orden->estado, ['RECIBIDA'], true) ? 'badge-on' : (in_array($orden->estado, ['PENDIENTE', 'ENVIADA', 'PARCIAL'], true) ? 'badge-warning' : 'badge-off') }}">
                                    {{ $orden->estado }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary btn-small" href="{{ route('compras.show', $orden) }}">Ver</a>

                                    @if ($orden->estado === 'PENDIENTE')
                                        <a class="btn btn-secondary btn-small" href="{{ route('compras.edit', $orden) }}">Editar</a>
                                    @endif

                                    @if (in_array($orden->estado, ['ENVIADA', 'PARCIAL'], true))
                                        <a class="btn btn-small" href="{{ route('recepciones.create', ['orden' => $orden->id_orden_compra]) }}">Recibir</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted">No se encontraron órdenes de compra.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $ordenes->links() }}
        </div>
    </div>
@endsection
