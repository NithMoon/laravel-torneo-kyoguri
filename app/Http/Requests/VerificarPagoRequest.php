<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerificarPagoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'accion' => ['required', 'in:aprobar,rechazar'],
            'observacion' => ['nullable', 'string', 'max:500'],
        ];
    }
}
