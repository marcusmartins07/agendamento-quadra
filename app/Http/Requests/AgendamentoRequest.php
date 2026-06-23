<?php

namespace App\Http\Requests;

use Closure;
use App\Models\Horario;
use App\Models\Agendamento;
use Illuminate\Foundation\Http\FormRequest;

class AgendamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => [
                'required',
                'date',
                function (string $attribute, mixed $value, Closure $fail) {
                    $diaSemana = date('N', strtotime($value));

                    if ($diaSemana > 5) {
                        $fail('Os agendamentos só podem ser realizados de segunda a sexta-feira.');
                    }
                }
            ],

            'horario_id' => [
                'required',
                function (string $attribute, mixed $value, Closure $fail) {
                    $data = $this->input('data');

                    $horario = Horario::find($value);

                    if (!$horario || !$horario->esta_ativo) {
                        $fail('O horário selecionado não está disponível.');
                    }

                    $existeAgendamento = Agendamento::where('quadra_id', 1)
                        ->where('horario_id', $value)
                        ->where('data', $data)
                        ->exists();

                    if ($existeAgendamento) {
                        $fail('Este horário já está agendado para esta data.');
                    }
                }
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'data.required' => 'Informe a data do agendamento.',
            'data.date' => 'Informe uma data válida.',
            'horario_id.required' => 'Selecione um horário.'
        ];
    }
}