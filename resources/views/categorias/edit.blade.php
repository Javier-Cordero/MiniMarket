@extends('layouts.app')

@section('title', 'Editar categoría')

@section('content')
    <div class="card">
        <h1>Editar categoría</h1>
        <p class="muted">Actualice los datos de {{ $categoria->nombre }}.</p>

        <form method="POST" action="{{ route('categorias.update', $categoria) }}">
            @csrf
            @method('PUT')
            @include('categorias._form')
        </form>
    </div>
@endsection
