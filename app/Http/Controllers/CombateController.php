<?php

namespace App\Http\Controllers;

use App\Http\Requests\CerrarCombateRequest;
use App\Models\Combate;
use App\Models\Tatami;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CombateController extends Controller
{
    public function show(Combate $combate): View
    {
        $this->authorize('view', $combate);

        return view('combates.show', compact('combate'));
    }

    public function iniciar(Combate $combate): RedirectResponse
    {
        $this->authorize('view', $combate);
        $combate->update(['estado' => 'en_progreso', 'iniciado_at' => now()]);

        return back()->with('success', 'Combate iniciado.');
    }

    public function cerrar(CerrarCombateRequest $request, Combate $combate): RedirectResponse
    {
        $this->authorize('cerrar', $combate);
        $ganadorId = $request->ganador === 'rojo' ? 1 : 2;
        $combate->cerrar($ganadorId, $request->motivo, (int) $request->puntos_rojo, (int) $request->puntos_azul, (int) $request->penalizaciones_rojo, (int) $request->penalizaciones_azul);

        return back()->with('success', 'Combate cerrado.');
    }

    public function activar(Combate $combate, Tatami $tatami): RedirectResponse
    {
        $this->authorize('activar', $combate);
        $combate->tatami_id = $tatami->id;
        $combate->activarEnTatami();

        return back()->with('success', 'Combate activado en el tatami.');
    }
}
