@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
    <div class="card auth-card">
        <h1>Iniciar sesión</h1>
        <p class="muted">Acceso al sistema de gestión del minimarket.</p>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="form-grid">
                <div class="field full">
                    <label for="nombre_usuario">Nombre de usuario</label>
                    <input id="nombre_usuario" name="nombre_usuario" type="text" value="{{ old('nombre_usuario') }}" required autofocus autocomplete="username">
                </div>

                <div class="field full">
                    <label for="password">Contraseña</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password">
                </div>
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Ingresar</button>
            </div>
        </form>
    </div>
@endsection
