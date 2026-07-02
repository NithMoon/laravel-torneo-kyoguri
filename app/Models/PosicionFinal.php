<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PosicionFinal extends Model
{
    protected $table = 'posiciones_finales';

    public $timestamps = false;

    protected $fillable = [
        'categoria_id',
        'competidor_id',
        'posicion',
        'medalla',
        'registrado_at',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function competidor(): BelongsTo
    {
        return $this->belongsTo(Competidor::class);
    }
}
