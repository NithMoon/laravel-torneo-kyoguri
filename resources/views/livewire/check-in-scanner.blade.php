<div class="bg-white p-4 rounded shadow space-y-4">
    <input wire:model.live="qrInput" class="border p-4 text-2xl w-full" placeholder="Escanee o pegue el UUID" />
    <input wire:model="pesoInput" type="number" step="0.1" class="border p-3 w-full" placeholder="Peso oficial (kg)" />
    <button wire:click="procesarCheckIn" class="bg-blue-600 text-white px-4 py-2 rounded">Procesar</button>

    @if($resultado)
        <div class="p-3 rounded {{ $tipoResultado === 'exito' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
            {{ $resultado }}
        </div>
    @endif
</div>
