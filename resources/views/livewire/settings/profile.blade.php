<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component {
    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

{{-- 1. Extendemos de tu layout base oscuro --}}
@extends('layouts.app')

@section('title', 'Configuración de Perfil')
@section('subtitle', 'Gestiona tu información personal')

@section('content')
<div class="space-y-6">
    
    {{-- Encabezado Estilizado para combinar con tu Dashboard --}}
    <div>
        <h1 class="text-2xl font-bold text-white">Configuración</h1>
        <p class="mt-1 text-sm text-zinc-400">Administra las preferencias y seguridad de tu cuenta.</p>
    </div>

    {{-- 2. El layout nativo del Starter Kit se encarga de pintar las pestañas automáticamente --}}
    <div class="rounded-xl border border-zinc-800 bg-zinc-900 p-1 md:p-6 shadow-sm">
        <x-settings.layout heading="Profile" subheading="Update your name and email address">
            
            <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
                
                {{-- Inputs de Flux --}}
                <flux:input wire:model="name" label="{{ __('Name') }}" type="text" name="name" required autofocus autocomplete="name" />

                <div>
                    <flux:input wire:model="email" label="{{ __('Email') }}" type="email" name="email" required autocomplete="email" />

                    @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                        <div>
                            <p class="mt-2 text-sm text-zinc-400">
                                {{ __('Your email address is unverified.') }}

                                <button
                                    wire:click.prevent="resendVerificationNotification"
                                    class="rounded-md text-sm text-indigo-400 underline hover:text-indigo-300 focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                                >
                                    {{ __('Click here to re-send the verification email.') }}
                                </button>
                            </p>

                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 text-sm font-medium text-emerald-400">
                                    {{ __('A new verification link has been sent to your email address.') }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Botonera inferior --}}
                <div class="flex items-center gap-4">
                    <div class="flex items-center justify-end">
                        <flux:button variant="primary" type="submit" class="bg-indigo-600 text-white hover:bg-indigo-500">{{ __('Save') }}</flux:button>
                    </div>

                    <x-action-message class="text-emerald-400" on="profile-updated">
                        {{ __('Saved.') }}
                    </x-action-message>
                </div>
            </form>

            {{-- Formulario de eliminación --}}
            <div class="mt-10 border-t border-zinc-800 pt-6">
                <livewire:settings.delete-user-form />
            </div>
            
        </x-settings.layout>
    </div>
</div>
@endsection