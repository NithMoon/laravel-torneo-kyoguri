<?php

namespace App\Http\Controllers;

use App\Models\Torneo;
use App\Models\Competidor;
use App\Models\Institucion;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CompetidoresImport;
use App\Http\Requests\ImportarCompetidoresRequest;
use App\Http\Requests\CheckInRequest;
use App\Exceptions\PagoInstitcionPendienteException;
use App\Exceptions\PesoFueraDeCategoriaException;

class CompetidorController extends Controller
{
    public function index(Torneo $torneo): View
    {
        $this->authorize('viewAny', Competidor::class);
        
        // Carga con relaciones (Eager Loading) para evitar el problema N+1 en la vista tabla
        $competidores = $torneo->competidores()
            ->with(['institucion', 'categoria'])
            ->latest()
            ->get();

        return view('competidores.index', compact('torneo', 'competidores'));
    }

    public function store(Request $request, Torneo $torneo): RedirectResponse
    {
        $this->authorize('create', Competidor::class);

        // Agregamos validación estricta alineada a las reglas de tus categorías
        $validated = $request->validate([
            'institucion_id'   => 'required|exists:instituciones,id',
            'categoria_id'     => 'required|exists:categorias,id',
            'nombres'          => 'required|string|max:100',
            'ap_pat'           => 'required|string|max:100',
            'ap_mat'           => 'nullable|string|max:100',
            'fecha_nacimiento' => 'required|date|before:today',
            'sexo'             => 'required|in:M,F',
            'peso_registrado'  => 'required|numeric|min:1',
            'nivel_grado'      => 'required|string|max:50',
        ]);

        // Guardamos usando los datos ya limpios y validados
        Competidor::create(array_merge($validated, [
            'torneo_id' => $torneo->id
        ]));

        return redirect()->route('torneos.competidores.index', $torneo)
            ->with('success', 'Competidor creado correctamente.');
    }

    public function importarForm(Torneo $torneo): View
    {
        $this->authorize('create', Competidor::class);

        $instituciones = Institucion::query()->orderBy('nombre')->get();

        return view('competidores.importar', compact('torneo', 'instituciones'));
    }

    public function importar(ImportarCompetidoresRequest $request, Torneo $torneo): RedirectResponse
    {
        $this->authorize('create', Competidor::class);

        $import = new CompetidoresImport($torneo->id, (int) $request->institucion_id);
        Excel::import($import, $request->file('archivo'));

        return redirect()->route('torneos.competidores.importar.form', $torneo)
            ->with('success', "Competidores importados. Agregados: {$import->importados}. Omitidos: {$import->omitidos}.");
    }

    public function checkin(CheckInRequest $request, Torneo $torneo): RedirectResponse
    {
        // Agregamos autorización para asegurar que solo los de mesa de control hagan checkin
        $this->authorize('update', Competidor::class);

        $competidor = Competidor::where('qr_uuid', $request->qr_uuid)
            ->where('torneo_id', $torneo->id)
            ->first();
            
        if (! $competidor) {
            return back()->with('error', 'No se encontró el registro del competidor para este torneo.');
        }

        try {
            $competidor->realizarCheckIn((float) $request->peso_oficial);

            return back()->with('success', "Check-in y báscula aprobada para {$competidor->nombres}.");
        } catch (PagoInstitcionPendienteException $e) {
            return back()->with('error', $e->getMessage());
        } catch (PesoFueraDeCategoriaException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
