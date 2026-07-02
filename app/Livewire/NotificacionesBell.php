<?php

namespace App\Livewire;

use App\Models\Notificacion;
use Livewire\Attributes\Poll;
use Livewire\Component;

class NotificacionesBell extends Component
{
    #[Poll(10000)]
    public function render()
    {
        $notificaciones = Notificacion::where('destinatario_id', auth()->id())
            ->latest('enviada_at')
            ->take(20)
            ->get();

        $sinLeer = $notificaciones->where('leida', false)->count();

        return view('livewire.notificaciones-bell', compact('notificaciones', 'sinLeer'));
    }

    public function marcarLeida(int $id): void
    {
        Notificacion::where('id', $id)->where('destinatario_id', auth()->id())->update(['leida' => true, 'leida_at' => now()]);
    }

    public function marcarTodasLeidas(): void
    {
        Notificacion::where('destinatario_id', auth()->id())->update(['leida' => true, 'leida_at' => now()]);
    }
}
