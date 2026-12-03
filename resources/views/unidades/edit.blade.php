@extends('layouts.app')

@section('title', 'Editar unidad de medida')

@section('content')
    <div class="card">
        <h1>Editar unidad de medida</h1>
        <p class="muted">Actualice los datos de {{ $unidad->nombre }}.</p>

        <form method="POST" action="{{ route('unidades.update', $unidad) }}">
            @csrf
            @method('PUT')
            @include('unidades._form')
        </form>
    </div>
@endsection
