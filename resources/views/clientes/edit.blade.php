@extends('layouts.app')

@section('title', 'Editar cliente')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Editar cliente</h1>
                <p class="muted">{{ $cliente->nombre }}</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('clientes.show', $cliente) }}">Ver cliente</a>
        </div>

        <form method="POST" action="{{ route('clientes.update', $cliente) }}">
            @csrf
            @method('PUT')
            @include('clientes._form')
        </form>
    </div>
@endsection
