<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TorneoInstitucion extends Model
{
    protected $table = 'torneo_instituciones';

    protected $fillable = [
        'torneo_id',
        'institucion_id',
        'token_invitacion',
        'estado_invitacion',
        'invitado_at',
        'respondio_at',
    ];

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class);
    }

    public function institucion(): BelongsTo
    {
        return $this->belongsTo(Institucion::class);
    }
}
