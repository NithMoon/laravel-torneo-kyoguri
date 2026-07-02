<?php

namespace App\Policies;

use App\Models\Competidor;
use App\Models\User;

class CompetidorPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->id;
    }

    public function view(User $user, Competidor $competidor): bool
    {
        return (bool) $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->rol, ['organizador', 'admin'], true);
    }

    public function checkIn(User $user, Competidor $competidor): bool
    {
        return $user->rol === 'admin' || $user->rol === 'arbitro' || ($user->rol === 'organizador' && $competidor->torneo->creado_por == $user->id);
    }
}
