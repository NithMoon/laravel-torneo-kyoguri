<?php

namespace App\Policies;

use App\Models\Pago;
use App\Models\User;

class PagoPolicy
{
    /**
     * Determina si el usuario puede ver los detalles del pago.
     */
    public function view(User $user, Pago $pago): bool
    {
        // El admin puede ver todo, el organizador solo si es dueño del torneo del pago
        return $user->rol === 'admin' || ($user->rol === 'organizador' && $pago->torneo->creado_por == $user->id);
    }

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

    public function before(User $user, string $ability): ?bool
    {
        if ($user->rol === 'admin') {
            return true; // Garantiza acceso total automático en este Policy
        }

        return null; // Deja que los demás métodos evalúen normalmente si no es admin
    }
}