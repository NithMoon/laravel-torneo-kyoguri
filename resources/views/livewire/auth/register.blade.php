<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        // Se crea el usuario (por defecto tomará el rol inicial que tengas en tu migración o nulo, tú los asignas luego)
        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
    {{-- Encabezado personalizado para el Torneo --}}
    <x-auth-header title="Registro de Profesor / Organizador" description="Crea tu cuenta para gestionar tus escuelas, competidores y brackets" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="register" class="flex flex-col gap-6">
        <!-- Name -->
        <div class="grid gap-2">
            <flux:input wire:model="name" id="name" label="Nombre Completo" type="text" name="name" required autofocus autocomplete="name" placeholder="Ej. Prof. Ricardo Pérez" />
        </div>

        <!-- Email Address -->
        <div class="grid gap-2">
            <flux:input wire:model="email" id="email" label="Correo Electrónico" type="email" name="email" required autocomplete="email" placeholder="correo@ejemplo.com" />
        </div>

        <!-- Password -->
        <div class="grid gap-2">
            <flux:input
                wire:model="password"
                id="password"
                label="Contraseña"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Mínimo 8 caracteres"
            />
        </div>

        <!-- Confirm Password -->
        <div class="grid gap-2">
            <flux:input
                wire:model="password_confirmation"
                id="password_confirmation"
                label="Confirmar Contraseña"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Repite tu contraseña"
            />
        </div>

        <div class="flex items-center justify-end">
            {{-- Botón con el estilo índigo principal mediante Flux --}}
            <flux:button type="submit" variant="primary" class="w-full bg-indigo-600 hover:bg-indigo-500 border-none text-white font-semibold">
                Crear Cuenta de Acceso
            </flux:button>
        </div>
    </form>

    <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
        ¿Ya tienes una cuenta activa?
        <x-text-link href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300">Iniciar Sesión</x-text-link>
    </div>
</div>