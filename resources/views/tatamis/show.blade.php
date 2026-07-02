@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Tatami {{ $tatami->numero }}</h1>
<livewire:marcador-tatami :tatami-id="$tatami->id" />
@endsection