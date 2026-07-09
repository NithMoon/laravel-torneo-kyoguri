@extends('layouts.app')

@section('title', 'Categorías')
@section('subtitle', 'Divisiones del torneo')

@section('content')
<div class="space-y-6">
    {{-- Encabezado --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Categorías</h1>
            <p class="mt-1 text-sm text-zinc-400">Consulta y gestiona las divisiones por sexo y peso.</p>
        </div>
        <div>
            <a href="{{ route('torneos.categorias.create', $torneo) }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-500">
                Crear Categoría
            </a>
        </div>
    </div>

    {{-- Tabla de Categorías --}}
    <div class="overflow-hidden rounded-xl border border-zinc-800 bg-zinc-900 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-800">
                <thead class="bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Categoría</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Cintas</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Sexo</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-zinc-400">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 bg-zinc-900/20">
                    @forelse ($categorias as $categoria)
                        <tr x-data="{ openEditModal: false }" class="transition-colors duration-200 hover:bg-zinc-800/40">
                            <td class="whitespace-nowrap px-6 py-4 font-semibold text-white">
                                {{ $categoria->nombre }}
                            </td>
                            
                            {{-- Columna de Cintas --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @php
                                        // Dividimos el string por comas y limpiamos posibles espacios
                                        $cintas = array_filter(array_map('trim', explode(',', $categoria->nivel_grado)));
                                    @endphp
                                    
                                    @foreach($cintas as $cinta)
                                        <span class="inline-flex items-center rounded-full bg-indigo-950/50 px-2 py-0.5 text-[10px] font-medium text-indigo-300 ring-1 ring-inset ring-indigo-500/30">
                                            {{ $cinta }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm capitalize text-zinc-300">
                                @if($categoria->sexo === 'F')
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-pink-500/10 px-2 py-1 text-xs font-medium text-pink-400 border border-pink-500/20">Femenino</span>
                                @elseif($categoria->sexo === 'M')
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-sky-500/10 px-2 py-1 text-xs font-medium text-sky-400 border border-sky-500/20">Masculino</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-md bg-zinc-500/10 px-2 py-1 text-xs font-medium text-zinc-400 border border-zinc-500/20">Mixto</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('categorias.show', $categoria) }}" class="inline-flex items-center rounded-lg border border-zinc-700 bg-zinc-800 px-2.5 py-1.5 text-xs font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-700 hover:text-white">
                                        Ver detalle
                                    </a>

                                    <button 
                                        type="button" 
                                        @click="openEditModal = true" 
                                        class="inline-flex items-center rounded-lg border border-zinc-700 bg-zinc-800 px-2.5 py-1.5 text-xs font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-700 hover:text-white"
                                        title="Editar Categoría"
                                    >
                                        <svg class="h-4 w-4 mr-1 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Editar
                                    </button>

                                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta categoría? Se desvincularán los competidores asignados.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="inline-flex items-center rounded-lg border border-red-900/40 bg-red-950/20 px-2.5 py-1.5 text-xs font-medium text-red-400 transition-all duration-200 hover:bg-red-900/40 hover:text-red-200"
                                            title="Eliminar Categoría"
                                        >
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>

                                {{-- MODAL DE EDICIÓN FLOTANTE --}}
                                <template x-teleport="body">
                                    <div x-show="openEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" x-cloak>
                                        <div x-show="openEditModal" x-transition.opacity class="fixed inset-0 bg-zinc-950/70 backdrop-blur-sm" @click="openEditModal = false"></div>
                                        
                                        <div x-show="openEditModal" x-transition.scale.95 class="relative w-full max-w-2xl rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-xl text-left">
                                            <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                                                <h3 class="text-lg font-bold text-white">Editar Categoría: {{ $categoria->nombre }}</h3>
                                                <button @click="openEditModal = false" class="text-zinc-400 hover:text-white">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>
                                            
                                            <form action="{{ route('categorias.update', $categoria) }}" method="POST" class="mt-4 space-y-4">
                                                @csrf 
                                                @method('PUT')

                                                <div>
                                                    <label for="edit-nombre-{{ $categoria->id }}" class="mb-2 block text-sm font-medium text-zinc-300">Nombre de la división</label>
                                                    <input id="edit-nombre-{{ $categoria->id }}" type="text" name="nombre" value="{{ $categoria->nombre }}" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                                                </div>

                                                <div class="grid gap-4 md:grid-cols-3">
                                                    <div>
                                                        <label for="edit-sexo-{{ $categoria->id }}" class="mb-2 block text-sm font-medium text-zinc-300">Rama / Sexo</label>
                                                        <select id="edit-sexo-{{ $categoria->id }}" name="sexo" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                                                            <option value="M" {{ $categoria->sexo === 'M' ? 'selected' : '' }}>Masculino</option>
                                                            <option value="F" {{ $categoria->sexo === 'F' ? 'selected' : '' }}>Femenino</option>
                                                        </select>
                                                    </div>

                                                    <div class="md:col-span-2">
                                                        <label for="edit-nivel-{{ $categoria->id }}" class="mb-2 block text-sm font-medium text-zinc-300">Nivel / Rango de Cintas</label>
                                                        <input id="edit-nivel-{{ $categoria->id }}" type="text" name="nivel_grado" value="{{ $categoria->nivel_grado }}" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                                                    </div>
                                                </div>

                                                <div class="grid gap-4 sm:grid-cols-2 border-t border-zinc-800 pt-4">
                                                    <div class="p-3 rounded-lg bg-zinc-950/40 border border-zinc-800/60">
                                                        <span class="block text-xs font-semibold text-indigo-400 uppercase tracking-wider mb-2">Segmentación por Edad</span>
                                                        <div class="flex items-center gap-2">
                                                            <div class="w-full">
                                                                <label for="edit-edad-min-{{ $categoria->id }}" class="mb-1 block text-xs text-zinc-400">Mínima</label>
                                                                <input id="edit-edad-min-{{ $categoria->id }}" type="number" name="edad_min" value="{{ $categoria->edad_min }}" min="0" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                                                            </div>
                                                            <div class="w-full">
                                                                <label for="edit-edad-max-{{ $categoria->id }}" class="mb-1 block text-xs text-zinc-400">Máxima</label>
                                                                <input id="edit-edad-max-{{ $categoria->id }}" type="number" name="edad_max" value="{{ $categoria->edad_max }}" min="0" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="p-3 rounded-lg bg-zinc-950/40 border border-zinc-800/60">
                                                        <span class="block text-xs font-semibold text-emerald-400 uppercase tracking-wider mb-2">Límites de Peso (kg)</span>
                                                        <div class="flex items-center gap-2">
                                                            <div class="w-full">
                                                                <label for="edit-peso-min-{{ $categoria->id }}" class="mb-1 block text-xs text-zinc-400">Mínimo</label>
                                                                <input id="edit-peso-min-{{ $categoria->id }}" type="number" step="0.01" name="peso_min" value="{{ $categoria->peso_min }}" min="0" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                                                            </div>
                                                            <div class="w-full">
                                                                <label for="edit-peso-max-{{ $categoria->id }}" class="mb-1 block text-xs text-zinc-400">Máximo</label>
                                                                <input id="edit-peso-max-{{ $categoria->id }}" type="number" step="0.01" name="peso_max" value="{{ $categoria->peso_max }}" min="0" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="grid gap-4 sm:grid-cols-2 border-t border-zinc-800 pt-4">
                                                    <div>
                                                        <label for="edit-bracket-{{ $categoria->id }}" class="mb-2 block text-sm font-medium text-zinc-300">Tipo de Gráfica</label>
                                                        <select id="edit-bracket-{{ $categoria->id }}" name="tipo_bracket" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                                                            <option value="eliminacion" {{ $categoria->tipo_bracket === 'eliminacion' ? 'selected' : '' }}>Eliminación Directa</option>
                                                            <option value="round_robin" {{ $categoria->tipo_bracket === 'round_robin' ? 'selected' : '' }}>Round Robin</option>
                                                            <option value="repechaje" {{ $categoria->tipo_bracket === 'repechaje' ? 'selected' : '' }}>Repechaje</option>
                                                        </select>
                                                    </div>

                                                    <div>
                                                        <label for="edit-min-part-{{ $categoria->id }}" class="mb-2 block text-sm font-medium text-zinc-300">Mínimo de Competidores</label>
                                                        <input id="edit-min-part-{{ $categoria->id }}" type="number" name="min_participantes" value="{{ $categoria->min_participantes }}" min="1" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                                                    </div>
                                                </div>

                                                <div class="flex items-center justify-end gap-3 border-t border-zinc-800 pt-4 mt-6">
                                                    <button type="button" @click="openEditModal = false" class="rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-700 hover:text-white">Cancelar</button>
                                                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Guardar Cambios</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </template>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-zinc-500">No hay categorías registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection