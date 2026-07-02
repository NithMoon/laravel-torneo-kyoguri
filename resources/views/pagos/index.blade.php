@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Pagos</h1>
<div class="bg-white rounded shadow p-4">
    @foreach($pagos as $pago)
        <div class="border-b py-3 flex justify-between">
            <div>
                <p class="font-semibold">{{ $pago->institucion->nombre ?? 'Institución' }}</p>
                <p class="text-sm text-slate-500">Estado: {{ $pago->estado }}</p>
            </div>
            <div class="flex gap-2">
                <form action="{{ route('pagos.verificar', $pago) }}" method="POST">
                    @csrf
                    <input type="hidden" name="accion" value="aprobar">
                    <button class="bg-green-600 text-white px-3 py-2 rounded">Aprobar</button>
                </form>
                <form action="{{ route('pagos.verificar', $pago) }}" method="POST">
                    @csrf
                    <input type="hidden" name="accion" value="rechazar">
                    <button class="bg-red-600 text-white px-3 py-2 rounded">Rechazar</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection