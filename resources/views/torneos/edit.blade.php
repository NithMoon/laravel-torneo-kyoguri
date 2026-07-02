@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Editar torneo</h1>
<form action="{{ route('torneos.update', $torneo) }}" method="POST" class="bg-white p-4 rounded shadow space-y-3">
    @csrf
    @method('PUT')
    <input name="nombre" value="{{ $torneo->nombre }}" class="border p-2 w-full" placeholder="Nombre" required>
    <input name="fecha_torneo" type="date" value="{{ $torneo->fecha_torneo->format('Y-m-d') }}" class="border p-2 w-full" required>
    <input name="sede" value="{{ $torneo->sede }}" class="border p-2 w-full" placeholder="Sede" required>
    <input name="ciudad" value="{{ $torneo->ciudad }}" class="border p-2 w-full" placeholder="Ciudad" required>
    <input name="tarifa_por_competidor" type="number" step="0.01" value="{{ $torneo->tarifa_por_competidor }}" class="border p-2 w-full" placeholder="Tarifa" required>
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
</form>
@endsection