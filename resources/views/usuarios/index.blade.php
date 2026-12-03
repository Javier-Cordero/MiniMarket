@extends('layouts.app')

@section('title', 'Usuarios y roles')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Usuarios y roles</h1>
                <p class="muted">Administre las cuentas de empleados y los permisos asignados por rol.</p>
            </div>
            <a class="btn" href="{{ route('usuarios.create') }}">Nuevo usuario</a>
        </div>

        <form class="search" method="GET" action="{{ route('usuarios.index') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Buscar por nombre, usuario o correo">
            <button class="btn btn-secondary" type="submit">Buscar</button>

            @if ($busqueda !== '')
                <a href="{{ route('usuarios.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Correo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->nombre }} {{ $usuario->apellido }}</td>
                            <td>{{ $usuario->nombre_usuario }}</td>
                            <td>{{ $usuario->rol?->nombre ?? 'Sin rol' }}</td>
                            <td>{{ $usuario->correo ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $usuario->activo ? 'badge-on' : 'badge-off' }}">
                                    {{ $usuario->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary btn-small" href="{{ route('usuarios.show', $usuario) }}">Ver</a>
                                    <a class="btn btn-secondary btn-small" href="{{ route('usuarios.edit', $usuario) }}">Editar</a>

                                    @if (! $usuario->is(auth()->user()))
                                        @if ($usuario->activo)
                                            <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-small" type="submit">Desactivar</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('usuarios.activar', $usuario) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-small" type="submit">Activar</button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted">No se encontraron usuarios.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $usuarios->links() }}
        </div>
    </div>
@endsection
