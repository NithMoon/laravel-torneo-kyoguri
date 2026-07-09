@extends('layouts.app')

@section('title', 'Bracket')
@section('subtitle', $categoria->nombre)

@section('content')
<div class="space-y-6">
    {{-- Encabezado Estilizado --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Bracket · {{ $categoria->nombre }}</h1>
            <p class="mt-1 text-sm text-zinc-400">Gestión de combates, resultados y asignación de tatamis.</p>
        </div>
        
        <div class="flex items-center gap-3">
            {{-- Botón para regresar --}}
            <a 
                href="{{ route('categorias.show', [$categoria->torneo_id, $categoria->id]) }}" 
                class="inline-flex items-center justify-center gap-2 rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-sm font-semibold text-zinc-300 shadow-sm transition-all duration-200 hover:bg-zinc-700 hover:text-white"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Volver
            </a>

            {{-- Botón para gestionar participantes: apunta a la ruta que configuramos --}}
            @php
                // Evaluamos dinámicamente si el bracket actual o seleccionado está finalizado
                $isBracketFinalizado = isset($bracketSeleccionado) && $bracketSeleccionado->estado === 'finalizado';
            @endphp

            @if($isBracketFinalizado)
                {{-- Botón bloqueado cuando el bracket está finalizado --}}
                <span 
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-400 opacity-50 cursor-not-allowed shadow-none"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Escanear Participantes
                </span>
            @else
                {{-- Botón activo normal --}}
                <a 
                    href="{{ route('check-in.index', ['torneoId' => $categoria->torneo_id, 'categoriaId' => $categoria->id]) }}" 
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-500"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Escanear Participantes
                </a>
            @endif
        </div>
    </div>

    {{-- Condicional de Seguridad --}}
    @if($categoria->brackets()->exists())
        {{-- Contenedor principal del Dashboard interactivo en tiempo real --}}
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            
            {{-- Columna del Visor del Árbol (Ocupa 3/4 de la pantalla) --}}
            <div class="lg:col-span-3 rounded-xl border border-zinc-800 bg-zinc-900/50 p-6 shadow-sm overflow-x-auto">
                <livewire:bracket-viewer :bracket-id="$categoria->brackets()->first()->id" />
            </div>

            {{-- Columna de Monitoreo de Tatamis en Vivo (Ocupa 1/4 de la pantalla) --}}
            {{-- Aquí puedes incluir un componente dedicado con wire:poll para refrescar combates --}}
            <div class="space-y-4">
                <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-4">
                    <h3 class="text-sm font-semibold text-white mb-3 flex items-center gap-2">
                        <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        En Desarrollo
                    </h3>
                    {{-- Lista de combates activos en los diferentes tatamis de esta categoría --}}
                    <p class="text-xs text-zinc-500">Monitoreando la actividad de los tatamis asignados...</p>
                </div>
            </div>
        </div>
    @else
        {{-- Formulario o componente interactivo de generación rápida --}}
        <form action="{{ route('brackets.generar', [$categoria->torneo_id, $categoria->id]) }}" method="POST">
            @csrf
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 transition-colors">
                Generar Bracket Automáticamente
            </button>
        </form>
    @endif    
</div>
@endsection