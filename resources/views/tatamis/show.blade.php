@extends('layouts.app')

@section('title', 'Tatami ' . $tatami->numero)
@section('subtitle', $tatami->nombre ?? 'Marcador en vivo')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Tatami {{ $tatami->numero }}</h1>
        <p class="mt-1 text-sm text-slate-500">Control de puntos y cierre de combate en tiempo real.</p>
    </div>

    <livewire:marcador-tatami :tatami-id="$tatami->id" />
</div>
@endsection
