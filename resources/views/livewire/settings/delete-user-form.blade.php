<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="mt-10 space-y-6">
    {{-- Título y subtítulo adaptados con espaciado correcto --}}
    <div class="relative mb-5">
        <flux:heading class="text-white font-bold">{{ __('Delete Account') }}</flux:heading>
        <flux:subheading class="text-zinc-400 mt-1">{{ __('Delete your account and all of its resources') }}</flux:subheading>
    </div>

    {{-- Gatillo del Modal --}}
    <flux:modal.trigger name="confirm-user-deletion">
        <flux:button variant="danger" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
            {{ __('Delete Account') }}
        </flux:button>
    </flux:modal.trigger>

    {{-- Estructura interna del Modal con textos claros para el modo oscuro --}}
    <flux:modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable class="max-w-lg bg-zinc-900 border border-zinc-800">
        <form wire:submit="deleteUser" class="space-y-6">
            <div>
                <flux:heading size="lg" class="text-white font-semibold">
                    {{ __('Are you sure you want to delete your account?') }}
                </flux:heading>

                <flux:subheading class="text-zinc-400 mt-2">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                </flux:subheading>
            </div>

            {{-- Input de validación --}}
            <flux:input wire:model="password" id="password" label="{{ __('Password') }}" type="password" name="password" />

            {{-- Acciones del Modal --}}
            <div class="flex justify-end space-x-2 pt-2 border-t border-zinc-800/60">
                <flux:modal.close>
                    <flux:button variant="filled" class="bg-zinc-800 text-zinc-300 hover:bg-zinc-700">
                        {{ __('Cancel') }}
                    </flux:button>
                </flux:modal.close>

                <flux:button variant="danger" type="submit">
                    {{ __('Delete Account') }}
                </flux:button>
            </div>
        </form>
    </flux:modal>
</section>