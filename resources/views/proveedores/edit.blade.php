@extends('layouts.app')

@section('title', 'Editar proveedor')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Editar proveedor</h1>
                <p class="muted">{{ $proveedor->nombre }}</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('proveedores.show', $proveedor) }}">Ver proveedor</a>
        </div>

        <form method="POST" action="{{ route('proveedores.update', $proveedor) }}">
            @csrf
            @method('PUT')
            @include('proveedores._form')
        </form>
    </div>
@endsection
