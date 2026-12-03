@extends('layouts.app')

@section('title', 'Nuevo producto')

@section('content')
    <div class="card">
        <h1>Nuevo producto</h1>
        <p class="muted">Registre los datos básicos, precios y configuración de stock del producto.</p>

        @if ($categorias->isEmpty() || $unidades->isEmpty())
            <div class="alert alert-error">
                Antes de registrar productos debe existir al menos una categoría y una unidad de medida.
                <a href="{{ route('categorias.create') }}">Crear categoría</a> ·
                <a href="{{ route('unidades.create') }}">Crear unidad</a>
            </div>
        @endif

        <form method="POST" action="{{ route('productos.store') }}">
            @csrf
            @include('productos._form')
        </form>
    </div>
@endsection
