@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Categorías</h1>
<div class="bg-white rounded shadow p-4">
    @foreach($categorias as $categoria)
        <div class="border-b py-2 flex justify-between">
            <span>{{ $categoria->nombre }} · {{ $categoria->sexo }}</span>
            <a href="{{ route('torneos.categorias.show', $categoria) }}" class="text-blue-600">Ver</a>
        </div>
    @endforeach
</div>
@endsection