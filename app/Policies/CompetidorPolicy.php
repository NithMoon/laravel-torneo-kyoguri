<?php

namespace App\Policies;

use App\Models\Competidor;
use App\Models\User;

class CompetidorPolicy
{
    public function viewAny(User $user): bool
    {
        // Si llegó aquí, ya está autenticado. Un 'true' basta.
        return true; 
    }

    public function view(User $user, Competidor $competidor): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->rol, ['organizador', 'admin'], true);
    }

    public function update(User $user, Competidor $competidor): bool
    {
        // Por lógica, quien puede crear o hacer check-in debería poder editar los datos del competidor
        return $user->rol === 'admin' || ($user->rol === 'organizador' && $competidor->categoria->torneo->creado_por === $user->id);
    }

    public function delete(User $user, Competidor $competidor): bool
    {
        return $user->rol === 'admin' || ($user->rol === 'organizador' && $competidor->categoria->torneo->creado_por === $user->id);
    }

    public function checkIn(User $user, Competidor $competidor): bool
    {
        // 1. Cambié '== ' por '===' para mantener consistencia estricta.
        // 2. Corregido camino de relación de Competidor -> Categoria -> Torneo.
        return $user->rol === 'admin' 
            || $user->rol === 'arbitro' 
            || ($user->rol === 'organizador' && $competidor->categoria->torneo->creado_por === $user->id);
    }
}