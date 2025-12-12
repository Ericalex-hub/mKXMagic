@extends('layouts.app')

@section('title', 'Detalles de Habilidad Mágica')

@section('content')
<main class="animacion-entrada">
    <div class="carta-magica" style="max-width: 900px; width: 100%;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 class="texto-magico">
                <span class="icono-magico">✨</span> Habilidad: {{ $habilidad->nombre }}
            </h2>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('habilidades.edit', $habilidad) }}" class="btn-hechizo">
                    <span class="icono-magico">✏️</span> Editar
                </a>
                <form action="{{ route('habilidades.destroy', $habilidad) }}" method="POST" 
                      onsubmit="return confirm('¿Olvidar esta habilidad mágica?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-hechizo" style="background: linear-gradient(135deg, #ff6b6b, #ee5a52);">
                        <span class="icono-magico">❌</span> Olvidar
                    </button>
                </form>
            </div>
        </div>

        @if(session('mensaje'))
            <div class="alert alert-success brillar" style="margin-bottom: 20px;">
                {{ session('mensaje') }}
            </div>
        @endif

        <!-- Criaturas con esta habilidad -->
        <div style="background: rgba(30, 25, 40, 0.9); padding: 25px; border-radius: 10px; margin-bottom: 30px;">
            <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px; margin-top: 0;">
                <span class="icono-magico">🐾</span> Criaturas que Poseen esta Habilidad
            </h3>
            
            @if($habilidad->criaturas && $habilidad->criaturas->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; margin-top: 20px;">
                @foreach($habilidad->criaturas as $criatura)
                <div style="padding: 15px; background: rgba(22, 19, 34, 0.7); border-radius: 8px; border-left: 4px solid #9b5de5;
                     animation: aparecer-pergamino 0.5s ease-out; animation-delay: {{ $loop->index * 0.1 }}s;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <strong style="color: #f7e7c6; font-size: 16px;">
                            <a href="{{ route('criaturas.show', $criatura) }}" style="color: inherit; text-decoration: none;">
                                {{ $criatura->nombre }}
                            </a>
                        </strong>
                        <span style="color: #cbb6ff; font-size: 12px;">
                            {{ number_format($criatura->precio_hora, 2) }} gal/h
                        </span>
                    </div>
                    <div style="color: #a9a3cc; font-size: 14px; margin-bottom: 10px;">
                        {{ $criatura->especie_magica }}
                    </div>
                    <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                        @php
                            $temperamentoColor = [
                                'docil' => '#4CAF50',
                                'neutral' => '#2196F3', 
                                'alerta' => '#FF9800',
                                'agresivo' => '#F44336'
                            ];
                        @endphp
                        <span style="padding: 3px 8px; background: rgba(22, 19, 34, 0.9); border-radius: 12px; 
                              font-size: 12px; border: 1px solid {{ $temperamentoColor[$criatura->temperamento] ?? '#FFFFFF' }}; 
                              color: {{ $temperamentoColor[$criatura->temperamento] ?? '#FFFFFF' }};">
                            {{ ucfirst($criatura->temperamento) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div style="margin-top: 25px; padding: 15px; background: rgba(22, 19, 34, 0.7); border-radius: 8px; text-align: center;">
                <div style="color: #f7e7c6; font-size: 16px; margin-bottom: 5px;">
                    <span class="icono-magico">📊</span> Estadísticas
                </div>
                <div style="display: flex; justify-content: center; gap: 30px; color: #cbb6ff; font-size: 14px;">
                    <div>
                        <div style="font-size: 24px; font-weight: bold; color: #9b5de5;">{{ $habilidad->criaturas->count() }}</div>
                        <div>Criaturas totales</div>
                    </div>
                    <div>
                        @php
                            $precioPromedio = $habilidad->criaturas->avg('precio_hora');
                        @endphp
                        <div style="font-size: 24px; font-weight: bold; color: #d4af37;">
                            {{ number_format($precioPromedio, 2) }}
                        </div>
                        <div>Precio promedio/h</div>
                    </div>
                </div>
            </div>
            @else
            <div style="text-align: center; padding: 40px 20px;">
                <span class="icono-magico" style="font-size: 50px;">🔮</span>
                <h4 style="color: #cbb6ff; margin-top: 20px;">Ninguna criatura posee esta habilidad</h4>
                <p style="color: #a9a3cc; margin-top: 10px;">Esta habilidad mágica aún no ha sido aprendida por ninguna criatura</p>
                <a href="{{ route('criaturas.create') }}" class="btn-hechizo" style="margin-top: 20px;">
                    <span class="icono-magico">🐉</span> Crear Criatura con esta Habilidad
                </a>
            </div>
            @endif
        </div>

        <!-- Enlaces de navegación -->
        <div style="display: flex; justify-content: space-between; margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(212, 175, 55, 0.3);">
            <a href="{{ route('habilidades.index') }}" class="btn-hechizo" style="background: linear-gradient(135deg, #5d6de5, #5b8ff1);">
                <span class="icono-magico">⬅️</span> Volver a Habilidades
            </a>
            
            <a href="{{ route('criaturas.create') }}" class="btn-hechizo">
                <span class="icono-magico">➕</span> Asignar a Nueva Criatura
            </a>
        </div>
    </div>
</main>
@endsection