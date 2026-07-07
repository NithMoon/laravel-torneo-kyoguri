@extends('layouts.app')

@section('title', 'Tatamis')
@section('subtitle', 'Áreas de combate del torneo')

@section('content')
<div class="space-y-6">
    {{-- Encabezado Adaptable --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Tatamis</h1>
            <p class="mt-1 text-sm text-zinc-400">Consulta y gestiona las áreas de combate.</p>
        </div>
        <div>
            {{-- Botón adaptado a ancho completo en móviles --}}
            <a href="{{ route('torneos.tatamis.create', $torneo) }}" class="inline-flex w-full sm:w-auto items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-500">
                Crear Tatami
            </a>
        </div>
    </div>

    {{-- Alertas de Feedback (Opcional, pero recomendado mantener la consistencia) --}}
    @if(session('success'))
        <div class="rounded-lg bg-emerald-500/10 p-4 text-sm text-emerald-400 border border-emerald-500/20">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabla de Tatamis Optimizada --}}
    <div class="overflow-hidden rounded-xl border border-zinc-800 bg-zinc-900 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-800">
                <thead class="bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">Tatami</th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">Número</th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">Estado</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 bg-zinc-900/20">
                    @forelse ($tatamis as $tatami)
                        {{-- Inicializamos los estados individuales para los modales de cada fila --}}
                        <tr x-data="{ openStatusModal: false, openEditModal: false }" class="transition-colors duration-200 hover:bg-zinc-800/40">
                            
                            {{-- Nombre del Tatami --}}
                            <td class="whitespace-nowrap px-4 py-4 font-semibold text-white text-sm sm:text-base sm:px-6">
                                {{ $tatami->nombre }}
                            </td>
                            
                            {{-- Número de Área --}}
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-300 sm:px-6">
                                #{{ $tatami->numero }}
                            </td>
                            
                            {{-- Estado con Badge --}}
                            <td class="whitespace-nowrap px-3 py-4 sm:px-6">
                                <x-status-badge :status="$tatami->estado" />
                            </td>
                            
                            {{-- Acciones Compactas en Móvil --}}
                            <td class="whitespace-nowrap px-4 py-4 text-right sm:px-6">
                                <div class="flex items-center justify-end gap-1.5 sm:gap-2">
                                    
                                    {{-- 1. BOTÓN: CAMBIAR ESTADO --}}
                                    <button 
                                        type="button" 
                                        @click="openStatusModal = true" 
                                        class="inline-flex items-center rounded-lg border border-zinc-700 bg-zinc-800 px-2.5 py-1.5 text-xs font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-700 hover:text-white"
                                        title="Cambiar Estado"
                                    >
                                        <svg class="h-4 w-4 text-indigo-400 md:mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="hidden md:inline">Estado</span>
                                    </button>

                                    {{-- 2. BOTÓN: EDITAR CAMPOS --}}
                                    <button 
                                        type="button" 
                                        @click="openEditModal = true" 
                                        class="inline-flex items-center rounded-lg border border-zinc-700 bg-zinc-800 px-2.5 py-1.5 text-xs font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-700 hover:text-white"
                                        title="Editar Datos"
                                    >
                                        <svg class="h-4 w-4 text-amber-400 md:mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span class="hidden md:inline">Editar</span>
                                    </button>

                                    {{-- 3. BOTÓN Y FORMULARIO: ELIMINAR --}}
                                    <form action="{{ route('tatamis.destroy', $tatami) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este Tatami? Esta acción no se puede deshacer.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="inline-flex items-center rounded-lg border border-red-900/40 bg-red-950/20 px-2.5 py-1.5 text-xs font-medium text-red-400 transition-all duration-200 hover:bg-red-900/40 hover:text-red-200"
                                            title="Eliminar Tatami"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>

                                {{-- MODAL 1: CAMBIAR ESTADO --}}
                                <template x-teleport="body">
                                    <div x-show="openStatusModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" x-cloak>
                                        <div x-show="openStatusModal" x-transition.opacity class="fixed inset-0 bg-zinc-950/70 backdrop-blur-sm" @click="openStatusModal = false"></div>
                                        <div x-show="openStatusModal" x-transition.scale.95 class="relative w-full max-w-sm rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-xl text-left">
                                            <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                                                <h3 class="text-lg font-bold text-white">Estado: {{ $tatami->nombre }}</h3>
                                                <button @click="openStatusModal = false" class="text-zinc-400 hover:text-white"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                            </div>
                                            <form action="{{ route('tatamis.update', $tatami) }}" method="POST" class="mt-4 space-y-4">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="nombre" value="{{ $tatami->nombre }}">
                                                <input type="hidden" name="numero" value="{{ $tatami->numero }}">
                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-zinc-300">Selecciona el nuevo estado</label>
                                                    <select name="estado" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                                                        <option value="activo" {{ $tatami->estado === 'activo' ? 'selected' : '' }}>Activo / Disponible</option>
                                                        <option value="pausado" {{ $tatami->estado === 'pausado' ? 'selected' : '' }}>Pausado / En mantenimiento</option>
                                                        <option value="cerrado" {{ $tatami->estado === 'cerrado' ? 'selected' : '' }}>Cerrado</option>
                                                    </select>
                                                </div>
                                                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 border-t border-zinc-800 pt-4 mt-6">
                                                    <button type="button" @click="openStatusModal = false" class="w-full sm:w-auto rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-700 hover:text-white">Cancelar</button>
                                                    <button type="submit" class="w-full sm:w-auto rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Actualizar Estado</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </template>

                                {{-- MODAL 2: EDITAR NOMBRE Y NÚMERO --}}
                                <template x-teleport="body">
                                    <div x-show="openEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" x-cloak>
                                        <div x-show="openEditModal" x-transition.opacity class="fixed inset-0 bg-zinc-950/70 backdrop-blur-sm" @click="openEditModal = false"></div>
                                        <div x-show="openEditModal" x-transition.scale.95 class="relative w-full max-w-sm rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-xl text-left">
                                            <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                                                <h3 class="text-lg font-bold text-white">Editar Datos del Tatami</h3>
                                                <button @click="openEditModal = false" class="text-zinc-400 hover:text-white"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                            </div>
                                            <form action="{{ route('tatamis.update', $tatami) }}" method="POST" class="mt-4 space-y-4">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="estado" value="{{ $tatami->estado }}">

                                                <div>
                                                    <label for="edit-nombre-{{ $tatami->id }}" class="mb-2 block text-sm font-medium text-zinc-300">Nombre identificador</label>
                                                    <input id="edit-nombre-{{ $tatami->id }}" type="text" name="nombre" value="{{ $tatami->nombre }}" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                                                </div>

                                                <div>
                                                    <label for="edit-numero-{{ $tatami->id }}" class="mb-2 block text-sm font-medium text-zinc-300">Número de Área</label>
                                                    <input id="edit-numero-{{ $tatami->id }}" type="number" name="numero" value="{{ $tatami->numero }}" min="1" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                                                </div>

                                                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 border-t border-zinc-800 pt-4 mt-6">
                                                    <button type="button" @click="openEditModal = false" class="w-full sm:w-auto rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-700 hover:text-white">Cancelar</button>
                                                    <button type="submit" class="w-full sm:w-auto rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Guardar Cambios</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </template>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-zinc-500">No hay tatamis configurados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection