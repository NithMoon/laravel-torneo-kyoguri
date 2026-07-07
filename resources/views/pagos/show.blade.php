@extends('layouts.app')

@section('title', 'Verificar Pago')
@section('subtitle', 'Detalle de transacción de institución')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Botón de Retorno --}}
    <div>
        <a href="{{ route('pagos.index', ['torneo' => $pago->torneo_id]) }}" class="inline-flex items-center gap-2 text-sm font-medium text-zinc-400 hover:text-white transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Volver a la lista de pagos
        </a>
    </div>

    {{-- Tarjeta Principal --}}
    <div class="rounded-xl border border-zinc-800 bg-zinc-900 shadow-sm p-6 space-y-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-6 border-b border-zinc-800">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Institución Evaluada</span>
                <h1 class="text-2xl font-bold text-white mt-0.5">{{ $pago->institucion->nombre ?? 'Institución' }}</h1>
            </div>
            <div>
                <x-status-badge :status="$pago->estado" />
            </div>
        </div>

        {{-- Grid de Metadatos Financieros --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="rounded-lg bg-zinc-950 p-4 border border-zinc-800/60">
                <p class="text-xs font-medium text-zinc-400 uppercase tracking-wider">Monto Calculado Total</p>
                <p class="text-2xl font-bold text-white mt-1">${{ number_format($pago->monto_calculado, 2) }} <span class="text-xs text-zinc-500 font-normal">MXN</span></p>
            </div>
            
            <div class="rounded-lg bg-zinc-950 p-4 border border-zinc-800/60">
                <p class="text-xs font-medium text-zinc-400 uppercase tracking-wider">Monto Validado</p>
                <p class="text-2xl font-bold text-emerald-400 mt-1">${{ number_format($pago->monto_pagado ?? 0, 2) }} <span class="text-xs text-zinc-500 font-normal">MXN</span></p>
            </div>

            <div class="rounded-lg bg-zinc-950 p-4 border border-zinc-800/60">
                <p class="text-xs font-medium text-zinc-400 uppercase tracking-wider">Referencia de Pago</p>
                <p class="text-lg font-mono font-semibold text-zinc-300 mt-2">{{ $pago->refe_bancaria ?? 'Sin referencia' }}</p>
            </div>
        </div>

        {{-- Bloque de Comprobante o Evidencia --}}
        <div class="space-y-2">
            <h3 class="text-sm font-semibold text-zinc-300">Comprobante Bancario</h3>
            @if($pago->comprobante_path)
                <div class="rounded-lg border border-zinc-800 bg-zinc-950 overflow-hidden flex justify-center p-4">
                    <img src="{{ asset('storage/' . $pago->comprobante_path) }}" alt="Comprobante de pago" class="max-h-96 object-contain rounded-md shadow-inner">
                </div>
            @else
                <div class="rounded-lg border border-dashed border-zinc-800 bg-zinc-950 p-8 text-center text-sm text-zinc-500">
                    <svg class="mx-auto h-8 w-8 text-zinc-700 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    No se ha adjuntado ninguna imagen o archivo digital de comprobante.
                </div>
            @endif
        </div>

        {{-- Información de Auditoría Física si ya fue procesada --}}
        @if($pago->verificado_por)
            <div class="rounded-lg bg-zinc-950/40 border border-zinc-800/80 p-4 text-xs text-zinc-400 flex flex-wrap gap-x-6 gap-y-2">
                <div><span class="font-medium text-zinc-500">Dictaminado por:</span> {{ $pago->verificadoPor->name ?? 'Usuario' }}</div>
                <div><span class="font-medium text-zinc-500">Fecha de resolución:</span> {{ $pago->verificado_at ? \Carbon\Carbon::parse($pago->verificado_at)->format('d/m/Y H:i') : 'N/A' }}</div>
            </div>
        @endif

        {{-- Acciones Administrativas Finales --}}
        <div class="pt-4 border-t border-zinc-800 flex flex-wrap justify-end gap-3">
            {{-- Formulario para Rechazo --}}
            <form action="{{ route('pagos.verificar', $pago) }}" method="POST" onsubmit="return confirm('¿Confirmas el rechazo del estado de pago de esta institución?')">
                @csrf
                <input type="hidden" name="accion" value="rechazar">
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-zinc-700 bg-zinc-950 px-4 py-2 text-sm font-medium text-zinc-300 transition-all duration-200 hover:bg-zinc-800 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-zinc-700">
                    <svg class="h-4 w-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Rechazar Fondos
                </button>
            </form>

            {{-- Formulario para Aprobación --}}
            <form action="{{ route('pagos.verificar', $pago) }}" method="POST" onsubmit="return confirm('¿Estás seguro de validar los ingresos financieros y dar por liquidada la cuenta?')">
                @csrf
                <input type="hidden" name="accion" value="aprobar">
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-emerald-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Aprobar y Liquidar Pago
                </button>
            </form>
        </div>
    </div>
</div>
@endsection