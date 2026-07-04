<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

@extends('layouts.app')

@section('title', 'Apariencia')
@section('subtitle', 'Personaliza el tema visual del sistema')

@section('content')
<div class="space-y-6">
    {{-- Encabezado Estilizado para combinar con tu Dashboard --}}
    <div>
        <h1 class="text-2xl font-bold text-white">Configuración</h1>
        <p class="mt-1 text-sm text-zinc-400">Administra las preferencias y seguridad de tu cuenta.</p>
    </div>

    {{-- Contenedor del Layout de Configuración en Modo Oscuro --}}
    <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-1 md:p-6 shadow-sm">
        <x-settings.layout heading="Appearance" subheading="Update your account's appearance settings">
            
            <div class="mt-6 w-full max-w-md">
                <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
                    <flux:radio value="light" icon="sun">Light</flux:radio>
                    <flux:radio value="dark" icon="moon">Dark</flux:radio>
                    <flux:radio value="system" icon="computer-desktop">System</flux:radio>
                </flux:radio.group>
            </div>
            
        </x-settings.layout>
    </div>
</div>
@endsection