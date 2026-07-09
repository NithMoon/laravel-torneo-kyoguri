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
    public function validarRequisitosCategoria(array $row)
{
    // 1. Buscar la categoría seleccionada en el Excel
    $categoria = Categoria::find($row['categoria_id']);
    
    if (!$categoria) {
        throw ValidationException::withMessages([
            'excel' => "La categoría con ID {$row['categoria_id']} no existe en el sistema."
        ]);
    }

    // 2. Calcular Edad (Tradicional de Taekwondo: Año del torneo - Año de nacimiento)
    $fechaNacimiento = Carbon::parse($row['fecha_nacimiento']);
    $edadCompetitiva = now()->year - $fechaNacimiento->year;

    // 3. Normalizar strings para evitar problemas de mayúsculas/minúsculas o espacios
    $sexoCompetidor = strtolower(trim($row['sexo'])); // 'masculino', 'femenino', 'm', 'f'
    $sexoCategoria = strtolower(trim($categoria->sexo));
    
    $gradoCompetidor = strtolower(trim($row['nivel_grado'])); // 'rojo', 'negra', etc.
    $gradoCategoria = strtolower(trim($categoria->nivel_grado));

    $pesoCompetidor = (float) $row['peso'];
    $nombre = $row['nombre'];

    // ❌ VALIDACIÓN 1: Sexo (Permite coincidencia exacta o si la categoría es 'mixto' o 'todos')
    if ($sexoCategoria !== 'mixto' && $sexoCategoria !== 'todos') {
        // Cortamos a la primera letra por si en Excel viene "M" o "Masculino"
        if (substr($sexoCompetidor, 0, 1) !== substr($sexoCategoria, 0, 1)) {
            throw ValidationException::withMessages([
                'excel' => "Conflicto de género para {$nombre}: Es {$row['sexo']}, pero la categoría requiere {$categoria->sexo}."
            ]);
        }
    }

    // ❌ VALIDACIÓN 2: Rango de Edad
    if ($edadCompetitiva < $categoria->edad_min || $edadCompetitiva > $categoria->edad_max) {
        throw ValidationException::withMessages([
            'excel' => "Conflicto de edad para {$nombre}: Tiene {$edadCompetitiva} años (año calendario), pero la categoría exige entre {$categoria->edad_min} y {$categoria->edad_max} años."
        ]);
    }

    // ❌ VALIDACIÓN 3: Rango de Peso
    if ($pesoCompetidor < $categoria->peso_min || $pesoCompetidor > $categoria->peso_max) {
        throw ValidationException::withMessages([
            'excel' => "Conflicto de peso para {$nombre}: Pesa {$pesoCompetidor}kg, pero la categoría es de {$categoria->peso_min}kg a {$categoria->peso_max}kg."
        ]);
    }

    // ❌ VALIDACIÓN 4: Nivel / Grado (Cinta)
    if ($gradoCompetidor !== $gradoCategoria) {
        throw ValidationException::withMessages([
            'excel' => "Conflicto de Grado/Cinta para {$nombre}: Es grado '{$row['nivel_grado']}', pero la categoría es para '{$categoria->nivel_grado}'."
        ]);
    }

    // Si todo está bien, puedes proceder con la creación de forma segura
    return true;
}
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
