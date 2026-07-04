<div>
    @if (! $combateActual)
        <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center shadow-sm">
            <p class="text-base font-medium text-slate-700">No hay combate activo en este tatami</p>
            <p class="mt-2 text-sm text-slate-500">El marcador se actualizará cuando se active un combate.</p>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 bg-slate-50 px-4 py-3 sm:px-6">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Combate en curso</p>
                <p class="text-sm text-slate-700">
                    Ronda {{ $combateActual->ronda }} · Posición {{ $combateActual->posicion }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 sm:p-6">
                {{-- Competidor rojo --}}
                <div class="flex flex-col rounded-lg bg-red-600 p-4 text-center text-white shadow-sm sm:p-6">
                    <p class="truncate text-sm font-medium opacity-90">Chung (Rojo)</p>
                    <p class="mt-1 truncate text-base font-semibold sm:text-lg">
                        {{ $combateActual->competidorRojo->nombre_completo ?? 'Sin asignar' }}
                    </p>
                    <div class="my-4 text-5xl font-black tabular-nums sm:text-6xl">
                        {{ $combateActual->puntos_rojo ?? 0 }}
                    </div>
                    <p class="mb-4 text-xs opacity-80">
                        Gam-jeom: {{ $combateActual->penalizaciones_rojo ?? 0 }}
                    </p>
                    <div class="mt-auto flex flex-col gap-2 sm:flex-row sm:justify-center">
                        <button
                            type="button"
                            wire:click="agregarPuntoRojo"
                            wire:loading.attr="disabled"
                            wire:target="agregarPuntoRojo"
                            class="rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-red-700 shadow-sm transition hover:bg-red-50 disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="agregarPuntoRojo">+1 punto</span>
                            <span wire:loading wire:target="agregarPuntoRojo">…</span>
                        </button>
                        <button
                            type="button"
                            wire:click="agregarGamjeomRojo"
                            wire:loading.attr="disabled"
                            wire:target="agregarGamjeomRojo"
                            class="rounded-lg bg-red-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-800 disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="agregarGamjeomRojo">Gam-jeom</span>
                            <span wire:loading wire:target="agregarGamjeomRojo">…</span>
                        </button>
                    </div>
                </div>

                {{-- Competidor azul --}}
                <div class="flex flex-col rounded-lg bg-blue-600 p-4 text-center text-white shadow-sm sm:p-6">
                    <p class="truncate text-sm font-medium opacity-90">Hong (Azul)</p>
                    <p class="mt-1 truncate text-base font-semibold sm:text-lg">
                        {{ $combateActual->competidorAzul->nombre_completo ?? 'Sin asignar' }}
                    </p>
                    <div class="my-4 text-5xl font-black tabular-nums sm:text-6xl">
                        {{ $combateActual->puntos_azul ?? 0 }}
                    </div>
                    <p class="mb-4 text-xs opacity-80">
                        Gam-jeom: {{ $combateActual->penalizaciones_azul ?? 0 }}
                    </p>
                    <div class="mt-auto flex flex-col gap-2 sm:flex-row sm:justify-center">
                        <button
                            type="button"
                            wire:click="agregarPuntoAzul"
                            wire:loading.attr="disabled"
                            wire:target="agregarPuntoAzul"
                            class="rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 shadow-sm transition hover:bg-blue-50 disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="agregarPuntoAzul">+1 punto</span>
                            <span wire:loading wire:target="agregarPuntoAzul">…</span>
                        </button>
                        <button
                            type="button"
                            wire:click="agregarGamjeomAzul"
                            wire:loading.attr="disabled"
                            wire:target="agregarGamjeomAzul"
                            class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="agregarGamjeomAzul">Gam-jeom</span>
                            <span wire:loading wire:target="agregarGamjeomAzul">…</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-200 px-4 py-4 sm:px-6">
                <button
                    type="button"
                    wire:click="abrirModalCierre"
                    class="w-full rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-700 sm:w-auto"
                >
                    Cerrar combate
                </button>
            </div>
        </div>
    @endif

    {{-- Modal de cierre --}}
    @if ($mostrarModal && $combateActual)
        <div
            class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-cierre-titulo"
        >
            <div
                class="absolute inset-0 bg-slate-900/60"
                wire:click="$set('mostrarModal', false)"
            ></div>

            <div class="relative w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-xl">
                <h3 id="modal-cierre-titulo" class="text-lg font-semibold text-slate-900">
                    Confirmar cierre del combate
                </h3>
                <p class="mt-2 text-sm text-slate-600">
                    Seleccione al ganador y el motivo del cierre. Esta acción no se puede deshacer.
                </p>

                <div class="mt-5 space-y-4">
                    <div>
                        <p class="mb-2 text-sm font-medium text-slate-700">Ganador</p>
                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                            <button
                                type="button"
                                wire:click="confirmarCierre('rojo', 'puntos')"
                                wire:loading.attr="disabled"
                                wire:target="confirmarCierre"
                                class="rounded-lg bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-red-700 disabled:opacity-60"
                            >
                                <span wire:loading.remove wire:target="confirmarCierre">Gana rojo</span>
                                <span wire:loading wire:target="confirmarCierre">Cerrando…</span>
                            </button>
                            <button
                                type="button"
                                wire:click="confirmarCierre('azul', 'puntos')"
                                wire:loading.attr="disabled"
                                wire:target="confirmarCierre"
                                class="rounded-lg bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 disabled:opacity-60"
                            >
                                <span wire:loading.remove wire:target="confirmarCierre">Gana azul</span>
                                <span wire:loading wire:target="confirmarCierre">Cerrando…</span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <p class="mb-2 text-sm font-medium text-slate-700">Otros motivos de cierre</p>
                        <div class="grid grid-cols-1 gap-2">
                            @foreach ([
                                ['rojo', 'punto_de_oro', 'Punto de oro — gana rojo'],
                                ['azul', 'punto_de_oro', 'Punto de oro — gana azul'],
                                ['rojo', 'superioridad', 'Superioridad — gana rojo'],
                                ['azul', 'superioridad', 'Superioridad — gana azul'],
                                ['rojo', 'descalificacion', 'Descalificación — gana rojo'],
                                ['azul', 'descalificacion', 'Descalificación — gana azul'],
                                ['rojo', 'lesion', 'Lesión — gana rojo'],
                                ['azul', 'lesion', 'Lesión — gana azul'],
                                ['rojo', 'abandono', 'Abandono — gana rojo'],
                                ['azul', 'abandono', 'Abandono — gana azul'],
                                ['rojo', 'no_presentado', 'No presentado — gana rojo'],
                                ['azul', 'no_presentado', 'No presentado — gana azul'],
                            ] as $opcion)
                                <button
                                    wire:key="cierre-{{ $opcion[0] }}-{{ $opcion[1] }}-{{ $loop->index }}"
                                    type="button"
                                    wire:click="confirmarCierre('{{ $opcion[0] }}', '{{ $opcion[1] }}')"
                                    wire:loading.attr="disabled"
                                    wire:target="confirmarCierre"
                                    class="rounded-lg border border-slate-200 px-3 py-2 text-left text-sm text-slate-700 transition hover:bg-slate-50 disabled:opacity-60"
                                >
                                    {{ $opcion[2] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button
                        type="button"
                        wire:click="$set('mostrarModal', false)"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-all duration-200 hover:bg-gray-50"
                    >
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
