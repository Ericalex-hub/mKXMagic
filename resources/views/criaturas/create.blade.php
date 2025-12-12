@extends('layouts.app')
@section('content')
    <h2>🐉 Registrar Nueva Criatura</h2>
    <a href="{{ route('criaturas.index') }}" class="btn-link">← Volver al listado</a>
    @if($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <ul style="margin: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('criaturas.store') }}" method="POST" style="margin-top: 20px; max-width: 600px;">
        @csrf
        <div style="margin-bottom: 15px;">
            <label for="nombre" style="display: block; margin-bottom: 5px;"><strong>Nombre de la criatura</strong></label>
            <input type="text" name="nombre" id="nombre" required 
                style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                value="{{ old('nombre') }}">
        </div>
        <div style="margin-bottom: 15px;">
            <label for="especie_magica" style="display: block; margin-bottom: 5px;"><strong>Especie mágica</strong></label>
            <input type="text" name="especie_magica" id="especie_magica" required
                style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                value="{{ old('especie_magica') }}">
        </div>
        <div style="margin-bottom: 15px;">
            <label for="temperamento" style="display: block; margin-bottom: 5px;"><strong>Temperamento</strong></label>
            <select name="temperamento" id="temperamento" required
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">Seleccionar temperamento</option>
                <option value="docil" {{ old('temperamento') == 'docil' ? 'selected' : '' }}>😊 Dócil</option>
                <option value="neutral" {{ old('temperamento') == 'neutral' ? 'selected' : '' }}>😐 Neutral</option>
                <option value="alerta" {{ old('temperamento') == 'alerta' ? 'selected' : '' }}>🧐 Alerta</option>
                <option value="agresivo" {{ old('temperamento') == 'agresivo' ? 'selected' : '' }}>😠 Agresivo</option>
            </select>
        </div>
        <div style="margin-bottom: 15px;">
            <label for="poderes_especiales" style="display: block; margin-bottom: 5px;"><strong>Poderes especiales</strong></label>
            <textarea name="poderes_especiales" id="poderes_especiales" rows="3" required
                    style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">{{ old('poderes_especiales') }}</textarea>
        </div>
        <div style="margin-bottom: 15px;">
            <label for="dieta" style="display: block; margin-bottom: 5px;"><strong>Dieta</strong></label>
            <input type="text" name="dieta" id="dieta" required
                style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                value="{{ old('dieta') }}">
        </div>
        <div style="margin-bottom: 15px;">
            <label for="precio_hora" style="display: block; margin-bottom: 5px;"><strong>Precio por hora (gal)</strong></label>
            <input type="number" step="0.01" name="precio_hora" id="precio_hora" required
                style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                value="{{ old('precio_hora') }}">
        </div>
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px;"><strong>Habilidades</strong></label>
            @if($habilidades->isEmpty())
                <p>No hay habilidades registradas. <a href="{{ route('habilidades.create') }}">Crea una primero</a></p>
            @else
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                    @foreach($habilidades as $habilidad)
                        <div>
                            <input type="checkbox" name="habilidades[]" id="habilidad_{{ $habilidad->id }}" 
                                value="{{ $habilidad->id }}" {{ in_array($habilidad->id, old('habilidades', [])) ? 'checked' : '' }}>
                            <label for="habilidad_{{ $habilidad->id }}">{{ $habilidad->nombre }}</label>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <button type="submit" style="padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Guardar Criatura
            </button>
            <a href="{{ route('criaturas.index') }}" style="padding: 10px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px;">
                Cancelar
            </a>
        </div>
    </form>
@endsection