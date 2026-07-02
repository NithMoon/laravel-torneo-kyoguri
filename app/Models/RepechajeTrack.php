<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepechajeTrack extends Model
{
    protected $table = 'repechage_tracks';

    protected $fillable = [
        'bracket_id',
        'competidor_id',
        'eliminado_por_id',
        'combate_eliminacion_id',
        'habilitado_repechage',
        'posicion_repechage',
    ];

    public function bracket(): BelongsTo
    {
        return $this->belongsTo(Bracket::class);
    }

    public function competidor(): BelongsTo
    {
        return $this->belongsTo(Competidor::class);
    }

    public function eliminadoPor(): BelongsTo
    {
        return $this->belongsTo(Competidor::class, 'eliminado_por_id');
    }

    public function combateEliminacion(): BelongsTo
    {
        return $this->belongsTo(Combate::class, 'combate_eliminacion_id');
    }
}
