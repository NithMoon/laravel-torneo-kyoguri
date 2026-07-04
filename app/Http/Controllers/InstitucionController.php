<?php
namespace App\Http\Controllers;

use App\Models\Institucion;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstitucionController extends Controller
{
    /**
     * Muestra el catálogo global de instituciones.
     */
    public function index(): View
    {
        // Cargamos el conteo de competidores históricos de forma eficiente
        $instituciones = Institucion::withCount('competidores')
            ->orderBy('nombre')
            ->get();

        return view('instituciones.index', compact('instituciones'));
    }

    /**
     * Muestra el formulario para registrar una nueva institución.
     */
    public function create(): View
    {
        return view('instituciones.create');
    }

    /**
     * Almacena una nueva institución en la base de datos.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre'         => 'required|string|max:255|unique:instituciones,nombre',
            'responsable'    => 'nullable|string|max:255',
            'email_contacto' => 'nullable|email|max:255',
            'telefono'       => 'nullable|string|max:20',
            'ciudad'         => 'nullable|string|max:255',
        ], [
            'nombre.required'     => 'El nombre de la institución es obligatorio.',
            'nombre.unique'       => 'Esta institución ya se encuentra registrada.',
            'email_contacto.email'=> 'El formato del correo electrónico de contacto no es válido.'
        ]);

        Institucion::create($validated);

        return redirect()->route('instituciones.index')
            ->with('success', 'Institución registrada correctamente.');
    }

    /**
     * Muestra el formulario para editar una institución existente.
     */
    public function edit(Institucion $institucion): View
    {
        return view('instituciones.edit', compact('institucion'));
    }

    /**
     * Actualiza los datos de la institución en la base de datos.
     */
    public function update(Request $request, Institucion $institucion): RedirectResponse
    {
        $validated = $request->validate([
            'nombre'         => 'required|string|max:255|unique:instituciones,nombre,' . $institucion->id,
            'responsable'    => 'nullable|string|max:255',
            'email_contacto' => 'nullable|email|max:255',
            'telefono'       => 'nullable|string|max:20',
            'ciudad'         => 'nullable|string|max:255',
        ], [
            'nombre.required'     => 'El nombre de la institución es obligatorio.',
            'nombre.unique'       => 'Este nombre ya pertenece a otra institución registrada.',
            'email_contacto.email'=> 'El formato del correo electrónico de contacto no es válido.'
        ]);

        $institucion->update($validated);

        return redirect()->route('instituciones.index')
            ->with('success', 'Institución actualizada correctamente.');
    }

    /**
     * Elimina una institución del sistema si no tiene datos asociados.
     */
    public function destroy(Institucion $institucion): RedirectResponse
    {
        // Evitamos romper la integridad referencial (no dejar huérfanos en la BD)
        if ($institucion->competidores()->exists()) {
            return redirect()->route('instituciones.index')
                ->with('error', 'No se puede eliminar la institución porque tiene competidores registrados.');
        }

        if ($institucion->pagos()->exists()) {
            return redirect()->route('instituciones.index')
                ->with('error', 'No se puede eliminar la institución porque tiene registros de pagos asociados.');
        }

        $institucion->delete();

        return redirect()->route('instituciones.index')
            ->with('success', 'Institución eliminada correctamente.');
    }
}
