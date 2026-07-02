<?php

namespace App\Http\Controllers;

use App\Models\Tatami;
use App\Models\Torneo;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TatamiController extends Controller
{
    public function index(Torneo $torneo): View
    {
        $tatamis = $torneo->tatamis()->latest()->get();

        return view('tatamis.index', compact('torneo', 'tatamis'));
    }

    public function create(Torneo $torneo): View
    {
        return view('tatamis.create', compact('torneo'));
    }

    public function store(Request $request, Torneo $torneo): RedirectResponse
    {
        $tatami = Tatami::create([
            'torneo_id' => $torneo->id,
            'nombre' => $request->nombre,
            'numero' => $request->numero,
            'estado' => $request->estado ?? 'activo',
        ]);

        return redirect()->route('torneos.tatamis.index', $torneo)->with('success', 'Tatami creado.');
    }

    public function show(Tatami $tatami): View
    {
        return view('tatamis.show', compact('tatami'));
    }

    public function edit(Tatami $tatami): View
    {
        return view('tatamis.edit', compact('tatami'));
    }

    public function update(Request $request, Tatami $tatami): RedirectResponse
    {
        $tatami->update($request->only(['nombre', 'numero', 'estado']));

        return redirect()->route('torneos.tatamis.index', $tatami->torneo)->with('success', 'Tatami actualizado.');
    }

    public function destroy(Tatami $tatami): RedirectResponse
    {
        $tatami->delete();

        return redirect()->route('torneos.tatamis.index', $tatami->torneo)->with('success', 'Tatami eliminado.');
    }

    public function combateActivo(Tatami $tatami): View
    {
        $combate = $tatami->combates()->where('es_combate_activo', true)->first();

        return view('tatamis.show', compact('tatami', 'combate'));
    }
}
