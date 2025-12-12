@extends('layouts.app')

@section('content')
    <h2>✏️ Editar Habilidad: {{ $habilidad->nombre }}</h2>

    <a href="{{ route('habilidades.show', $habilidad) }}" class="btn-link">← Volver a detalles</a>

    @if(session('mensaje'))
        <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;">
            {{ session('mensaje') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <ul style="margin: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('habilidades.update', $habilidad) }}" method="POST" style="margin-top: 20px; max-width: 600px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label for="nombre" style="display: block; margin-bottom: 5px;"><strong>Nombre de la habilidad</strong></label>
            <input type="text" name="nombre" id="nombre" required 
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                   value="{{ old('nombre', $habilidad->nombre) }}">
        </div>

        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Actualizar Habilidad
            </button>
            <a href="{{ route('habilidades.show', $habilidad) }}" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px;">
                Cancelar
            </a>
        </div>
    </form>

    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #ccc;">
        <h3 style="color: #dc3545;">⚠️ Zona de peligro</h3>
        <p style="margin-bottom: 10px;">
            <strong>Advertencia:</strong> Al eliminar esta habilidad, se desasociará de todas las criaturas que la tengan.
            {{ $habilidad->criaturas->count() }} criatura(s) se verán afectadas.
        </p>
        <form action="{{ route('habilidades.destroy', $habilidad) }}" method="POST" 
              onsubmit="return confirm('¿Estás SEGURO de que quieres eliminar la habilidad \"{{ $habilidad->nombre }}\"? Se desasociará de {{ $habilidad->criaturas->count() }} criatura(s).')">
            @csrf
            @method('DELETE')
            <button type="submit" style="padding: 10px 20px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">
                🗑️ Eliminar esta habilidad permanentemente
            </button>
        </form>
    </div>
@endsection