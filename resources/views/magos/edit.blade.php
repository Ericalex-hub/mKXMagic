@extends('layouts.app')

@section('content')
    <h2>✏️ Editar Mago: {{ $mago->nombre }}</h2>

    <a href="{{ route('magos.show', $mago) }}" class="btn-link">← Volver a detalles</a>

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

    <form action="{{ route('magos.update', $mago) }}" method="POST" style="margin-top: 20px; max-width: 600px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 15px;">
            <label for="nombre" style="display: block; margin-bottom: 5px;"><strong>Nombre del mago</strong></label>
            <input type="text" name="nombre" id="nombre" required 
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                   value="{{ old('nombre', $mago->nombre) }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="nivel_hechiceria" style="display: block; margin-bottom: 5px;"><strong>Nivel de hechicería (1-10)</strong></label>
            <input type="range" name="nivel_hechiceria" id="nivel_hechiceria" min="1" max="10" 
                   style="width: 100%;"
                   value="{{ old('nivel_hechiceria', $mago->nivel_hechiceria) }}"
                   oninput="updateHechiceriaValue(this.value)">
            <div>
                <span id="hechiceriaValue">{{ old('nivel_hechiceria', $mago->nivel_hechiceria) }}/10</span>
                <span id="hechiceriaStars">
                    @for($i = 1; $i <= 10; $i++)
                        <span id="star{{ $i }}">{{ $i <= old('nivel_hechiceria', $mago->nivel_hechiceria) ? '⭐' : '☆' }}</span>
                    @endfor
                </span>
            </div>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="especialidad" style="display: block; margin-bottom: 5px;"><strong>Especialidad</strong></label>
            <input type="text" name="especialidad" id="especialidad" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                   value="{{ old('especialidad', $mago->especialidad) }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="reputacion" style="display: block; margin-bottom: 5px;"><strong>Reputación (0-10)</strong></label>
            <input type="number" name="reputacion" id="reputacion" min="0" max="10" step="0.1" required
                   style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                   value="{{ old('reputacion', $mago->reputacion) }}">
        </div>

        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Actualizar Mago
            </button>
            <a href="{{ route('magos.show', $mago) }}" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px;">
                Cancelar
            </a>
        </div>
    </form>

    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #ccc;">
        <h3 style="color: #dc3545;">⚠️ Zona de peligro</h3>
        <form action="{{ route('magos.destroy', $mago) }}" method="POST" 
              onsubmit="return confirm('¿Estás SEGURO de que quieres eliminar a {{ $mago->nombre }}? Esta acción no se puede deshacer.')">
            @csrf
            @method('DELETE')
            <button type="submit" style="padding: 10px 20px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">
                🗑️ Eliminar este mago permanentemente
            </button>
        </form>
    </div>

    <script>
        function updateHechiceriaValue(value) {
            document.getElementById('hechiceriaValue').textContent = value + '/10';
            
            // Actualizar estrellas
            for (let i = 1; i <= 10; i++) {
                const star = document.getElementById('star' + i);
                if (star) {
                    star.textContent = i <= value ? '⭐' : '☆';
                }
            }
        }
    </script>
@endsection