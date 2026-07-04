<div class="space-y-4">
    <div class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">
                {{ $bracket->categoria->nombre ?? 'Bracket' }}
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Estado: <span class="font-medium capitalize">{{ str_replace('_', ' ', $bracket->estado) }}</span>
                · {{ $agrupados->flatten()->count() }} combates
            </p>
        </div>

        <div class="w-full sm:max-w-xs">
            <label for="tatamiId" class="mb-1.5 block text-sm font-medium text-slate-700">
                Filtrar por tatami (opcional)
            </label>
            <input
                id="tatamiId"
                type="number"
                min="1"
                wire:model.live="tatamiId"
                placeholder="ID del tatami"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            />
            @error('tatamiId')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @if ($agrupados->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center shadow-sm">
            <p class="text-sm text-slate-600">No hay combates para mostrar con los filtros actuales.</p>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($agrupados as $ronda => $combates)
                <div
                    wire:key="ronda-{{ $ronda }}"
                    class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
                >
                    <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">
                            Ronda {{ $ronda }}
                        </h3>
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">
                            {{ $combates->count() }}
                        </span>
                    </div>

                    <div class="space-y-3">
                        @foreach ($combates as $combate)
                            @php
                                $estadoClasses = match ($combate->estado) {
                                    'finalizado' => 'border-green-200 bg-green-50',
                                    'en_progreso' => 'border-amber-300 bg-amber-50 ring-1 ring-amber-200',
                                    'en_llamado' => 'border-blue-200 bg-blue-50',
                                    default => 'border-slate-200 bg-slate-50',
                                };
                            @endphp
                            <div
                                wire:key="combate-{{ $combate->id }}"
                                class="rounded-lg border p-3 {{ $estadoClasses }}"
                            >
                                <div class="mb-2 flex items-center justify-between gap-2">
                                    <span class="text-xs font-mono text-slate-500">#{{ $combate->id }}</span>
                                    <x-status-badge :status="$combate->estado" />
                                </div>

                                <div class="space-y-1 text-sm">
                                    <p class="truncate font-medium text-red-700">
                                        {{ $combate->competidorRojo->nombre_completo ?? 'Por definir' }}
                                    </p>
                                    <p class="text-center text-xs text-slate-400">vs</p>
                                    <p class="truncate font-medium text-blue-700">
                                        {{ $combate->competidorAzul->nombre_completo ?? 'Por definir' }}
                                    </p>
                                </div>

                                <div class="mt-3 flex items-center justify-between rounded-md bg-white/70 px-2 py-1.5 text-sm font-semibold tabular-nums">
                                    <span class="text-red-600">{{ $combate->puntos_rojo ?? 0 }}</span>
                                    <span class="text-xs font-normal text-slate-400">puntos</span>
                                    <span class="text-blue-600">{{ $combate->puntos_azul ?? 0 }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
