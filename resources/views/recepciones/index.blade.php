@extends('layouts.app')

@section('title', 'Recepciones de mercadería')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Recepciones de mercadería</h1>
                <p class="muted">Registre el ingreso de productos al almacén y actualice sus lotes.</p>
            </div>
            <a class="btn" href="{{ route('recepciones.create') }}">Nueva recepción</a>
        </div>

        <form class="search" method="GET" action="{{ route('recepciones.index') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Número, proveedor u orden">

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
                @foreach (['COMPLETA', 'PARCIAL'] as $opcion)
                    <option value="{{ $opcion }}" @selected($estado === $opcion)>{{ $opcion }}</option>
                @endforeach
            </select>

            <button class="btn btn-secondary" type="submit">Buscar</button>

            @if ($busqueda !== '' || $proveedorId > 0 || $estado !== '')
                <a href="{{ route('recepciones.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Proveedor</th>
                        <th>Orden de compra</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recepciones as $recepcion)
                        <tr>
                            <td><strong>{{ $recepcion->numero }}</strong></td>
                            <td>
                                <div>{{ $recepcion->proveedor?->nombre }}</div>
                                <div class="muted">{{ $recepcion->proveedor?->documento }}</div>
                            </td>
                            <td>
                                @if ($recepcion->ordenCompra)
                                    <a href="{{ route('compras.show', $recepcion->ordenCompra) }}">{{ $recepcion->ordenCompra->numero }}</a>
                                @else
                                    <span class="muted">Directa</span>
                                @endif
                            </td>
                            <td>{{ $recepcion->fecha_hora?->format('d/m/Y H:i') }}</td>
                            <td>{{ number_format((float) $recepcion->total, 2) }}</td>
                            <td>
                                <span class="badge {{ $recepcion->estado === 'COMPLETA' ? 'badge-on' : 'badge-warning' }}">
                                    {{ $recepcion->estado }}
                                </span>
                            </td>
                            <td>
                                <a class="btn btn-secondary btn-small" href="{{ route('recepciones.show', $recepcion) }}">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="muted">No se encontraron recepciones.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $recepciones->links() }}
        </div>
    </div>
@endsection
