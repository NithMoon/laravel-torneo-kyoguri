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