<div wire:poll.5s class="min-h-screen bg-slate-900 p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-white uppercase tracking-widest text-center">
            Área de Combate - Categoría: {{ $bracket->categoria->nombre ?? $categoria_id }}
        </h1>
        <p class="text-center text-slate-400 mt-2">Actualización en tiempo real</p>
    </div>

    <div class="flex flex-row justify-center gap-12 overflow-x-auto pb-10">
        
        @foreach($bracket->combates_por_ronda as $ronda => $combates)
            <div class="flex flex-col justify-around min-w-[280px] space-y-8">
                
                <div class="text-center bg-slate-800 text-slate-300 py-1 rounded shadow text-sm font-bold tracking-widest">
                    RONDA {{ $ronda }}
                </div>

                @foreach($combates as $combate)
                    <div class="bg-slate-800 rounded-lg shadow-xl border-l-4 {{ $combate->estado == 'en_progreso' ? 'border-yellow-400 animate-pulse' : 'border-slate-600' }} overflow-hidden relative">
                        
                        <div class="bg-slate-900 px-3 py-1 flex justify-between items-center border-b border-slate-700">
                            <span class="text-xs text-slate-500 font-mono">Combate #{{ $combate->id }}</span>
                            <span class="text-xs font-bold uppercase {{ $combate->estado == 'finalizado' ? 'text-green-500' : 'text-slate-400' }}">
                                {{ str_replace('_', ' ', $combate->estado) }}
                            </span>
                        </div>

                        <div class="p-3 flex justify-between items-center bg-blue-900/10 border-b border-slate-700">
                            <div class="text-slate-200 font-medium truncate pr-2">
                                🔵 {{ $combate->azul->nombres ?? 'Esperando rival...' }}
                            </div>
                            <div class="text-xl font-mono font-bold text-blue-400">
                                {{ $combate->puntos_azul }}
                            </div>
                        </div>

                        <div class="p-3 flex justify-between items-center bg-red-900/10">
                            <div class="text-slate-200 font-medium truncate pr-2">
                                🔴 {{ $combate->rojo->nombres ?? 'Esperando rival...' }}
                            </div>
                            <div class="text-xl font-mono font-bold text-red-400">
                                {{ $combate->puntos_rojo }}
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        @endforeach

    </div>
</div>