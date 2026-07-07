@extends('layouts.app')

@section('title', $categoria->nombre)
@section('subtitle', 'Detalle de categoría')

@section('content')
<div class="space-y-6">
    {{-- Encabezado y Acción Principal --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">{{ $categoria->nombre }}</h1>
            <p class="mt-1 text-sm text-zinc-400">Información detallada de la división competitiva.</p>
        </div>
        
        {{-- Botonera de Acciones --}}
        <div class="flex items-center gap-3">
            {{-- BOTÓN AGREGADO: Regresar al Index de Categorías --}}
            <a
                href="{{ route('torneos.categorias.index', $categoria->torneo_id) }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-zinc-300 shadow-sm transition-all duration-200 hover:bg-zinc-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-zinc-700"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Regresar
            </a>

            {{-- Botón Brackets --}}
            <a
                href="{{ route('torneos.brackets', [$categoria->torneo_id, $categoria->id]) }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-600/50"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.5l-7.5-7.5 7.5-7.5M21 19.5L13.5 12 21 4.5" />
                </svg>
                Brackets 
            </a>
        </div>
    </div>

    {{-- Tarjeta de Parámetros de la Categoría --}}
    <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-sm">
        <dl class="grid gap-6 sm:grid-cols-3">
            
            {{-- Género --}}
            <div class="border-b border-zinc-850 pb-4 sm:border-b-0 sm:pb-0">
                <dt class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Género / Sexo</dt>
                <dd class="mt-2 inline-flex items-center gap-1.5 text-base font-bold capitalize text-white">
                    {{-- CORRECCIÓN: Adaptado a la estructura de 'M' y 'F' en BD --}}
                    @if($categoria->sexo === 'M')
                        <span class="text-sky-400">♂</span> <span class="text-sm font-normal text-zinc-300">Masculino</span>
                    @elseif($categoria->sexo === 'F')
                        <span class="text-pink-400">♀</span> <span class="text-sm font-normal text-zinc-300">Femenino</span>
                    @else
                        <span class="text-zinc-400">⚥</span> <span class="text-sm font-normal text-zinc-300">Mixto</span>
                    @endif
                </dd>
            </div>
            
            {{-- Peso Mínimo --}}
            <div class="border-b border-zinc-850 pb-4 sm:border-b-0 sm:pb-0">
                <dt class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Límite Inferior</dt>
                <dd class="mt-2 text-base font-bold text-white">
                    {{ $categoria->peso_min }} <span class="text-xs font-medium text-zinc-500">kg</span>
                </dd>
            </div>
            
            {{-- Peso Máximo --}}
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Límite Máximo</dt>
                <dd class="mt-2 text-base font-bold text-emerald-400">
                    {{ $categoria->peso_max }} <span class="text-xs font-medium text-zinc-500">kg</span>
                </dd>
            </div>

        </dl>
    </div>

    {{-- Separador Visual --}}
    <div class="border-t border-zinc-800 my-6"></div>

    {{-- Inyección Automática del Visor de Brackets Reactivo --}}
    <div>
        <div class="mb-4">
            <h3 class="text-lg font-bold text-white">Gráfica de Combates (Bracket)</h3>
        </div>
        
        {{-- Evaluamos usando el conteo o existencia de la colección "brackets" --}}
        @if($categoria->brackets && $categoria->brackets->isNotEmpty())
            <p class="text-xs text-zinc-400 mb-4">Actualización en tiempo real cada 3 segundos.</p>
            {{-- Extraemos el primer ID de la colección de forma segura --}}
            <livewire:bracket-viewer :bracketId="$categoria->brackets->first()->id" />
        @else
            {{-- Mensaje si no se ha inicializado el generador --}}
            <div class="rounded-xl border border-dashed border-zinc-800 bg-zinc-900/50 p-6 text-center">
                <p class="text-sm text-zinc-500">El bracket para esta categoría aún no ha sido generado o el torneo no ha iniciado.</p>
            </div>
        @endif
    </div>
</div>
@endsection