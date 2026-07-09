<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Taekwondo Kyorugi Manager</title>
    <!-- Tailwind CSS (Asegúrate de tener tu directiva de Vite aquí) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-[#EDEDEC] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col font-sans">
    
    {{-- HEADER --}}
    <header class="w-full lg:max-w-5xl max-w-[335px] text-sm mb-6 not-has-[nav]:hidden">
        @if (Route::has('login'))
            <nav class="flex items-center justify-end gap-4">
                @auth
                    <a
                        href="{{ url('/dashboard') }}"
                        class="inline-block px-5 py-1.5 text-[#EDEDEC] border border-[#3E3E3A] hover:border-[#62605b] rounded-sm text-sm font-medium leading-normal transition-colors"
                    >
                        Dashboard
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-block px-5 py-1.5 text-[#EDEDEC] border border-transparent hover:border-[#3E3E3A] rounded-sm text-sm font-medium leading-normal transition-colors"
                    >
                        Iniciar Sesión
                    </a>

                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="inline-block px-5 py-1.5 text-[#EDEDEC] border border-[#3E3E3A] hover:border-[#62605b] rounded-sm text-sm font-medium leading-normal transition-colors">
                            Registrarse
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    {{-- CONTENIDO PRINCIPAL --}}
    <main class="flex flex-col items-center justify-center w-full max-w-5xl mx-auto flex-1 text-center">
        
        {{-- Hero Section --}}
        <div class="mb-12 max-w-3xl mt-8">
            <h1 class="text-4xl lg:text-6xl font-extrabold tracking-tight text-white mb-6">
                Control total para tus torneos de <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-500 to-yellow-500">Taekwondo Kyorugi</span>
            </h1>
            <p class="text-base lg:text-lg text-zinc-400 mb-8 leading-relaxed">
                Automatiza la generación de gráficas, controla los tatamis en tiempo real, gestiona pesajes e importa a tus competidores desde Excel sin complicaciones.
            </p>
            
            @guest
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-3 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-semibold shadow-sm transition-all duration-200">
                        Comenzar ahora
                    </a>
                    <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-3 rounded-lg border border-zinc-700 hover:bg-zinc-800 text-zinc-100 font-semibold transition-all duration-200">
                        Ya tengo cuenta
                    </a>
                </div>
            @endguest
        </div>

        {{-- Features Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full text-left mt-8">
            
            {{-- Card 1: Brackets --}}
            <div class="p-6 rounded-2xl border border-[#3E3E3A] bg-[#111111] shadow-sm hover:border-indigo-500/50 transition-colors">
                <div class="w-10 h-10 rounded-lg bg-indigo-500/10 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Gráficas Automáticas</h3>
                <p class="text-sm text-zinc-400">
                    Generación inteligente de brackets. Distribución automática de competidores según categoría, evitando enfrentamientos de la misma escuela en primera ronda.
                </p>
            </div>

            {{-- Card 2: Tatamis --}}
            <div class="p-6 rounded-2xl border border-[#3E3E3A] bg-[#111111] shadow-sm hover:border-blue-500/50 transition-colors">
                <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Control de Tatamis</h3>
                <p class="text-sm text-zinc-400">
                    Panel de control en tiempo real. Asigna combates a áreas específicas, registra ganadores, penalizaciones (Kyong-go) y controla el flujo del torneo.
                </p>
            </div>

            {{-- Card 3: Validaciones --}}
            <div class="p-6 rounded-2xl border border-[#3E3E3A] bg-[#111111] shadow-sm hover:border-emerald-500/50 transition-colors">
                <div class="w-10 h-10 rounded-lg bg-emerald-500/10 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Gestión y Pesaje</h3>
                <p class="text-sm text-zinc-400">
                    Importación masiva mediante Excel con validación estricta de edad competitiva, peso corporal, género y grado para garantizar peleas justas.
                </p>
            </div>
            
        </div>
    </main>

    {{-- Footer con Créditos --}}
    <footer class="mt-16 w-full text-center text-sm text-zinc-500 leading-relaxed">
        <span class="text-zinc-400 font-medium">Autor NithMoon (Rick.P)</span><br>
        &copy; 2026 Sistema Kyorugi. Desarrollado para la gestión profesional de artes marciales.
    </footer>
</body>
</html>