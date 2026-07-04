@extends('layouts.app')

@section('title', $torneo->nombre)
@section('subtitle', 'Resumen y accesos del torneo')

@section('content')
<div class="space-y-6">
    {{-- Encabezado y Estado del Torneo --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">{{ $torneo->nombre }}</h1>
            <p class="mt-1 text-sm text-zinc-400">Panel central de gestión del evento.</p>
        </div>
        <div>
            <x-status-badge :status="$torneo->estado" class="self-start" />
        </div>
    </div>

    {{-- Grid Principal de Información y Acciones --}}
    <div class="grid gap-6 lg:grid-cols-2">
        
        {{-- Tarjeta: Información General --}}
        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-white">Información general</h2>
            <p class="mt-1 text-sm text-zinc-400">Datos principales del torneo.</p>

            <dl class="mt-6 space-y-4">
                <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                    <dt class="text-sm text-zinc-400">Fecha del Evento</dt>
                    <dd class="text-sm font-semibold text-white">
                        {{ $torneo->fecha_torneo?->format('d \d\e M, Y') ?? 'No programada' }}
                    </dd>
                </div>
                <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                    <dt class="text-sm text-zinc-400">Sede / Gimnasio</dt>
                    <dd class="text-sm font-semibold text-white">{{ $torneo->sede }}</dd>
                </div>
                <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                    <dt class="text-sm text-zinc-400">Ciudad</dt>
                    <dd class="text-sm font-semibold text-white">{{ $torneo->ciudad }}</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="text-sm text-zinc-400">Tarifa por competidor</dt>
                    <dd class="text-sm font-bold text-emerald-400">
                        ${{ number_format($torneo->tarifa_por_competidor, 2) }} <span class="text-xs font-normal text-zinc-500">MXN</span>
                    </dd>
                </div>
            </dl>
        </div>

        {{-- Tarjeta: Acciones Rápidas (Botonera Estilizada) --}}
        <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-white">Acciones rápidas</h2>
            <p class="mt-1 text-sm text-zinc-400">Accede a los módulos operativos del torneo.</p>

            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                
                {{-- Categorías --}}
                <a href="{{ route('torneos.categorias.index', $torneo) }}" class="flex items-center gap-3 rounded-lg border border-zinc-800 bg-zinc-950/40 px-4 py-3 text-sm font-medium text-zinc-200 transition-all duration-200 hover:border-zinc-700 hover:bg-zinc-800 hover:text-white">
                    <div class="flex h-8 w-8 items-center justify-center rounded-md bg-indigo-500/10 text-indigo-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                    </div>
                    Categorías
                </a>

                {{-- Tatamis --}}
                <a href="{{ route('torneos.tatamis.index', $torneo) }}" class="flex items-center gap-3 rounded-lg border border-zinc-800 bg-zinc-950/40 px-4 py-3 text-sm font-medium text-zinc-200 transition-all duration-200 hover:border-zinc-700 hover:bg-zinc-800 hover:text-white">
                    <div class="flex h-8 w-8 items-center justify-center rounded-md bg-amber-500/10 text-amber-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    Tatamis
                </a>

                {{-- Competidores --}}
                <a href="{{ route('torneos.competidores.index', $torneo) }}" class="flex items-center gap-3 rounded-lg border border-zinc-800 bg-zinc-950/40 px-4 py-3 text-sm font-medium text-zinc-200 transition-all duration-200 hover:border-zinc-700 hover:bg-zinc-800 hover:text-white">
                    <div class="flex h-8 w-8 items-center justify-center rounded-md bg-sky-500/10 text-sky-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    Competidores
                </a>

                {{-- Pagos --}}
                <a href="{{ route('pagos.index', ['torneo' => $torneo->id]) }}" class="flex items-center gap-3 rounded-lg border border-zinc-800 bg-zinc-950/40 px-4 py-3 text-sm font-medium text-zinc-200 transition-all duration-200 hover:border-zinc-700 hover:bg-zinc-800 hover:text-white">
                    <div class="flex h-8 w-8 items-center justify-center rounded-md bg-emerald-500/10 text-emerald-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    Pagos
                </a>

                {{-- Importación masiva (Destacado abajo) --}}
                <a href="{{ route('torneos.competidores.importar.form', $torneo) }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-3 text-center text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-600/50 sm:col-span-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Importar competidores desde Excel
                </a>

            </div>
        </div>
    </div>
</div>
@endsection