<div class="mx-auto w-full max-w-xl" 
     x-data="{ 
        scanning: false,
        html5QrCode: null,
        startScanner() {
            this.scanning = true;
            this.$nextTick(() => {
                try {
                    this.html5QrCode = new Html5Qrcode('reader');
                    this.html5QrCode.start(
                        { facingMode: 'environment' }, 
                        { fps: 12, qrbox: 250 },
                        (decodedText) => {
                            // Trim en JS para evitar saltos de línea ocultos (\n)
                            let cleanText = decodedText.trim();
                            $wire.set('qrInput', cleanText);
                            
                            // Forzamos el procesamiento inmediato al escanear con éxito
                            $wire.procesarCheckIn();
                            this.stopScanner();
                        }
                    ).catch(err => {
                        console.error('Error al iniciar la cámara:', err);
                        this.scanning = false;
                    });
                } catch (e) {
                    console.error('Error de inicialización:', e);
                    this.scanning = false;
                }
            });
        },
        stopScanner() {
            if (this.html5QrCode) {
                this.html5QrCode.stop().then(() => {
                    this.scanning = false;
                }).catch(err => console.error('Error al detener la cámara:', err));
            } else {
                this.scanning = false;
            }
        }
     }">

    {{-- Contenedor Principal en Dark Mode --}}
    <div class="rounded-2xl bg-zinc-900 p-8 shadow-xl border border-zinc-800">
        
        {{-- Barra de Acciones Superior --}}
        <div class="mb-6 flex items-center justify-between gap-4">
            {{-- Botón Regresar al Bracket --}}
            <a 
                href="{{ url()->previous() }}" 
                class="inline-flex items-center gap-2 rounded-lg border border-zinc-700 bg-zinc-800/50 px-4 py-2.5 text-xs font-semibold text-zinc-300 shadow-sm transition-colors hover:bg-zinc-700 hover:text-white focus:outline-none"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Regresar al Bracket
            </a>

            {{-- Botón de Cámara --}}
            <button 
                type="button" 
                @click="scanning ? stopScanner() : startScanner()" 
                class="inline-flex items-center gap-2 rounded-lg border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-xs font-semibold text-zinc-300 shadow-sm transition-colors hover:bg-zinc-700 hover:text-white focus:outline-none"
            >
                <svg x-show="!scanning" class="h-4 w-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <svg x-show="scanning" class="h-4 w-4 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span x-text="scanning ? 'Detener Cámara' : 'Escanear con Cámara'"></span>
            </button>
        </div>
        
        {{-- Área de renderizado de la cámara --}}
        <div x-show="scanning" x-transition wire:ignore class="mb-5 overflow-hidden rounded-xl border border-zinc-800 bg-zinc-950 p-1">
            <div id="reader" class="w-full overflow-hidden rounded-lg"></div>
            <div class="py-2 text-center bg-zinc-950">
                <span class="text-xs font-medium text-zinc-500 animate-pulse">Buscando código QR...</span>
            </div>
        </div>

        {{-- Formulario --}}
        <form wire:submit.prevent="procesarCheckIn" class="space-y-6">
            {{-- Código del Competidor --}}
            <div>
                <label for="qrInput" class="block text-sm font-medium text-zinc-300 mb-2">
                    Código del Competidor (UUID)
                </label>
                <input 
                    id="qrInput" 
                    type="text" 
                    wire:model.live="qrInput" 
                    placeholder="Escanee o pegue el código aquí"
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-4 py-3 text-base text-white placeholder-zinc-600 transition-all focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 focus:outline-none"
                />
            </div>
            
            {{-- Peso Oficial (kg) --}}
            <div>
                <label for="pesoInput" class="block text-sm font-medium text-zinc-300 mb-2">
                    Peso Oficial (kg)
                </label>
                <input 
                    id="pesoInput" 
                    type="number" 
                    wire:model="pesoInput" 
                    step="0.1" 
                    placeholder="Ej. 65.5" 
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-950 px-4 py-3 text-base text-white placeholder-zinc-600 transition-all focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 focus:outline-none"
                />
            </div>
            
            {{-- Botón Enviar --}}
            <button 
                type="submit" 
                class="w-full rounded-lg bg-indigo-600 py-3.5 text-center text-base font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors focus:outline-none focus:ring-4 focus:ring-indigo-600/20"
            >
                Procesar Check-in
            </button>
        </form>

        {{-- Alertas de Respuesta adaptadas a tus estados personalizados --}}
        @if ($resultado)
            <div class="mt-6 rounded-xl border p-4 transition-all {{ $tipoResultado === 'exito' ? 'bg-emerald-950/20 border-emerald-800/60 text-emerald-400' : 'bg-rose-950/20 border-rose-800/60 text-rose-400' }}">
                <div class="flex items-center gap-2">
                    @if($tipoResultado === 'exito')
                        <svg class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @else
                        <svg class="h-5 w-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @endif
                    <p class="text-sm font-semibold">{{ $resultado }}</p>
                </div>
            </div>
        @endif
    </div>

    @assets
    <script src="https://unpkg.com/html5-qrcode" defer></script>
    @endassets
</div>