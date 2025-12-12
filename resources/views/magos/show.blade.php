@extends('layouts.app')

@section('title', 'Detalles del Mago')

@section('content')
<main class="animacion-entrada">
    <div class="carta-magica" style="max-width: 900px; width: 100%;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 class="texto-magico">
                <span class="icono-magico">🧙</span> {{ $mago->nombre }}
            </h2>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('magos.edit', $mago) }}" class="btn-hechizo">
                    <span class="icono-magico">✏️</span> Editar
                </a>
                <form action="{{ route('magos.destroy', $mago) }}" method="POST" 
                      onsubmit="return confirm('¿Expulsar a este mago del gremio?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-hechizo" style="background: linear-gradient(135deg, #ff6b6b, #ee5a52);">
                        <span class="icono-magico">❌</span> Expulsar
                    </button>
                </form>
            </div>
        </div>

        @if(session('mensaje'))
            <div class="alert alert-success brillar" style="margin-bottom: 20px;">
                {{ session('mensaje') }}
            </div>
        @endif

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
            <!-- Información del Mago -->
            <div>
                <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px;">
                    <span class="icono-magico">📊</span> Estadísticas Mágicas
                </h3>
                
                <div style="background: rgba(30, 25, 40, 0.9); padding: 20px; border-radius: 8px; margin-top: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <div>
                            <label style="color: #cbb6ff; font-size: 14px;">Nivel de Hechicería</label>
                            <div style="padding: 10px; background: rgba(22, 19, 34, 0.7); border-radius: 5px; margin-top: 5px; text-align: center;">
                                <div style="font-size: 24px; font-weight: bold; color: #9b5de5;">
                                    {{ $mago->nivel_hechiceria }}/10
                                </div>
                                <div style="height: 10px; background: rgba(155, 93, 229, 0.3); border-radius: 5px; margin-top: 5px;">
                                    <div style="width: {{ $mago->nivel_hechiceria * 10 }}%; height: 100%; 
                                         background: linear-gradient(90deg, #9b5de5, #f15bb5); border-radius: 5px;"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label style="color: #cbb6ff; font-size: 14px;">Reputación</label>
                            <div style="padding: 10px; background: rgba(22, 19, 34, 0.7); border-radius: 5px; margin-top: 5px; text-align: center;">
                                <div style="font-size: 24px; font-weight: bold; color: #d4af37;">
                                    {{ $mago->reputacion }}/100
                                </div>
                                <div style="height: 10px; background: rgba(212, 175, 55, 0.3); border-radius: 5px; margin-top: 5px;">
                                    <div style="width: {{ $mago->reputacion }}%; height: 100%; 
                                         background: linear-gradient(90deg, #d4af37, #ffd700); border-radius: 5px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <label style="color: #cbb6ff; font-size: 14px;">Especialidad</label>
                        <div style="padding: 12px; background: rgba(22, 19, 34, 0.7); border-radius: 5px; margin-top: 5px;
                             border-left: 4px solid #00bbf9; font-size: 16px;">
                            <span class="icono-magico">🎯</span> {{ $mago->especialidad }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contratos Recientes -->
            <div>
                <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px;">
                    <span class="icono-magico">📜</span> Contratos Recientes
                </h3>
                
                @if($mago->contratos && $mago->contratos->count() > 0)
                <div style="background: rgba(30, 25, 40, 0.9); padding: 15px; border-radius: 8px; margin-top: 15px; max-height: 250px; overflow-y: auto;">
                    @foreach($mago->contratos->take(5) as $contrato)
                    <div style="padding: 12px; background: rgba(22, 19, 34, 0.7); border-radius: 5px; margin-bottom: 10px;
                         border-left: 4px solid #f15bb5; animation: aparecer-pergamino 0.5s ease-out; animation-delay: {{ $loop->index * 0.1 }}s;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <strong style="color: #f1d27a;">
                                <a href="{{ route('contratos.show', $contrato) }}" style="color: inherit; text-decoration: none;">
                                    {{ $contrato->tarea }}
                                </a>
                            </strong>
                            <span style="color: #cbb6ff; font-size: 12px;">
                                {{ date('d/m/Y', strtotime($contrato->fecha_contrato)) }}
                            </span>
                        </div>
                        <div style="color: #a9a3cc; font-size: 14px;">
                            <span class="icono-magico">🐾</span> 
                            <a href="{{ route('criaturas.show', $contrato->criatura) }}" style="color: #cbb6ff;">
                                {{ $contrato->criatura->nombre }}
                            </a>
                            • {{ $contrato->duracion_horas }} horas
                            @if($contrato->calificacion)
                            • ⭐ {{ $contrato->calificacion }}/5
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div style="background: rgba(30, 25, 40, 0.9); padding: 30px; border-radius: 8px; margin-top: 15px; text-align: center;">
                    <span class="icono-magico" style="font-size: 40px;">📝</span>
                    <h4 style="color: #cbb6ff; margin-top: 15px;">Sin contratos activos</h4>
                    <p style="color: #a9a3cc;">Este mago aún no ha contratado criaturas</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Todos los Contratos -->
        @if($mago->contratos && $mago->contratos->count() > 0)
        <div style="margin-top: 30px;">
            <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px;">
                <span class="icono-magico">📋</span> Historial Completo de Contratos
            </h3>
            
            <div style="margin-top: 15px;">
                <table>
                    <thead>
                        <tr>
                            <th>Criatura</th>
                            <th>Tarea</th>
                            <th>Duración</th>
                            <th>Fecha</th>
                            <th>Calificación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mago->contratos as $contrato)
                        <tr style="animation: aparecer-pergamino 0.5s ease-out; animation-delay: {{ $loop->index * 0.1 }}s;">
                            <td>
                                <a href="{{ route('criaturas.show', $contrato->criatura) }}" style="color: #f1d27a;">
                                    {{ $contrato->criatura->nombre }}
                                </a>
                            </td>
                            <td>{{ Str::limit($contrato->tarea, 40) }}</td>
                            <td>{{ $contrato->duracion_horas }}h</td>
                            <td>{{ date('d/m/Y', strtotime($contrato->fecha_contrato)) }}</td>
                            <td>
                                @if($contrato->calificacion)
                                <div style="color: #ffd700;">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $contrato->calificacion)
                                            ⭐
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </div>
                                @else
                                <span style="color: #a9a3cc; font-style: italic;">Sin calificar</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('contratos.show', $contrato) }}" style="color: #00bbf9; text-decoration: none; margin-right: 10px;">
                                    👁️
                                </a>
                                <a href="{{ route('contratos.edit', $contrato) }}" style="color: #9b5de5; text-decoration: none;">
                                    ✏️
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Enlaces de navegación -->
        <div style="display: flex; justify-content: space-between; margin-top: 40px; padding-top: 20px; border-top: 1px solid rgba(212, 175, 55, 0.3);">
            <a href="{{ route('magos.index') }}" class="btn-hechizo" style="background: linear-gradient(135deg, #5d6de5, #5b8ff1);">
                <span class="icono-magico">⬅️</span> Volver al Registro de Magos
            </a>
            
            <a href="{{ route('contratos.create') }}?mago_id={{ $mago->id }}" class="btn-hechizo">
                <span class="icono-magico">📝</span> Crear Nuevo Contrato
            </a>
        </div>
    </div>
</main>
@endsection