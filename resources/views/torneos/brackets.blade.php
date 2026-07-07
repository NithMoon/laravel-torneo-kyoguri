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
            <a 
                href="{{ route('check-in.index', ['torneoId' => $categoria->torneo_id, 'categoriaId' => $categoria->id]) }}" 
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-500"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Escanear Participante
            </a>
        </div>
    </div>

    {{-- Condicional de Seguridad --}}
    @if($categoria->brackets()->exists())
        <div class="rounded-xl border border-zinc-800 bg-zinc-900/50 p-6 shadow-sm overflow-x-auto">
            <livewire:bracket-viewer :bracket-id="$categoria->brackets()->first()->id" />
        </div>
    @else
        <div class="rounded-xl border border-dashed border-zinc-800 bg-zinc-900/50 p-12 text-center shadow-sm">
            <svg class="mx-auto h-12 w-12 text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m-10.5 3h12" />
            </svg>
            <h3 class="mt-4 text-sm font-semibold text-zinc-200">Gráfica inexistente</h3>
            <p class="mt-1 text-sm text-zinc-500 mb-4">Aún no hay combates generados para esta división.</p>
            
            <button class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 transition-colors">
                Generar Bracket Automáticamente
            </button>
        </div>
    @endif
</div>
@endsection