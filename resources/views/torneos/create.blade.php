@extends('layouts.app')

@section('title', 'Crear torneo')
@section('subtitle', 'Registra un nuevo evento en la plataforma')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    {{-- Encabezado --}}
    <div>
        <h1 class="text-2xl font-bold text-white">Crear torneo</h1>
        <p class="mt-1 text-sm text-zinc-400">Completa la información básica para inicializar el evento.</p>
    </div>

    {{-- Formulario Estilizado en Dark Mode --}}
    <form action="{{ route('torneos.store') }}" method="POST" class="space-y-5 rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-sm">
        @csrf

        {{-- Nombre del Torneo --}}
        <div>
            <label for="nombre" class="mb-1.5 block text-sm font-medium text-zinc-300">Nombre del torneo</label>
            <input 
                id="nombre" 
                name="nombre" 
                value="{{ old('nombre') }}" 
                class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-3 py-2.5 text-sm text-white placeholder-zinc-600 shadow-sm transition-all duration-200 focus:border-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-800" 
                placeholder="Ej. Campeonato Nacional 2026" 
                required
            >
            @error('nombre')
                <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Fecha del Torneo --}}
        <div>
            <label for="fecha_torneo" class="mb-1.5 block text-sm font-medium text-zinc-300">Fecha del torneo</label>
            <input 
                id="fecha_torneo" 
                name="fecha_torneo" 
                type="date" 
                value="{{ old('fecha_torneo') }}" 
                class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-3 py-2.5 text-sm text-white shadow-sm transition-all duration-200 focus:border-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-800" 
                required
            >
            @error('fecha_torneo')
                <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Sede y Ciudad --}}
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="sede" class="mb-1.5 block text-sm font-medium text-zinc-300">Sede</label>
                <input 
                    id="sede" 
                    name="sede" 
                    value="{{ old('sede') }}" 
                    class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-3 py-2.5 text-sm text-white placeholder-zinc-600 shadow-sm transition-all duration-200 focus:border-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-800" 
                    placeholder="Gimnasio Olímpico" 
                    required
                >
                @error('sede')
                    <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="ciudad" class="mb-1.5 block text-sm font-medium text-zinc-300">Ciudad</label>
                <input 
                    id="ciudad" 
                    name="ciudad" 
                    value="{{ old('ciudad') }}" 
                    class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-3 py-2.5 text-sm text-white placeholder-zinc-600 shadow-sm transition-all duration-200 focus:border-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-800" 
                    placeholder="Ciudad de México" 
                    required
                >
                @error('ciudad')
                    <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Tarifa --}}
        <div>
            <label for="tarifa_por_competidor" class="mb-1.5 block text-sm font-medium text-zinc-300">Tarifa por competidor</label>
            <div class="relative mt-1 rounded-lg shadow-sm">
                <input 
                    id="tarifa_por_competidor" 
                    name="tarifa_por_competidor" 
                    type="number" 
                    step="0.01" 
                    value="{{ old('tarifa_por_competidor') }}" 
                    class="w-full rounded-lg border border-zinc-800 bg-zinc-950 px-3 py-2.5 text-sm text-white placeholder-zinc-600 shadow-sm transition-all duration-200 focus:border-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-800" 
                    placeholder="0.00" 
                    required
                >
            </div>
            @error('tarifa_por_competidor')
                <p class="mt-1.5 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Acciones del Formulario --}}
        <div class="flex flex-col-reverse gap-3 border-t border-zinc-800 pt-5 sm:flex-row sm:justify-end">
            <a 
                href="{{ route('torneos.index') }}" 
                class="inline-flex items-center justify-center rounded-lg border border-zinc-800 bg-zinc-900 px-4 py-2.5 text-sm font-medium text-zinc-400 transition-all duration-200 hover:bg-zinc-800 hover:text-white"
            >
                Cancelar
            </a>
            <button 
                type="submit" 
                class="inline-flex items-center justify-center rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-zinc-950 transition-all duration-200 hover:bg-zinc-200"
            >
                Guardar torneo
            </button>
        </div>
    </form>
</div>
@endsection