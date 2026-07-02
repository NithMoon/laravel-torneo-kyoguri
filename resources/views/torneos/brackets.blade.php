@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Bracket · {{ $categoria->nombre }}</h1>
<livewire:bracket-viewer :bracket-id="$categoria->brackets()->first()?->id" />
@endsection