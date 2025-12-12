@extends('layouts.app')

@section('content')
    <h2>📘 Libro de Habilidades</h2>

    <a href="{{ route('habilidades.create') }}" class="btn-link">Nueva habilidad</a>

    @if($habilidades->isEmpty())
        <p>No hay habilidades registradas aún.</p>
    @else
        <ul>
            @foreach($habilidades as $habilidad)
                <li>
                    <strong>{{ $habilidad->nombre }}</strong>
                    <a href="{{ route('habilidades.edit', $habilidad) }}">Editar</a>
                    <form action="{{ route('habilidades.destroy', $habilidad) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Eliminar habilidad?')">Borrar</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
