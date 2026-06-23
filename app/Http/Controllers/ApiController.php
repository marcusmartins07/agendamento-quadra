<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Agendamento;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function horariosDisponiveis(Request $request)
    {
        $data = $request->input('data');

        if (!$data) {
            return response()->json([]);
        }

        $diaSemana = date('N', strtotime($data));

        if ($diaSemana > 5) {
            return response()->json([]);
        }

        $horariosAgendados = Agendamento::where('quadra_id', 1)
            ->where('data', $data)
            ->select('horario_id')
            ->get()
            ->pluck('horario_id')
            ->toArray();

        $horarios = Horario::where('esta_ativo', true)
            ->whereNotIn('id', $horariosAgendados)
            ->get();

        return response()->json($horarios);
    }
}