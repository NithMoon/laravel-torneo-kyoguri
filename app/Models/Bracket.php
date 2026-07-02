<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bracket extends Model
{
    use HasFactory;

    protected $fillable = [
        'categoria_id',
        'tatami_id',
        'tipo',
        'total_posiciones',
        'total_rondas',
        'total_byes',
        'random_seed_usado',
        'estado',
        'generado_at',
        'generado_por',
    ];

    protected $casts = [
        'generado_at' => 'datetime',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function tatami(): BelongsTo
    {
        return $this->belongsTo(Tatami::class);
    }

    public function combates(): HasMany
    {
        return $this->hasMany(Combate::class);
    }

    public function repechajeTracks(): HasMany
    {
        return $this->hasMany(RepechajeTrack::class);
    }

    public function generador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generado_por');
    }

    public function getCombatesPorRondaAttribute()
    {
        return $this->combates->groupBy('ronda');
    }
}
