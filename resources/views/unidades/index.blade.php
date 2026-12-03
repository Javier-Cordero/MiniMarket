@extends('layouts.app')

@section('title', 'Unidades de medida')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Unidades de medida</h1>
                <p class="muted">Defina las unidades usadas para registrar y vender productos.</p>
            </div>
            <a class="btn" href="{{ route('unidades.create') }}">Nueva unidad</a>
        </div>

        <form class="search" method="GET" action="{{ route('unidades.index') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Buscar por nombre o abreviatura">
            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="activo" @selected($estado === 'activo')>Activas</option>
                <option value="inactivo" @selected($estado === 'inactivo')>Inactivas</option>
            </select>
            <button class="btn btn-secondary" type="submit">Buscar</button>

            @if ($busqueda !== '' || $estado !== '')
                <a href="{{ route('unidades.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Abreviatura</th>
                        <th>Productos</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($unidades as $unidad)
                        <tr>
                            <td><strong>{{ $unidad->nombre }}</strong></td>
                            <td>{{ $unidad->abreviatura ?? '—' }}</td>
                            <td>{{ $unidad->productos_count }}</td>
                            <td>
                                <span class="badge {{ $unidad->activo ? 'badge-on' : 'badge-off' }}">
                                    {{ $unidad->activo ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary btn-small" href="{{ route('unidades.edit', $unidad) }}">Editar</a>

                                    @if ($unidad->activo)
                                        <form method="POST" action="{{ route('unidades.destroy', $unidad) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-small" type="submit">Desactivar</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('unidades.activar', $unidad) }}">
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
                            <td colspan="5" class="muted">No se encontraron unidades de medida.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $unidades->links() }}
        </div>
    </div>
@endsection
