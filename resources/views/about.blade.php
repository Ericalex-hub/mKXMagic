@extends('layouts.app')

@section('title', 'Acerca de - MagiDomus')

@section('content')
<main class="animacion-entrada" style="display: flex; align-items: center; justify-content: center; min-height: 70vh;">
    <div style="text-align: center; max-width: 800px;">
        <h2 class="texto-magico" style="margin-bottom: 30px;">
            <span class="icono-magico">📖</span> El Misterio de la Magia
        </h2>

        <div class="carta-magica" style="padding: 60px 40px; margin-bottom: 40px;">
            <div class="icono-magico" style="font-size: 80px; margin-bottom: 30px;">✨</div>
            <h3 style="color: #f7e7c6; margin-bottom: 20px; font-size: 28px;">En un mundo de posibilidades infinitas</h3>
            <p style="color: #cbb6ff; font-size: 20px; line-height: 1.8; margin-bottom: 30px;">
                Cada criatura mágica, cada hechizo y cada encuentro extraordinario nos recuerda 
                que hay más en este mundo de lo que nuestros ojos pueden ver y nuestras mentes pueden comprender.
            </p>
            <div style="border-top: 1px solid rgba(212, 175, 55, 0.3); padding-top: 30px;">
                <p style="color: #a9a3cc; font-size: 18px; font-style: italic;">
                    "No busques la magia en lugares lejanos; está dentro de ti, esperando ser descubierta." - Anónimo
                </p>
            </div>
        </div>

        <div style="text-align: center; margin-top: 40px;">
            <a href="{{ route('home') }}" class="btn-hechizo">
                <span class="icono-magico">🏠</span> Volver al Grimorio
            </a>
        </div>
    </div>
</main>
@endsection