@extends('layouts.app')

@section('title', 'Nueva Categoría')
@section('subtitle', 'Registrar división de combate')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    {{-- Encabezado --}}
    <div>
        <h1 class="text-2xl font-bold text-white">Crear Categoría</h1>
        <p class="mt-1 text-sm text-zinc-400">Define los parámetros de segmentación física y competitiva para la división.</p>
    </div>

    {{-- Formulario --}}
    <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-sm">
        <form action="{{ route('torneos.categorias.store', $torneo) }}" method="POST" class="space-y-6">
            @csrf

            {{-- 1. Fila Principal: Nombre --}}
            <div>
                <label for="nombre" class="mb-2 block text-sm font-medium text-zinc-300">Nombre de la Categoría</label>
                <input 
                    id="nombre" type="text" name="nombre" value="{{ old('nombre') }}" 
                    placeholder="Ej. Juvenil Pesado o Principiantes -54kg" 
                    class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:ring-indigo-500" 
                    required
                >
                @error('nombre') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                {{-- Sexo --}}
                <div>
                    <label for="sexo" class="mb-2 block text-sm font-medium text-zinc-300">Rama / Sexo</label>
                    <select id="sexo" name="sexo" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="M" {{ old('sexo') == 'M' ? 'selected' : '' }}>Masculino (M)</option>
                        <option value="F" {{ old('sexo') == 'F' ? 'selected' : '' }}>Femenino (F)</option>
                    </select>
                </div>

                {{-- Nivel / Grado --}}
                <div class="md:col-span-2">
                    <label for="nivel_grado" class="mb-2 block text-sm font-medium text-zinc-300">Nivel / Rango de Cintas</label>
                    <input 
                        id="nivel_grado" type="text" name="nivel_grado" value="{{ old('nivel_grado') }}" 
                        placeholder="Ej. Azul, Marrón o Blanca, Amarilla, Naranja" 
                        class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:ring-indigo-500" 
                        required
                    >
                    <p class="mt-2 text-xs text-zinc-500 italic">
                        * Puedes ingresar varias cintas separadas por comas. El sistema las agrupará para validación.
                    </p>
                    @error('nivel_grado') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- 2. Rangos de Edad y Peso --}}
            <div class="grid gap-4 sm:grid-cols-2 border-t border-zinc-800 pt-4">
                {{-- Rango de Edad --}}
                <div class="p-4 rounded-lg bg-zinc-950/40 border border-zinc-800/60">
                    <span class="block text-xs font-semibold text-indigo-400 uppercase tracking-wider mb-3">Segmentación por Edad</span>
                    <div class="flex items-center gap-2">
                        <div class="w-full">
                            <label for="edad_min" class="mb-1 block text-xs text-zinc-400">Mínima (Años)</label>
                            <input id="edad_min" type="number" name="edad_min" value="{{ old('edad_min', 0) }}" min="0" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>
                        <div class="w-full">
                            <label for="edad_max" class="mb-1 block text-xs text-zinc-400">Máxima (Años)</label>
                            <input id="edad_max" type="number" name="edad_max" value="{{ old('edad_max', 99) }}" min="0" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>
                    </div>
                </div>

                {{-- Rango de Peso --}}
                <div class="p-4 rounded-lg bg-zinc-950/40 border border-zinc-800/60">
                    <span class="block text-xs font-semibold text-emerald-400 uppercase tracking-wider mb-3">Límites de Peso (kg)</span>
                    <div class="flex items-center gap-2">
                        <div class="w-full">
                            <label for="peso_min" class="mb-1 block text-xs text-zinc-400">Mínimo (kg)</label>
                            <input id="peso_min" type="number" step="0.01" name="peso_min" value="{{ old('peso_min', 0.00) }}" min="0" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>
                        <div class="w-full">
                            <label for="peso_max" class="mb-1 block text-xs text-zinc-400">Máximo (kg)</label>
                            <input id="peso_max" type="number" step="0.01" name="peso_max" value="{{ old('peso_max', 150.00) }}" min="0" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Configuración de Sistema Competitivo --}}
            <div class="grid gap-4 sm:grid-cols-2 border-t border-zinc-800 pt-4">
                {{-- Tipo de Gráfica / Bracket --}}
                <div>
                    <label for="tipo_bracket" class="mb-2 block text-sm font-medium text-zinc-300">Tipo de Gráfica (Sistema)</label>
                    <select id="tipo_bracket" name="tipo_bracket" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="eliminacion" {{ old('tipo_bracket') == 'eliminacion' ? 'selected' : '' }}>Eliminación Directa</option>
                        <option value="round_robin" {{ old('tipo_bracket') == 'round_robin' ? 'selected' : '' }}>Round Robin (Todos contra todos)</option>
                        <option value="repechaje" {{ old('tipo_bracket') == 'repechaje' ? 'selected' : '' }}>Repechaje</option>
                    </select>
                </div>

                {{-- Mínimo de participantes --}}
                <div>
                    <label for="min_participantes" class="mb-2 block text-sm font-medium text-zinc-300">Mínimo de Competidores</label>
                    <input 
                        id="min_participantes" type="number" name="min_participantes" value="{{ old('min_participantes', 2) }}" min="1" max="100"
                        class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" 
                        required
                    >
                    @error('min_participantes') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Botones de Acción --}}
            <div class="flex items-center justify-end gap-3 border-t border-zinc-800 pt-5 mt-6">
                <a 
                    href="{{ route('torneos.categorias.index', $torneo) }}" 
                    class="rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-sm font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-700 hover:text-white"
                >
                    Cancelar
                </a>
                <button 
                    type="submit" 
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-500"
                >
                    Guardar Categoría
                </button>
            </div>
        </form>
    </div>
</div>
@endsection