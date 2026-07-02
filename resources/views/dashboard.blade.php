<x-layouts.app>
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        <div class="grid gap-4 md:grid-cols-3">
            <a href="{{ route('torneos.index') }}" class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm transition hover:border-indigo-400 hover:shadow-md dark:border-neutral-700 dark:bg-zinc-900">
                <p class="text-sm font-medium text-neutral-500">Torneos</p>
                <p class="mt-2 text-2xl font-semibold">Gestionar</p>
                <p class="mt-2 text-sm text-neutral-500">Crear, abrir o cerrar inscripciones y generar brackets.</p>
            </a>
            <a href="{{ route('pagos.index') }}" class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm transition hover:border-indigo-400 hover:shadow-md dark:border-neutral-700 dark:bg-zinc-900">
                <p class="text-sm font-medium text-neutral-500">Pagos</p>
                <p class="mt-2 text-2xl font-semibold">Verificar</p>
                <p class="mt-2 text-sm text-neutral-500">Revisa comprobantes y estado de pagos de los competidores.</p>
            </a>
            <a href="{{ route('settings.profile') }}" class="rounded-xl border border-neutral-200 bg-white p-5 shadow-sm transition hover:border-indigo-400 hover:shadow-md dark:border-neutral-700 dark:bg-zinc-900">
                <p class="text-sm font-medium text-neutral-500">Cuenta</p>
                <p class="mt-2 text-2xl font-semibold">Ajustes</p>
                <p class="mt-2 text-sm text-neutral-500">Actualiza tu perfil, contraseña y apariencia.</p>
            </a>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-zinc-900">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold">Torneos recientes</h2>
                        <p class="text-sm text-neutral-500">Accede rápidamente a los últimos eventos del sistema.</p>
                    </div>
                    @if (auth()->user()->rol === 'admin' || auth()->user()->rol === 'organizador')
                        <a href="{{ route('torneos.create') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Nuevo torneo</a>
                    @endif
                </div>

                <div class="mt-4 space-y-3">
                    @php($torneos = \App\Models\Torneo::latest()->take(5)->get())
                    @forelse ($torneos as $torneo)
                        <a href="{{ route('torneos.show', $torneo) }}" class="flex items-center justify-between rounded-lg border border-neutral-200 px-4 py-3 hover:border-indigo-400 dark:border-neutral-700">
                            <div>
                                <p class="font-medium">{{ $torneo->nombre }}</p>
                                <p class="text-sm text-neutral-500">{{ $torneo->fecha_torneo->format('d/m/Y') }} · {{ ucfirst($torneo->estado) }}</p>
                            </div>
                            <span class="text-sm text-neutral-500">#{{ $torneo->id }}</span>
                        </a>
                    @empty
                        <p class="rounded-lg border border-dashed border-neutral-300 p-4 text-sm text-neutral-500">Aún no hay torneos creados.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-zinc-900">
                <h2 class="text-lg font-semibold">Acceso rápido</h2>
                <div class="mt-4 space-y-3">
                    <a href="{{ route('torneos.index') }}" class="block rounded-lg border border-neutral-200 px-4 py-3 text-sm hover:border-indigo-400 dark:border-neutral-700">Ver todos los torneos</a>
                    <a href="{{ route('pagos.index') }}" class="block rounded-lg border border-neutral-200 px-4 py-3 text-sm hover:border-indigo-400 dark:border-neutral-700">Revisar pagos</a>
                    <a href="{{ route('settings.profile') }}" class="block rounded-lg border border-neutral-200 px-4 py-3 text-sm hover:border-indigo-400 dark:border-neutral-700">Actualizar perfil</a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
