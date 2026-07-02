<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Http\FormRequest;

class CrearTorneoRequest extends FormRequest
{
    use AuthorizesRequests;

    public function authorize(): bool
    {
        return $this->user() && in_array($this->user()->rol, ['organizador', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:200'],
            'fecha_torneo' => ['required', 'date', 'after:today'],
            'sede' => ['required', 'string'],
            'ciudad' => ['required', 'string'],
            'max_participantes' => ['nullable', 'integer', 'min:2'],
            'tarifa_por_competidor' => ['required', 'numeric', 'min:0'],
        ];
    }
}
