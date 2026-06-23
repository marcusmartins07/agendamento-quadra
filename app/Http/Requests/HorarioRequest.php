<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HorarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hora_inicio' => 'required',
            'hora_fim' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'hora_inicio.required' => 'Informe o horário de início.',
            'hora_fim.required' => 'Informe o horário de fim.'
        ];
    }
}