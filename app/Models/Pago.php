<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'torneo_id',
        'institucion_id',
        'monto_calculado',
        'monto_pagado',
        'estado',
        'comprobante_path',
        'refe_bancaria',
        'verificado_por',
        'verificado_at',
    ];

    /**
     * Sincroniza y recalcula el pago de una institución en un torneo específico.
     * Se dispara automáticamente cada vez que se agrega, edita o elimina un competidor.
     */
    public static function recalcularPago($torneoId, $institucionId): void
    {
        $totalCompetidores = Competidor::where('torneo_id', $torneoId)
            ->where('institucion_id', $institucionId)
            ->count();

        $torneo = Torneo::find($torneoId);
        $tarifa = $torneo?->tarifa_por_competidor ?? 0;

        $montoTotalCalculado = $totalCompetidores * $tarifa;

        // Si la escuela se queda sin competidores, limpiamos la orden de pago
        if ($totalCompetidores === 0) {
            static::where('torneo_id', $torneoId)->where('institucion_id', $institucionId)->delete();
            return;
        }

        // Crear la orden de pago o encontrar la existente
        $pago = static::firstOrCreate(
            [
                'torneo_id' => $torneoId,
                'institucion_id' => $institucionId
            ],
            [
                'monto_calculado' => $montoTotalCalculado,
                // Si el torneo es gratis, aprueba el pago de inmediato
                'estado' => $montoTotalCalculado <= 0 ? 'pagado' : 'pendiente'
            ]
        );

        // Si la orden de pago ya existía, actualizamos el monto acumulado
        if (!$pago->wasRecentlyCreated) {
            $nuevoEstado = $pago->estado;
            
            if ($montoTotalCalculado <= 0) {
                $nuevoEstado = 'pagado';
            } elseif ($pago->estado === 'pagado' && $montoTotalCalculado > $pago->monto_pagado) {
                // Si agregaron atletas de última hora y ya habían pagado, pasan a estado parcial
                $nuevoEstado = 'parcial';
            }

            $pago->update([
                'monto_calculado' => $montoTotalCalculado,
                'estado' => $nuevoEstado
            ]);
        }
    }

    public static function inicializarPagosTorneo($torneoId): void
    {
        // Obtener los IDs únicos de las instituciones que tienen competidores en este torneo
        $institucionIds = Competidor::where('torneo_id', $torneoId)
            ->distinct()
            ->pluck('institucion_id');

        foreach ($institucionIds as $institucionId) {
            // Llamamos al método interno para calcular y estructurar la orden de pago
            static::recalcularPago($torneoId, $institucionId);
        }
    }

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class);
    }

    public function institucion(): BelongsTo
    {
        return $this->belongsTo(Institucion::class, 'institucion_id');
    }

    public function verificadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verificado_por');
    }
}