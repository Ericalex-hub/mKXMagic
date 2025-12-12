@extends('layouts.app')

@section('title', 'Dashboard - MagiDomus')

@section('content')
<main class="animacion-entrada">
    <h2 class="texto-magico" style="text-align: center; margin-bottom: 30px;">
        <span class="icono-magico">🏰</span> Bienvenido al Grimorio, {{ Auth::user() ? Auth::user()->name : 'Aprendiz de Mago' }}
    </h2>

    @if(session('mensaje'))
        <div class="alert alert-success brillar" style="margin-bottom: 30px; text-align: center;">
            {{ session('mensaje') }}
        </div>
    @endif

    <!-- Estadísticas -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div class="carta-magica" style="padding: 20px; text-align: center;">
            <div class="icono-magico" style="font-size: 40px;">🐉</div>
            <div style="font-size: 32px; font-weight: bold; color: #9b5de5; margin: 10px 0;">{{ $totalCriaturas ?? 0 }}</div>
            <div style="color: #cbb6ff;">Criaturas Mágicas</div>
        </div>
        
        <div class="carta-magica" style="padding: 20px; text-align: center;">
            <div class="icono-magico" style="font-size: 40px;">🧙</div>
            <div style="font-size: 32px; font-weight: bold; color: #00bbf9; margin: 10px 0;">{{ $totalMagos ?? 0 }}</div>
            <div style="color: #cbb6ff;">Magos Registrados</div>
        </div>
        
        <div class="carta-magica" style="padding: 20px; text-align: center;">
            <div class="icono-magico" style="font-size: 40px;">📜</div>
            <div style="font-size: 32px; font-weight: bold; color: #f15bb5; margin: 10px 0;">{{ $totalContratos ?? 0 }}</div>
            <div style="color: #cbb6ff;">Contratos Activos</div>
        </div>
        
        <div class="carta-magica" style="padding: 20px; text-align: center;">
            <div class="icono-magico" style="font-size: 40px;">💰</div>
            <div style="font-size: 32px; font-weight: bold; color: #d4af37; margin: 10px 0;">
                {{ number_format($precioPromedio ?? 0, 2) }}
            </div>
            <div style="color: #cbb6ff;">Precio Promedio/h</div>
        </div>
    </div>

    <!-- Últimas Criaturas -->
    @if(isset($ultimasCriaturas) && $ultimasCriaturas->count() > 0)
    <div style="margin-bottom: 40px;">
        <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px;">
            <span class="icono-magico">🐉</span> Criaturas Recientes
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; margin-top: 20px;">
            @foreach($ultimasCriaturas as $criatura)
            <a href="{{ route('criaturas.show', $criatura) }}" 
               style="text-decoration: none; color: inherit;">
                <div class="carta-magica" style="padding: 15px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <strong style="color: #f7e7c6; font-size: 16px;">{{ $criatura->nombre }}</strong>
                        <span style="color: #d4af37; font-weight: bold;">
                            {{ number_format($criatura->precio_hora, 2) }} gal
                        </span>
                    </div>
                    <div style="color: #cbb6ff; font-size: 14px; margin-bottom: 10px;">
                        {{ $criatura->especie_magica }}
                    </div>
                    <div style="font-size: 12px; color: #a9a3cc;">
                        {{ Str::limit($criatura->poderes_especiales, 60) }}
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="{{ route('criaturas.index') }}" class="btn-hechizo">
                <span class="icono-magico">📖</span> Ver Todas las Criaturas
            </a>
        </div>
    </div>
    @endif

    <!-- Acciones Rápidas -->
    <div style="background: rgba(30, 25, 40, 0.9); padding: 25px; border-radius: 10px; margin-top: 30px;">
        <h3 style="color: #f7e7c6; border-bottom: 1px solid rgba(212, 175, 55, 0.4); padding-bottom: 8px; margin-top: 0;">
            <span class="icono-magico">⚡</span> Acciones Rápidas
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
            <a href="{{ route('criaturas.create') }}" class="carta-magica" 
               style="padding: 20px; text-align: center; text-decoration: none; color: inherit;">
                <div class="icono-magico" style="font-size: 30px;">➕</div>
                <div style="font-weight: bold; color: #f7e7c6; margin: 10px 0;">Invocar Criatura</div>
                <div style="color: #cbb6ff; font-size: 14px;">Registra nueva criatura mágica</div>
            </a>
            
            <a href="{{ route('magos.create') }}" class="carta-magica" 
               style="padding: 20px; text-align: center; text-decoration: none; color: inherit;">
                <div class="icono-magico" style="font-size: 30px;">🧙</div>
                <div style="font-weight: bold; color: #f7e7c6; margin: 10px 0;">Registrar Mago</div>
                <div style="color: #cbb6ff; font-size: 14px;">Añade nuevo mago al gremio</div>
            </a>
            
            <a href="{{ route('contratos.create') }}" class="carta-magica" 
               style="padding: 20px; text-align: center; text-decoration: none; color: inherit;">
                <div class="icono-magico" style="font-size: 30px;">📝</div>
                <div style="font-weight: bold; color: #f7e7c6; margin: 10px 0;">Crear Contrato</div>
                <div style="color: #cbb6ff; font-size: 14px;">Establece nuevo acuerdo mágico</div>
            </a>
            
            <a href="{{ route('home.edit') }}" class="carta-magica" 
               style="padding: 20px; text-align: center; text-decoration: none; color: inherit;">
                <div class="icono-magico" style="font-size: 30px;">⚙️</div>
                <div style="font-weight: bold; color: #f7e7c6; margin: 10px 0;">Mi Perfil</div>
                <div style="color: #cbb6ff; font-size: 14px;">Edita tu información personal</div>
            </a>
        </div>
    </div>

    <!-- Mensaje de bienvenida -->
    <div style="text-align: center; margin-top: 40px; padding: 20px; color: #cbb6ff; font-size: 14px;">
        <div class="flotar-suave" style="font-size: 24px; margin-bottom: 10px;">✨</div>
        <div>Que la magia guíe tus contrataciones hoy</div>
        <div style="color: #a9a3cc; margin-top: 5px; font-size: 12px;">
            Último acceso: {{ date('d/m/Y H:i') }}
        </div>
    </div>
</main>
@endsection