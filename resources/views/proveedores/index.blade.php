@extends('layouts.app')

@section('title', 'Proveedores')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Proveedores</h1>
                <p class="muted">Administre los proveedores y consulte su historial de compras.</p>
            </div>
            <a class="btn" href="{{ route('proveedores.create') }}">Nuevo proveedor</a>
        </div>

        <form class="search" method="GET" action="{{ route('proveedores.index') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Nombre, documento, contacto o correo">

            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="activo" @selected($estado === 'activo')>Activos</option>
                <option value="inactivo" @selected($estado === 'inactivo')>Inactivos</option>
            </select>

            <button class="btn btn-secondary" type="submit">Buscar</button>

            @if ($busqueda !== '' || $estado !== '')
                <a href="{{ route('proveedores.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Proveedor</th>
                        <th>Documento</th>
                        <th>Contacto</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($proveedores as $proveedor)
                        <tr>
                            <td>
                                <strong>{{ $proveedor->nombre }}</strong>
                                @if ($proveedor->direccion)
                                    <div class="muted">{{ $proveedor->direccion }}</div>
                                @endif
                            </td>
                            <td>{{ $proveedor->documento }}</td>
                            <td>
                                <div>{{ $proveedor->contacto ?? '—' }}</div>
                                <div class="muted">{{ $proveedor->telefono ?? '—' }} · {{ $proveedor->correo ?? '—' }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $proveedor->activo ? 'badge-on' : 'badge-off' }}">
                                    {{ $proveedor->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary btn-small" href="{{ route('proveedores.show', $proveedor) }}">Ver</a>
                                    <a class="btn btn-secondary btn-small" href="{{ route('proveedores.edit', $proveedor) }}">Editar</a>

                                    @if ($proveedor->activo)
                                        <form method="POST" action="{{ route('proveedores.destroy', $proveedor) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-small" type="submit">Desactivar</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('proveedores.activar', $proveedor) }}">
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
                            <td colspan="5" class="muted">No se encontraron proveedores.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $proveedores->links() }}
        </div>
    </div>
@endsection
