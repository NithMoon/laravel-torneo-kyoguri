@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">{{ $torneo->nombre }}</h1>
<div class="grid md:grid-cols-2 gap-4">
    <div class="bg-white p-4 rounded shadow">
        <h2 class="font-semibold mb-2">Información</h2>
        <p>Fecha: {{ $torneo->fecha_torneo }}</p>
        <p>Sede: {{ $torneo->sede }}</p>
        <p>Ciudad: {{ $torneo->ciudad }}</p>
        <p>Estado: {{ $torneo->estado }}</p>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <h2 class="font-semibold mb-2">Acciones</h2>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('torneos.categorias.index', $torneo) }}" class="bg-slate-700 text-white px-3 py-2 rounded">Categorías</a>
            <a href="{{ route('torneos.tatamis.index', $torneo) }}" class="bg-slate-700 text-white px-3 py-2 rounded">Tatamis</a>
            <a href="{{ route('torneos.competidores.index', $torneo) }}" class="bg-slate-700 text-white px-3 py-2 rounded">Competidores</a>
            <a href="{{ route('pagos.index', ['torneo' => $torneo->id]) }}" class="bg-slate-700 text-white px-3 py-2 rounded">Pagos</a>
        </div>
    </div>
</div>
@endsection