<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'mKx') - Sistema de Criaturas Mágicas</title>
    
    <!-- Favicon mágico -->
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🔮</text></svg>">
    
    <!-- Estilos principales -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    
    <!-- Fuentes mágicas -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=MedievalSharp&display=swap" rel="stylesheet">
    
    <!-- Script para logout -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Manejo del logout
            const logoutLink = document.getElementById('logout-link');
            if (logoutLink) {
                logoutLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.getElementById('logout-form').submit();
                });
            }
            
            // Efecto de partículas mágicas al hacer clic en botones
            document.querySelectorAll('.btn-hechizo, button[type="submit"]').forEach(button => {
                button.addEventListener('click', function(e) {
                    const particles = document.createElement('span');
                    particles.innerHTML = '✨';
                    particles.style.position = 'fixed';
                    particles.style.left = e.clientX + 'px';
                    particles.style.top = e.clientY + 'px';
                    particles.style.fontSize = '20px';
                    particles.style.pointerEvents = 'none';
                    particles.style.zIndex = '9999';
                    particles.style.animation = 'floatUp 1.5s ease-out forwards';
                    
                    document.body.appendChild(particles);
                    
                    setTimeout(() => particles.remove(), 1500);
                });
            });
            
            // Crear animación de partículas si no existe
            if (!document.querySelector('#particle-animation')) {
                const style = document.createElement('style');
                style.id = 'particle-animation';
                style.textContent = `
                    @keyframes floatUp {
                        0% { opacity: 1; transform: translateY(0) scale(1); }
                        100% { opacity: 0; transform: translateY(-100px) scale(0.5); }
                    }
                `;
                document.head.appendChild(style);
            }
        });
    </script>
    
    <!-- Estilos adicionales -->
    <style>
        /* Estilos para la navegación mejorada */
        .dropdown-menu {
            display: none;
            position: absolute;
            background: linear-gradient(135deg, #1a1429, #2d1b3d);
            min-width: 200px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.6);
            z-index: 1000;
            border: 1px solid #d4af37;
            border-radius: 8px;
            padding: 10px 0;
        }
        
        .dropdown:hover .dropdown-menu {
            display: block;
        }
        
        .dropdown-item {
            display: block;
            padding: 10px 20px;
            color: #f7e7c6;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover {
            background: rgba(212, 175, 55, 0.2);
            color: #ffe7a3;
            padding-left: 25px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                gap: 10px;
            }
            
            .dropdown-menu {
                position: static;
                display: none;
                width: 100%;
            }
            
            .dropdown.active .dropdown-menu {
                display: block;
            }
            
            index {
                margin: 20px auto;
                padding: 15px;
                height: auto;
            }
        }
        
        /* Efecto de brillo para elementos activos */
        .nav-active {
            background: rgba(155, 93, 229, 0.3);
            border-color: #9b5de5;
            box-shadow: 0 0 10px rgba(155, 93, 229, 0.5);
        }
        
        /* Notificaciones */
        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ff6b6b;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: brillo-magico 1s infinite alternate;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Fondo con partículas mágicas -->
    <div class="particulas" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; pointer-events: none; z-index: -1;"></div>
    
    <!-- Navegación principal -->
    <nav>
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 0 20px;">
            <h1 class="texto-magico" style="margin: 0; padding: 15px 0;">
                <span class="icono-magico">🔮</span> mKx
                <span style="display: block; font-size: 14px; color: #cbb6ff; font-weight: normal; margin-top: 5px;">
                    Sistema de Criaturas Mágicas Domésticas
                </span>
            </h1>
            
            <!-- Indicador de estado mágico -->
            <div style="font-size: 12px; color: #cbb6ff; text-align: right;">
                <div>Fase Lunar: {{ ['Nueva', 'Creciente', 'Llena', 'Menguante'][date('d') % 4] }}</div>
                <div>Maná: {{ rand(75, 100) }}%</div>
            </div>
        </div>
        
        <ul>
            <li>
                <a href="{{ route('index') }}" class="{{ request()->routeIs('index') ? 'nav-active' : '' }}">
                    <span class="icono-magico">🏠</span> Inicio
                </a>
            </li>
            <li>
                <a href="{{ route('criaturas.index') }}" class="{{ request()->routeIs('criaturas*') ? 'nav-active' : '' }}">
                    <span class="icono-magico">🐉</span> Criaturas
                </a>
            </li>
            <li>
                <a href="{{ route('magos.index') }}" class="{{ request()->routeIs('magos*') ? 'nav-active' : '' }}">
                    <span class="icono-magico">🧙</span> Magos
                </a>
            </li>
            <li>
                <a href="{{ route('contratos.index') }}" class="{{ request()->routeIs('contratos*') ? 'nav-active' : '' }}">
                    <span class="icono-magico">📜</span> Contratos
                </a>
            </li>
            <li>
                <a href="{{ route('habilidades.index') }}" class="{{ request()->routeIs('habilidades*') ? 'nav-active' : '' }}">
                    <span class="icono-magico">✨</span> Habilidades
                </a>
            </li>
            <li>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'nav-active' : '' }}">
                    <span class="icono-magico">📖</span> Acerca de
                </a>
            </li>
            
            <!-- Autenticación -->
            @guest
                <li>
                    <a href="{{ route('login') }}" class="btn-hechizo" style="padding: 8px 20px; font-size: 14px;">
                        <span class="icono-magico">🔑</span> Iniciar Sesión
                    </a>
                </li>
                <li>
                    <a href="{{ route('register') }}" class="btn-hechizo" 
                       style="padding: 8px 20px; font-size: 14px; background: linear-gradient(135deg, #5d6de5, #5b8ff1);">
                        <span class="icono-magico">📝</span> Registrarse
                    </a>
                </li>
            @else
                <!-- Menú desplegable del usuario -->
                <li class="dropdown" style="position: relative;">
                    <a href="#" style="display: flex; align-items: center; gap: 8px;">
                        <span class="icono-magico">👤</span>
                        <span>{{ Auth::user()->name }}</span>
                        @if(!Auth::user()->email_verified_at)
                            <span class="notification-badge" title="Email no verificado">!</span>
                        @endif
                    </a>
                    <div class="dropdown-menu">
                        <a href="{{ route('dashboard') }}" class="dropdown-item">
                            <span class="icono-magico">🏰</span> Dashboard
                        </a>
                        <a href="{{ route('home.edit') }}" class="dropdown-item">
                            <span class="icono-magico">⚙️</span> Mi Perfil
                        </a>
                        @if(Auth::user()->role === 'admin')
                        <div class="dropdown-item" style="color: #d4af37; font-weight: bold;">
                            <span class="icono-magico">👑</span> Administrador
                        </div>
                        @endif
                        <div class="dropdown-divider" style="height: 1px; background: rgba(212, 175, 55, 0.3); margin: 10px 0;"></div>
                        <a href="#" id="logout-link" class="dropdown-item">
                            <span class="icono-magico">🚪</span> Cerrar Sesión
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </li>
            @endguest
        </ul>
    </nav>

    <!-- Mensajes flash -->
    @if(session('mensaje'))
        <div style="max-width: 1100px; margin: 20px auto 0 auto;">
            <div class="alert alert-success brillar" style="text-align: center;">
                {{ session('mensaje') }}
            </div>
        </div>
    @endif
    
    @if(session('error'))
        <div style="max-width: 1100px; margin: 20px auto 0 auto;">
            <div class="alert alert-error brillar" style="text-align: center;">
                {{ session('error') }}
            </div>
        </div>
    @endif
    
    @if($errors->any())
        <div style="max-width: 1100px; margin: 20px auto 0 auto;">
            <div class="alert alert-error" style="animation: brillo-magico 1s infinite alternate;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Contenido principal -->
    <index>
        @yield('content')
    </index>

    <!-- Footer -->
    <footer>
        <div style="max-width: 1100px; margin: 0 auto; padding: 20px; text-align: center;">
            <p style="color: #b9b3d9; margin-bottom: 10px;">
                &copy; {{ date('Y') }} mKx - Sistema de Contratación de Criaturas Mágicas Domésticas
            </p>
            <div style="display: flex; justify-content: center; gap: 20px; font-size: 12px; color: #8a7ca3;">
                <span>
                    <span class="icono-magico">📚</span> 
                    La mágia siempre anda con los más valientes.
                </span>
                <span>|</span>
                <span>
                    <span class="icono-magico">⚡</span> 
                    mKx {{ app()->version() }}
                </span>
                <span>|</span>
                <span>
                    <span class="icono-magico">👥</span> 
                    {{ \App\Models\User::count() ?? 0 }} magos registrados
                </span>
            </div>
            
            <!-- Botón para volver arriba -->
            <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
                    class="btn-hechizo" 
                    style="margin-top: 20px; padding: 8px 20px; font-size: 12px;">
                <span class="icono-magico">⬆️</span> Volver al Cielo
            </button>
        </div>
    </footer>

    <!-- Scripts adicionales -->
    <script>
        // Hacer dropdowns responsive
        document.addEventListener('DOMContentLoaded', function() {
            const dropdowns = document.querySelectorAll('.dropdown');
            
            dropdowns.forEach(dropdown => {
                if (window.innerWidth <= 768) {
                    const link = dropdown.querySelector('a');
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        dropdown.classList.toggle('active');
                    });
                }
            });
            
            // Cerrar dropdowns al hacer clic fuera
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    dropdowns.forEach(dropdown => {
                        dropdown.classList.remove('active');
                    });
                }
            });
            
            // Efecto de escritura mágica para títulos
            const magicTitles = document.querySelectorAll('.texto-magico');
            magicTitles.forEach(title => {
                title.style.animation = 'brillo-magico 3s infinite alternate';
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>