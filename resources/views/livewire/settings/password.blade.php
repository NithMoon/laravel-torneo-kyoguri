<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component {
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

@extends('layouts.app')

@section('title', 'Seguridad')
@section('subtitle', 'Actualiza tu contraseña')

@section('content')
<div class="space-y-6">
    {{-- Encabezado Estilizado para combinar con tu Dashboard --}}
    <div>
        <h1 class="text-2xl font-bold text-white">Configuración</h1>
        <p class="mt-1 text-sm text-zinc-400">Administra las preferencias y seguridad de tu cuenta.</p>
    </div>

    {{-- Contenedor del Layout de Configuración en Modo Oscuro --}}
    <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-1 md:p-6 shadow-sm">
        <x-settings.layout heading="Update password" subheading="Ensure your account is using a long, random password to stay secure">
            
            <form wire:submit="updatePassword" class="mt-6 space-y-6">
                
                {{-- Contraseña Actual --}}
                <flux:input
                    wire:model="current_password"
                    id="update_password_current_passwordpassword"
                    label="{{ __('Current password') }}"
                    type="password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                />

                {{-- Nueva Contraseña --}}
                <flux:input
                    wire:model="password"
                    id="update_password_password"
                    label="{{ __('New password') }}"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                />

                {{-- Confirmar Contraseña --}}
                <flux:input
                    wire:model="password_confirmation"
                    id="update_password_password_confirmation"
                    label="{{ __('Confirm Password') }}"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                />

                {{-- Botonera inferior --}}
                <div class="flex items-center gap-4">
                    <div class="flex items-center justify-end">
                        <flux:button variant="primary" type="submit" class="bg-indigo-600 text-white hover:bg-indigo-500">
                            {{ __('Save') }}
                        </flux:button>
                    </div>

                    <x-action-message class="text-emerald-400 font-medium" on="password-updated">
                        {{ __('Saved.') }}
                    </x-action-message>
                </div>
            </form>
            
        </x-settings.layout>
    </div>
</div>
@endsection