@extends('layouts.app')

@section('title', 'Pagos')
@section('subtitle', 'Verificación de comprobantes e instituciones')

@section('content')
<div class="space-y-6">
    {{-- Encabezado --}}
    <div>
        <h1 class="text-2xl font-bold text-white">Pagos</h1>
        <p class="mt-1 text-sm text-zinc-400">Revisa y valida los pagos registrados por institución para el torneo: <span class="text-zinc-200 font-semibold">{{ $torneo->nombre }}</span></p>
    </div>

    {{-- Contenedor de la Tabla Estilizada y Responsiva --}}
    <div class="overflow-hidden rounded-xl border border-zinc-800 bg-zinc-900 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-800">
                <thead class="bg-zinc-950">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">
                            Institución
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">
                            Monto Calc.
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">
                            Monto Pagado
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">
                            Estado
                        </th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-zinc-400 sm:px-6">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 bg-zinc-900/20">
                    @forelse ($pagos as $pago)
                        <tr class="transition-colors duration-200 hover:bg-zinc-850/40">
                            {{-- Nombre de la Institución --}}
                            <td class="whitespace-nowrap px-4 py-4 sm:px-6">
                                <div class="flex items-center gap-2">
                                    <svg class="h-4 w-4 flex-shrink-0 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <p class="font-semibold text-zinc-200 text-sm sm:text-base truncate max-w-[140px] sm:max-w-none">
                                        {{ $pago->institucion->nombre ?? 'Institución' }}
                                    </p>
                                </div>
                            </td>

                            {{-- Monto Calculado --}}
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-zinc-300 sm:px-6">
                                ${{ number_format($pago->monto_calculado, 2) }}
                            </td>

                            {{-- Monto Pagado --}}
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-emerald-400 font-medium sm:px-6">
                                ${{ number_format($pago->monto_pagado ?? 0, 2) }}
                            </td>
                            
                            {{-- Badge de Estado --}}
                            <td class="whitespace-nowrap px-3 py-4 sm:px-6">
                                <x-status-badge :status="$pago->estado" />
                            </td>
                            
                            {{-- Botonera de Control Compacta --}}
                            <td class="whitespace-nowrap px-4 py-4 text-right sm:px-6">
                                <div class="flex justify-end">
                                    {{-- Botón Revisar Detalle (Icono en móvil, texto completo en MD) --}}
                                    <a 
                                        href="{{ route('pagos.show', $pago) }}" 
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-700 bg-zinc-950 px-2.5 py-1.5 text-xs font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-800 hover:text-white sm:px-3"
                                        title="Verificar Pago"
                                    >
                                        <svg class="h-4 w-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span class="hidden md:inline">Verificar</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <svg class="h-8 w-8 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="text-sm text-zinc-500">No hay registros financieros para este torneo.</p>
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