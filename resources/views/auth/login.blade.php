@extends('layouts.app')

@section('title', 'Iniciar Sesión - MagiDomus')

@section('content')
<main style="max-width: 500px; margin: 80px auto;">
    <div class="carta-magica" style="padding: 40px; text-align: center;">
        <h2 class="texto-magico" style="margin-bottom: 10px;">
            <span class="icono-magico">🔮</span> Acceso al Grimorio
        </h2>
        <p style="color: #cbb6ff; margin-bottom: 30px;">Ingresa tus credenciales mágicas</p>

        <form method="POST" action="{{ route('login') }}" style="text-align: left;">
            @csrf

            <div style="margin-bottom: 20px;">
                <label for="email">Email Mágico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" 
                       class="campo-magico" required autofocus>
                @error('email')
                    <div style="color: #ff6b6b; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 25px;">
                <label for="password">Contraseña Secreta</label>
                <input type="password" id="password" name="password" class="campo-magico" required>
                @error('password')
                    <div style="color: #ff6b6b; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="remember" style="margin-right: 8px;">
                    Recordar mis credenciales
                </label>
            </div>

            <button type="submit" class="btn-hechizo" style="width: 100%; padding: 12px;">
                <span class="icono-magico">✨</span> Iniciar Sesión Mágica
            </button>
        </form>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(212, 175, 55, 0.3);">
            <div style="color: #a9a3cc; font-size: 14px;">
                ¿Nuevo en MagiDomus? 
                <a href="{{ route('register') }}" style="color: #f1d27a; text-decoration: none; margin-left: 5px;">
                    Registra tu Grimorio
                </a>
            </div>
            <div style="margin-top: 10px;">
                <a href="{{ route('password.request') }}" style="color: #cbb6ff; font-size: 13px; text-decoration: none;">
                    ¿Olvidaste tu contraseña mágica?
                </a>
            </div>
        </div>
    </div>
</main>
@endsection
