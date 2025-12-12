@extends('layouts.app')

@section('content')
    <h2>🧙‍♂️ Magos Registrados</h2>

    <a href="{{ route('magos.create') }}" class="btn-link">Nuevo mago</a>

    @if($magos->isEmpty())
        <p>No hay magos registrados todavía.</p>
    @else
        <div class="card-grid">
            @foreach($magos as $mago)
                <div class="card">
                    <div class="card-title">{{ $mago->nombre }}</div>
                    <div class="card-subtitle">Nivel de hechicería: {{ $mago->nivel_hechiceria }}</div>
                    <p>Especialidad: {{ $mago->especialidad }}</p>
                    <p>Reputación: {{ $mago->reputacion }}/10</p>
                    <p>
                        <a href="{{ route('magos.show', $mago) }}">Ver</a> |
                        <a href="{{ route('magos.edit', $mago) }}">Editar</a>
                    </p>
                    <form action="{{ route('magos.destroy', $mago) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Eliminar mago?')">Borrar</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
@endsection
