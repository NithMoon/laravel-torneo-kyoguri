<?php

namespace App\Http\Controllers;

use App\Http\Requests\CrearTorneoRequest;
use App\Models\Torneo;
use App\Services\BracketGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TorneoController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $torneos = $user && $user->rol === 'admin'
            ? Torneo::query()->latest()->get()
            : Torneo::where('creado por', $user?->id)->latest()->get();

        return view('torneos.index', compact('torneos'));
    }

    public function create(): View
    {
        return view('torneos.create');
    }

    public function store(CrearTorneoRequest $request): RedirectResponse
    {
        $this->authorize('create', Torneo::class);

        $torneo = Torneo::create([
            'nombre' => $request->nombre,
            'fecha_torneo' => $request->fecha_torneo,
            'sede' => $request->sede,
            'ciudad' => $request->ciudad,
            'estado' => 'borrador',
            'max_participantes' => $request->max_participantes,
            'tarifa_por_competidor' => $request->tarifa_por_competidor,
            'creado por' => Auth::id(),
        ]);

        return redirect()->route('torneos.show', $torneo)->with('success', 'Torneo creado correctamente.');
    }

    public function show(Torneo $torneo): View
    {
        $this->authorize('view', $torneo);

        return view('torneos.show', compact('torneo'));
    }

    public function edit(Torneo $torneo): View
    {
        $this->authorize('update', $torneo);

        return view('torneos.edit', compact('torneo'));
    }

    public function update(CrearTorneoRequest $request, Torneo $torneo): RedirectResponse
    {
        $this->authorize('update', $torneo);

        $torneo->update($request->validated());

        return redirect()->route('torneos.show', $torneo)->with('success', 'Torneo actualizado.');
    }

    public function destroy(Torneo $torneo): RedirectResponse
    {
        $this->authorize('delete', $torneo);
        $torneo->delete();

        return redirect()->route('torneos.index')->with('success', 'Torneo eliminado.');
    }

    public function abrirInscripciones(Torneo $torneo): RedirectResponse
    {
        $this->authorize('cambiarEstado', $torneo);
        $torneo->update(['estado' => 'abierto']);

        return back()->with('success', 'Inscripciones abiertas.');
    }

    public function cerrarInscripciones(Torneo $torneo): RedirectResponse
    {
        $this->authorize('cambiarEstado', $torneo);
        $torneo->update(['estado' => 'cerrado']);

        return back()->with('success', 'Inscripciones cerradas.');
    }

    public function generarBrackets(Torneo $torneo): RedirectResponse
    {
        $this->authorize('generarBracket', $torneo);

        DB::transaction(function () use ($torneo): void {
            foreach ($torneo->categorias as $categoria) {
                $bracket = $categoria->brackets()->firstOrCreate(['categoria_id' => $categoria->id], [
                    'tipo' => 'eliminacion',
                    'total_posiciones' => 2,
                    'total_rondas' => 1,
                    'total_byes' => 0,
                    'estado' => 'pendiente',
                ]);
                app(BracketGenerator::class)->generar($bracket);
            }
        });

        return back()->with('success', 'Brackets generados.');
    }
}
