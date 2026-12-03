@extends('layouts.app')

@section('title', 'Editar marca')

@section('content')
    <div class="card">
        <h1>Editar marca</h1>
        <p class="muted">Actualice los datos de {{ $marca->nombre }}.</p>

        <form method="POST" action="{{ route('marcas.update', $marca) }}">
            @csrf
            @method('PUT')
            @include('marcas._form')
        </form>
    </div>
@endsection
