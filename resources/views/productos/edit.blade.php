@extends('layouts.app')

@section('title', 'Editar producto')

@section('content')
    <div class="card">
        <h1>Editar producto</h1>
        <p class="muted">Actualice los datos comerciales de {{ $producto->nombre }}.</p>

        <div class="note">
            El stock físico no se modifica desde esta pantalla. Use
            <a href="{{ route('inventario.create', $producto) }}">Inventario → Registrar movimiento</a>.
        </div>

        <form method="POST" action="{{ route('productos.update', $producto) }}">
            @csrf
            @method('PUT')
            @include('productos._form')
        </form>
    </div>
@endsection
