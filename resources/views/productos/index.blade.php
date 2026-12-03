@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Productos</h1>
                <p class="muted">Registre, actualice y consulte los productos del minimarket.</p>
            </div>
            <a class="btn" href="{{ route('productos.create') }}">Nuevo producto</a>
        </div>

        <form class="search" method="GET" action="{{ route('productos.index') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Código, código de barras, nombre o categoría">

            <select name="id_categoria">
                <option value="">Todas las categorías</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}" @selected($categoriaId === $categoria->id_categoria)>
                        {{ $categoria->nombre }}{{ $categoria->activo ? '' : ' (inactiva)' }}
                    </option>
                @endforeach
            </select>

            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="activo" @selected($estado === 'activo')>Activos</option>
                <option value="inactivo" @selected($estado === 'inactivo')>Inactivos</option>
            </select>

            <button class="btn btn-secondary" type="submit">Buscar</button>

            @if ($busqueda !== '' || $categoriaId > 0 || $estado !== '')
                <a href="{{ route('productos.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Unidad</th>
                        <th>Precios</th>
                        <th>Stock</th>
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
                                @if ($producto->codigo_barras)
                                    <div class="muted">{{ $producto->codigo_barras }}</div>
                                @endif
                            </td>
                            <td>{{ $producto->categoria?->nombre ?? '—' }}</td>
                            <td>{{ $producto->unidadMedida?->abreviatura ?? $producto->unidadMedida?->nombre ?? '—' }}</td>
                            <td>
                                <div>Compra: {{ number_format((float) $producto->precio_compra, 2) }}</div>
                                <div>Venta: {{ number_format((float) $producto->precio_venta, 2) }}</div>
                            </td>
                            <td>
                                <div>{{ number_format($producto->stock_total, 3) }}</div>
                                <div class="muted">Mín. {{ number_format((float) $producto->stock_minimo, 3) }}</div>
                            </td>
                            <td>
                                <div>
                                    <span class="badge {{ $producto->activo ? 'badge-on' : 'badge-off' }}">
                                        {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </div>
                                <div>
                                    @if ($estadoStock === 'DISPONIBLE')
                                        <span class="badge badge-on">Disponible</span>
                                    @elseif ($estadoStock === 'BAJO_MINIMO')
                                        <span class="badge badge-warning">Bajo mínimo</span>
                                    @else
                                        <span class="badge badge-off">Agotado</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary btn-small" href="{{ route('productos.show', $producto) }}">Ver</a>
                                    <a class="btn btn-secondary btn-small" href="{{ route('productos.edit', $producto) }}">Editar</a>

                                    @if ($producto->activo)
                                        <form method="POST" action="{{ route('productos.destroy', $producto) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-small" type="submit">Desactivar</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('productos.activar', $producto) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-small" type="submit">Activar</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="muted">No se encontraron productos.</td>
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
