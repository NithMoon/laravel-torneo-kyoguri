<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel') · Kyrougi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-zinc-950 text-slate-100 antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        {{-- Overlay móvil --}}
        <div
            x-show="sidebarOpen"
            x-transition:enter="transition-opacity ease-linear duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-zinc-950/60 lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-zinc-800 bg-zinc-900 transition-transform duration-200 ease-in-out lg:static lg:translate-x-0"
        >
            <div class="flex h-16 shrink-0 items-center gap-3 border-b border-zinc-800 px-6">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-sm font-bold text-white shadow-sm">
                    K
                </div>
                <div>
                    <p class="text-sm font-bold text-white">Kyrougi</p>
                    <p class="text-xs text-zinc-400">Gestión de torneos</p>
                </div>
            </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
            <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Principal</p>

            {{-- Dashboard --}}
            <a
                href="{{ route('dashboard') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-sm' : 'text-zinc-300 hover:bg-zinc-800 hover:text-white' }}"
            >
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
                Dashboard
            </a>

            {{-- Torneos (Lista Global) --}}
            <a
                href="{{ route('torneos.index') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('torneos.index') || request()->routeIs('torneos.create') ? 'bg-indigo-600 text-white shadow-sm' : 'text-zinc-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0" />
                </svg>
                Torneos
            </a>
            {{-- Instituciones (Solo Visible para Admin u Organizador) --}}
            @if(auth()->check() && in_array(auth()->user()->rol, ['admin', 'organizador']))
                <a
                    href="{{ route('instituciones.index') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('instituciones.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-zinc-300 hover:bg-zinc-800 hover:text-white' }}"
                >
                    {{-- Icono de Escuela/Edificio institucional --}}
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                    </svg>
                    Instituciones
                </a>
            @endif

            {{-- MENÚ CONTEXTUAL DE TORNEO (Con validación estricta de parámetro) --}}
            @php
                // Buscamos si hay un torneo explícito en la ruta o en una variable de la vista
                $currentTorneo = request()->route('torneo') ?? ($torneo ?? null);
                // Extraemos el ID resolviendo si es un objeto o un string/entero
                $currentTorneoId = is_object($currentTorneo) ? $currentTorneo->id : $currentTorneo;
            @endphp

            {{-- SOLO si el ID existe, no está vacío y es numérico/válido, mostramos el menú --}}
            @if($currentTorneoId)
                <div class="mt-4 pt-4 border-t border-zinc-800/60 space-y-1">
                    <p class="mb-2 px-3 text-[10px] font-bold uppercase tracking-widest text-indigo-400">Torneo Actual</p>
                    
                    <a href="{{ route('torneos.show', $currentTorneoId) }}" 
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-medium transition-all {{ request()->routeIs('torneos.show') ? 'text-white bg-zinc-800 font-semibold' : 'text-zinc-400 hover:bg-zinc-800/50 hover:text-white' }}">
                        <div class="w-1.5 h-1.5 rounded-full bg-indigo-500"></div>
                        Vista General
                    </a>

                    <a href="{{ route('torneos.categorias.index', $currentTorneoId) }}" 
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-medium transition-all {{ request()->routeIs('*categorias.*') ? 'text-white bg-zinc-800 font-semibold' : 'text-zinc-400 hover:bg-zinc-800/50 hover:text-white' }}">
                        <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('*categorias.*') ? 'bg-amber-400 animate-pulse' : 'bg-zinc-600' }}"></div>
                        Categorías
                    </a>

                    <a href="{{ route('torneos.competidores.index', $currentTorneoId) }}" 
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-medium transition-all {{ request()->routeIs('*competidores.*') ? 'text-white bg-zinc-800 font-semibold' : 'text-zinc-400 hover:bg-zinc-800/50 hover:text-white' }}">
                        <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('*competidores.*') ? 'bg-emerald-400 animate-pulse' : 'bg-zinc-600' }}"></div>
                        Competidores
                    </a>

                    <a href="{{ route('torneos.tatamis.index', $currentTorneoId) }}" 
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-xs font-medium transition-all {{ request()->routeIs('*tatamis.*') ? 'text-white bg-zinc-800 font-semibold' : 'text-zinc-400 hover:bg-zinc-800/50 hover:text-white' }}">
                        <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('*tatamis.*') ? 'bg-red-400 animate-pulse' : 'bg-zinc-600' }}"></div>
                        Áreas / Tatamis
                    </a>
                </div>
            @endif

            <p class="mb-2 mt-6 px-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Finanzas</p>

            {{-- CORRECCIÓN: Enlace de pagos inteligente --}}
            <a
                href="{{ $currentTorneoId ? route('pagos.index', $currentTorneoId) : route('torneos.index') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('pagos.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-zinc-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                </svg>
                Pagos
            </a>

            <p class="mb-2 mt-6 px-3 text-xs font-semibold uppercase tracking-wider text-zinc-500">Cuenta</p>

            {{-- Configuración --}}
            <a
                href="{{ route('settings.profile') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-all duration-200 {{ request()->routeIs('settings.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-zinc-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Configuración
            </a>
        </nav>

            @auth
                <div class="border-t border-zinc-800 p-4">
                    <div class="flex items-center gap-3 rounded-lg bg-zinc-800/60 px-3 py-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-600 text-sm font-bold text-white">
                            {{ auth()->user()->initials() }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs capitalize text-zinc-400">{{ auth()->user()->rol }}</p>
                        </div>
                    </div>
                </div>
            @endauth
        </aside>

        {{-- Área principal --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center gap-4 border-b border-zinc-800 bg-zinc-900 px-4 shadow-sm sm:px-6 lg:px-8">
                <button
                    type="button"
                    @click="sidebarOpen = true"
                    class="inline-flex items-center justify-center rounded-lg p-2 text-zinc-400 transition-all duration-200 hover:bg-zinc-800 hover:text-white lg:hidden"
                    aria-label="Abrir menú"
                >
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <div class="hidden min-w-0 flex-1 lg:block">
                    <p class="truncate text-sm font-semibold text-white">@yield('title', 'Panel de control')</p>
                    @hasSection('subtitle')
                        <p class="truncate text-xs text-zinc-400">@yield('subtitle')</p>
                    @endif
                </div>

                <div class="ml-auto flex items-center gap-2 sm:gap-3">
                    @auth
                        <livewire:notificaciones-bell />

                        <div class="hidden h-8 w-px bg-zinc-800 sm:block"></div>

                        <div class="hidden items-center gap-3 sm:flex">
                            <div class="text-right">
                                <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                                <p class="text-xs capitalize text-zinc-400">{{ auth()->user()->rol }}</p>
                            </div>
                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-zinc-800 text-sm font-bold text-indigo-400 border border-zinc-700">
                                {{ auth()->user()->initials() }}
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                            @csrf
                            <button
                                type="submit"
                                class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-700 hover:text-white"
                            >
                                Salir
                            </button>
                        </form>
                    @endauth
                </div>
            </header>

            {{-- Contenido --}}
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-green-900 bg-green-950/50 px-4 py-3 text-sm text-green-400 shadow-sm" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-xl border border-red-900 bg-red-950/50 px-4 py-3 text-sm text-red-400 shadow-sm" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>