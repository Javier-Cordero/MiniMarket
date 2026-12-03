@extends('layouts.app')

@section('title', 'Nuevo proveedor')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Nuevo proveedor</h1>
                <p class="muted">Registre los datos del proveedor para gestionar compras y recepciones.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('proveedores.index') }}">Volver al listado</a>
        </div>

        <form method="POST" action="{{ route('proveedores.store') }}">
            @csrf
            @include('proveedores._form')
        </form>
    </div>
@endsection
