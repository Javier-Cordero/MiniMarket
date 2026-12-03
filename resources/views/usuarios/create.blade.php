@extends('layouts.app')

@section('title', 'Nuevo usuario')

@section('content')
    <div class="card">
        <h1>Nuevo usuario</h1>
        <p class="muted">Registre una cuenta y asígnele el rol correspondiente.</p>

        <form method="POST" action="{{ route('usuarios.store') }}">
            @csrf
            @include('usuarios._form')
        </form>
    </div>
@endsection
