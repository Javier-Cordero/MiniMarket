@extends('layouts.app')

@section('title', 'Nueva orden de compra')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Nueva orden de compra</h1>
                <p class="muted">Seleccione el proveedor y los productos solicitados.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('compras.index') }}">Volver al listado</a>
        </div>

        <form method="POST" action="{{ route('compras.store') }}">
            @csrf
            @include('compras._form')
        </form>
    </div>
@endsection
