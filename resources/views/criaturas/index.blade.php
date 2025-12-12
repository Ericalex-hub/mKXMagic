@extends('layouts.app')
@section('title', 'Grimorio de Criaturas Mágicas')
@section('content')
<main class="animacion-entrada">
    <div class="carta-magica" style="padding: 30px; margin-bottom: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 class="texto-magico" style="margin: 0;">
                <span class="icono-magico">🐉</span> Grimorio de Criaturas Mágicas
            </h2>
            <a href="{{ route('criaturas.create') }}" class="btn-hechizo">
                <span class="icono-magico">✨</span> Invocar Nueva Criatura
            </a>
        </div>
        <p style="color: #cbb6ff; text-align: center; margin-bottom: 0;">
            Aquí yacen los secretos de todas las criaturas mágicas disponibles para contratación
        </p>
    </div>
    @if(session('mensaje'))
        <div class="alert alert-success brillar" style="margin-bottom: 25px; text-align: center;">
            {{ session('mensaje') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error brillar" style="margin-bottom: 25px; text-align: center;">
            {{ session('error') }}
        </div>
    @endif
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
        <div class="carta-magica" style="padding: 15px; text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #9b5de5;">{{ $criaturas->count() }}</div>
            <div style="color: #cbb6ff; font-size: 14px;">Criaturas Totales</div>
        </div>
        @php
            $precioPromedio = $criaturas->avg('precio_hora') ?? 0;
            $disponibles = $criaturas->count();
        @endphp
        <div class="carta-magica" style="padding: 15px; text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #d4af37;">
                {{ number_format($precioPromedio, 2) }}
            </div>
            <div style="color: #cbb6ff; font-size: 14px;">Precio Promedio/h</div>
        </div>
        <div class="carta-magica" style="padding: 15px; text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #00bbf9;">{{ $disponibles }}</div>
            <div style="color: #cbb6ff; font-size: 14px;">Criaturas Disponibles</div>
        </div>
        <div class="carta-magica" style="padding: 15px; text-align: center;">
            <div style="font-size: 28px; font-weight: bold; color: #f15bb5;">
                {{ $criaturas->where('temperamento', 'docil')->count() }}
            </div>
            <div style="color: #cbb6ff; font-size: 14px;">Criaturas Dóciles</div>
        </div>
    </div>
    @if($criaturas->isEmpty())
        <div class="carta-magica" style="text-align: center; padding: 60px 30px;">
            <div class="icono-magico" style="font-size: 60px; margin-bottom: 20px;">🔮</div>
            <h3 style="color: #f7e7c6; margin-bottom: 15px;">¡El Grimorio está Vacío!</h3>
            <p style="color: #a9a3cc; margin-bottom: 25px; max-width: 500px; margin-left: auto; margin-right: auto;">
                No hay criaturas mágicas registradas en el grimorio. 
                Invoca una nueva criatura para comenzar a llenar estas páginas con magia.
            </p>
            <a href="{{ route('criaturas.create') }}" class="btn-hechizo">
                <span class="icono-magico">✨</span> Realizar Ritual de Invocación
            </a>
        </div>
    @else
        <div class="carta-magica" style="padding: 20px; overflow-x: auto;">
            <table style="width: 100%;">
                <thead>
                    <tr>
                        <th style="padding: 12px 15px; text-align: left; color: #f7e7c6; background: rgba(50, 32, 70, 0.9);">
                            <span class="icono-magico">#</span> ID
                        </th>
                        <th style="padding: 12px 15px; text-align: left; color: #f7e7c6; background: rgba(50, 32, 70, 0.9);">
                            <span class="icono-magico">🐉</span> Nombre
                        </th>
                        <th style="padding: 12px 15px; text-align: left; color: #f7e7c6; background: rgba(50, 32, 70, 0.9);">
                            <span class="icono-magico">🔮</span> Especie
                        </th>
                        <th style="padding: 12px 15px; text-align: left; color: #f7e7c6; background: rgba(50, 32, 70, 0.9);">
                            <span class="icono-magico">😊</span> Temperamento
                        </th>
                        <th style="padding: 12px 15px; text-align: left; color: #f7e7c6; background: rgba(50, 32, 70, 0.9);">
                            <span class="icono-magico">💰</span> Precio/Hora
                        </th>
                        <th style="padding: 12px 15px; text-align: left; color: #f7e7c6; background: rgba(50, 32, 70, 0.9);">
                            <span class="icono-magico">✨</span> Habilidades
                        </th>
                        <th style="padding: 12px 15px; text-align: left; color: #f7e7c6; background: rgba(50, 32, 70, 0.9);">
                            <span class="icono-magico">⚡</span> Acciones
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criaturas as $criatura)
                    <tr style="transition: all 0.3s ease; border-bottom: 1px solid rgba(255, 255, 255, 0.06); 
                        animation: aparecer-pergamino 0.5s ease-out; animation-delay: {{ $loop->index * 0.1 }}s;">
                        <td style="padding: 15px; color: #a9a3cc;">{{ $criatura->id }}</td>
                        <td style="padding: 15px;">
                            <a href="{{ route('criaturas.show', $criatura) }}" 
                            style="color: #f1d27a; text-decoration: none; font-weight: bold;">
                                {{ $criatura->nombre }}
                            </a>
                        </td>
                        <td style="padding: 15px; color: #cbb6ff;">{{ $criatura->especie_magica }}</td>
                        <td style="padding: 15px;">
                            @php
                                $temperamentoColor = [
                                    'docil' => '#4CAF50',
                                    'neutral' => '#2196F3',
                                    'alerta' => '#FF9800',
                                    'agresivo' => '#F44336'
                                ];
                            @endphp
                            <span style="padding: 5px 12px; border-radius: 15px; font-size: 12px; 
                                background: rgba(22, 19, 34, 0.7); border: 1px solid {{ $temperamentoColor[$criatura->temperamento] ?? '#FFFFFF' }};
                                color: {{ $temperamentoColor[$criatura->temperamento] ?? '#FFFFFF' }};">
                                {{ ucfirst($criatura->temperamento) }}
                            </span>
                        </td>
                        <td style="padding: 15px; color: #d4af37; font-weight: bold;">
                            {{ number_format($criatura->precio_hora, 2) }} gal
                        </td>
                        <td style="padding: 15px;">
                            @if($criatura->habilidades && $criatura->habilidades->count() > 0)
                                <div style="display: flex; flex-wrap: wrap; gap: 5px;">
                                    @foreach($criatura->habilidades->take(2) as $habilidad)
                                    <span style="padding: 3px 8px; background: rgba(155, 93, 229, 0.2); 
                                        border-radius: 12px; font-size: 11px; color: #cbb6ff; border: 1px solid rgba(155, 93, 229, 0.5);">
                                        {{ $habilidad->nombre }}
                                    </span>
                                    @endforeach
                                    @if($criatura->habilidades->count() > 2)
                                    <span style="padding: 3px 8px; background: rgba(212, 175, 55, 0.2); 
                                        border-radius: 12px; font-size: 11px; color: #d4af37;">
                                        +{{ $criatura->habilidades->count() - 2 }}
                                    </span>
                                    @endif
                                </div>
                            @else
                                <span style="color: #8a7ca3; font-style: italic;">Sin habilidades</span>
                            @endif
                        </td>
                        <td style="padding: 15px;">
                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                <a href="{{ route('criaturas.show', $criatura) }}" 
                                style="color: #00bbf9; text-decoration: none; padding: 5px 10px; 
                                        border-radius: 4px; border: 1px solid rgba(0, 187, 249, 0.3);">
                                    <span class="icono-magico">👁️</span> Ver
                                </a>
                                <a href="{{ route('criaturas.edit', $criatura) }}" 
                                style="color: #9b5de5; text-decoration: none; padding: 5px 10px; 
                                        border-radius: 4px; border: 1px solid rgba(155, 93, 229, 0.3);">
                                    <span class="icono-magico">✏️</span> Editar
                                </a>
                                <form action="{{ route('criaturas.destroy', $criatura) }}" method="POST" 
                                    style="display: inline;" onsubmit="return confirm('¿Desterrar a esta criatura?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            style="color: #ff6b6b; background: none; border: 1px solid rgba(255, 107, 107, 0.3); 
                                                padding: 5px 10px; border-radius: 4px; cursor: pointer;">
                                        <span class="icono-magico">❌</span> Borrar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="{{ route('criaturas.create') }}" class="btn-hechizo" style="font-size: 16px; padding: 12px 30px;">
                <span class="icono-magico">✨</span> Invocar Otra Criatura Mágica
            </a>
        </div>
        <div class="carta-magica" style="margin-top: 40px; padding: 20px; background: rgba(30, 25, 40, 0.7);">
            <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px;">
                <span class="icono-magico">💡</span> Consejos para la Contratación
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 15px;">
                <div>
                    <h4 style="color: #d4af37; font-size: 16px; margin-bottom: 8px;">Criaturas Dóciles</h4>
                    <p style="color: #a9a3cc; font-size: 14px;">
                        Ideales para tareas domésticas y principiantes. Requieren menos supervisión.
                    </p>
                </div>
                <div>
                    <h4 style="color: #f15bb5; font-size: 16px; margin-bottom: 8px;">Especies Raras</h4>
                    <p style="color: #a9a3cc; font-size: 14px;">
                        Algunas criaturas poseen habilidades únicas pero pueden ser más costosas.
                    </p>
                </div>
                <div>
                    <h4 style="color: #00bbf9; font-size: 16px; margin-bottom: 8px;">Contratos</h4>
                    <p style="color: #a9a3cc; font-size: 14px;">
                        Siempre especifica la duración exacta para evitar malentendidos mágicos.
                    </p>
                </div>
            </div>
        </div>
    @endif
</main>
@endsection