@extends('layouts.app')

@section('title', 'Instituciones')
@section('subtitle', 'Catálogo global de escuelas y academias')

@section('content')
<div class="space-y-6">
    {{-- Notificaciones de Éxito o Error --}}
    @if(session('success'))
        <div class="rounded-lg bg-emerald-500/10 p-4 text-sm text-emerald-400 border border-emerald-500/20">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-lg bg-red-500/10 p-4 text-sm text-red-400 border border-red-500/20">
            {{ session('error') }}
        </div>
    @endif

    {{-- Encabezado y Acciones Principales --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Instituciones</h1>
            <p class="mt-1 text-sm text-zinc-400">Administra las academias de Taekwondo que participan en tus eventos.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('instituciones.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-600/50">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Registrar Institución
            </a>
        </div>
    </div>

    {{-- Tabla de Instituciones --}}
    <div class="overflow-hidden rounded-xl border border-zinc-800 bg-zinc-900 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-800">
                <thead class="bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Nombre de la Escuela</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Profesor / Titular</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Contacto</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-zinc-400">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 bg-zinc-900/20">
                    @forelse ($instituciones as $institucion)
                        {{-- Inicializamos Alpine individual por fila para el control de su respectivo modal --}}
                        <tr x-data="{ openEditModal: false }" class="transition-colors duration-200 hover:bg-zinc-800/40">
                            
                            {{-- Nombre y Fecha Registro --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg border border-zinc-700 bg-zinc-800 text-zinc-400">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-semibold text-white">{{ $institucion->nombre }}</span>
                                        <span class="text-xs text-zinc-500">Registrada el {{ $institucion->created_at->format('d M, Y') }}</span>
                                    </div>
                                </div>
                            </td>

                            {{-- Profesor / Responsable y Ciudad --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-zinc-300">
                                <div class="flex flex-col">
                                    <span class="text-white font-medium">{{ $institucion->responsable ?? 'No asignado' }}</span>
                                    <span class="text-xs text-zinc-500">{{ $institucion->ciudad ?? 'Ciudad no especificada' }}</span>
                                </div>
                            </td>

                            {{-- Contacto e Historial --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm">
                                <div class="flex flex-col text-zinc-400 text-xs gap-0.5">
                                    <span>{{ $institucion->telefono ?? 'Sin teléfono' }}</span>
                                    <span>{{ $institucion->email_contacto ?? 'Sin correo' }}</span>
                                    <span class="mt-1 inline-flex items-center gap-1 text-[11px] font-medium text-indigo-400">
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        {{ $institucion->competidores_count ?? 0 }} competidores
                                    </span>
                                </div>
                            </td>

                            {{-- Acciones --}}
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Botón para disparar el Modal de Edición --}}
                                    <button type="button" @click="openEditModal = true" class="inline-flex items-center rounded-lg border border-zinc-700 bg-zinc-800 px-2.5 py-1.5 text-xs font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-700 hover:text-white" title="Editar">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    {{-- Botón Eliminar --}}
                                    <form action="{{ route('instituciones.destroy', $institucion) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de eliminar esta institución?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-lg border border-red-900/30 bg-red-900/10 px-2.5 py-1.5 text-xs font-medium text-red-400 transition-all duration-200 hover:bg-red-900/30 hover:text-red-300" title="Eliminar">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>

                                {{-- TEMPLATE DEL MODAL DE EDICIÓN FLOTANTE --}}
                                <template x-teleport="body">
                                    <div x-show="openEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" x-cloak>
                                        <div x-show="openEditModal" x-transition.opacity class="fixed inset-0 bg-zinc-950/70 backdrop-blur-sm" @click="openEditModal = false"></div>
                                        
                                        <div x-show="openEditModal" x-transition.scale.95 class="relative w-full max-w-md rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-xl text-left">
                                            <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                                                <h3 class="text-lg font-bold text-white">Editar Institución</h3>
                                                <button @click="openEditModal = false" class="text-zinc-400 hover:text-white">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>
                                            
                                            <form action="{{ route('instituciones.update', $institucion) }}" method="POST" class="mt-4 space-y-4">
                                                @csrf @method('PUT')

                                                <div>
                                                    <label for="edit-nombre-{{ $institucion->id }}" class="mb-1 block text-sm font-medium text-zinc-300">Nombre de la Escuela</label>
                                                    <input id="edit-nombre-{{ $institucion->id }}" type="text" name="nombre" value="{{ old('nombre', $institucion->nombre) }}" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                                                </div>

                                                <div>
                                                    <label for="edit-responsable-{{ $institucion->id }}" class="mb-1 block text-sm font-medium text-zinc-300">Profesor / Responsable</label>
                                                    <input id="edit-responsable-{{ $institucion->id }}" type="text" name="responsable" value="{{ old('responsable', $institucion->responsable) }}" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                                                </div>

                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label for="edit-telefono-{{ $institucion->id }}" class="mb-1 block text-sm font-medium text-zinc-300">Teléfono</label>
                                                        <input id="edit-telefono-{{ $institucion->id }}" type="text" name="telefono" value="{{ old('telefono', $institucion->telefono) }}" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                                                    </div>
                                                    <div>
                                                        <label for="edit-ciudad-{{ $institucion->id }}" class="mb-1 block text-sm font-medium text-zinc-300">Ciudad</label>
                                                        <input id="edit-ciudad-{{ $institucion->id }}" type="text" name="ciudad" value="{{ old('ciudad', $institucion->ciudad) }}" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                                                    </div>
                                                </div>

                                                <div>
                                                    <label for="edit-email-{{ $institucion->id }}" class="mb-1 block text-sm font-medium text-zinc-300">Correo Electrónico de Contacto</label>
                                                    <input id="edit-email-{{ $institucion->id }}" type="email" name="email_contacto" value="{{ old('email_contacto', $institucion->email_contacto) }}" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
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
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-zinc-500">
                                No hay instituciones registradas en el sistema.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection