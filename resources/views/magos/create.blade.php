@extends('layouts.app')

@section('content')
    <h2>✨ Registrar nuevo mago</h2>

    <form action="{{ route('magos.store') }}" method="POST">
        @csrf

        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" required>

        <label for="nivel_hechiceria">Nivel de hechicería</label>
        <input type="number" name="nivel_hechiceria" min="1" max="100" required>

        <label for="especialidad">Especialidad</label>
        <input type="text" name="especialidad" required>

        <label for="reputacion">Reputación (1-10)</label>
        <input type="number" name="reputacion" min="1" max="10" required>

        <button type="submit">Guardar mago</button>
    </form>
@endsection
