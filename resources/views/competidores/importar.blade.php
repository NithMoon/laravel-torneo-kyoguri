@extends('layouts.app')

@section('title', 'Importar Competidores')
@section('subtitle', $torneo->nombre)

@section('content')
<div class="space-y-6">
    {{-- Encabezado e Info General --}}
    <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-sm">
        <div class="flex items-center gap-3 mb-2">
            <a href="{{ route('torneos.competidores.index', $torneo) }}" class="inline-flex items-center text-xs font-semibold text-zinc-400 hover:text-white transition-colors">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Volver al listado
            </a>
        </div>
        <h1 class="text-2xl font-bold text-white">Importar Competidores</h1>
        <p class="mt-2 text-sm text-zinc-400">Sube un archivo estructurado con los participantes del torneo. El sistema procesará de forma automática las asignaciones de báscula y categorías.</p>
    </div>

    {{-- Formulario Principal --}}
    <form id="import-form" action="{{ route('torneos.competidores.importar', $torneo) }}" method="POST" enctype="multipart/form-data" class="space-y-6 rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-sm">
        @csrf

        @if ($errors->any())
            <div class="rounded-xl border border-red-500/20 bg-red-500/5 p-4 mb-4">
                <h3 class="text-sm font-semibold text-red-400 flex items-center gap-2 mb-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    Errores de validación en el archivo
                </h3>
                <ul class="list-disc list-inside text-xs text-red-300/80 space-y-1">
                    @foreach ($errors->all() as $error)
                        {{-- Evitamos duplicar los mensajes de los inputs generales --}}
                        @if($error !== $errors->first('archivo') && $error !== $errors->first('institucion_id'))
                            <li>{{ $error }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endif
        {{-- Carga de Archivo e Institución --}}
        <div class="grid gap-6 md:grid-cols-2">
            {{-- Input Archivo --}}
            <div>
                <label for="archivo" class="mb-2 block text-sm font-medium text-zinc-300">Archivo Excel o CSV</label>
                <input id="archivo" type="file" name="archivo" accept=".xlsx,.xls,.csv" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2 text-sm text-zinc-400 transition-all duration-200 file:mr-4 file:rounded-md file:border-0 file:bg-zinc-800 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-zinc-200 hover:file:bg-zinc-700 focus:border-indigo-500 focus:ring-indigo-500" required>
                <p id="file-help" class="mt-2 text-xs text-zinc-500">Formatos permitidos: .xlsx, .xls y .csv. Tamaño máximo: 10 MB.</p>
                @error('archivo')
                    <p class="mt-2 text-sm text-red-400 flex items-center gap-1">
                        <span class="h-1 w-1 rounded-full bg-red-400"></span>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Selector Institución --}}
            <div>
                <label for="institucion_id" class="mb-2 block text-sm font-medium text-zinc-300">Institución avalada</label>
                <select id="institucion_id" name="institucion_id" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white transition-all duration-200 focus:border-indigo-500 focus:ring-indigo-500" required>
                    <option value="" class="text-zinc-500">Selecciona una institución...</option>
                    @foreach ($instituciones as $institucion)
                        <option value="{{ $institucion->id }}">{{ $institucion->nombre }}</option>
                    @endforeach
                </select>
                @error('institucion_id')
                    <p class="mt-2 text-sm text-red-400 flex items-center gap-1">
                        <span class="h-1 w-1 rounded-full bg-red-400"></span>
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>

        {{-- Formato Esperado (Ejemplo de la Tabla) --}}
        <div class="rounded-xl border border-indigo-500/10 bg-indigo-500/5 p-4">
            <h2 class="text-sm font-semibold text-indigo-400 flex items-center gap-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Estructura de columnas recomendada
            </h2>
            <div class="mt-3 overflow-x-auto rounded-lg border border-zinc-800 bg-zinc-950">
                <table class="min-w-full text-sm divide-y divide-zinc-800">
                    <thead class="bg-zinc-900/50">
                        <tr class="text-left">
                            <th class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-400">Nombre</th>
                            <th class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-400">Apellido Paterno</th>
                            <th class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-400">Apellido Materno</th>
                            <th class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-400">Edad</th>
                            <th class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-400">Peso</th>
                            <th class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-400">Grado</th>
                            <th class="px-4 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-400">Categoría</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-900/50 text-zinc-300">
                        <tr class="bg-zinc-950">
                            <td class="px-4 py-2 font-medium text-white">Juan</td>
                            <td class="px-4 py-2">Pérez</td>
                            <td class="px-4 py-2">López</td>
                            <td class="px-4 py-2">16</td>
                            <td class="px-4 py-2">58.5</td>
                            <td class="px-4 py-2 font-medium text-indigo-400">Cinta Azul</td>
                            <td class="px-4 py-2 text-zinc-400">-50 kg</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Encabezados Recomendados (Badges) --}}
        <div class="rounded-xl border border-zinc-800 bg-zinc-950/40 p-4">
            <h2 class="text-sm font-semibold text-zinc-300 mb-3">Encabezados válidos por el mapeador</h2>
            <div class="flex flex-wrap gap-2">
                @foreach(['Nombre','Apellido Paterno','Apellido Materno','Edad','Peso','Institución','Grado','Categoría','Sexo'] as $header)
                    <span class="rounded-full bg-zinc-800 border border-zinc-700 px-3 py-1 text-xs font-medium text-zinc-300 shadow-sm">{{ $header }}</span>
                @endforeach
            </div>
        </div>

        {{-- Botonera de Acción --}}
        <div class="flex items-center justify-end border-t border-zinc-800 pt-4 mt-6">
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-600/50">
                Procesar e Importar
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('archivo');
        const help = document.getElementById('file-help');
        const form = document.getElementById('import-form');
        const allowed = ['xlsx', 'xls', 'csv'];

        input.addEventListener('change', function () {
            const file = input.files && input.files[0];
            if (!file) {
                help.textContent = 'Formatos permitidos: .xlsx, .xls y .csv. Tamaño máximo: 10 MB.';
                help.className = 'mt-2 text-xs text-zinc-500';
                return;
            }

            const extension = file.name.split('.').pop().toLowerCase();
            if (!allowed.includes(extension)) {
                help.textContent = 'Formato no admitido. Usa .xlsx, .xls o .csv.';
                help.className = 'mt-2 text-xs text-red-400 font-medium';
                input.value = ''; // Limpia el input corrupto
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                help.textContent = 'El archivo supera el límite máximo de 10 MB.';
                help.className = 'mt-2 text-xs text-red-400 font-medium';
                input.value = ''; 
                return;
            }

            help.textContent = `✓ Archivo listo para procesar: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
            help.className = 'mt-2 text-xs text-emerald-400 font-semibold';
        });

        form.addEventListener('submit', function (event) {
            const file = input.files && input.files[0];
            if (!file) {
                help.textContent = 'Selecciona un archivo antes de ejecutar la importación.';
                help.className = 'mt-2 text-xs text-red-400 font-medium';
                event.preventDefault();
            }
        });
    });
</script>
@endsection