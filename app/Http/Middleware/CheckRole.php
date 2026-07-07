<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // 🌟 CORRECCIÓN SUPERUSUARIO: Si es administrador, tiene acceso total siempre
        if ($request->user()->rol === 'admin') {
            return $next($request);
        }

        // Convertimos la cadena 'admin|organizador' en un array ['admin', 'organizador']
        $allowedRoles = explode('|', $roles);

        // Comprobamos si el rol del usuario autenticado está en la lista permitida
        if (!in_array($request->user()->rol, $allowedRoles)) {
            abort(403, 'No tienes autorización para acceder a esta sección.');
        }

        return $next($request);
    }
}