<?php

namespace App\Http\Controllers;

use App\Models\Competidor;
use Illuminate\Http\Request;
use App\Exceptions\PagoInstitcionPendienteException;
use App\Exceptions\PesoFueraDeCategoriaException;

class PesajeController extends Controller
{
    /**
     * Procesa el pesaje de un atleta individual desde el modal.
     */
    public function confirmar(Request $request, Competidor $competidor)
    {
        $request->validate([
            'peso_oficial' => 'required|numeric|min:1|max:200',
        ]);

        $categoria = $competidor->categoria;

        if (!$categoria) {
            return back()->with('error', 'El competidor no tiene una categoría asignada.');
        }

        // 1. Validación de Rama / Sexo (Campos 'sexo' en ambas tablas de la migración)
        if ($competidor->sexo !== $categoria->sexo) {
            $ramaCat = $categoria->sexo === 'M' ? 'Varonil' : 'Femenil';
            $ramaAtl = $competidor->sexo === 'M' ? 'Varonil' : 'Femenil';
            return back()->with('error', "Conflicto de rama: El competidor es {$ramaAtl}, pero la categoría es {$ramaCat}.");
        }

        // 2. Validación de Edad 
        if ($competidor->edad_en_torneo < $categoria->edad_min || $competidor->edad_en_torneo > $categoria->edad_max) {
            return back()->with('error', "La edad ({$competidor->edad_en_torneo} años) no es válida para la categoría. Rango permitido: {$categoria->edad_min}-{$categoria->edad_max} años.");
        }

        // 3. Validación de Cinta / Grado (Comparación directa de strings según la migración)
        $cintasPermitidas = array_map('trim', explode(',', $categoria->nivel_grado));

        // 3. Verificas si la cinta del competidor (ej: "Marrón") está dentro de ese array
        if (!in_array(trim($competidor->nivel_grado), $cintasPermitidas)) {
            return back()->with('error', "La cinta del competidor ('{$competidor->nivel_grado}') no está permitida en la categoría '{$categoria->nombre}'.");
        }

        try {
            // Ejecutamos tu método de negocio en el modelo
            $competidor->realizarCheckIn($request->peso_oficial);

            return back()->with('success', '¡Check-in completado! Atleta ' . $competidor->nombre_completo . ' confirmado.');

        } catch (PesoFueraDeCategoriaException $e) {
            return back()->with('error', $e->getMessage());
        } catch (PagoInstitcionPendienteException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return back()->with('error', 'Ocurrió un error inesperado al procesar el pesaje.');
        }
    }
}