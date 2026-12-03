@extends('layouts.app')

@section('title', 'Nueva unidad de medida')

@section('content')
    <div class="card">
        <h1>Nueva unidad de medida</h1>
        <p class="muted">Registre una unidad para asociarla a los productos.</p>

        <form method="POST" action="{{ route('unidades.store') }}">
            @csrf
            @include('unidades._form')
        </form>
    </div>
@endsection
