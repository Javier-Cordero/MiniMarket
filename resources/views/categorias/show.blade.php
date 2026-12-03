@extends('layouts.app')

@section('title', 'Detalle de categoría')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>{{ $categoria->nombre }}</h1>
                <p class="muted">{{ $categoria->productos_count }} producto(s) asignado(s)</p>
            </div>
            <span class="badge {{ $categoria->activo ? 'badge-on' : 'badge-off' }}">
                {{ $categoria->activo ? 'Activa' : 'Inactiva' }}
            </span>
        </div>

        <dl class="detail-list">
            <dt>Descripción</dt>
            <dd>{{ $categoria->descripcion ?? '—' }}</dd>
        </dl>

        <div class="form-actions">
            <a class="btn" href="{{ route('categorias.edit', $categoria) }}">Editar</a>

            @if ($categoria->activo)
                <form method="POST" action="{{ route('categorias.destroy', $categoria) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Desactivar</button>
                </form>
            @else
                <form method="POST" action="{{ route('categorias.activar', $categoria) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn" type="submit">Activar</button>
                </form>
            @endif

            <a class="btn btn-secondary" href="{{ route('categorias.index') }}">Volver al listado</a>
        </div>
    </div>

    <div class="card" style="margin-top: 20px;">
        <h2>Productos de la categoría</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Precio de venta</th>
                        <th>Stock total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productos as $producto)
                        <tr>
                            <td>{{ $producto->codigo }}</td>
                            <td>{{ $producto->nombre }}</td>
                            <td>{{ number_format((float) $producto->precio_venta, 2) }}</td>
                            <td>{{ number_format($producto->stock_total, 3) }}</td>
                            <td>
                                <span class="badge {{ $producto->activo ? 'badge-on' : 'badge-off' }}">
                                    {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <a class="btn btn-secondary btn-small" href="{{ route('productos.show', $producto) }}">Ver producto</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted">Esta categoría aún no tiene productos.</td>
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
