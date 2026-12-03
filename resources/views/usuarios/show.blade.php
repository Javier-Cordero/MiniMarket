@extends('layouts.app')

@section('title', 'Detalle de usuario')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>{{ $usuario->nombre }} {{ $usuario->apellido }}</h1>
                <p class="muted">Detalle de la cuenta y su rol asignado.</p>
            </div>
            <span class="badge {{ $usuario->activo ? 'badge-on' : 'badge-off' }}">
                {{ $usuario->activo ? 'Activo' : 'Inactivo' }}
            </span>
        </div>

        <dl class="detail-list">
            <dt>Usuario</dt>
            <dd>{{ $usuario->nombre_usuario }}</dd>

            <dt>Rol</dt>
            <dd>{{ $usuario->rol?->nombre ?? 'Sin rol' }}</dd>

            <dt>Correo</dt>
            <dd>{{ $usuario->correo ?? '—' }}</dd>

            <dt>Teléfono</dt>
            <dd>{{ $usuario->telefono ?? '—' }}</dd>

            <dt>Doble verificación</dt>
            <dd>{{ $usuario->requiere_2fa ? 'Sí' : 'No' }}</dd>

            <dt>Intentos fallidos</dt>
            <dd>{{ $usuario->intentos_fallidos }}</dd>

            <dt>Bloqueado hasta</dt>
            <dd>{{ $usuario->bloqueado_hasta?->format('d/m/Y H:i') ?? '—' }}</dd>

            <dt>Último acceso</dt>
            <dd>{{ $usuario->ultimo_acceso?->format('d/m/Y H:i') ?? '—' }}</dd>
        </dl>

        <div class="form-actions">
            <a class="btn" href="{{ route('usuarios.edit', $usuario) }}">Editar</a>

            @if ($usuario->is(auth()->user()))
                <a class="btn btn-secondary" href="{{ route('usuarios.index') }}">Volver</a>
            @elseif ($usuario->activo)
                <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Desactivar</button>
                </form>
            @else
                <form method="POST" action="{{ route('usuarios.activar', $usuario) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn" type="submit">Activar</button>
                </form>
            @endif

            <a class="btn btn-secondary" href="{{ route('usuarios.index') }}">Volver al listado</a>
        </div>
    </div>
@endsection
