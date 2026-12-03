@extends('layouts.app')

@section('title', 'Nueva categoría')

@section('content')
    <div class="card">
        <h1>Nueva categoría</h1>
        <p class="muted">Cree una categoría para clasificar los productos.</p>

        <form method="POST" action="{{ route('categorias.store') }}">
            @csrf
            @include('categorias._form')
        </form>
    </div>
@endsection
