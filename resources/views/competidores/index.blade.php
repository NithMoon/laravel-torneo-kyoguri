@extends('layouts.app')

@section('title', 'Competidores')
@section('subtitle', 'Listado general de inscritos')

@section('content')
<div class="space-y-6">
    {{-- Encabezado y Acciones Principales --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Competidores</h1>
            <p class="mt-1 text-sm text-zinc-400">Gestiona los atletas inscritos, estatus de pago y control de báscula.</p>
        </div>
        <div class="flex items-center gap-2">
            {{-- Enlace a la vista de Importar --}}
            <a href="{{ route('torneos.competidores.importar.form', $torneo) }}" class="inline-flex items-center justify-center rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-zinc-300 shadow-sm transition-all duration-200 hover:bg-zinc-700 hover:text-white">
                <svg class="h-4 w-4 mr-2 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Importar Excel
            </a>
        </div>
    </div>

    {{-- Tabla de Competidores --}}
    <div class="overflow-hidden rounded-xl border border-zinc-800 bg-zinc-900 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-800">
                <thead class="bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Competidor</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Institución / Escuela</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Categoría asignada</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-zinc-400">Estatus Báscula</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-zinc-400">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 bg-zinc-900/20">
                    @forelse ($competidores as $competidor)
                        {{-- Inicializamos Alpine para el modal de detalles por fila --}}
                        <tr x-data="{ openDetailModal: false }" class="transition-colors duration-200 hover:bg-zinc-800/40">
                            
                            {{-- Nombre Completo, Sexo y Edad Dinámica --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-semibold text-white">
                                        {{ $competidor->nombre_completo }}
                                    </span>
                                    <div class="flex items-center gap-2 mt-0.5 text-xs text-zinc-400">
                                        <span class="uppercase font-medium text-zinc-500">{{ $competidor->sexo }}</span>
                                        <span>•</span>
                                        <span>{{ $competidor->edad_en_torneo }} años</span>
                                        <span>•</span>
                                        <span class="text-indigo-400">{{ $competidor->nivel_grado }}</span>
                                    </div>
                                </div>
                            </td>

                            {{-- Institución / Escuela --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-300">
                                {{ $competidor->institucion->nombre ?? 'Sin Institución' }}
                            </td>

                            {{-- Categoría y Peso Registrado --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm">
                                <div class="flex flex-col">
                                    <span class="text-zinc-200 font-medium">{{ $competidor->categoria->nombre ?? 'No asignada' }}</span>
                                    <span class="text-xs text-zinc-500">Peso inscrito: {{ $competidor->peso_registrado }} kg</span>
                                </div>
                            </td>

                            {{-- Estatus Check-In Báscula --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center text-sm">
                                @if($competidor->checked_in)
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-400 border border-emerald-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        Aprobado ({{ $competidor->peso_oficial }} kg)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-amber-500/10 px-2.5 py-1 text-xs font-medium text-amber-400 border border-amber-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                        Pendiente
                                    </span>
                                @endif
                            </td>

                            {{-- Acciones --}}
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Botón para ver detalles y QR --}}
                                    <button 
                                        type="button" 
                                        @click="openDetailModal = true" 
                                        class="inline-flex items-center rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-1.5 text-xs font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-700 hover:text-white"
                                        title="Ver Credencial QR / Detalles"
                                    >
                                        <svg class="h-4 w-4 mr-1 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m0 11v1m4-6h1m-11 0h1m3-4a4 4 0 11-8 0 4 4 0 018 0zm0 0v-1a1 1 0 00-1-1H9a1 1 0 00-1 1v1m3 12a1 1 0 01-1 1H9a1 1 0 01-1-1v-1h3v1z" />
                                        </svg>
                                        Perfil / QR
                                    </button>
                                </div>

                                {{-- MODAL DE DETALLES Y QR COMPLETO --}}
                                <template x-teleport="body">
                                    <div x-show="openDetailModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" x-cloak>
                                        <div x-show="openDetailModal" x-transition.opacity class="fixed inset-0 bg-zinc-950/70 backdrop-blur-sm" @click="openDetailModal = false"></div>
                                        
                                        <div x-show="openDetailModal" x-transition.scale.95 class="relative w-full max-w-md rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-xl text-left text-zinc-300">
                                            {{-- Cabecera Modal --}}
                                            <div class="flex items-center justify-between border-b border-zinc-800 pb-3 mb-4">
                                                <h3 class="text-lg font-bold text-white">Ficha del Atleta</h3>
                                                <button @click="openDetailModal = false" class="text-zinc-400 hover:text-white">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>

                                            {{-- Contenido de la Ficha --}}
                                            <div class="space-y-4">
                                                {{-- QR Imagen --}}
                                                <div class="flex justify-center bg-white p-4 rounded-lg max-w-[200px] mx-auto border border-zinc-800 shadow-inner">
                                                    @if($competidor->qr_imagen_path)
                                                        <img src="{{ asset('storage/' . $competidor->qr_imagen_path) }}" alt="Código QR Competidor" class="w-full h-auto">
                                                    @else
                                                        <span class="text-xs text-zinc-500 text-center">QR no generado</span>
                                                    @endif
                                                </div>

                                                {{-- Datos de Perfil --}}
                                                <div class="space-y-2 text-sm border-t border-zinc-800 pt-3">
                                                    <p><strong class="text-white">Nombre:</strong> {{ $competidor->nombre_completo }}</p>
                                                    <p><strong class="text-white">Escuela:</strong> {{ $competidor->institucion->nombre ?? 'Sin asignar' }}</p>
                                                    <p><strong class="text-white">Grado / Cinta:</strong> {{ $competidor->nivel_grado }}</p>
                                                    <p><strong class="text-white">Categoría:</strong> {{ $competidor->categoria->nombre ?? 'Sin categoría' }}</p>
                                                    
                                                    <div class="grid grid-cols-2 gap-2 bg-zinc-950/40 p-2.5 rounded-lg border border-zinc-800/60 mt-3">
                                                        <div>
                                                            <span class="block text-xs text-zinc-500">Peso Inscrito</span>
                                                            <span class="text-sm font-semibold text-white">{{ $competidor->peso_registrado }} kg</span>
                                                        </div>
                                                        <div>
                                                            <span class="block text-xs text-zinc-500">Peso en Báscula</span>
                                                            <span class="text-sm font-semibold text-emerald-400">
                                                                {{ $competidor->peso_oficial ? $competidor->peso_oficial . ' kg' : 'N/A' }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Botonera Cierre --}}
                                            <div class="flex items-center justify-end border-t border-zinc-800 pt-4 mt-6">
                                                <button type="button" @click="openDetailModal = false" class="rounded-lg bg-zinc-800 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-700 hover:text-white">
                                                    Cerrar Ficha
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-zinc-500">
                                No hay competidores registrados en este torneo todavía.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection