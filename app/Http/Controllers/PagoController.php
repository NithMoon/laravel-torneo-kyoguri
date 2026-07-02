<?php

namespace App\Http\Controllers;

use App\Http\Requests\VerificarPagoRequest;
use App\Models\AuditLog;
use App\Models\Pago;
use App\Models\Torneo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index(Torneo $torneo): View
    {
        $this->authorize('view', $torneo);
        $pagos = $torneo->pagos()->latest()->get();

        return view('pagos.index', compact('torneo', 'pagos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Pago::class);

        $pago = Pago::create([
            'torneo_id' => $request->torneo_id,
            'institucion_id' => $request->institucion_id,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('pagos.index', ['torneo' => $request->torneo_id])->with('success', 'Pago registrado.');
    }

    public function show(Pago $pago): View
    {
        $this->authorize('view', $pago);

        return view('pagos.show', compact('pago'));
    }

    public function verificar(VerificarPagoRequest $request, Pago $pago): RedirectResponse
    {
        $this->authorize('verificar', $pago);

        $estado = $request->accion === 'aprobar' ? 'pagado' : 'rechazado';
        $pago->update([
            'estado' => $estado,
            'verificado_por' => auth()->id(),
            'verificado_at' => now(),
        ]);

        AuditLog::registrar('pagos', $pago->id, 'update', ['estado' => $pago->getOriginal('estado')], ['estado' => $estado]);

        return back()->with('success', 'Pago actualizado.');
    }
}
