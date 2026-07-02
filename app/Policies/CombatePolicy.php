<?php

namespace App\Policies;

use App\Models\Combate;
use App\Models\User;

class CombatePolicy
{
    public function view(User $user): bool
    {
        return (bool) $user->id;
    }

    public function registrarPunto(User $user, Combate $combate): bool
    {
        return $user->rol === 'admin' || $combate->arbitros()->where('user_id', $user->id)->where('rol_arbitro', 'central')->exists();
    }

    public function cerrar(User $user, Combate $combate): bool
    {
        return $this->registrarPunto($user, $combate);
    }

    public function activar(User $user, Combate $combate): bool
    {
        return $user->rol === 'admin' || ($user->rol === 'organizador' && $combate->bracket->categoria->torneo->creado_por == $user->id);
    }
}
