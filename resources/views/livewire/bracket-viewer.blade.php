<div class="grid gap-4 md:grid-cols-{{ max(1, $agrupados->count()) }}">
    @foreach($agrupados as $ronda => $combates)
        <div class="bg-white p-3 rounded shadow">
            <h3 class="font-semibold mb-3">Ronda {{ $ronda }}</h3>
            @foreach($combates as $combate)
                <div class="border rounded p-2 mb-2 {{ $combate->estado === 'finalizado' ? 'bg-green-50' : '' }}">
                    <p>{{ $combate->competidorRojo->nombre_completo ?? 'TBD' }} vs {{ $combate->competidorAzul->nombre_completo ?? 'TBD' }}</p>
                    <p class="text-sm">{{ $combate->puntos_rojo ?? 0 }} - {{ $combate->puntos_azul ?? 0 }}</p>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
