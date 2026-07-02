<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Torneo Kyrougi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-100 text-slate-800">
    <nav class="bg-slate-900 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="font-semibold">Kyrougi</a>
            <div class="flex gap-4 items-center">
                @auth
                    <a href="{{ route('torneos.index') }}" class="text-sm">Torneos</a>
                    <livewire:notificaciones-bell />
                    <span class="text-sm">{{ auth()->user()->rol }}</span>
                @endauth
            </div>
        </div>
    </nav>
    <main class="container mx-auto p-6">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
    @livewireScripts
</body>
</html>
