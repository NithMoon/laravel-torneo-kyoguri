<?php

namespace App\Models;

use App\Exceptions\CombateSinCompetidoresException;
use App\Exceptions\EmpateRequiereGoldenPointException;
use App\Services\BracketGenerator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Combate extends Model
{
    protected $fillable = [
        'bracket_id',
        'categoria_id',
        'tatami_id',
        'ronda',
        'posicion',
        'lado_bracket',
        'competidor_rojo_id',
        'competidor_azul_id',
        'es_bye',
        'siguiente_combate_id',
        'lado_siguiente',
        'ganador_id',
        'perdedor_id',
        'estado',
        'motivo_cierre',
        'puntos_rojo',
        'puntos_azul',
        'penalizaciones_rojo',
        'penalizaciones_azul',
        'es_combate_activo',
        'iniciado_at',
        'cerrado_at',
    ];

    protected $casts = [
        'iniciado_at' => 'datetime',
        'cerrado_at' => 'datetime',
        'es_bye' => 'boolean',
        'es_combate_activo' => 'boolean',
    ];

    public function bracket(): BelongsTo
    {
        return $this->belongsTo(Bracket::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function tatami(): BelongsTo
    {
        return $this->belongsTo(Tatami::class);
    }

    public function competidorRojo(): BelongsTo
    {
        return $this->belongsTo(Competidor::class, 'competidor_rojo_id');
    }

    public function competidorAzul(): BelongsTo
    {
        return $this->belongsTo(Competidor::class, 'competidor_azul_id');
    }

    public function ganador(): BelongsTo
    {
        return $this->belongsTo(Competidor::class, 'ganador_id');
    }

    public function perdedor(): BelongsTo
    {
        return $this->belongsTo(Competidor::class, 'perdedor_id');
    }

    public function siguienteCombate(): BelongsTo
    {
        return $this->belongsTo(self::class, 'siguiente_combate_id');
    }

    public function arbitros(): HasMany
    {
        return $this->hasMany(CombateArbitro::class);
    }

    public function combateEliminacion(): HasMany
    {
        return $this->hasMany(RepechajeTrack::class, 'combate_eliminacion_id');
    }

    public function activarEnTatami(): void
    {
        DB::transaction(function (): void {
            static::query()->where('tatami_id', $this->tatami_id)->update(['es_combate_activo' => false]);
            $this->update(['es_combate_activo' => true]);
        });
    }

    public function cerrar(int $ganadorId, string $motivo, int $puntosRojo, int $puntosAzul, int $penRojo, int $penAzul): void
    {
        if (! $this->es_bye && (! $this->competidor_rojo_id || ! $this->competidor_azul_id)) {
            throw new CombateSinCompetidoresException('El combate no tiene dos competidores asignados.');
        }

        if ($puntosRojo === $puntosAzul && ! in_array($motivo, ['punto_de_oro', 'superioridad'], true)) {
            throw new EmpateRequiereGoldenPointException('El empate requiere motivo de punto de oro o superioridad.');
        }

        $ganador = $ganadorId === 1 ? $this->competidor_rojo_id : $this->competidor_azul_id;
        $perdedor = $ganadorId === 1 ? $this->competidor_azul_id : $this->competidor_rojo_id;

        DB::transaction(function () use ($ganador, $perdedor, $motivo, $puntosRojo, $puntosAzul, $penRojo, $penAzul): void {
            $this->update([
                'ganador_id' => $ganador,
                'perdedor_id' => $perdedor,
                'estado' => 'finalizado',
                'motivo_cierre' => $motivo,
                'puntos_rojo' => $puntosRojo,
                'puntos_azul' => $puntosAzul,
                'penalizaciones_rojo' => $penRojo,
                'penalizaciones_azul' => $penAzul,
                'cerrado_at' => now(),
            ]);

            if ($this->siguiente_combate_id) {
                $siguiente = static::query()->find($this->siguiente_combate_id);
                if ($siguiente) {
                    //  CORREGIDO: Ahora compara contra el string 'rojo'
                    $campo = $this->lado_siguiente === 'rojo' ? 'competidor_rojo_id' : 'competidor_azul_id';
                    $siguiente->update([$campo => $ganador]);
                }
            }
        });

        $generator = app(BracketGenerator::class);
        $generator->revisarRepechaje($this);
        $generator->revisarCierreBracket($this->bracket);
    }
}