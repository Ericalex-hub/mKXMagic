@extends('layouts.app')
@section('content')
    <h2>🖋️ Nuevo Contrato Mágico</h2>
    <form action="{{ route('contratos.store') }}" method="POST">
        @csrf
        <label for="criatura_id">Criatura</label>
        <select name="criatura_id" required>
            <option value="">-- Elige una criatura --</option>
            @foreach($criaturas as $criatura)
                <option value="{{ $criatura->id }}">{{ $criatura->nombre }}</option>
            @endforeach
        </select>
        <label for="mago_id">Mago</label>
        <select name="mago_id" required>
            <option value="">-- Elige un mago --</option>
            @foreach($magos as $mago)
                <option value="{{ $mago->id }}">{{ $mago->nombre }}</option>
            @endforeach
        </select>
        <label for="tarea">Tarea</label>
        <input type="text" name="tarea" required>
        <label for="duracion_horas">Duración (horas)</label>
        <input type="number" name="duracion_horas" min="1" required>
        <label for="fecha_contrato">Fecha del contrato</label>
        <input type="date" name="fecha_contrato" required>
        <label for="calificacion">Calificación (opcional)</label>
        <input type="number" name="calificacion" min="1" max="10">
        <button type="submit">Guardar contrato</button>
    </form>
@endsection
