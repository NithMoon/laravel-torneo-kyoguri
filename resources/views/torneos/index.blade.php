@extends('layouts.app')

@section('title', 'Torneos')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 dark:border-zinc-800 pb-5">
        <div>
            <flux:heading size="xl">Torneos</flux:heading>
            <flux:subheading>Listado de eventos deportivos registrados en la plataforma.</flux:subheading>
        </div>
        <flux:button href="{{ route('torneos.create') }}" variant="primary" icon="plus">
            Nuevo torneo
        </flux:button>
    </div>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Torneo</flux:table.column>
            <flux:table.column>Ubicación</flux:table.column>
            <flux:table.column>Estado</flux:table.column>
            <flux:table.column align="end">Acciones</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($torneos as $torneo)
                <flux:table.row>
                    <flux:table.cell>
                        <div class="font-medium text-slate-900 dark:text-white">{{ $torneo->nombre }}</div>
                        <div class="text-sm text-slate-500 dark:text-zinc-400">
                            {{ $torneo->fecha_torneo?->format('d/m/Y') ?? 'Sin fecha' }}
                        </div>
                    </flux:table.cell>
                    
                    <flux:table.cell>
                        {{ $torneo->sede }} <span class="mx-1 text-slate-300 dark:text-zinc-600">·</span> {{ $torneo->ciudad }}
                    </flux:table.cell>
                    
                    <flux:table.cell>
                        @if($torneo->estado === 'abierto')
                            <flux:badge color="green" icon="check-circle">Abierto</flux:badge>
                        @elseif($torneo->estado === 'cerrado' || $torneo->estado === 'borrador')
                            <flux:badge color="zinc">{{ ucfirst($torneo->estado) }}</flux:badge>
                        @else
                            <flux:badge>{{ ucfirst($torneo->estado) }}</flux:badge>
                        @endif
                    </flux:table.cell>
                    
                    <flux:table.cell align="end">
                        <flux:button href="{{ route('torneos.show', $torneo) }}" variant="ghost" size="sm" icon-trailing="chevron-right">
                            Detalles
                        </flux:button>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="4">
                        <div class="flex flex-col items-center justify-center py-12 text-center">
                            <flux:icon.calendar class="h-10 w-10 text-slate-300 dark:text-zinc-600 mb-3" />
                            <flux:heading size="sm">No hay torneos registrados</flux:heading>
                            <flux:subheading class="mt-1 max-w-sm">
                                Comienza creando tu primer evento deportivo haciendo clic en el botón superior.
                            </flux:subheading>
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
@endsection