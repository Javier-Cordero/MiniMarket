@extends('layouts.app')

@section('title', 'Nuevo cliente')

@section('content')
    <div class="card">
        <div class="toolbar">
            <div>
                <h1>Nuevo cliente</h1>
                <p class="muted">Registre los datos del cliente para asociarlo a futuras ventas.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('clientes.index') }}">Volver al listado</a>
        </div>

        <form method="POST" action="{{ route('clientes.store') }}">
            @csrf
            @include('clientes._form')
        </form>
    </div>
@endsection
