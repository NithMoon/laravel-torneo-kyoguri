@extends('layouts.app')

@section('title', 'Editar torneo')
@section('subtitle', $torneo->nombre)

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Editar torneo</h1>
        <p class="mt-1 text-sm text-slate-500">Actualiza la información del evento.</p>
    </div>

    <form action="{{ route('torneos.update', $torneo) }}" method="POST" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <div>
            <label for="nombre" class="mb-1.5 block text-sm font-medium text-slate-700">Nombre del torneo</label>
            <input id="nombre" name="nombre" value="{{ old('nombre', $torneo->nombre) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20" placeholder="Nombre" required>
            @error('nombre')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="fecha_torneo" class="mb-1.5 block text-sm font-medium text-slate-700">Fecha del torneo</label>
            <input id="fecha_torneo" name="fecha_torneo" type="date" value="{{ old('fecha_torneo', $torneo->fecha_torneo->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20" required>
            @error('fecha_torneo')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="sede" class="mb-1.5 block text-sm font-medium text-slate-700">Sede</label>
                <input id="sede" name="sede" value="{{ old('sede', $torneo->sede) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20" placeholder="Sede" required>
                @error('sede')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="ciudad" class="mb-1.5 block text-sm font-medium text-slate-700">Ciudad</label>
                <input id="ciudad" name="ciudad" value="{{ old('ciudad', $torneo->ciudad) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20" placeholder="Ciudad" required>
                @error('ciudad')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="tarifa_por_competidor" class="mb-1.5 block text-sm font-medium text-slate-700">Tarifa por competidor</label>
            <input id="tarifa_por_competidor" name="tarifa_por_competidor" type="number" step="0.01" value="{{ old('tarifa_por_competidor', $torneo->tarifa_por_competidor) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm shadow-sm transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20" placeholder="Tarifa" required>
            @error('tarifa_por_competidor')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('torneos.show', $torneo) }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 transition-all duration-200 hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition-all duration-200 hover:bg-indigo-700">
                Guardar cambios
            </button>
        </div>
    </form>
</div>
@endsection
