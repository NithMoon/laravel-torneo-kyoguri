<div>
    @if($isOpen)
        {{-- Backdrop Fondo Oscuro Translúcido --}}
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm antialiased">
            
            {{-- Contenedor del Modal --}}
            <div class="w-full max-w-lg rounded-2xl border border-zinc-800 bg-zinc-900 p-6 shadow-2xl text-zinc-100">
                
                {{-- Encabezado --}}
                <div class="flex items-center justify-between border-b border-zinc-800 pb-4 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-white">Gestionar Pelea #{{ $combateId }}</h3>
                        <p class="text-xs text-zinc-400 mt-0.5">Control de marcador, tatami y estado del combate.</p>
                    </div>
                    <button wire:click="cerrarModal" class="text-zinc-400 hover:text-white transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Formulario --}}
                <form wire:submit.prevent="guardar" class="space-y-5">
                    
                    {{-- Bloque de Competidores y Puntajes --}}
                    <div class="grid grid-cols-2 gap-4">
                        {{-- Competidor Azul --}}
                        <div class="rounded-xl border border-blue-900/30 bg-blue-950/10 p-4 flex flex-col items-center">
                            <div class="w-3 h-3 bg-blue-600 rounded-full shadow-[0_0_8px_rgba(37,99,235,0.6)] mb-2"></div>
                            <span class="text-xs font-bold text-blue-400 uppercase tracking-wider mb-1">Chung (Azul)</span>
                            <span class="text-sm font-medium text-zinc-200 text-center truncate w-full mb-3" title="{{ $combate->competidorAzul->nombre_completo ?? 'Por definir' }}">
                                {{ $combate->competidorAzul->nombre_completo ?? 'Por definir' }}
                            </span>
                            
                            <label class="w-full text-xs text-zinc-400 mb-1">Puntos</label>
                            <input type="number" wire:model.defer="puntos_azul" 
                                   class="w-full text-center text-xl font-bold rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500" />
                        </div>

                        {{-- Competidor Rojo --}}
                        <div class="rounded-xl border border-red-900/30 bg-red-950/10 p-4 flex flex-col items-center">
                            <div class="w-3 h-3 bg-red-600 rounded-full shadow-[0_0_8px_rgba(220,38,38,0.6)] mb-2"></div>
                            <span class="text-xs font-bold text-red-400 uppercase tracking-wider mb-1">Hong (Rojo)</span>
                            <span class="text-sm font-medium text-zinc-200 text-center truncate w-full mb-3" title="{{ $combate->competidorRojo->nombre_completo ?? 'Por definir' }}">
                                {{ $combate->competidorRojo->nombre_completo ?? 'Por definir' }}
                            </span>
                            
                            <label class="w-full text-xs text-zinc-400 mb-1">Puntos</label>
                            <input type="number" wire:model.defer="puntos_rojo" 
                                   class="w-full text-center text-xl font-bold rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" />
                        </div>
                    </div>

                    {{-- Configuración de Estatus y Tatami --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="estado" class="mb-1.5 block text-sm font-medium text-zinc-300">Estado del combate</label>
                            <select id="estado" wire:model="estado" 
                                    class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-zinc-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                <option value="pendiente">Pendiente</option>
                                <option value="en_progreso">En Progreso</option>
                                <option value="finalizado">Finalizado</option>
                            </select>
                        </div>

                        <div>
                            <label for="tatami_id" class="mb-1.5 block text-sm font-medium text-zinc-300">Asignar Tatami</label>
                            <input id="tatami_id" type="number" wire:model.defer="tatami_id" placeholder="N° Tatami"
                                   class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-zinc-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" />
                        </div>
                    </div>

                    {{-- Definición del Ganador (Obligatorio/Sugerido si se finaliza) --}}
                    <div>
                        <label for="ganador_id" class="mb-1.5 block text-sm font-medium text-zinc-300">Ganador del combate</label>
                        <select id="ganador_id" wire:model.defer="ganador_id" 
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-2 text-sm text-zinc-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                            <option value="">-- Decisión Automática por Puntos --</option>
                            @if($combate->competidor_azul_id)
                                <option value="{{ $combate->competidor_azul_id }}">Ganador: Azul ({{ $combate->competidorAzul->nombre_completo ?? 'Chung' }})</option>
                            @endif
                            @if($combate->competidor_rojo_id)
                                <option value="{{ $combate->competidor_rojo_id }}">Ganador: Rojo ({{ $combate->competidorRojo->nombre_completo ?? 'Hong' }})</option>
                            @endif
                        </select>
                        <p class="text-[11px] text-zinc-500 mt-1">Si se marca como "Finalizado" y queda en automático, el sistema elegirá al competidor con mayor puntaje.</p>
                    </div>

                    {{-- Botones de Acción --}}
                    <div class="flex items-center justify-end gap-3 border-t border-zinc-800 pt-4 mt-6">
                        <button type="button" wire:click="cerrarModal" 
                                class="rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-700 hover:text-white transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md hover:bg-indigo-50 hover:text-indigo-950 transition-all duration-200">
                            Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>