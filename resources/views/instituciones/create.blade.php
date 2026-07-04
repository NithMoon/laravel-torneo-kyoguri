@extends('layouts.app')

@section('title', 'Registrar Institución')
@section('subtitle', 'Añadir nueva escuela al catálogo global')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    {{-- Botón de Retorno --}}
    <div class="flex items-center">
        <a href="{{ route('instituciones.index') }}" class="inline-flex items-center text-sm font-medium text-zinc-400 hover:text-white transition-colors">
            <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Volver al catálogo
        </a>
    </div>

    {{-- Formulario Contenedor --}}
    <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-xl text-left">
        <div class="border-b border-zinc-800 pb-3 mb-6">
            <h2 class="text-xl font-bold text-white">Registrar Nueva Institución</h2>
            <p class="text-xs text-zinc-400 mt-1">Los campos marcados con (*) son obligatorios para el registro.</p>
        </div>

        <form action="{{ route('instituciones.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Nombre Escuela --}}
            <div>
                <label for="nombre" class="mb-2 block text-sm font-medium text-zinc-300">Nombre de la Escuela *</label>
                <input id="nombre" type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Ej. Instituto Mexicano de Taekwondo" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500" required>
                @error('nombre')
                    <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Profesor Responsable --}}
            <div>
                <label for="responsable" class="mb-2 block text-sm font-medium text-zinc-300">Profesor / Responsable</label>
                <input id="responsable" type="text" name="responsable" value="{{ old('responsable') }}" placeholder="Ej. Sabonim Juan Pérez" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                @error('responsable')
                    <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Fila combinada: Teléfono y Ciudad --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="telefono" class="mb-2 block text-sm font-medium text-zinc-300">Teléfono</label>
                    <input id="telefono" type="text" name="telefono" value="{{ old('telefono') }}" placeholder="5512345678" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                    @error('telefono')
                        <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="ciudad" class="mb-2 block text-sm font-medium text-zinc-300">Ciudad</label>
                    <input id="ciudad" type="text" name="ciudad" value="{{ old('ciudad') }}" placeholder="CDMX" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                    @error('ciudad')
                        <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Email Contacto --}}
            <div>
                <label for="email_contacto" class="mb-2 block text-sm font-medium text-zinc-300">Correo Electrónico de Contacto</label>
                <input id="email_contacto" type="email" name="email_contacto" value="{{ old('email_contacto') }}" placeholder="contacto@academia.com" class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 p-2.5 text-sm text-white focus:border-indigo-500 focus:ring-indigo-500">
                @error('email_contacto')
                    <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Botonera --}}
            <div class="flex items-center justify-end gap-3 border-t border-zinc-800 pt-4 mt-6">
                <a href="{{ route('instituciones.index') }}" class="rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-medium text-zinc-300 hover:bg-zinc-700 hover:text-white transition-all">
                    Cancelar
                </a>
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-600/50">
                    Guardar Registro
                </button>
            </div>
        </form>
    </div>
</div>
@endsection