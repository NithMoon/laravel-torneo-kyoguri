@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-semibold text-slate-900">Importar competidores</h1>
        <p class="mt-2 text-sm text-slate-600">Sube un archivo con los participantes del torneo. El sistema aceptará encabezados como Nombre, Apellido Paterno, Apellido Materno, Edad, Peso, Institución, Grado y Categoría.</p>
    </div>

    <form id="import-form" action="{{ route('torneos.importar-excel', $torneo) }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label for="archivo" class="mb-2 block text-sm font-medium text-slate-700">Archivo Excel o CSV</label>
                <input id="archivo" type="file" name="archivo" accept=".xlsx,.xls,.csv" class="block w-full rounded-lg border border-slate-300 p-2.5 text-sm" required>
                <p id="file-help" class="mt-2 text-sm text-slate-500">Formatos permitidos: .xlsx, .xls y .csv. Tamaño máximo: 10 MB.</p>
                @error('archivo')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="institucion_id" class="mb-2 block text-sm font-medium text-slate-700">Institución</label>
                <select id="institucion_id" name="institucion_id" class="block w-full rounded-lg border border-slate-300 p-2.5 text-sm" required>
                    <option value="">Selecciona una institución</option>
                    @foreach ($instituciones as $institucion)
                        <option value="{{ $institucion->id }}">{{ $institucion->nombre }}</option>
                    @endforeach
                </select>
                @error('institucion_id')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="rounded-lg border border-sky-100 bg-sky-50 p-4">
            <h2 class="text-sm font-semibold text-sky-800">Formato esperado</h2>
            <div class="mt-3 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-white text-left text-slate-600">
                            <th class="px-3 py-2">Nombre</th>
                            <th class="px-3 py-2">Apellido Paterno</th>
                            <th class="px-3 py-2">Apellido Materno</th>
                            <th class="px-3 py-2">Edad</th>
                            <th class="px-3 py-2">Peso</th>
                            <th class="px-3 py-2">Institución</th>
                            <th class="px-3 py-2">Grado</th>
                            <th class="px-3 py-2">Categoría</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t border-sky-100">
                            <td class="px-3 py-2">Juan</td>
                            <td class="px-3 py-2">Pérez</td>
                            <td class="px-3 py-2">López</td>
                            <td class="px-3 py-2">16</td>
                            <td class="px-3 py-2">58.5</td>
                            <td class="px-3 py-2">Club Central</td>
                            <td class="px-3 py-2">Cinta Azul</td>
                            <td class="px-3 py-2">-50 kg</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
            <h2 class="text-sm font-semibold text-slate-800">Encabezados recomendados</h2>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach(['Nombre','Apellido Paterno','Apellido Materno','Edad','Peso','Institución','Grado','Categoría','Sexo'] as $header)
                    <span class="rounded-full bg-white px-3 py-1 text-xs font-medium text-slate-700 shadow-sm">{{ $header }}</span>
                @endforeach
            </div>
        </div>

        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Importar competidores</button>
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
                help.className = 'mt-2 text-sm text-slate-500';
                return;
            }

            const extension = file.name.split('.').pop().toLowerCase();
            if (!allowed.includes(extension)) {
                help.textContent = 'Formato no admitido. Usa .xlsx, .xls o .csv.';
                help.className = 'mt-2 text-sm text-red-600';
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                help.textContent = 'El archivo supera 10 MB.';
                help.className = 'mt-2 text-sm text-red-600';
                return;
            }

            help.textContent = `Archivo listo: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
            help.className = 'mt-2 text-sm text-green-600';
        });

        form.addEventListener('submit', function (event) {
            const file = input.files && input.files[0];
            if (!file) {
                help.textContent = 'Selecciona un archivo antes de importar.';
                help.className = 'mt-2 text-sm text-red-600';
                event.preventDefault();
            }
        });
    });
</script>
@endsection