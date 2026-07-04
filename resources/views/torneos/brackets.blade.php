@extends('layouts.app')

@section('title', 'Bracket')
@section('subtitle', $categoria->nombre)

@section('content')
<div class="space-y-6">
    {{-- Encabezado Estilizado --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Bracket · {{ $categoria->nombre }}</h1>
            <p class="mt-1 text-sm text-zinc-400">Visualización de combates organizados por ronda en tiempo real.</p>
        </div>
        
        {{-- Botón para regresar al detalle de la categoría --}}
        <a 
            href="{{ route('categorias.show', [$categoria->torneo_id, $categoria->id]) }}" 
            class="inline-flex items-center justify-center gap-2 rounded-lg border border-zinc-800 bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-zinc-300 shadow-sm transition-all duration-200 hover:bg-zinc-800 hover:text-white"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Volver al detalle
        </a>
    </div>

    {{-- Condicional de Seguridad para prevenir errores si el bracket no se ha generado --}}
    @if($categoria->brackets()->exists())
        <div>
            {{-- Inyección de Livewire pasando el ID del primer bracket de la colección --}}
            <livewire:bracket-viewer :bracket-id="$categoria->brackets()->first()->id" />
        </div>
    @else
        <div class="rounded-xl border border-dashed border-zinc-800 bg-zinc-900/50 p-12 text-center shadow-sm">
            <svg class="mx-auto h-12 w-12 text-zinc-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m-10.5 3h12" />
            </svg>
            <h3 class="mt-4 text-sm font-semibold text-zinc-200">Gráfica inexistente</h3>
            <p class="mt-1 text-sm text-zinc-500">El árbol competitivo para esta división deportiva aún no se ha inicializado.</p>
        </div>
    @endif
</div>
@endsection