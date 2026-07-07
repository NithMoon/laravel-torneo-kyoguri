@extends('layouts.app')

@section('title', 'Check-in')
@section('subtitle', 'Registro de pesaje y confirmación')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Check-in</h1>
        <p class="mt-1 text-sm text-slate-500">Escanea el QR del competidor y registra su peso oficial.</p>
    </div>

    {{-- Pasamos el torneoId recibido desde la ruta --}}
    <livewire:check-in-scanner :torneo-id="$torneoId" />
</div>
@endsection