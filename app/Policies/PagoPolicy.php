<?php

namespace App\Policies;

use App\Models\Pago;
use App\Models\User;

class PagoPolicy
{
    public function verificar(User $user, Pago $pago): bool
    {
        return $user->rol === 'admin' || ($user->rol === 'organizador' && $pago->torneo->creado_por == $user->id);
    }

    public function subirComprobante(User $user, Pago $pago): bool
    {
        return $user->rol === 'admin' || ($user->rol === 'coach' && $pago->institucion->competidores()->whereHas('categoria', function ($query) use ($user) {
            $query->where('torneo_id', $pago->torneo_id);
        })->exists());
    }
}
