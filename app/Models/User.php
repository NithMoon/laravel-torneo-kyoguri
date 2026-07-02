<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name): string => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    public function torneosCreados(): HasMany
    {
        return $this->hasMany(Torneo::class, 'creado por');
    }

    public function arbitros(): HasMany
    {
        return $this->hasMany(CombateArbitro::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function notificaciones(): HasMany
    {
        return $this->hasMany(Notificacion::class, 'destinatario_id');
    }
}
