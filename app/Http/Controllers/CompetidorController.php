<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Torneo;
use App\Models\Competidor;
use App\Models\Institucion;
use App\Models\Categoria; 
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
    public function index(Request $request, Torneo $torneo): View
    {
        $this->authorize('viewAny', Competidor::class);
        
        $instituciones = Institucion::orderBy('nombre')->get();
        $categorias = Categoria::orderBy('nombre')->get();

        $query = $torneo->competidores()->with(['institucion', 'categoria']);

        if ($request->filled('buscar')) {
            $query->where(function($q) use ($request) {
                $q->where('nombres', 'like', '%' . $request->buscar . '%')
                  ->orWhere('ap_pat', 'like', '%' . $request->buscar . '%')
                  ->orWhere('ap_mat', 'like', '%' . $request->buscar . '%');
            });
        }

        if ($request->filled('genero')) {
            $query->where('sexo', $request->genero);
        }

        if ($request->filled('institucion_id')) {
            $query->where('institucion_id', $request->institucion_id);
        }

        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }

        if ($request->filled('nivel_grado')) {
            $query->where('nivel_grado', $request->nivel_grado);
        }

        $competidores = $query->latest()->get();

        return view('competidores.index', compact('torneo', 'competidores', 'instituciones', 'categorias'));
    }

    public function store(Request $request, Torneo $torneo): RedirectResponse
    {
        $this->authorize('create', Competidor::class);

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
        \App\Models\Pago::inicializarPagosTorneo($torneo->id);

        return redirect()->route('torneos.competidores.importar.form', $torneo)
            ->with('success', "Competidores importados. Agregados: {$import->importados}. Omitidos: {$import->omitidos}.");
    }

    public function imprimirCredencial(Competidor $competidor)
    {
        $pdf = Pdf::loadView('credencial', compact('competidor'));
        $pdf->setPaper([0, 0, 255.11, 368.50], 'portrait');
        return $pdf->stream("credencial_{$competidor->id}.pdf");
    }

    public function checkin(CheckInRequest $request, Torneo $torneo): RedirectResponse
    {
        $this->authorize('update', Competidor::class);

        $competidor = Competidor::where('qr_uuid', $request->qr_uuid)
            ->where('torneo_id', $torneo->id)
            ->first();
            
        if (! $competidor) {
            return back()->with('error', 'No se encontró el registro del competidor para este torneo.');
        }

        $categoria = $competidor->categoria;

        if (!$categoria) {
            return back()->with('error', 'El competidor no tiene una categoría asignada.');
        }

        // 1. Validación de Rama / Sexo (Corregido a 'sexo' en base a la migración)
        if ($competidor->sexo !== $categoria->sexo) {
            $ramaCat = $categoria->sexo === 'M' ? 'Varonil' : 'Femenil';
            $ramaAtl = $competidor->sexo === 'M' ? 'Varonil' : 'Femenil';
            return back()->with('error', "Conflicto de rama: El competidor es {$ramaAtl}, pero la categoría es {$ramaCat}.");
        }

        // 2. Validación de Edad
        if ($competidor->edad_en_torneo < $categoria->edad_min || $competidor->edad_en_torneo > $categoria->edad_max) {
            return back()->with('error', "La edad ({$competidor->edad_en_torneo} años) no es válida. Rango permitido: {$categoria->edad_min}-{$categoria->edad_max} años.");
        }

        // 3. Validación de Cinta / Grado (Corregido a comparación directa según la migración)
        $cintasPermitidas = array_map('trim', explode(',', $categoria->nivel_grado));

        // 3. Verificas si la cinta del competidor (ej: "Marrón") está dentro de ese array
        if (!in_array(trim($competidor->nivel_grado), $cintasPermitidas)) {
            return back()->with('error', "La cinta del competidor ('{$competidor->nivel_grado}') no está permitida en la categoría '{$categoria->nombre}'.");
        }

        try {
            $competidor->realizarCheckIn((float) $request->peso_oficial);
            return back()->with('success', "Check-in y báscula aprobada para {$competidor->nombres}.");
        } catch (PagoInstitcionPendienteException $e) {
            return back()->with('error', $e->getMessage());
        } catch (PesoFueraDeCategoriaException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return back()->with('error', 'Ocurrió un error inesperado al procesar el pesaje.');
        }
    }
}