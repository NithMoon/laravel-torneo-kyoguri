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
            <a href="{{ route('torneos.competidores.importar.form', $torneo) }}" class="inline-flex items-center justify-center rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-semibold text-zinc-300 shadow-sm transition-all duration-200 hover:bg-zinc-700 hover:text-white w-full sm:w-auto">
                <svg class="h-4 w-4 mr-2 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Importar Excel
            </a>
        </div>
    </div>

    {{-- Alertas de Éxito / Error --}}
        @if(session('success'))
            <div class="rounded-lg bg-emerald-500/10 p-4 text-sm text-emerald-400 border border-emerald-500/20 mb-6">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-lg bg-red-500/10 p-4 text-sm text-red-400 border border-red-500/20 mb-6">
                {{ session('error') }}
            </div>
        @endif

        {{-- Barra de Búsqueda y Filtros --}}
        <form method="GET" action="{{ route('torneos.competidores.index', $torneo ?? '') }}" class="mb-6 rounded-xl border border-zinc-800 bg-zinc-900/50 p-4 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:flex-wrap sm:items-end">
                
                {{-- Buscador por nombre --}}
                <div class="flex-1 min-w-[200px]">
                    <label for="buscar" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-zinc-400">Buscar Competidor</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <svg class="h-4 w-4 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="buscar" id="buscar" value="{{ request('buscar') }}" 
                            class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 py-2 pl-9 pr-3 text-sm text-white placeholder-zinc-500 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors" 
                            placeholder="Nombre del atleta...">
                    </div>
                </div>

                {{-- Filtro por Género / Rama --}}
                <div class="sm:w-36">
                    <label for="genero" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-zinc-400">Rama</label>
                    <select name="genero" id="genero" 
                        class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 py-2 pl-3 pr-8 text-sm text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors appearance-none">
                        <option value="">Ambas</option>
                        {{-- Ajusta 'M' y 'F' según cómo lo guardes en tu base de datos (ej. 'Varonil', 'Femenil') --}}
                        <option value="M" @selected(request('genero') == 'M')>Varonil</option>
                        <option value="F" @selected(request('genero') == 'F')>Femenil</option>
                    </select>
                </div>

                {{-- Filtro por Institución --}}
                <div class="sm:w-48">
                    <label for="institucion_id" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-zinc-400">Institución</label>
                    <select name="institucion_id" id="institucion_id" 
                        class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 py-2 pl-3 pr-8 text-sm text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors appearance-none">
                        <option value="">Todas</option>
                        @foreach($instituciones as $inst)
                            <option value="{{ $inst->id }}" @selected(request('institucion_id') == $inst->id)>
                                {{ $inst->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filtro por Categoría --}}
                <div class="sm:w-48">
                    <label for="categoria_id" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-zinc-400">Categoría</label>
                    <select name="categoria_id" id="categoria_id" 
                        class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 py-2 pl-3 pr-8 text-sm text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors appearance-none">
                        <option value="">Todas</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}" @selected(request('categoria_id') == $cat->id)>
                                {{ $cat->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filtro por Cinta --}}
                <div class="sm:w-48">
                    <label for="nivel_grado" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-zinc-400">Cinta</label>
                    <select name="nivel_grado" id="nivel_grado" 
                        class="block w-full rounded-lg border border-zinc-700 bg-zinc-950 py-2 pl-3 pr-8 text-sm text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-colors appearance-none">
                        <option value="">Todas</option>
                        <option value="Blanco" @selected(request('nivel_grado') == 'Cintas Blancas')>Cintas Blancas</option>
                        <option value="Amarillo" @selected(request('nivel_grado') == 'Cintas Amarillas')>Cintas Amarillas</option>
                        <option value="Verde" @selected(request('nivel_grado') == 'Verde')>Cintas Verdes</option>
                        <option value="Azul" @selected(request('nivel_grado') == 'Cintas Azules')>Cintas Azules</option>
                        <option value="Marron" @selected(request('nivel_grado') == 'Cintas Marrones')>Cintas Marrones</option>
                        <option value="Rojo" @selected(request('nivel_grado') == 'Cintas Rojas')>Cintas Rojas</option>
                        <option value="Negro 1er Dan" @selected(request('nivel_grado') == 'Cintas Negras')>Cintas Negras</option>
                        {{-- Agrega aquí tus otras cintas --}}
                    </select>
                </div>

                {{-- Botones de Acción --}}
                <div class="flex items-center gap-2 mt-4 sm:mt-0">
                    <button type="submit" class="inline-flex w-full sm:w-auto items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-zinc-900">
                        Filtrar
                    </button>
                    @if(request()->anyFilled(['buscar', 'genero', 'institucion_id', 'categoria_id']))
                        <a href="{{ route('torneos.competidores.index', $torneo ?? '') }}" class="inline-flex w-full sm:w-auto items-center justify-center rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm font-semibold text-zinc-300 transition-all hover:bg-zinc-700 hover:text-white">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
    </form>

    {{-- Tabla de Competidores --}}
    <div class="overflow-hidden rounded-xl border border-zinc-800 bg-zinc-900 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-800">
                <thead class="bg-zinc-900/50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">Competidor</th>
                        {{-- Ocultamos en móvil, mostramos en tablet/desktop --}}
                        <th scope="col" class="hidden md:table-cell px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Institución / Escuela</th>
                        <th scope="col" class="hidden sm:table-cell px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">Categoría asignada</th>
                        <th scope="col" class="px-2 py-3 text-center text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">Estatus Báscula</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 bg-zinc-900/20">
                    @forelse ($competidores as $competidor)
                        {{-- Inicializamos Alpine para los modales de detalles y pesaje --}}
                        <tr x-data="{ openDetailModal: false, openPesajeModal: false }" class="transition-colors duration-200 hover:bg-zinc-800/40">
                            
                            {{-- Nombre Completo, Sexo y Edad Dinámica --}}
                            <td class="whitespace-nowrap px-4 py-4 sm:px-6">
                                <div class="flex flex-col">
                                    <span class="font-semibold text-white text-sm sm:text-base">
                                        {{ $competidor->nombre_completo }}
                                    </span>
                                    <div class="flex flex-wrap items-center gap-1 sm:gap-2 mt-0.5 text-[10px] sm:text-xs text-zinc-400">
                                        <span class="uppercase font-medium text-zinc-500">{{ $competidor->sexo }}</span>
                                        <span>•</span>
                                        <span>{{ $competidor->edad_en_torneo }} años</span>
                                        <span>•</span>
                                        <span class="text-indigo-400">{{ $competidor->nivel_grado }}</span>
                                    </div>
                                    
                                    {{-- Bloque visible SOLO en móviles para no perder info de columnas ocultas --}}
                                    <div class="flex flex-col mt-2 md:hidden text-xs text-zinc-500">
                                        <span><strong class="text-zinc-400">Escuela:</strong> {{ $competidor->institucion->nombre ?? 'Indep.' }}</span>
                                        <span class="sm:hidden"><strong class="text-zinc-400">Cat:</strong> {{ $competidor->categoria->nombre ?? 'No asignada' }}</span>
                                    </div>
                                </div>
                            </td>

                            {{-- Institución / Escuela (Oculto en móvil) --}}
                            <td class="hidden md:table-cell whitespace-nowrap px-6 py-4 text-sm text-zinc-300">
                                {{ $competidor->institucion->nombre ?? 'Sin Institución' }}
                            </td>

                            {{-- Categoría y Peso Registrado (Oculto en móvil muy pequeño) --}}
                            <td class="hidden sm:table-cell whitespace-nowrap px-6 py-4 text-sm">
                                <div class="flex flex-col">
                                    <span class="text-zinc-200 font-medium">{{ $competidor->categoria->nombre ?? 'No asignada' }}</span>
                                    <span class="text-xs text-zinc-500">Peso inscrito: {{ $competidor->peso_registrado }} kg</span>
                                </div>
                            </td>

                            {{-- Estatus Check-In Báscula --}}
                            <td class="whitespace-nowrap px-2 py-4 text-center text-sm sm:px-6">
                                @if($competidor->checked_in)
                                    <span class="inline-flex items-center gap-1 sm:gap-1.5 rounded-md bg-emerald-500/10 px-2 py-1 text-[10px] sm:text-xs font-medium text-emerald-400 border border-emerald-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        <span class="hidden sm:inline">Aprobado</span> ({{ $competidor->peso_oficial }}kg)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 sm:gap-1.5 rounded-md bg-amber-500/10 px-2 py-1 text-[10px] sm:text-xs font-medium text-amber-400 border border-amber-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                        Pendiente
                                    </span>
                                @endif
                            </td>

                            {{-- Acciones --}}
                            <td class="whitespace-nowrap px-4 py-4 text-right text-sm font-medium sm:px-6">
                                <div class="flex items-center justify-end gap-1.5 sm:gap-2">
                                    
                                    {{-- Botón de Pesaje (Solo si no tiene check-in) --}}
                                    @if(!$competidor->checked_in)
                                        <button 
                                            type="button" 
                                            @click="openPesajeModal = true" 
                                            class="inline-flex items-center rounded-lg bg-indigo-600 px-2.5 py-1.5 text-xs font-medium text-white transition-all duration-200 hover:bg-indigo-700 sm:px-3"
                                            title="Registrar Peso"
                                        >
                                            <svg class="h-4 w-4 sm:mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                            </svg>
                                            <span class="hidden lg:inline">Pesar</span>
                                        </button>
                                    @endif

                                    {{-- Botón rápido para Imprimir Credencial PDF --}}
                                    <a 
                                        href="{{ route('competidores.imprimir', $competidor) }}" 
                                        target="_blank"
                                        class="inline-flex items-center rounded-lg border border-zinc-700 bg-zinc-800 px-2.5 py-1.5 text-xs font-medium text-emerald-400 transition-all duration-200 hover:bg-zinc-700 hover:text-emerald-300 sm:px-3"
                                        title="Imprimir Credencial PDF"
                                    >
                                        <svg class="h-4 w-4 sm:mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                        <span class="hidden lg:inline">Imprimir</span>
                                    </a>

                                    {{-- Botón para ver detalles y QR --}}
                                    <button 
                                        type="button" 
                                        @click="openDetailModal = true" 
                                        class="inline-flex items-center rounded-lg border border-zinc-700 bg-zinc-800 px-2.5 py-1.5 text-xs font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-700 hover:text-white sm:px-3"
                                        title="Ver Credencial QR / Detalles"
                                    >
                                        <svg class="h-4 w-4 sm:mr-1 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m0 11v1m4-6h1m-11 0h1m3-4a4 4 0 11-8 0 4 4 0 018 0zm0 0v-1a1 1 0 00-1-1H9a1 1 0 00-1 1v1m3 12a1 1 0 01-1 1H9a1 1 0 01-1-1v-1h3v1z" />
                                        </svg>
                                        <span class="hidden lg:inline">Perfil</span>
                                    </button>
                                </div>

                                {{-- MODAL DE PESAJE --}}
                                @if(!$competidor->checked_in)
                                    <template x-teleport="body">
                                        <div x-show="openPesajeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" x-cloak>
                                            <div x-show="openPesajeModal" x-transition.opacity class="fixed inset-0 bg-zinc-950/70 backdrop-blur-sm" @click="openPesajeModal = false"></div>
                                            
                                            <div x-show="openPesajeModal" x-transition.scale.95 class="relative w-full max-w-sm rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-xl text-left text-zinc-300">
                                                <div class="flex items-center justify-between border-b border-zinc-800 pb-3 mb-4">
                                                    <h3 class="text-lg font-bold text-white">Registro de Báscula</h3>
                                                    <button @click="openPesajeModal = false" class="text-zinc-400 hover:text-white">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </div>

                                                <form action="{{ route('pesaje.confirmar', $competidor) }}" method="POST" class="space-y-4">
                                                    @csrf
                                                    
                                                    <div>
                                                        <p class="text-sm font-medium text-white">{{ $competidor->nombre_completo }}</p>
                                                        <p class="text-xs text-zinc-400 mt-1">
                                                            Rango permitido: <strong class="text-zinc-200">{{ $competidor->categoria->peso_min ?? '0' }} kg - {{ $competidor->categoria->peso_max ?? '0' }} kg</strong>
                                                        </p>
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-medium text-zinc-300 mb-1.5">Peso Oficial (kg)</label>
                                                        <input 
                                                            type="number" 
                                                            name="peso_oficial" 
                                                            step="0.1" 
                                                            class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" 
                                                            placeholder="Ej. 65.5" 
                                                            required
                                                        >
                                                    </div>

                                                    <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 border-t border-zinc-800 pt-4 mt-2">
                                                        <button type="button" @click="openPesajeModal = false" class="w-full sm:w-auto rounded-lg px-4 py-2 text-sm font-medium text-zinc-400 hover:text-white">
                                                            Cancelar
                                                        </button>
                                                        <button type="submit" class="w-full sm:w-auto rounded-lg bg-white px-4 py-2 text-sm font-semibold text-zinc-900 transition-colors hover:bg-zinc-200">
                                                            Confirmar Peso
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </template>
                                @endif

                                {{-- MODAL DE DETALLES Y QR COMPLETO --}}
                                <template x-teleport="body">
                                    <div x-show="openDetailModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto" x-cloak>
                                        <div x-show="openDetailModal" x-transition.opacity class="fixed inset-0 bg-zinc-950/70 backdrop-blur-sm" @click="openDetailModal = false"></div>
                                        
                                        <div x-show="openDetailModal" x-transition.scale.95 class="relative w-full max-w-md rounded-xl border border-zinc-800 bg-zinc-900 p-6 shadow-xl text-left text-zinc-300">
                                            <div class="flex items-center justify-between border-b border-zinc-800 pb-3 mb-4">
                                                <h3 class="text-lg font-bold text-white">Ficha del Atleta</h3>
                                                <button @click="openDetailModal = false" class="text-zinc-400 hover:text-white">
                                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>

                                            <div class="space-y-4">
                                                <div class="flex justify-center bg-white p-4 rounded-lg max-w-[200px] mx-auto border border-zinc-800 shadow-inner">
                                                    @if($competidor->qr_imagen_path)
                                                        <img src="{{ asset('storage/' . $competidor->qr_imagen_path) }}" alt="Código QR Competidor" class="w-full h-auto">
                                                    @else
                                                        <span class="text-xs text-zinc-500 text-center">QR no generado</span>
                                                    @endif
                                                </div>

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

                                            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 border-t border-zinc-800 pt-4 mt-6">
                                                <button type="button" @click="openDetailModal = false" class="w-full sm:w-auto rounded-lg bg-zinc-800 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-700 hover:text-white">
                                                    Cerrar Ficha
                                                </button>
                                                <a 
                                                    href="{{ route('competidores.imprimir', $competidor) }}" 
                                                    target="_blank" 
                                                    class="w-full sm:w-auto text-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-emerald-700"
                                                >
                                                    Imprimir Credencial
                                                </a>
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