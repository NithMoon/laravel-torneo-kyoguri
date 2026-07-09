<?php

namespace App\Http\Controllers;

use App\Http\Requests\CerrarCombateRequest;
use App\Models\Combate;
use App\Models\Tatami;
use App\Services\BracketGenerator; // NUEVO: Importamos tu servicio de brackets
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
        
        // Ejecuta tu lógica actual para guardar los puntos y definir ganador_id internamente
        $combate->cerrar($ganadorId, $request->motivo, (int) $request->puntos_rojo, (int) $request->puntos_azul, (int) $request->penalizaciones_rojo, (int) $request->penalizaciones_azul);

        // =========================================================================
        // NUEVO: Lógica de Avance Automático de Ronda
        // =========================================================================
        $combate->refresh(); // Refrescamos el modelo para obtener el ganador_id real asignado por tu método interno

        if ($combate->siguiente_combate_id && $combate->ganador_id) {
            $siguienteCombate = Combate::find($combate->siguiente_combate_id);
            
            if ($siguienteCombate) {
                // Evaluamos el lado_siguiente definido previamente por el BracketGenerator
                if ($combate->lado_siguiente === 'rojo') {
                    $siguienteCombate->update(['competidor_rojo_id' => $combate->ganador_id]);
                } elseif ($combate->lado_siguiente === 'azul') {
                    $siguienteCombate->update(['competidor_azul_id' => $combate->ganador_id]);
                }
            }
        }

        // NUEVO: Disparamos las comprobaciones automáticas del ciclo de vida del bracket
        $bracketGenerator = app(BracketGenerator::class);
        $bracketGenerator->revisarRepechaje($combate);
        $bracketGenerator->revisarCierreBracket($combate->bracket);
        // =========================================================================

        return back()->with('success', 'Combate cerrado y competidor avanzado de ronda.');
    }

    public function activar(Combate $combate, Tatami $tatami): RedirectResponse
    {
        $this->authorize('activar', $combate);
        $combate->tatami_id = $tatami->id;
        $combate->activarEnTatami();

        return back()->with('success', 'Combate activado en el tatami.');
    }
}