<div class="w-full rounded-2xl bg-zinc-950 p-4 text-zinc-100 shadow-xl space-y-4 antialiased">
    {{-- Encabezado con Filtro --}}
    <div class="flex flex-col gap-4 rounded-xl border border-zinc-800 bg-[#111111] p-6 shadow-md sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-white">{{ $bracketSeleccionado->categoria->nombre ?? 'Bracket' }}</h2>
            <p class="mt-1 text-sm text-zinc-400">
                Estado: <span class="font-medium capitalize text-indigo-400">{{ str_replace('_', ' ', $bracketSeleccionado->estado ?? 'pendiente') }}</span> · 
                <span class="text-zinc-300">
                    {{ $bracketSeleccionado ? $bracketSeleccionado->combates->count() : 0 }} combates
                </span>
            </p>
        </div>

        <div class="w-full sm:max-w-xs">
            <label for="tatamiId" class="mb-1.5 block text-sm font-medium text-zinc-300">Filtrar por tatami</label>
            <input id="tatamiId" type="number" wire:model.live="tatamiId" placeholder="ID del tatami..." 
                   class="w-full rounded-lg border border-zinc-700 bg-zinc-900 px-3 py-2 text-sm text-zinc-100 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 placeholder:text-zinc-600 transition-colors" />
        </div>
    </div>

    {{-- Estado Vacío si no hay combates asignados o filtrados --}}
    @php
        // Agrupamos los combates directamente obtenidos desde el query builder limpio del padre
        $combatesFiltrados = $bracketSeleccionado 
            ? $bracketSeleccionado->combates->when($tatamiId, fn($query) => $query->where('tatami_id', $tatamiId))
            : collect();

        $agrupadosPorRonda = $combatesFiltrados->groupBy('ronda');
    @endphp

    @if ($agrupadosPorRonda->isEmpty())
        <div class="rounded-xl border border-dashed border-zinc-700 bg-[#111111] p-8 text-center shadow-sm">
            <p class="text-sm text-zinc-500">No hay combates para mostrar en este filtro.</p>
        </div>
    @else
        {{-- Grilla de Rondas --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($agrupadosPorRonda as $ronda => $combates)
                {{-- Columna de la Ronda --}}
                <div wire:key="ronda-{{ $ronda }}-{{ mt_rand() }}" class="rounded-xl border border-zinc-800 bg-[#0a0a0a] p-4 shadow-sm">
                    <div class="mb-4 flex items-center justify-between border-b border-zinc-800 pb-3">
                        <h3 class="text-sm font-bold uppercase tracking-wide text-zinc-300">Ronda {{ $ronda }}</h3>
                    </div>

                    <div class="space-y-3">
                        @foreach ($combates as $combate)
                            {{-- Tarjeta del Combate --}}
                            <div wire:key="combate-{{ $combate->id }}-{{ $combate->puntos_azul }}-{{ $combate->puntos_rojo }}" 
                                 class="flex flex-col rounded-xl border bg-[#111111] p-3 shadow-md transition-all hover:border-indigo-500/50 hover:shadow-lg
                                 {{ $combate->estado === 'finalizado' ? 'border-emerald-500/30' : 'border-zinc-800' }}">
                                
                                {{-- Cabecera: ID, Estado y Tatami --}}
                                <div class="mb-3 flex items-center justify-between border-b border-zinc-800/50 pb-2">
                                    <span class="text-xs font-mono font-semibold text-zinc-500">Pelea #{{ $combate->id }}</span>
                                    <div class="flex items-center gap-2">
                                        @if($combate->tatami_id)
                                            <span class="text-[10px] font-bold bg-zinc-800 px-1.5 py-0.5 rounded text-zinc-300 border border-zinc-700">T: {{ $combate->tatami_id }}</span>
                                        @endif
                                        <x-status-badge :status="$combate->estado" />
                                    </div>
                                </div>

                                {{-- Competidores --}}
                                <div class="flex flex-col gap-2 mb-4">
                                    {{-- Azul (Chung) --}}
                                    <div class="flex items-center justify-between group">
                                        <div class="flex items-center gap-2 overflow-hidden">
                                            <div class="w-1.5 h-6 bg-blue-600 rounded-full shadow-[0_0_8px_rgba(37,99,235,0.5)]"></div>
                                            <span class="text-sm truncate {{ $combate->ganador_id == $combate->competidor_azul_id ? 'font-bold text-white' : 'font-medium text-zinc-300' }}" title="{{ $combate->competidorAzul->nombre_completo ?? 'Por definir' }}">
                                                {{ $combate->competidorAzul->nombre_completo ?? 'Por definir' }}
                                            </span>
                                        </div>
                                        <span class="text-sm font-bold {{ $combate->ganador_id == $combate->competidor_azul_id ? 'text-blue-400' : 'text-zinc-500 group-hover:text-zinc-300' }}">
                                            {{ $combate->puntos_azul ?? 0 }}
                                        </span>
                                    </div>

                                    {{-- Rojo (Hong) --}}
                                    <div class="flex items-center justify-between group">
                                        <div class="flex items-center gap-2 overflow-hidden">
                                            <div class="w-1.5 h-6 bg-red-600 rounded-full shadow-[0_0_8px_rgba(220,38,38,0.5)]"></div>
                                            <span class="text-sm truncate {{ $combate->ganador_id == $combate->competidor_rojo_id ? 'font-bold text-white' : 'font-medium text-zinc-300' }}" title="{{ $combate->competidorRojo->nombre_completo ?? 'Por definir' }}">
                                                {{ $combate->competidorRojo->nombre_completo ?? 'Por definir' }}
                                            </span>
                                        </div>
                                        <span class="text-sm font-bold {{ $combate->ganador_id == $combate->competidor_rojo_id ? 'text-red-400' : 'text-zinc-500 group-hover:text-zinc-300' }}">
                                            {{ $combate->puntos_rojo ?? 0 }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Botón de Acción --}}
                                <button wire:click="$dispatch('editar-combate', { id: {{ $combate->id }} })" 
                                        class="w-full rounded-lg bg-indigo-500/10 px-3 py-2 text-xs font-semibold text-indigo-400 border border-indigo-500/20 hover:bg-indigo-50 hover:text-white transition-all duration-200">
                                    {{ $combate->estado === 'finalizado' ? 'Ver / Editar Resultado' : 'Gestionar Combate' }}
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- El Modal se mantiene dentro de la raíz HTML --}}
    <livewire:editar-combate-modal />
</div>