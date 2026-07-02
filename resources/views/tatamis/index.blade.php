@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Tatamis</h1>
<div class="bg-white rounded shadow p-4">
    @foreach($tatamis as $tatami)
        <div class="border-b py-2 flex justify-between">
            <span>{{ $tatami->nombre }} · #{{ $tatami->numero }}</span>
            <a href="{{ route('torneos.tatamis.show', $tatami) }}" class="text-blue-600">Ver</a>
        </div>
    @endforeach
</div>
@endsection