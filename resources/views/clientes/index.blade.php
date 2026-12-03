@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Clientes</h1>
                <p class="muted">Registre y consulte los clientes del minimarket.</p>
            </div>
            <a class="btn" href="{{ route('clientes.create') }}">Nuevo cliente</a>
        </div>

        <form class="search" method="GET" action="{{ route('clientes.index') }}">
            <input name="q" type="search" value="{{ $busqueda }}" placeholder="Nombre, documento, correo o teléfono">

            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="activo" @selected($estado === 'activo')>Activos</option>
                <option value="inactivo" @selected($estado === 'inactivo')>Inactivos</option>
            </select>

            <button class="btn btn-secondary" type="submit">Buscar</button>

            @if ($busqueda !== '' || $estado !== '')
                <a href="{{ route('clientes.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Documento</th>
                        <th>Contacto</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clientes as $cliente)
                        <tr>
                            <td>
                                <strong>{{ $cliente->nombre }}</strong>
                                @if ($cliente->direccion)
                                    <div class="muted">{{ $cliente->direccion }}</div>
                                @endif
                            </td>
                            <td>{{ $cliente->documento ?? '—' }}</td>
                            <td>
                                <div>{{ $cliente->telefono ?? '—' }}</div>
                                <div class="muted">{{ $cliente->correo ?? '—' }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $cliente->activo ? 'badge-on' : 'badge-off' }}">
                                    {{ $cliente->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary btn-small" href="{{ route('clientes.show', $cliente) }}">Ver</a>
                                    <a class="btn btn-secondary btn-small" href="{{ route('clientes.edit', $cliente) }}">Editar</a>

                                    @if ($cliente->activo)
                                        <form method="POST" action="{{ route('clientes.destroy', $cliente) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-small" type="submit">Desactivar</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('clientes.activar', $cliente) }}">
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
                            <td colspan="5" class="muted">No se encontraron clientes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $clientes->links() }}
        </div>
    </div>
@endsection
