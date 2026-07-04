<div class="mx-auto w-full max-w-lg">
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6 space-y-1">
            <h2 class="text-lg font-semibold text-slate-900">Registro de check-in</h2>
            <p class="text-sm text-slate-500">
                Escanee el código QR del competidor o pegue el UUID. El check-in se procesará automáticamente al completar 36 caracteres.
            </p>
        </div>

        <form wire:submit.prevent="procesarCheckIn" class="space-y-5">
            <div>
                <label for="qrInput" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Código QR / UUID
                </label>
                <input
                    id="qrInput"
                    type="text"
                    wire:model.live="qrInput"
                    autocomplete="off"
                    inputmode="text"
                    placeholder="Escanee o pegue el UUID del competidor"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-base shadow-sm transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 sm:text-lg"
                />
                @error('qrInput')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="pesoInput" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Peso oficial (kg)
                </label>
                <input
                    id="pesoInput"
                    type="number"
                    step="0.1"
                    min="0"
                    wire:model="pesoInput"
                    placeholder="Ej. 45.5"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-base shadow-sm transition-all duration-200 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                />
                @error('pesoInput')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="procesarCheckIn, qrInput"
                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
            >
                <span wire:loading.remove wire:target="procesarCheckIn, qrInput">Procesar check-in</span>
                <span wire:loading wire:target="procesarCheckIn, qrInput" class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Procesando…
                </span>
            </button>
        </form>

        @if ($resultado)
            @php
                $alertClasses = match ($tipoResultado) {
                    'exito' => 'border-green-200 bg-green-50 text-green-800',
                    'no_encontrado', 'peso_invalido' => 'border-red-200 bg-red-50 text-red-800',
                    'pago_pendiente' => 'border-amber-200 bg-amber-50 text-amber-900',
                    default => 'border-slate-200 bg-slate-50 text-slate-800',
                };
                $alertTitle = match ($tipoResultado) {
                    'exito' => 'Check-in exitoso',
                    'no_encontrado' => 'Competidor no encontrado',
                    'peso_invalido' => 'Peso no válido',
                    'pago_pendiente' => 'Pago pendiente',
                    default => 'Resultado',
                };
            @endphp
            <div
                role="alert"
                class="mt-6 rounded-lg border px-4 py-3 {{ $alertClasses }}"
            >
                <p class="text-sm font-semibold">{{ $alertTitle }}</p>
                <p class="mt-1 text-sm">{{ $resultado }}</p>
            </div>
        @endif
    </div>
</div>
