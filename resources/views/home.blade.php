@extends('layouts.app')

@section('title', 'Dashboard - mKx')

@section('content')
<main class="animacion-entrada" style="display: flex; align-items: center; justify-content: center; min-height: 70vh;">
    <div style="text-align: center; max-width: 800px;">
        <h2 class="texto-magico" style="margin-bottom: 30px;">
            <span class="icono-magico">🏰</span> Bienvenido al Grimorio, {{ Auth::user() ? Auth::user()->name : 'Aprendiz de Mago' }}
        </h2>

        @if(session('mensaje'))
            <div class="alert alert-success brillar" style="margin-bottom: 30px;">
                {{ session('mensaje') }}
            </div>
        @endif

        <div class="carta-magica" style="padding: 60px 40px; margin-bottom: 40px;">
            <div class="icono-magico" style="font-size: 80px; margin-bottom: 30px;">✨</div>
            <h3 style="color: #f7e7c6; margin-bottom: 20px; font-size: 28px;">¡Que la magia esté contigo!</h3>
            <p style="color: #cbb6ff; font-size: 20px; line-height: 1.8; margin-bottom: 30px;">
                En este antiguo grimorio, cada criatura, cada hechizo y cada contrato es un paso más en tu viaje mágico. 
                Que encuentres aquí las bestias más nobles y los acuerdos más sabios.
            </p>
            <div style="border-top: 1px solid rgba(212, 175, 55, 0.3); padding-top: 30px;">
                <p style="color: #a9a3cc; font-size: 18px; font-style: italic;">
                    "La magia no es lo que haces, sino lo que eres." - Anónimo
                </p>
            </div>
        </div>

        <div style="color: #cbb6ff; font-size: 16px;">
            <div class="flotar-suave" style="font-size: 24px; margin-bottom: 10px;">🔮</div>
            <div>Que la magia guíe tus pasos hoy y siempre</div>
            <div style="color: #a9a3cc; margin-top: 10px; font-size: 14px;">
                Último acceso: {{ date('d/m/Y H:i') }}
            </div>
        </div>
    </div>
</main>
@endsection