@extends('layouts.app')

@section('title', 'Panel principal')

@section('content')
    <div class="card">
        <h1>Panel principal</h1>
        <p>Bienvenido, <strong>{{ auth()->user()->nombre }} {{ auth()->user()->apellido }}</strong>.</p>
        <p class="muted">Rol activo: {{ auth()->user()->rol?->nombre }}</p>

        <div class="form-actions">
            @if (in_array(auth()->user()->rol?->nombre, ['PROPIETARIO', 'ADMINISTRADOR', 'ENCARGADO_ALMACEN'], true))
                <a class="btn" href="{{ route('inventario.index') }}">Consultar inventario</a>
                <a class="btn btn-secondary" href="{{ route('compras.index') }}">Compras</a>
                <a class="btn btn-secondary" href="{{ route('recepciones.index') }}">Recepciones</a>
                <a class="btn btn-secondary" href="{{ route('proveedores.index') }}">Proveedores</a>
            @endif

            @if (in_array(auth()->user()->rol?->nombre, ['PROPIETARIO', 'ADMINISTRADOR', 'CAJERO'], true))
                <a class="btn" href="{{ route('ventas.create') }}">Nueva venta</a>
                <a class="btn btn-secondary" href="{{ route('caja.index') }}">Caja</a>
                <a class="btn btn-secondary" href="{{ route('clientes.index') }}">Clientes</a>
            @endif

            @if (in_array(auth()->user()->rol?->nombre, ['PROPIETARIO', 'ADMINISTRADOR'], true))
                <a class="btn btn-secondary" href="{{ route('productos.index') }}">Gestionar productos</a>
                <a class="btn btn-secondary" href="{{ route('categorias.index') }}">Categorías</a>
                <a class="btn btn-secondary" href="{{ route('usuarios.index') }}">Usuarios y roles</a>
            @endif
        </div>
    </div>
@endsection
