<?php

namespace App\Policies;

use App\Models\Torneo;
use App\Models\User;

class TorneoPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->id;
    }

    public function view(User $user): bool
    {
        return (bool) $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->rol, ['organizador', 'admin'], true);
    }

    public function update(User $user, Torneo $torneo): bool
    {
        return $user->rol === 'admin' || ($user->rol === 'organizador' && $torneo->creado_por == $user->id);
    }

    public function delete(User $user, Torneo $torneo): bool
    {
        return $this->update($user, $torneo) && $torneo->estado === 'borrador';
    }

    public function generarBracket(User $user, Torneo $torneo): bool
    {
        return $this->update($user, $torneo) && $torneo->estado === 'cerrado';
    }

    public function cambiarEstado(User $user, Torneo $torneo): bool
    {
        return $this->update($user, $torneo);
    }
}
