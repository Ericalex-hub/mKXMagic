@extends('layouts.app')

@section('content')
    <h2>📜 Contratos Mágicos</h2>

    <a href="{{ route('contratos.create') }}" class="btn-link">Nuevo contrato</a>

    @if($contratos->isEmpty())
        <p>No hay contratos registrados todavía.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Criatura</th>
                    <th>Mago</th>
                    <th>Tarea</th>
                    <th>Duración (h)</th>
                    <th>Fecha</th>
                    <th>Calificación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contratos as $contrato)
                    <tr>
                        <td>{{ $contrato->id }}</td>
                        <td>{{ $contrato->criatura->nombre ?? 'Desconocida' }}</td>
                        <td>{{ $contrato->mago->nombre ?? 'Desconocido' }}</td>
                        <td>{{ $contrato->tarea }}</td>
                        <td>{{ $contrato->duracion_horas }}</td>
                        <td>{{ $contrato->fecha_contrato }}</td>
                        <td>{{ $contrato->calificacion ?? '-' }}</td>
                        <td>
                            <a href="{{ route('contratos.show', $contrato) }}">Ver</a> |
                            <a href="{{ route('contratos.edit', $contrato) }}">Editar</a> |
                            <form action="{{ route('contratos.destroy', $contrato) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('¿Eliminar contrato?')">Borrar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
