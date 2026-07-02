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
        $categoria->update($request->only(['nombre', 'sexo', 'edad_min', 'edad_max', 'peso_min', 'peso_max', 'nivel_grado', 'tipo_bracket']));

        return redirect()->route('torneos.categorias.index', $categoria->torneo)->with('success', 'Categoría actualizada.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        $categoria->delete();

        return redirect()->route('torneos.categorias.index', $categoria->torneo)->with('success', 'Categoría eliminada.');
    }
}
