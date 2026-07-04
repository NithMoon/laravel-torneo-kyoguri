<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Torneo;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(Torneo $torneo): View
    {
        $categorias = $torneo->categorias()->latest()->get();

        return view('categorias.index', compact('torneo', 'categorias'));
    }

    public function create(Torneo $torneo): View
    {
        return view('categorias.create', compact('torneo'));
    }

    public function store(Request $request, Torneo $torneo): RedirectResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
            'sexo' => 'required|in:M,F',
            'edad_min' => 'required|integer|min:0',
            'edad_max' => 'required|integer|gte:edad_min', // Mayor o igual que edad_min
            'peso_min' => 'required|numeric|min:0',
            'peso_max' => 'required|numeric|gte:peso_min',  // Mayor que peso_min
            'nivel_grado' => 'required|string|max:50',
            'tipo_bracket' => 'required|in:round_robin,eliminacion,repechaje',
            'min_participantes' => 'required|integer|min:1'
        ]);

        Categoria::create([
            'torneo_id' => $torneo->id,
            'nombre' => $request->nombre,
            'sexo' => $request->sexo,
            'edad_min' => $request->edad_min,
            'edad_max' => $request->edad_max,
            'peso_min' => $request->peso_min,
            'peso_max' => $request->peso_max,
            'nivel_grado' => $request->nivel_grado,
            'tipo_bracket' => $request->tipo_bracket ?? 'eliminacion',
        ]);

        return redirect()->route('torneos.categorias.index', $torneo)->with('success', 'Categoría creada.');
    }

    public function show(Categoria $categoria): View
    {
        return view('categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria): View
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $validated = $request->validate([
                'nombre'            => 'required|string|max:150',
                'sexo'              => 'required|in:M,F',
                'edad_min'          => 'required|integer|min:0',
                'edad_max'          => 'required|integer|gte:edad_min', // Mayor o igual a edad_min
                'peso_min'          => 'required|numeric|min:0',
                'peso_max'          => 'required|numeric|gte:peso_min', // Mayor o igual a peso_min
                'nivel_grado'       => 'required|string|max:50',
                'tipo_bracket'      => 'required|in:round_robin,eliminacion,repechaje',
                'min_participantes' => 'required|integer|min:1'
            ]);

            // 2. Actualizamos de forma segura usando los datos validados
            $categoria->update($validated);

            // 3. Redirección limpia usando la ruta shallow simplificada
            return redirect()->route('torneos.categorias.index', $categoria->torneo)
                ->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        $categoria->delete();

        return redirect()->route('torneos.categorias.index', $categoria->torneo)->with('success', 'Categoría eliminada.');
    }
}
