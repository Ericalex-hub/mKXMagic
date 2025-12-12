@extends('layouts.app')

@section('title', 'Registro - MagiDomus')

@section('content')
<main style="max-width: 500px; margin: 80px auto;">
    <div class="carta-magica" style="padding: 40px; text-align: center;">
        <h2 class="texto-magico" style="margin-bottom: 10px;">
            <span class="icono-magico">📜</span> Registro en el Grimorio
        </h2>
        <p style="color: #cbb6ff; margin-bottom: 30px;">Crea tu cuenta de mago aprendiz</p>

        <form method="POST" action="{{ route('register') }}" style="text-align: left;">
            @csrf

            <div style="margin-bottom: 20px;">
                <label for="name">Nombre del Mago</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" 
                       class="campo-magico" required autofocus>
                @error('name')
                    <div style="color: #ff6b6b; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="email">Email Mágico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" 
                       class="campo-magico" required>
                @error('email')
                    <div style="color: #ff6b6b; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="password">Contraseña Secreta</label>
                <input type="password" id="password" name="password" class="campo-magico" required>
                @error('password')
                    <div style="color: #ff6b6b; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 25px;">
                <label for="password_confirmation">Confirmar Contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation" 
                       class="campo-magico" required>
            </div>

            <button type="submit" class="btn-hechizo" style="width: 100%; padding: 12px;">
                <span class="icono-magico">✨</span> Registrar Grimorio
            </button>
        </form>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(212, 175, 55, 0.3); text-align: center;">
            <div style="color: #a9a3cc; font-size: 14px;">
                ¿Ya tienes un grimorio? 
                <a href="{{ route('login') }}" style="color: #f1d27a; text-decoration: none; margin-left: 5px;">
                    Accede aquí
                </a>
            </div>
        </div>
    </div>
</main>
@endsection