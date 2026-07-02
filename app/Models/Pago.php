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

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $pago): void {
            if (empty($pago->monto_calculado) && $pago->torneo_id && $pago->institucion_id) {
                $pago->monto_calculado = Competidor::where('torneo_id', $pago->torneo_id)
                    ->where('institucion_id', $pago->institucion_id)
                    ->count() * $pago->torneo->tarifa_por_competidor;
            }
        });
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
