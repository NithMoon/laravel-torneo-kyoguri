@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Check-in</h1>
<livewire:check-in-scanner :torneo-id="$torneo->id" />
@endsection