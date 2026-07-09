<div class="w-full rounded-2xl bg-zinc-950 p-4 text-zinc-100 shadow-xl space-y-4 antialiased">
    {{-- Encabezado con Filtro --}}
    <div class="flex flex-col gap-4 rounded-xl border border-zinc-800 bg-[#111111] p-6 shadow-md sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-white">{{ $bracket->categoria->nombre ?? 'Bracket' }}</h2>
            <p class="mt-1 text-sm text-zinc-400">
                Estado: <span class="font-medium capitalize text-indigo-400">{{ str_replace('_', ' ', $bracket->estado) }}</span> · <span class="text-zinc-300">{{ $agrupados->flatten()->count() }} combates</span>
            </p>
        </div>

        <div class="w-full sm:max-w-xs">
            <label for="tatamiId" class="mb-1.5 block text-sm font-medium text-zinc-300">Filtrar por tatami</label>
            <input id="tatamiId" type="number" wire:model.live="tatamiId" placeholder="ID del tatami..." 
                   class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-sm text-zinc-100 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 placeholder:text-zinc-600 transition-colors" />
        </div>
    </div>

    {{-- SECCIÓN DEL PODIO (Calculada directamente con el $bracket de esta vista) --}}
    @php
        // Buscamos las posiciones usando la relación de la categoría de este bracket
        $posicionesPodio = \App\Models\PosicionFinal::where('categoria_id', $bracket->categoria_id)
            ->with('competidor')
            ->orderBy('posicion', 'asc')
            ->get();
    @endphp

    @if($bracket->estado === 'finalizado' && $posicionesPodio->isNotEmpty())
        <div class="p-5 bg-[#111111] border border-yellow-500/20 rounded-xl shadow-md transition-all">
            <div class="flex items-center gap-2 mb-4">
                <span class="text-xl">🏆</span>
                <h3 class="text-base font-bold text-yellow-500 tracking-wide">Podio de Ganadores Oficial</h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($posicionesPodio as $posicion)
                    <div class="flex items-center gap-4 p-4 bg-zinc-900/60 border border-zinc-800 rounded-xl relative overflow-hidden">
                        {{-- Indicador lateral de medalla --}}
                        <div class="absolute top-0 left-0 w-1 h-full 
                            @if($posicion->medalla === 'oro') bg-yellow-500 
                            @elseif($posicion->medalla === 'plata') bg-zinc-400 
                            @else bg-amber-700 @endif">
                        </div>

                        <div class="text-2xl filter drop-shadow">
                            @if($posicion->medalla === 'oro') 🥇 
                            @elseif($posicion->medalla === 'plata') 🥈 
                            @else 🥉 @endif
                        </div>

                        <div>
                            <p class="text-[10px] font-bold tracking-widest uppercase text-zinc-500">
                                {{ $posicion->posicion }}° Lugar • {{ ucfirst($posicion->medalla) }}
                            </p>
                            <p class="text-sm font-semibold text-zinc-200 mt-0.5">
                                {{ $posicion->competidor->nombre_completo ?? ($posicion->competidor->nombre . ' ' . ($posicion->competidor->apellido ?? '')) }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Gráfica de Rondas --}}
    @if ($agrupados->isEmpty())
        <div class="rounded-xl border border-dashed border-zinc-700 bg-[#111111] p-8 text-center shadow-sm">
            <p class="text-sm text-zinc-500">No hay combates para mostrar.</p>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($agrupados as $ronda => $combates)
                <div wire:key="ronda-{{ $ronda }}" class="rounded-xl border border-zinc-800 bg-[#0a0a0a] p-4 shadow-sm">
                    <div class="mb-4 flex items-center justify-between border-b border-zinc-800 pb-3">
                        <h3 class="text-sm font-bold uppercase tracking-wide text-zinc-300">Ronda {{ $ronda }}</h3>
                    </div>

                    <div class="space-y-3">
                        @foreach ($combates as $combate)
                            <div wire:key="combate-{{ $combate->id }}" 
                                 class="rounded-xl border bg-[#111111] p-3 shadow-md transition-all hover:border-indigo-500/50 hover:shadow-lg 
                                 {{ $combate->estado === 'finalizado' ? 'border-emerald-500/30' : 'border-zinc-800' }}">
                                
                                {{-- Cabecera: ID, Estado y Tatami --}}
                                <div class="mb-2.5 flex items-center justify-between">
                                    <span class="text-xs font-mono font-semibold text-zinc-500">#{{ $combate->id }}</span>
                                    <div class="flex items-center gap-2">
                                        @if($combate->tatami_id)
                                            <span class="text-[10px] font-bold bg-zinc-800 px-1.5 py-0.5 rounded text-zinc-300 border border-zinc-700">T: {{ $combate->tatami_id }}</span>
                                        @endif
                                        <x-status-badge :status="$combate->estado" />
                                    </div>
                                </div>

                                {{-- Competidores --}}
                                <div class="space-y-2 text-sm">
                                    {{-- Rojo (Hong) --}}
                                    <div class="flex justify-between items-center {{ $combate->ganador_id == $combate->competidor_rojo_id ? 'font-bold text-red-400' : 'text-zinc-400' }}">
                                        <span class="truncate">{{ $combate->competidorRojo->nombre_completo ?? 'Por definir' }}</span>
                                        <span class="bg-red-950/40 text-red-400 border border-red-900/30 px-2 py-0.5 rounded text-xs font-bold">{{ $combate->puntos_rojo ?? 0 }}</span>
                                    </div>
                                    {{-- Azul (Chung) --}}
                                    <div class="flex justify-between items-center {{ $combate->ganador_id == $combate->competidor_azul_id ? 'font-bold text-blue-400' : 'text-zinc-400' }}">
                                        <span class="truncate">{{ $combate->competidorAzul->nombre_completo ?? 'Por definir' }}</span>
                                        <span class="bg-blue-950/40 text-blue-400 border border-blue-900/30 px-2 py-0.5 rounded text-xs font-bold">{{ $combate->puntos_azul ?? 0 }}</span>
                                    </div>
                                </div>

                                {{-- Botón de Acción --}}
                                <button wire:click="$dispatch('editar-combate', { id: {{ $combate->id }} })" 
                                        class="mt-3 w-full rounded-lg bg-indigo-500/10 px-3 py-2 text-xs font-semibold text-indigo-400 border border-indigo-500/20 hover:bg-indigo-500 hover:text-white transition-all duration-200">
                                    {{ $combate->estado === 'finalizado' ? 'Ver/Editar Resultado' : 'Gestionar Combate' }}
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    <livewire:editar-combate-modal />
</div>