@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Resumen general del sistema')

@section('content')
    <div class="space-y-8 animate-fade-in">
        
        {{-- Tarjetas de acceso rápido superiores --}}
        <div class="grid gap-5 md:grid-cols-3">
            
            <a href="{{ route('torneos.index') }}" class="group relative rounded-2xl border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/50 p-6 shadow-sm backdrop-blur-md transition-all duration-300 hover:border-indigo-500/50 hover:shadow-md hover:-translate-y-1">
                <flux:subheading class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Torneos</flux:subheading>
                <flux:heading size="lg" class="mt-1 font-bold">Gestionar</flux:heading>
                <flux:subheading class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-zinc-400">Crear, abrir o cerrar inscripciones y generar brackets de competencia.</flux:subheading>
                <div class="absolute bottom-6 right-6 text-slate-300 dark:text-zinc-700 group-hover:text-indigo-500 group-hover:scale-110 transition-all duration-300">
                    <flux:icon.trophy class="h-6 w-6" />
                </div>
            </a>

            {{-- CORRECCIÓN: Apunta a torneos.index en lugar de pagos.index($torneo) --}}
            <a href="{{ route('torneos.index') }}" class="group relative rounded-2xl border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/50 p-6 shadow-sm backdrop-blur-md transition-all duration-300 hover:border-emerald-500/50 hover:shadow-md hover:-translate-y-1">
                <flux:subheading class="text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Pagos</flux:subheading>
                <flux:heading size="lg" class="mt-1 font-bold">Verificar</flux:heading>
                <flux:subheading class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-zinc-400">Selecciona un torneo para revisar comprobantes y liquidar pagos.</flux:subheading>
                <div class="absolute bottom-6 right-6 text-slate-300 dark:text-zinc-700 group-hover:text-emerald-500 group-hover:scale-110 transition-all duration-300">
                    <flux:icon.credit-card class="h-6 w-6" />
                </div>
            </a>

            @if (auth()->user()->rol === 'admin' || auth()->user()->rol === 'organizador')
                <a href="{{ route('torneos.create') }}" class="group relative rounded-2xl border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/50 p-6 shadow-sm backdrop-blur-md transition-all duration-300 hover:border-amber-500/50 hover:shadow-md hover:-translate-y-1">
                    <flux:subheading class="text-xs font-semibold uppercase tracking-wider text-amber-600 dark:text-amber-400">Nuevo torneo</flux:subheading>
                    <flux:heading size="lg" class="mt-1 font-bold">Crear Evento</flux:heading>
                    <flux:subheading class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-zinc-400">Configura categorías, sedes y fechas para lanzar un nuevo torneo.</flux:subheading>
                    <div class="absolute bottom-6 right-6 text-slate-300 dark:text-zinc-700 group-hover:text-amber-500 group-hover:scale-110 transition-all duration-300">
                        <flux:icon.plus-circle class="h-6 w-6" />
                    </div>
                </a>
            @else
                <a href="{{ route('settings.profile') }}" class="group relative rounded-2xl border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/50 p-6 shadow-sm backdrop-blur-md transition-all duration-300 hover:border-zinc-500/50 hover:shadow-md hover:-translate-y-1">
                    <flux:subheading class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Cuenta</flux:subheading>
                    <flux:heading size="lg" class="mt-1 font-bold">Ajustes</flux:heading>
                    <flux:subheading class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-zinc-400">Actualiza tus credenciales de acceso, contraseñas y apariencia visual.</flux:subheading>
                    <div class="absolute bottom-6 right-6 text-slate-300 dark:text-zinc-700 group-hover:text-zinc-400 group-hover:scale-110 transition-all duration-300">
                        <flux:icon.cog class="h-6 w-6" />
                    </div>
                </a>
            @endif
        </div>

        {{-- Contenido principal segmentado --}}
        <div class="grid gap-6 lg:grid-cols-[1.3fr_0.7fr]">
            
            {{-- Columna izquierda: Torneos recientes --}}
            <div class="rounded-2xl border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/30 p-6 shadow-sm backdrop-blur-md">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-zinc-800/80 pb-4">
                    <div>
                        <flux:heading size="md">Torneos recientes</flux:heading>
                        <flux:subheading>Accede rápidamente a los últimos eventos del sistema.</flux:subheading>
                    </div>
                    @if (auth()->user()->rol === 'admin' || auth()->user()->rol === 'organizador')
                        <flux:button href="{{ route('torneos.create') }}" variant="ghost" size="sm" icon="plus">
                            Nuevo
                        </flux:button>
                    @endif
                </div>

                <div class="mt-4 space-y-3">
                    @php($torneos = \App\Models\Torneo::latest()->take(5)->get())
                    @forelse ($torneos as $t)
                        <a href="{{ route('torneos.show', $t) }}" class="group flex items-center justify-between rounded-xl border border-slate-100 dark:border-zinc-800/60 bg-slate-50/50 dark:bg-zinc-900/20 px-4 py-3.5 transition-all duration-200 hover:bg-slate-50 dark:hover:bg-zinc-800/40 hover:border-indigo-500/30">
                            <div class="space-y-0.5">
                                <span class="font-semibold text-slate-900 dark:text-white block group-hover:text-indigo-400 transition-colors">{{ $t->nombre }}</span>
                                <div class="flex items-center gap-2">
                                    <flux:subheading size="sm">{{ $t->fecha_torneo->format('d/m/Y') }}</flux:subheading>
                                    <span class="text-slate-300 dark:text-zinc-700">·</span>
                                    
                                    @if($t->estado === 'abierto')
                                        <flux:badge color="green" size="sm">Abierto</flux:badge>
                                    @elseif($t->estado === 'cerrado')
                                        <flux:badge color="red" size="sm">Cerrado</flux:badge>
                                    @elseif($t->estado === 'borrador')
                                        <flux:badge color="zinc" size="sm">Borrador</flux:badge>
                                    @else
                                        <flux:badge color="blue" size="sm">{{ ucfirst($t->estado) }}</flux:badge>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-mono font-medium text-slate-400 bg-slate-100 dark:bg-zinc-800 px-2 py-0.5 rounded">
                                    #{{ $t->id }}
                                </span>
                                <flux:icon.chevron-right class="h-4 w-4 text-slate-400 group-hover:text-indigo-400 group-hover:translate-x-1 transition-all" />
                            </div>
                        </a>
                    @empty
                        <div class="flex flex-col items-center justify-center py-12 text-center border border-dashed border-slate-200 dark:border-zinc-800 rounded-xl bg-slate-50/30 dark:bg-zinc-900/10">
                            <flux:icon.calendar class="h-10 w-10 text-slate-300 dark:text-zinc-700 mb-3" />
                            <flux:heading size="sm">Aún no hay torneos creados</flux:heading>
                            <flux:subheading class="mt-1 max-w-xs text-xs">Crea tu primer evento para inicializar las métricas generales.</flux:subheading>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Columna derecha: Accesos rápidos en bloque --}}
            <div class="rounded-2xl border border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/30 p-6 shadow-sm backdrop-blur-md self-start">
                <flux:heading size="md" class="border-b border-slate-100 dark:border-zinc-800/80 pb-4">Acceso rápido</flux:heading>
                
                <div class="mt-4 space-y-2.5">
                    <flux:button href="{{ route('torneos.index') }}" variant="ghost" class="w-full !justify-between group" icon-trailing="chevron-right">
                        Ver todos los torneos
                    </flux:button>
                    
                    {{-- ARREGLADO: Ahora el href sí apunta correctamente a torneos.index --}}
                    <flux:button href="{{ route('torneos.index') }}" variant="ghost" class="w-full !justify-between group" icon-trailing="chevron-right">
                        Revisar pagos recibidos
                    </flux:button>
                    
                    @if (auth()->user()->rol === 'admin' || auth()->user()->rol === 'organizador')
                        <flux:button href="{{ route('settings.profile') }}" variant="ghost" class="w-full !justify-between group" icon-trailing="chevron-right">
                            Actualizar perfil de la cuenta
                        </flux:button>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection