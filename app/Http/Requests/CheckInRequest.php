<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckInRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && in_array($this->user()->rol, ['organizador', 'arbitro', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'qr_uuid' => ['required', 'uuid'],
            'peso_oficial' => ['required', 'numeric', 'min:1', 'max:200'],
        ];
    }
}
