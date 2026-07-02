<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CerrarCombateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ganador' => ['required', 'in:rojo,azul'],
            'motivo' => ['required', 'in:puntos,punto_de_oro,superioridad,descalificacion,lesion,abandono,no_presentado'],
            'puntos_rojo' => ['required', 'integer', 'min:0'],
            'puntos_azul' => ['required', 'integer', 'min:0'],
            'penalizaciones_rojo' => ['required', 'integer', 'min:0', 'max:4'],
            'penalizaciones_azul' => ['required', 'integer', 'min:0', 'max:4'],
        ];
    }
}
