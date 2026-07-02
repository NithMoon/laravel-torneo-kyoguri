@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">{{ $categoria->nombre }}</h1>
<p>Sexo: {{ $categoria->sexo }}</p>
<p>Peso: {{ $categoria->peso_min }} - {{ $categoria->peso_max }}</p>
<a href="{{ route('torneos.categorias.bracket', [$categoria->torneo_id, $categoria->id]) }}" class="bg-blue-600 text-white px-4 py-2 rounded inline-block mt-3">Ver bracket</a>
@endsection