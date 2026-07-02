@extends('layouts.app')

@section('content')
<div class="flex justify-between mb-4">
    <h1 class="text-2xl font-semibold">Torneos</h1>
    <a href="{{ route('torneos.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Nuevo torneo</a>
</div>

<div class="grid gap-4">
    @foreach($torneos as $torneo)
        <div class="bg-white p-4 rounded shadow">
            <div class="flex justify-between">
                <div>
                    <h2 class="font-semibold">{{ $torneo->nombre }}</h2>
                    <p class="text-sm text-slate-500">{{ $torneo->sede }} · {{ $torneo->ciudad }}</p>
                </div>
                <span class="text-sm bg-slate-100 px-2 py-1 rounded">{{ $torneo->estado }}</span>
            </div>
            <div class="mt-3 flex gap-2">
                <a href="{{ route('torneos.show', $torneo) }}" class="text-blue-600">Ver</a>
            </div>
        </div>
    @endforeach
</div>
@endsection