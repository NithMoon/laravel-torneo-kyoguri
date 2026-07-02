<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CombateArbitro extends Model
{
    protected $table = 'combate_arbitros';

    public $timestamps = false;

    protected $fillable = [
        'combate_id',
        'user_id',
        'rol_arbitro',
        'asignado_at',
    ];

    public function combate(): BelongsTo
    {
        return $this->belongsTo(Combate::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
