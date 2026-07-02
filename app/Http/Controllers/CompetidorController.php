<?php

namespace App\Http\Controllers;

use App\Exceptions\PagoInstitcionPendienteException;
use App\Exceptions\PesoFueraDeCategoriaException;
use App\Http\Requests\CheckInRequest;
use App\Http\Requests\ImportarCompetidoresRequest;
use App\Imports\CompetidoresImport;
use App\Models\Competidor;
use App\Models\Institucion;
use App\Models\Torneo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class CompetidorController extends Controller
{
    public function index(Torneo $torneo): View
    {
        $this->authorize('viewAny', Competidor::class);
        $competidores = $torneo->competidores()->latest()->get();

        return view('competidores.index', compact('torneo', 'competidores'));
    }

    public function store(Request $request, Torneo $torneo): RedirectResponse
    {
        $this->authorize('create', Competidor::class);

        $competidor = Competidor::create([ 
            'torneo_id' => $torneo->id,
            'institucion_id' => $request->institucion_id,
            'categoria_id' => $request->categoria_id,
            'nombres' => $request->nombres,
            'ap_pat' => $request->ap_pat,
            'ap_mat' => $request->ap_mat,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'sexo' => $request->sexo,
            'peso_registrado' => $request->peso_registrado,
            'nivel_grado' => $request->nivel_grado,
        ]);

        return redirect()->route('torneos.competidores.index', $torneo)->with('success', 'Competidor creado.');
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
        $competidor = Competidor::where('qr_uuid', $request->qr_uuid)->where('torneo_id', $torneo->id)->first();
        if (! $competidor) {
            return back()->with('error', 'No se encontró el competidor.');
        }

        try {
            $competidor->realizarCheckIn((float) $request->peso_oficial);

            return back()->with('success', 'Check-in realizado correctamente.');
        } catch (PagoInstitcionPendienteException $e) {
            return back()->with('error', $e->getMessage());
        } catch (PesoFueraDeCategoriaException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
