@extends('layouts.app')

@section('title', 'Pagos')
@section('subtitle', 'Verificación de comprobantes e instituciones')

@section('content')
<div class="space-y-6">
    {{-- Encabezado --}}
    <div>
        <h1 class="text-2xl font-bold text-white">Pagos</h1>
        <p class="mt-1 text-sm text-zinc-400">Revisa y valida los pagos registrados por institución.</p>
    </div>

    {{-- Contenedor de la Tabla Estilizada --}}
    <div class="overflow-hidden rounded-xl border border-zinc-800 bg-zinc-900 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-800">
                <thead class="bg-zinc-950">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                            Institución
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400">
                            Estado
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-zinc-400">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 bg-zinc-900">
                    @forelse ($pagos as $pago)
                        <tr class="transition-colors duration-200 hover:bg-zinc-850/40">
                            {{-- Nombre de la Institución --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <svg class="h-4 w-4 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <p class="font-semibold text-zinc-200">{{ $pago->institucion->nombre ?? 'Institución' }}</p>
                                </div>
                            </td>
                            
                            {{-- Badge de Estado --}}
                            <td class="whitespace-nowrap px-6 py-4">
                                <x-status-badge :status="$pago->estado" />
                            </td>
                            
                            {{-- Botonera de Control --}}
                            <td class="whitespace-nowrap px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    {{-- Botón Aprobar --}}
                                    <form action="{{ route('pagos.verificar', $pago) }}" method="POST" onsubmit="return confirm('¿Estás seguro de aprobar este pago?')">
                                        @csrf
                                        <input type="hidden" name="accion" value="aprobar">
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3 py-1.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-emerald-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Aprobar
                                        </button>
                                    </form>

                                    {{-- Botón Rechazar --}}
                                    <form action="{{ route('pagos.verificar', $pago) }}" method="POST" onsubmit="return confirm('¿Estás seguro de rechazar este pago?')">
                                        @csrf
                                        <input type="hidden" name="accion" value="rechazar">
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-700 bg-zinc-950 px-3 py-1.5 text-sm font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-800 hover:text-white">
                                            <svg class="h-4 w-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Rechazar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        {{-- Estado Vacío --}}
                        <tr>
                            <td colspan="3" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg class="h-8 w-8 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="text-sm text-zinc-500">No hay pagos pendientes de revisión en este momento.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection