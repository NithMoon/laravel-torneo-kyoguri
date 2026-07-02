<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tatami extends Model
{
    protected $fillable = [
        'torneo_id',
        'nombre',
        'numero',
        'estado',
    ];

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class);
    }

    public function brackets(): HasMany
    {
        return $this->hasMany(Bracket::class);
    }

    public function combates(): HasMany
    {
        return $this->hasMany(Combate::class);
    }
}
