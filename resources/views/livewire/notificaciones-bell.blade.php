<div class="relative">
    <button class="text-sm">🔔 <span class="bg-red-500 text-white rounded-full px-2 py-0.5 text-xs">{{ $sinLeer }}</span></button>
    <div class="absolute right-0 mt-2 w-72 bg-white text-slate-800 rounded shadow p-2 z-10">
        @foreach($notificaciones as $notificacion)
            <div class="border-b py-2 text-sm">
                <p class="font-semibold">{{ $notificacion->titulo }}</p>
                <p>{{ $notificacion->mensaje }}</p>
            </div>
        @endforeach
    </div>
</div>
