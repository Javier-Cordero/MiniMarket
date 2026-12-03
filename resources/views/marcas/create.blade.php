@extends('layouts.app')

@section('title', 'Nueva marca')

@section('content')
    <div class="card">
        <h1>Nueva marca</h1>
        <p class="muted">Registre una marca para asignarla a los productos.</p>

        <form method="POST" action="{{ route('marcas.store') }}">
            @csrf
            @include('marcas._form')
        </form>
    </div>
@endsection
