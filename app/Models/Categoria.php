<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $fillable = [
        'nombre',
        'sexo',
        'edad_min',
        'edad_max',
        'peso_min',
        'peso_max',
        'nivel_grado',
        'tipo_bracket',
        'min_participantes',
        'fusionada',
        'fusionada_con_id',
        'torneo_id',
    ];

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class);
    }

    public function fusionadaCon(): BelongsTo
    {
        return $this->belongsTo(self::class, 'fusionada_con_id');
    }

    public function competidores(): HasMany
    {
        return $this->hasMany(Competidor::class);
    }

    public function brackets(): HasMany
    {
        return $this->hasMany(Bracket::class);
    }

    public function posicionesFinales(): HasMany
    {
        return $this->hasMany(PosicionFinal::class);
    }
}
