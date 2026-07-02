<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Institucion extends Model
{
    protected $table = 'instituciones';

    protected $fillable = [
        'nombre',
        'responsable',
        'email_contacto',
        'telefono',
        'ciudad',
    ];

    public function competidores(): HasMany
    {
        return $this->hasMany(Competidor::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    public function torneoInstituciones(): HasMany
    {
        return $this->hasMany(TorneoInstitucion::class);
    }
}
