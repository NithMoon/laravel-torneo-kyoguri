<div wire:poll.5s class="min-h-screen bg-slate-900 px-4 py-6 sm:px-8 sm:py-10">
    <header class="mx-auto mb-8 max-w-5xl text-center">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Torneo Kyrougi</p>
        <h1 class="mt-2 text-2xl font-black uppercase tracking-widest text-white sm:text-3xl">
            Área de combate
        </h1>
        <p class="mt-2 text-sm text-slate-400 sm:text-base">
            Categoría: <span class="font-medium text-slate-200">{{ $bracket->categoria->nombre ?? $categoria_id }}</span>
        </p>
        <p class="mt-1 text-xs text-slate-500">Actualización automática cada 5 segundos</p>
    </header>

    @if ($bracket->combates_por_ronda->isEmpty())
        <div class="mx-auto max-w-md rounded-lg border border-slate-700 bg-slate-800 p-8 text-center shadow-sm">
            <p class="text-sm text-slate-300">Aún no hay combates generados para esta categoría.</p>
        </div>
    @else
        <div class="mx-auto flex max-w-full flex-col items-center gap-8 overflow-x-auto pb-8 lg:flex-row lg:items-start lg:justify-center lg:gap-10">
            @foreach ($bracket->combates_por_ronda as $ronda => $combates)
                <section
                    wire:key="public-ronda-{{ $ronda }}"
                    class="flex w-full min-w-[260px] max-w-xs flex-col gap-6 sm:min-w-[280px]"
                >
                    <div class="rounded-lg bg-slate-800 py-2 text-center text-xs font-bold uppercase tracking-widest text-slate-300 shadow-sm">
                        Ronda {{ $ronda }}
                    </div>

                    @foreach ($combates as $combate)
                        @php
                            $enProgreso = $combate->estado === 'en_progreso';
                            $finalizado = $combate->estado === 'finalizado';
                        @endphp
                        <article
                            wire:key="public-combate-{{ $combate->id }}"
                            class="overflow-hidden rounded-lg border-l-4 bg-slate-800 shadow-lg {{ $enProgreso ? 'border-amber-400 animate-pulse' : ($finalizado ? 'border-green-500' : 'border-slate-600') }}"
                        >
                            <div class="flex items-center justify-between border-b border-slate-700 bg-slate-900 px-3 py-2">
                                <span class="font-mono text-xs text-slate-500">Combate #{{ $combate->id }}</span>
                                <span class="text-xs font-bold uppercase {{ $finalizado ? 'text-green-400' : ($enProgreso ? 'text-amber-400' : 'text-slate-400') }}">
                                    {{ str_replace('_', ' ', $combate->estado) }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between border-b border-slate-700 bg-blue-900/20 px-3 py-3">
                                <div class="min-w-0 flex-1 truncate pr-2 text-sm font-medium text-slate-200">
                                    <span class="mr-1 text-blue-400" aria-hidden="true">●</span>
                                    {{ $combate->competidorAzul->nombre_completo ?? 'Esperando rival…' }}
                                </div>
                                <div class="text-xl font-bold tabular-nums text-blue-400">
                                    {{ $combate->puntos_azul ?? 0 }}
                                </div>
                            </div>

                            <div class="flex items-center justify-between bg-red-900/20 px-3 py-3">
                                <div class="min-w-0 flex-1 truncate pr-2 text-sm font-medium text-slate-200">
                                    <span class="mr-1 text-red-400" aria-hidden="true">●</span>
                                    {{ $combate->competidorRojo->nombre_completo ?? 'Esperando rival…' }}
                                </div>
                                <div class="text-xl font-bold tabular-nums text-red-400">
                                    {{ $combate->puntos_rojo ?? 0 }}
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>
            @endforeach
        </div>
    @endif
</div>
