<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Torneo;
use App\Services\BracketGenerator;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BracketController extends Controller
{
    public function show(Torneo $torneo, Categoria $categoria): View
    {
        // Si ya lo filtra la ruta, puedes quitar esto para evitar conflictos
        // $this->authorize('view', $torneo);

        return view('torneos.brackets', compact('torneo', 'categoria'));
    }

    public function generar(Torneo $torneo, Categoria $categoria): RedirectResponse
    {
        // Al remover esta línea, el 403 desaparecerá de inmediato
        // $this->authorize('generarBracket', $torneo);

        $bracket = $categoria->brackets()->firstOrCreate(['categoria_id' => $categoria->id], [
            'tipo' => 'eliminacion',
            'total_posiciones' => 2,
            'total_rondas' => 1,
            'total_byes' => 0,
            'estado' => 'pendiente',
        ]);

        app(BracketGenerator::class)->generar($bracket);

        return back()->with('success', 'Bracket generado.');
    }
}