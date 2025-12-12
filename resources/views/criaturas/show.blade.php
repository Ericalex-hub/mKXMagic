@extends('layouts.app')
@section('title', 'Detalles de Criatura Mágica')
@section('content')
<main class="animacion-entrada">
    <div class="carta-magica" style="max-width: 900px; width: 100%;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <h2 class="texto-magico">
                <span class="icono-magico">🐉</span> {{ $criatura->nombre }}
            </h2>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('criaturas.edit', $criatura) }}" class="btn-hechizo">
                    <span class="icono-magico">✏️</span> Editar
                </a>
                <form action="{{ route('criaturas.destroy', $criatura) }}" method="POST" 
                    onsubmit="return confirm('¿Desterrar a esta criatura del grimorio?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-hechizo" style="background: linear-gradient(135deg, #ff6b6b, #ee5a52);">
                        <span class="icono-magico">❌</span> Desterrar
                    </button>
                </form>
            </div>
        </div>
        @if(session('mensaje'))
            <div class="alert alert-success brillar" style="margin-bottom: 20px;">
                {{ session('mensaje') }}
            </div>
        @endif
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div>
                <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px;">
                    <span class="icono-magico">📜</span> Información Arcana
                </h3>
                <div style="background: rgba(30, 25, 40, 0.9); padding: 20px; border-radius: 8px; margin-top: 15px;">
                    <div style="margin-bottom: 15px;">
                        <label style="color: #cbb6ff; font-size: 14px;">Especie Mágica</label>
                        <div style="padding: 10px; background: rgba(22, 19, 34, 0.7); border-radius: 5px; border-left: 4px solid #9b5de5;">
                            {{ $criatura->especie_magica }}
                        </div>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="color: #cbb6ff; font-size: 14px;">Temperamento</label>
                        <div style="padding: 10px; background: rgba(22, 19, 34, 0.7); border-radius: 5px; border-left: 4px solid #f15bb5;">
                            @php
                                $temperamentoColor = [
                                    'docil' => '#4CAF50',
                                    'neutral' => '#2196F3',
                                    'alerta' => '#FF9800',
                                    'agresivo' => '#F44336'
                                ];
                            @endphp
                            <span style="color: {{ $temperamentoColor[$criatura->temperamento] ?? '#FFFFFF' }};">
                                {{ ucfirst($criatura->temperamento) }}
                            </span>
                        </div>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="color: #cbb6ff; font-size: 14px;">Precio por Hora</label>
                        <div style="padding: 10px; background: rgba(22, 19, 34, 0.7); border-radius: 5px; border-left: 4px solid #d4af37; font-size: 18px; font-weight: bold;">
                            <span class="icono-magico">💰</span> {{ number_format($criatura->precio_hora, 2) }} gal
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px;">
                    <span class="icono-magico">✨</span> Poderes Especiales
                </h3>
                <div style="background: rgba(30, 25, 40, 0.9); padding: 20px; border-radius: 8px; margin-top: 15px; height: 200px; overflow-y: auto;">
                    {{ $criatura->poderes_especiales }}
                </div>
                <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px; margin-top: 25px;">
                    <span class="icono-magico">🍖</span> Dieta
                </h3>
                <div style="background: rgba(30, 25, 40, 0.9); padding: 15px; border-radius: 8px; margin-top: 15px;">
                    {{ $criatura->dieta }}
                </div>
            </div>
        </div>
        @if($criatura->habilidades && $criatura->habilidades->count() > 0)
        <div style="margin-top: 30px;">
            <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px;">
                <span class="icono-magico">🔮</span> Habilidades Mágicas
            </h3>
            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px;">
                @foreach($criatura->habilidades as $habilidad)
                <span style="
                    background: linear-gradient(135deg, rgba(155, 93, 229, 0.3), rgba(241, 91, 181, 0.3));
                    border: 1px solid rgba(155, 93, 229, 0.5);
                    padding: 8px 15px;
                    border-radius: 20px;
                    font-size: 14px;
                    animation: brillo-magico 3s infinite alternate;
                    animation-delay: {{ $loop->index * 0.2 }}s;
                ">
                    {{ $habilidad->nombre }}
                </span>
                @endforeach
            </div>
        </div>
        @endif

        @if($criatura->contratos && $criatura->contratos->count() > 0)
        <div style="margin-top: 40px;">
            <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px;">
                <span class="icono-magico">📜</span> Contratos Activos
            </h3>
            <div style="margin-top: 15px;">
                <table>
                    <thead>
                        <tr>
                            <th>Mago</th>
                            <th>Tarea</th>
                            <th>Duración</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($criatura->contratos as $contrato)
                        <tr style="animation: aparecer-pergamino 0.5s ease-out; animation-delay: {{ $loop->index * 0.1 }}s;">
                            <td>
                                <a href="{{ route('magos.show', $contrato->mago) }}" style="color: #f1d27a;">
                                    {{ $contrato->mago->nombre }}
                                </a>
                            </td>
                            <td>{{ $contrato->tarea }}</td>
                            <td>{{ $contrato->duracion_horas }} horas</td>
                            <td>{{ date('d/m/Y', strtotime($contrato->fecha_contrato)) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div style="text-align: center; margin-top: 40px; padding: 30px; background: rgba(30, 25, 40, 0.5); border-radius: 8px;">
            <span class="icono-magico" style="font-size: 40px;">🔮</span>
            <h4 style="color: #cbb6ff; margin-top: 15px;">Esta criatura aún no tiene contratos</h4>
            <p style="color: #a9a3cc;">Parece que está disponible para ser contratada</p>
            <a href="{{ route('contratos.create') }}" class="btn-hechizo" style="margin-top: 15px;">
                <span class="icono-magico">✨</span> Crear Contrato
            </a>
        </div>
        @endif
        <div style="display: flex; justify-content: space-between; margin-top: 40px; padding-top: 20px; border-top: 1px solid rgba(212, 175, 55, 0.3);">
            <a href="{{ route('criaturas.index') }}" class="btn-hechizo" style="background: linear-gradient(135deg, #5d6de5, #5b8ff1);">
                <span class="icono-magico">⬅️</span> Volver al Grimorio
            </a>
            <a href="{{ route('contratos.create') }}?criatura_id={{ $criatura->id }}" class="btn-hechizo">
                <span class="icono-magico">📝</span> Contratar esta Criatura
            </a>
        </div>
    </div>
</main>
@endsection