@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Categorías</h1>
                <p class="muted">Organice los productos por categorías sin eliminar su historial.</p>
            </div>
            <a class="btn" href="{{ route('categorias.create') }}">Nueva categoría</a>
        </div>

        <form class="search" method="GET" action="{{ route('categorias.index') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Buscar por nombre o descripción">
            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="activo" @selected($estado === 'activo')>Activas</option>
                <option value="inactivo" @selected($estado === 'inactivo')>Inactivas</option>
            </select>
            <button class="btn btn-secondary" type="submit">Buscar</button>

            @if ($busqueda !== '' || $estado !== '')
                <a href="{{ route('categorias.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Productos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categorias as $categoria)
                        <tr>
                            <td><strong>{{ $categoria->nombre }}</strong></td>
                            <td>{{ $categoria->descripcion ?? '—' }}</td>
                            <td>{{ $categoria->productos_count }}</td>
                            <td>
                                <span class="badge {{ $categoria->activo ? 'badge-on' : 'badge-off' }}">
                                    {{ $categoria->activo ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary btn-small" href="{{ route('categorias.show', $categoria) }}">Ver</a>
                                    <a class="btn btn-secondary btn-small" href="{{ route('categorias.edit', $categoria) }}">Editar</a>

                                    @if ($categoria->activo)
                                        <form method="POST" action="{{ route('categorias.destroy', $categoria) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-small" type="submit">Desactivar</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('categorias.activar', $categoria) }}">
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
                            <td colspan="5" class="muted">No se encontraron categorías.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $categorias->links() }}
        </div>
    </div>
@endsection
