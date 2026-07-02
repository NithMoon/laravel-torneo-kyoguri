<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Torneo extends Model
{
    protected $fillable = [
        'nombre',
        'fecha_torneo',
        'sede',
        'ciudad',
        'estado',
        'max_participantes',
        'tarifa_por_competidor',
        'random_seed',
        'creado por',
        'creado_por',
    ];

    protected $casts = [
        'fecha_torneo' => 'date',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $torneo): void {
            if (empty($torneo->random_seed)) {
                $torneo->random_seed = random_int(1000, 9999);
            }
        });
    }

    public function setCreadoPorAttribute(mixed $value): void
    {
        $this->attributes['creado por'] = $value;
    }

    public function getCreadoPorAttribute(): mixed
    {
        return $this->attributes['creado por'] ?? null;
    }

    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado por');
    }

    public function categorias(): HasMany
    {
        return $this->hasMany(Categoria::class);
    }

    public function competidores(): HasMany
    {
        return $this->hasMany(Competidor::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    public function brackets(): HasMany
    {
        return $this->hasMany(Bracket::class);
    }

    public function tatamis(): HasMany
    {
        return $this->hasMany(Tatami::class);
    }

    public function torneoInstituciones(): HasMany
    {
        return $this->hasMany(TorneoInstitucion::class);
    }

    public function notificaciones(): HasMany
    {
        return $this->hasMany(Notificacion::class);
    }
}
