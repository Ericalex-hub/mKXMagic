@extends('layouts.app')

@section('content')
    <h2>📜 Añadir habilidad</h2>

    <form action="{{ route('habilidades.store') }}" method="POST">
        @csrf

        <label for="nombre">Nombre de la habilidad</label>
        <input type="text" name="nombre" required>

        <button type="submit">Guardar habilidad</button>
    </form>
@endsection
