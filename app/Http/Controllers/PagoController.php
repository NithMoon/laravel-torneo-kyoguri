<?php

namespace App\Http\Controllers;

use App\Http\Requests\VerificarPagoRequest;
use App\Models\AuditLog;
use App\Models\Pago;
use App\Models\Torneo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PagoController extends Controller
{
    public function index(Torneo $torneo): View
    {
        $this->authorize('view', $torneo);

        // 1. Inicializa pagos faltantes tras subir el Excel
        Pago::inicializarPagosTorneo($torneo->id);

        // 2. Eager Loading: Traemos las relaciones de una vez para evitar 
        // múltiples consultas a la BD cuando la vista dibuje la tabla.
        $pagos = $torneo->pagos()
            ->with(['institucion', 'verificadoPor'])
            ->latest()
            ->get();

        return view('pagos.index', compact('torneo', 'pagos'));
    }

    /**
     * CORRECCIÓN: Se inyecta Torneo $torneo para respetar la ruta torneos/{torneo}/pagos
     */
    public function store(Request $request, Torneo $torneo): RedirectResponse
    {
        $this->authorize('create', Pago::class);

        // 3. Validación de los datos que envía el Coach
        $validated = $request->validate([
            'institucion_id' => 'required|exists:instituciones,id',
            'comprobante'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'refe_bancaria'  => 'nullable|string|max:255'
        ]);

        // Buscamos la orden de pago existente (creada por inicializarPagosTorneo)
        $pago = Pago::where('torneo_id', $torneo->id)
            ->where('institucion_id', $validated['institucion_id'])
            ->firstOrFail();

        // 4. Lógica para subir y reemplazar el comprobante bancario
        if ($request->hasFile('comprobante')) {
            // Si ya tenía un comprobante anterior, lo eliminamos para no saturar el servidor
            if ($pago->comprobante_path) {
                Storage::disk('public')->delete($pago->comprobante_path);
            }
            
            // Guardamos la imagen en storage/app/public/comprobantes
            $pago->comprobante_path = $request->file('comprobante')->store('comprobantes', 'public');
            
            // Forzamos el estado a pendiente para que el Admin lo revise
            $pago->estado = 'pendiente';
        }

        if (isset($validated['refe_bancaria'])) {
            $pago->refe_bancaria = $validated['refe_bancaria'];
        }

        $pago->save();

        // 5. Redirección limpia usando la variable $torneo inyectada
        return redirect()->route('pagos.index', $torneo)
            ->with('success', 'El comprobante de pago ha sido subido para su revisión.');
    }

    public function show(Pago $pago): View
    {
        $this->authorize('view', $pago);
        
        // Eager loading para el modal o vista de detalle
        $pago->load(['torneo', 'institucion', 'verificadoPor']); 

        return view('pagos.show', compact('pago'));
    }

    public function verificar(VerificarPagoRequest $request, Pago $pago): RedirectResponse
    {
        $this->authorize('verificar', $pago);

        $esAprobado = $request->accion === 'aprobar';
        $estado = $esAprobado ? 'pagado' : 'rechazado';
        
        $updateData = [
            'estado' => $estado,
            'verificado_por' => auth()->id(),
            'verificado_at' => now(),
        ];

        if ($esAprobado) {
            $updateData['monto_pagado'] = $pago->monto_calculado;
        } else {
            // Si se rechaza, reseteamos el monto pagado
            $updateData['monto_pagado'] = 0;
        }

        $pago->update($updateData);

        AuditLog::registrar(
            'pagos', 
            $pago->id, 
            'update', 
            ['estado' => $pago->getOriginal('estado')], 
            ['estado' => $estado]
        );

        $mensaje = $esAprobado 
            ? "El pago de {$pago->institucion->nombre} ha sido verificado y aprobado." 
            : "El comprobante ha sido marcado como rechazado.";

        return back()->with('success', $mensaje);
    }
}