@extends('layouts.app')

@section('title', 'Marcas')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Marcas</h1>
                <p class="muted">Catálogo opcional para clasificar productos por fabricante o marca.</p>
            </div>
            <a class="btn" href="{{ route('marcas.create') }}">Nueva marca</a>
        </div>

        <form class="search" method="GET" action="{{ route('marcas.index') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Buscar por nombre">
            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="activo" @selected($estado === 'activo')>Activas</option>
                <option value="inactivo" @selected($estado === 'inactivo')>Inactivas</option>
            </select>
            <button class="btn btn-secondary" type="submit">Buscar</button>

            @if ($busqueda !== '' || $estado !== '')
                <a href="{{ route('marcas.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Productos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($marcas as $marca)
                        <tr>
                            <td><strong>{{ $marca->nombre }}</strong></td>
                            <td>{{ $marca->productos_count }}</td>
                            <td>
                                <span class="badge {{ $marca->activo ? 'badge-on' : 'badge-off' }}">
                                    {{ $marca->activo ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary btn-small" href="{{ route('marcas.edit', $marca) }}">Editar</a>

                                    @if ($marca->activo)
                                        <form method="POST" action="{{ route('marcas.destroy', $marca) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-small" type="submit">Desactivar</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('marcas.activar', $marca) }}">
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
                            <td colspan="4" class="muted">No se encontraron marcas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $marcas->links() }}
        </div>
    </div>
@endsection
