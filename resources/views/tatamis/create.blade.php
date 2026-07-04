@extends('layouts.app')

@section('title', 'Nuevo Tatami')
@section('subtitle', 'Registrar área de combate')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    {{-- Encabezado --}}
    <div>
        <h1 class="text-2xl font-bold text-white">Crear Tatami</h1>
        <p class="mt-1 text-sm text-zinc-400">Añade una nueva área asignada para el desarrollo de combates del torneo.</p>
    </div>

    {{-- Tarjeta del Formulario --}}
    <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-sm">
        <form action="{{ route('torneos.tatamis.store', $torneo) }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                {{-- Nombre del Tatami --}}
                <div class="col-span-2 sm:col-span-1">
                    <label for="nombre" class="mb-2 block text-sm font-medium text-zinc-300">Nombre identificador</label>
                    <input 
                        id="nombre" 
                        type="text" 
                        name="nombre" 
                        value="{{ old('nombre') }}" 
                        placeholder="Ej. Tatami Central o Área Azul" 
                        class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:ring-indigo-500 transition-all duration-200" 
                        required
                    >
                    @error('nombre')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Número del Tatami --}}
                <div class="col-span-2 sm:col-span-1">
                    <label for="numero" class="mb-2 block text-sm font-medium text-zinc-300">Número de Área</label>
                    <input 
                        id="numero" 
                        type="number" 
                        name="numero" 
                        value="{{ old('numero') }}" 
                        placeholder="Ej. 1" 
                        min="1"
                        class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:ring-indigo-500 transition-all duration-200" 
                        required
                    >
                    @error('numero')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Estado por Defecto --}}
            <div>
                <label for="estado" class="mb-2 block text-sm font-medium text-zinc-300">Estado Inicial</label>
                <select 
                    id="estado" 
                    name="estado" 
                    class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500 transition-all duration-200"
                >
                    <option value="activo" {{ old('estado') == 'activo' ? 'selected' : '' }}>Activo / Disponible</option>
                    <option value="pausado" {{ old('estado') == 'pausado' ? 'selected' : '' }}>Pausado / En mantenimiento</option>
                    <option value="cerrado" {{ old('estado') == 'cerrado' ? 'selected' : '' }}>Cerrado</option>
                </select>
                @error('estado')
                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>
            {{-- Botones de Acción --}}
            <div class="flex items-center justify-end gap-3 border-t border-zinc-800 pt-5">
                <a 
                    href="{{ route('torneos.tatamis.index', $torneo) }}" 
                    class="rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-sm font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-700 hover:text-white"
                >
                    Cancelar
                </a>
                <button 
                    type="submit" 
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-500"
                >
                    Guardar Tatami
                </button>
            </div>
        </form>
    </div>
</div>
@endsection