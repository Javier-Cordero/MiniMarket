@extends('layouts.app')

@section('title', 'Inventario')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Inventario</h1>
                <p class="muted">Consulte existencias, stock mínimo y el estado de cada producto.</p>
            </div>
        </div>

        <form class="search" method="GET" action="{{ route('inventario.index') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Código, código de barras o nombre">

            <select name="id_categoria">
                <option value="">Todas las categorías</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}" @selected($categoriaId === $categoria->id_categoria)>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>

            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="disponible" @selected($estado === 'disponible')>Disponible</option>
                <option value="bajo_minimo" @selected($estado === 'bajo_minimo')>Bajo mínimo</option>
                <option value="agotado" @selected($estado === 'agotado')>Agotado</option>
            </select>

            <button class="btn btn-secondary" type="submit">Buscar</button>

            @if ($busqueda !== '' || $categoriaId > 0 || $estado !== '')
                <a href="{{ route('inventario.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Almacén</th>
                        <th>Estante</th>
                        <th>Total</th>
                        <th>Mínimo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productos as $producto)
                        @php($estadoStock = $producto->estado_stock)
                        <tr>
                            <td>{{ $producto->codigo }}</td>
                            <td>
                                <strong>{{ $producto->nombre }}</strong>
                                <div class="muted">{{ $producto->unidadMedida?->abreviatura ?? $producto->unidadMedida?->nombre ?? '—' }}</div>
                            </td>
                            <td>{{ $producto->categoria?->nombre ?? '—' }}</td>
                            <td>{{ number_format((float) $producto->stock_almacen, 3) }}</td>
                            <td>{{ number_format((float) $producto->stock_estante, 3) }}</td>
                            <td><strong>{{ number_format($producto->stock_total, 3) }}</strong></td>
                            <td>{{ number_format((float) $producto->stock_minimo, 3) }}</td>
                            <td>
                                @if ($estadoStock === 'DISPONIBLE')
                                    <span class="badge badge-on">Disponible</span>
                                @elseif ($estadoStock === 'BAJO_MINIMO')
                                    <span class="badge badge-warning">Bajo mínimo</span>
                                @else
                                    <span class="badge badge-off">Agotado</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary btn-small" href="{{ route('inventario.show', $producto) }}">Ver</a>
                                    <a class="btn btn-small" href="{{ route('inventario.create', $producto) }}">Movimiento</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="muted">No se encontraron productos con los filtros seleccionados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $productos->links() }}
        </div>
    </div>
@endsection
