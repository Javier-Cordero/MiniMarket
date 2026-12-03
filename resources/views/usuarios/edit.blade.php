@extends('layouts.app')

@section('title', 'Editar usuario')

@section('content')
    <div class="card">
        <h1>Editar usuario</h1>
        <p class="muted">Actualice los datos o el rol de {{ $usuario->nombre_usuario }}.</p>

        <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
            @csrf
            @method('PUT')
            @include('usuarios._form')
        </form>
    </div>
@endsection
