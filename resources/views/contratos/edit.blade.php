@extends('layouts.app')
@section('content')
    <h2>✏️ Editar Contrato #{{ $contrato->id }}</h2>
    <a href="{{ route('contratos.show', $contrato) }}" class="btn-link">← Volver a detalles</a>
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
    <form action="{{ route('contratos.update', $contrato) }}" method="POST" style="margin-top: 20px; max-width: 600px;">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 15px;">
            <label for="criatura_id" style="display: block; margin-bottom: 5px;"><strong>Criatura</strong></label>
            <select name="criatura_id" id="criatura_id" required
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">Seleccionar criatura</option>
                @foreach($criaturas as $criaturaOption)
                    <option value="{{ $criaturaOption->id }}" 
                        {{ old('criatura_id', $contrato->criatura_id) == $criaturaOption->id ? 'selected' : '' }}>
                        {{ $criaturaOption->nombre }} ({{ $criaturaOption->especie_magica }}) - {{ $criaturaOption->precio_hora }} gal/h
                    </option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom: 15px;">
            <label for="mago_id" style="display: block; margin-bottom: 5px;"><strong>Mago</strong></label>
            <select name="mago_id" id="mago_id" required
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">Seleccionar mago</option>
                @foreach($magos as $magoOption)
                    <option value="{{ $magoOption->id }}" 
                        {{ old('mago_id', $contrato->mago_id) == $magoOption->id ? 'selected' : '' }}>
                        {{ $magoOption->nombre }} (Nivel {{ $magoOption->nivel_hechiceria }})
                    </option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom: 15px;">
            <label for="tarea" style="display: block; margin-bottom: 5px;"><strong>Tarea a realizar</strong></label>
            <textarea name="tarea" id="tarea" rows="3" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">{{ old('tarea', $contrato->tarea) }}</textarea>
        </div>
        <div style="margin-bottom: 15px;">
            <label for="duracion_horas" style="display: block; margin-bottom: 5px;"><strong>Duración (horas)</strong></label>
            <input type="number" name="duracion_horas" id="duracion_horas" min="1" required
                style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                value="{{ old('duracion_horas', $contrato->duracion_horas) }}">
        </div>
        <div style="margin-bottom: 15px;">
            <label for="fecha_contrato" style="display: block; margin-bottom: 5px;"><strong>Fecha del contrato</strong></label>
            <input type="date" name="fecha_contrato" id="fecha_contrato" required
                style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                value="{{ old('fecha_contrato', $contrato->fecha_contrato) }}">
        </div>
        <div style="margin-bottom: 15px;">
            <label for="calificacion" style="display: block; margin-bottom: 5px;"><strong>Calificación (1-5)</strong></label>
            <select name="calificacion" id="calificacion"
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">Sin calificar</option>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" {{ old('calificacion', $contrato->calificacion) == $i ? 'selected' : '' }}>
                        {{ $i }} {{ str_repeat('★', $i) }}
                    </option>
                @endfor
            </select>
        </div>
        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Actualizar Contrato
            </button>
            <a href="{{ route('contratos.show', $contrato) }}" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px;">
                Cancelar
            </a>
        </div>
    </form>
    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #ccc;">
        <h3 style="color: #dc3545;">⚠️ Zona de peligro</h3>
        <form action="{{ route('contratos.destroy', $contrato) }}" method="POST" 
            onsubmit="return confirm('¿Estás SEGURO de que quieres eliminar el contrato #{{ $contrato->id }}? Esta acción no se puede deshacer.')">
            @csrf
            @method('DELETE')
            <button type="submit" style="padding: 10px 20px; background-color: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer;">
                🗑️ Eliminar este contrato permanentemente
            </button>
        </form>
    </div>
@endsection