@extends('layouts.app')

@section('title', 'Editar orden de compra')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Editar orden de compra</h1>
                <p class="muted">{{ $compra->numero }} · {{ $compra->proveedor?->nombre }}</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('compras.show', $compra) }}">Ver orden</a>
        </div>

        <form method="POST" action="{{ route('compras.update', $compra) }}">
            @csrf
            @method('PUT')
            @include('compras._form')
        </form>
    </div>
@endsection
