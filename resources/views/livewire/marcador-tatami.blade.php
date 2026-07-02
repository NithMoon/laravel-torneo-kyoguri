<div class="bg-white p-6 rounded shadow">
    <div class="grid grid-cols-2 gap-4 text-center text-white font-semibold">
        <div class="bg-red-600 p-8 rounded">
            <p>{{ $combateActual->competidorRojo->nombre_completo ?? 'Rojo' }}</p>
            <div class="text-5xl">{{ $combateActual->puntos_rojo ?? 0 }}</div>
            <button wire:click="agregarPuntoRojo" class="mt-4 bg-white text-red-700 px-3 py-2 rounded">+1</button>
            <button wire:click="agregarGamjeomRojo" class="mt-2 bg-white text-red-700 px-3 py-2 rounded">Gam-jeom</button>
        </div>
        <div class="bg-blue-600 p-8 rounded">
            <p>{{ $combateActual->competidorAzul->nombre_completo ?? 'Azul' }}</p>
            <div class="text-5xl">{{ $combateActual->puntos_azul ?? 0 }}</div>
            <button wire:click="agregarPuntoAzul" class="mt-4 bg-white text-blue-700 px-3 py-2 rounded">+1</button>
            <button wire:click="agregarGamjeomAzul" class="mt-2 bg-white text-blue-700 px-3 py-2 rounded">Gam-jeom</button>
        </div>
    </div>
    <div class="mt-4">
        <button wire:click="abrirModalCierre" class="bg-slate-800 text-white px-4 py-2 rounded">Cerrar combate</button>
    </div>
</div>
