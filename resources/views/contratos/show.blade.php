@extends('layouts.app')
@section('title', 'Detalles del Contrato')
@section('content')
<main class="animacion-entrada">
    <div class="carta-magica" style="max-width: 900px; width: 100%;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 class="texto-magico">
                <span class="icono-magico">📜</span> Contrato Mágico
            </h2>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('contratos.edit', $contrato) }}" class="btn-hechizo">
                    <span class="icono-magico">✏️</span> Editar
                </a>
                <form action="{{ route('contratos.destroy', $contrato) }}" method="POST" onsubmit="return confirm('¿Anular este contrato mágico?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-hechizo" style="background: linear-gradient(135deg, #ff6b6b, #ee5a52);">
                        <span class="icono-magico">❌</span> Anular
                    </button>
                </form>
            </div>
        </div>
        @if(session('mensaje'))
            <div class="alert alert-success brillar" style="margin-bottom: 20px;">
                {{ session('mensaje') }}
            </div>
        @endif
        <div style="background: rgba(30, 25, 40, 0.9); padding: 30px; border-radius: 10px; border: 2px solid rgba(155, 93, 229, 0.3); margin-bottom: 30px;">
            <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px; margin-top: 0;">
                <span class="icono-magico">📋</span> Detalles del Acuerdo
            </h3>
            <div style="margin-top: 20px;">
                <div style="font-size: 18px; color: #f1d27a; margin-bottom: 15px;">
                    {{ $contrato->tarea }}
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 25px;">
                    <!-- Información del Mago -->
                    <div style="padding: 15px; background: rgba(22, 19, 34, 0.7); border-radius: 8px; border-left: 4px solid #00bbf9;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px;">
                            <span class="icono-magico" style="font-size: 24px; margin-right: 10px;">🧙</span>
                            <div>
                                <div style="color: #cbb6ff; font-size: 12px;">CONTRATANTE</div>
                                <div style="font-size: 18px; font-weight: bold;">
                                    <a href="{{ route('magos.show', $contrato->mago) }}" style="color: #f7e7c6; text-decoration: none;">
                                        {{ $contrato->mago->nombre }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div style="color: #a9a3cc; font-size: 14px;">
                            <div>Nivel: {{ $contrato->mago->nivel_hechiceria }}/10</div>
                            <div>Especialidad: {{ $contrato->mago->especialidad }}</div>
                        </div>
                    </div>
                    <!-- Información de la Criatura -->
                    <div style="padding: 15px; background: rgba(22, 19, 34, 0.7); border-radius: 8px; border-left: 4px solid #f15bb5;">
                        <div style="display: flex; align-items: center; margin-bottom: 10px;">
                            <span class="icono-magico" style="font-size: 24px; margin-right: 10px;">🐉</span>
                            <div>
                                <div style="color: #cbb6ff; font-size: 12px;">CRIATURA CONTRATADA</div>
                                <div style="font-size: 18px; font-weight: bold;">
                                    <a href="{{ route('criaturas.show', $contrato->criatura) }}" style="color: #f7e7c6; text-decoration: none;">
                                        {{ $contrato->criatura->nombre }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div style="color: #a9a3cc; font-size: 14px;">
                            <div>Especie: {{ $contrato->criatura->especie_magica }}</div>
                            <div>Precio/hora: {{ number_format($contrato->criatura->precio_hora, 2) }} gal</div>
                        </div>
                    </div>
                </div>
                <!-- Información adicional -->
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 25px;">
                    <div style="padding: 15px; background: rgba(22, 19, 34, 0.7); border-radius: 8px; text-align: center;">
                        <div style="color: #cbb6ff; font-size: 12px; margin-bottom: 5px;">DURACIÓN</div>
                        <div style="font-size: 24px; font-weight: bold; color: #9b5de5;">
                            {{ $contrato->duracion_horas }}h
                        </div>
                    </div>
                    <div style="padding: 15px; background: rgba(22, 19, 34, 0.7); border-radius: 8px; text-align: center;">
                        <div style="color: #cbb6ff; font-size: 12px; margin-bottom: 5px;">FECHA DEL CONTRATO</div>
                        <div style="font-size: 18px; font-weight: bold; color: #d4af37;">
                            {{ date('d/m/Y', strtotime($contrato->fecha_contrato)) }}
                        </div>
                    </div>
                    <div style="padding: 15px; background: rgba(22, 19, 34, 0.7); border-radius: 8px; text-align: center;">
                        <div style="color: #cbb6ff; font-size: 12px; margin-bottom: 5px;">COSTE TOTAL</div>
                        <div style="font-size: 24px; font-weight: bold; color: #4CAF50;">
                            {{ number_format($contrato->duracion_horas * $contrato->criatura->precio_hora, 2) }} gal
                        </div>
                    </div>
                </div>
                <!-- Calificación -->
                @if($contrato->calificacion)
                <div style="margin-top: 25px; padding: 20px; background: rgba(22, 19, 34, 0.7); border-radius: 8px; border-left: 4px solid #ffd700;">
                    <div style="color: #cbb6ff; font-size: 14px; margin-bottom: 10px;">CALIFICACIÓN DEL SERVICIO</div>
                    <div style="display: flex; align-items: center;">
                        <div style="font-size: 32px; color: #ffd700; margin-right: 15px;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $contrato->calificacion)
                                    ⭐
                                @else
                                    ☆
                                @endif
                            @endfor
                        </div>
                        <div style="font-size: 24px; font-weight: bold; color: #f7e7c6;">
                            {{ $contrato->calificacion }}/5
                        </div>
                    </div>
                </div>
                @else
                <div style="margin-top: 25px; padding: 20px; background: rgba(22, 19, 34, 0.5); border-radius: 8px; text-align: center;">
                    <span class="icono-magico" style="font-size: 24px;">⭐</span>
                    <div style="color: #a9a3cc; margin-top: 10px;">Este contrato aún no ha sido calificado</div>
                </div>
                @endif
            </div>
        </div>
        <!-- Enlaces de navegación -->
        <div style="display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(212, 175, 55, 0.3);">
            <a href="{{ route('contratos.index') }}" class="btn-hechizo" style="background: linear-gradient(135deg, #5d6de5, #5b8ff1);">
                <span class="icono-magico">⬅️</span> Volver a Contratos
            </a>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('magos.show', $contrato->mago) }}" class="btn-hechizo" style="background: linear-gradient(135deg, #00bbf9, #00a8e8);">
                    <span class="icono-magico">🧙</span> Ver Mago
                </a>
                <a href="{{ route('criaturas.show', $contrato->criatura) }}" class="btn-hechizo" style="background: linear-gradient(135deg, #f15bb5, #e14ba4);">
                    <span class="icono-magico">🐉</span> Ver Criatura
                </a>
            </div>
        </div>
    </div>
</main>
@endsection