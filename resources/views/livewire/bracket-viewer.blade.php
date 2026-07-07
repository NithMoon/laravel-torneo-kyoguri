<div class="space-y-4">
    {{-- Encabezado con Filtro --}}
    <div class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">{{ $bracket->categoria->nombre ?? 'Bracket' }}</h2>
            <p class="mt-1 text-sm text-slate-500">
                Estado: <span class="font-medium capitalize">{{ str_replace('_', ' ', $bracket->estado) }}</span> · {{ $agrupados->flatten()->count() }} combates
            </p>
        </div>

        <div class="w-full sm:max-w-xs">
            <label for="tatamiId" class="mb-1.5 block text-sm font-medium text-slate-700">Filtrar por tatami</label>
            <input id="tatamiId" type="number" wire:model.live="tatamiId" placeholder="ID del tatami..." 
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:ring-2 focus:ring-indigo-500/20" />
        </div>
    </div>

    @if ($agrupados->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center shadow-sm">
            <p class="text-sm text-slate-600">No hay combates para mostrar.</p>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($agrupados as $ronda => $combates)
                <div wire:key="ronda-{{ $ronda }}" class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 shadow-sm">
                    <div class="mb-4 flex items-center justify-between border-b border-slate-200 pb-3">
                        <h3 class="text-sm font-bold uppercase tracking-wide text-slate-800">Ronda {{ $ronda }}</h3>
                    </div>

                    <div class="space-y-3">
                        @foreach ($combates as $combate)
                            <div wire:key="combate-{{ $combate->id }}" 
                                 class="rounded-lg border bg-white p-3 shadow-sm transition-all hover:shadow-md 
                                 {{ $combate->estado === 'finalizado' ? 'border-green-200' : 'border-slate-200' }}">
                                
                                {{-- Cabecera: ID, Estado y Tatami --}}
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="text-xs font-mono text-slate-400">#{{ $combate->id }}</span>
                                    <div class="flex items-center gap-2">
                                        @if($combate->tatami_id)
                                            <span class="text-[10px] font-bold bg-slate-100 px-1.5 py-0.5 rounded text-slate-600">T: {{ $combate->tatami_id }}</span>
                                        @endif
                                        <x-status-badge :status="$combate->estado" />
                                    </div>
                                </div>

                                {{-- Competidores --}}
                                <div class="space-y-1.5 text-sm">
                                    {{-- Rojo --}}
                                    <div class="flex justify-between items-center {{ $combate->ganador_id == $combate->competidor_rojo_id ? 'font-bold text-red-700' : 'text-slate-600' }}">
                                        <span class="truncate">{{ $combate->competidorRojo->nombre_completo ?? 'Por definir' }}</span>
                                        <span class="bg-red-50 text-red-700 px-1.5 rounded text-xs">{{ $combate->puntos_rojo ?? 0 }}</span>
                                    </div>
                                    <div class="flex justify-between items-center {{ $combate->ganador_id == $combate->competidor_azul_id ? 'font-bold text-blue-700' : 'text-slate-600' }}">
                                        <span class="truncate">{{ $combate->competidorAzul->nombre_completo ?? 'Por definir' }}</span>
                                        <span class="bg-blue-50 text-blue-700 px-1.5 rounded text-xs">{{ $combate->puntos_azul ?? 0 }}</span>
                                    </div>
                                </div>

                                {{-- Botón de Acción --}}
                                <button wire:click="$dispatch('editar-combate', { id: {{ $combate->id }} })" 
                                        class="mt-3 w-full rounded-md bg-indigo-50 px-2 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100 transition-colors">
                                    {{ $combate->estado === 'finalizado' ? 'Ver/Editar Resultado' : 'Gestionar Combate' }}
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>