<div class="relative" x-data="{ open: false }" @click.outside="open = false">
    <button
        type="button"
        @click="open = !open"
        class="relative inline-flex items-center gap-1.5 rounded-lg p-2 text-sm text-slate-500 transition-all duration-200 hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
        aria-label="Notificaciones"
        aria-expanded="false"
        :aria-expanded="open"
    >
        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
        </svg>
        @if ($sinLeer > 0)
            <span class="absolute -right-0.5 -top-0.5 inline-flex min-h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1.5 text-xs font-bold text-white">
                {{ $sinLeer > 9 ? '9+' : $sinLeer }}
            </span>
        @endif
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-1"
        x-cloak
        class="absolute right-0 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-slate-200 bg-white text-slate-800 shadow-lg sm:w-96"
    >
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <h3 class="text-sm font-semibold text-slate-900">Notificaciones</h3>
            @if ($sinLeer > 0)
                <button
                    type="button"
                    wire:click="marcarTodasLeidas"
                    wire:loading.attr="disabled"
                    wire:target="marcarTodasLeidas"
                    class="text-xs font-medium text-indigo-600 transition-all duration-200 hover:text-indigo-700 disabled:opacity-60"
                >
                    <span wire:loading.remove wire:target="marcarTodasLeidas">Marcar todas como leídas</span>
                    <span wire:loading wire:target="marcarTodasLeidas">Actualizando…</span>
                </button>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto">
            @forelse ($notificaciones as $notificacion)
                <div
                    wire:key="notificacion-{{ $notificacion->id }}"
                    class="border-b border-slate-100 px-4 py-3 last:border-b-0 {{ $notificacion->leida ? 'bg-white' : 'bg-indigo-50/60' }}"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900">
                                {{ $notificacion->titulo }}
                            </p>
                            <p class="mt-1 text-sm text-slate-600">
                                {{ $notificacion->mensaje }}
                            </p>
                            @if ($notificacion->enviada_at)
                                <p class="mt-1.5 text-xs text-slate-400">
                                    {{ \Carbon\Carbon::parse($notificacion->enviada_at)->diffForHumans() }}
                                </p>
                            @endif
                        </div>

                        @if (! $notificacion->leida)
                            <button
                                type="button"
                                wire:click="marcarLeida({{ $notificacion->id }})"
                                wire:loading.attr="disabled"
                                wire:target="marcarLeida"
                                class="shrink-0 rounded-md px-2 py-1 text-xs font-medium text-indigo-600 transition-all duration-200 hover:bg-indigo-100 disabled:opacity-60"
                                title="Marcar como leída"
                            >
                                <span wire:loading.remove wire:target="marcarLeida">Leída</span>
                                <span wire:loading wire:target="marcarLeida">…</span>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center">
                    <p class="text-sm text-slate-500">No tienes notificaciones.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
