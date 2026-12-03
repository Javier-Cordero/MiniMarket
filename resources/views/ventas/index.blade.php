@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Ventas</h1>
                <p class="muted">Consulte las ventas, sus comprobantes y el estado de cobro.</p>
            </div>
            <a class="btn" href="{{ route('ventas.create') }}">Nueva venta</a>
        </div>

        <form class="search" method="GET" action="{{ route('ventas.index') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Comprobante o cliente">

            <select name="estado">
                <option value="">Todos los estados</option>
                @foreach (['PENDIENTE', 'CONFIRMADA', 'CANCELADA'] as $opcion)
                    <option value="{{ $opcion }}" @selected($estado === $opcion)>{{ $opcion }}</option>
                @endforeach
            </select>

            <input name="desde" type="date" value="{{ $desde }}" title="Desde">
            <input name="hasta" type="date" value="{{ $hasta }}" title="Hasta">

            <button class="btn btn-secondary" type="submit">Buscar</button>

            @if ($busqueda !== '' || $estado !== '' || $desde !== '' || $hasta !== '')
                <a href="{{ route('ventas.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Comprobante</th>
                        <th>Cliente</th>
                        <th>Cajero</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ventas as $venta)
                        <tr>
                            <td><strong>{{ $venta->numero_comprobante }}</strong></td>
                            <td>{{ $venta->cliente?->nombre ?? 'Cliente ocasional' }}</td>
                            <td>{{ $venta->usuario?->nombre }} {{ $venta->usuario?->apellido }}</td>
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
                            <td colspan="7" class="muted">No se encontraron ventas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $ventas->links() }}
        </div>
    </div>
@endsection
