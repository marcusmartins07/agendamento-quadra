<?php

namespace App\Http\Controllers;

use App\Models\Agendamento;
use App\Models\Quadra;
use App\Http\Requests\AgendamentoRequest;

class AgendamentoController extends Controller
{
    public function index()
    {
        $agendamentos = Agendamento::with('usuario', 'quadra', 'horario')->get();

        return view('agendamentos.index', [
            'agendamentos' => $agendamentos
        ]);
    }

    public function create()
    {
        if (!session('usuario_id')) {
            return redirect()->route('usuario.login')
                ->with('erro', 'Faça login para realizar um agendamento.');
        }

        $quadra = Quadra::find(1);

        if (!$quadra) {
            return redirect()->route('home')
                ->with('erro', 'A quadra padrão ainda não foi cadastrada.');
        }

        return view('agendamentos.create', [
            'quadra' => $quadra
        ]);
    }
    public function store(AgendamentoRequest $request)
    {
        if (!session('usuario_id')) {
            return redirect()->route('usuario.login')
                ->with('erro', 'Faça login para realizar um agendamento.');
        }

        $dados = $request->validated();

        $dados['usuario_id'] = session('usuario_id');
        $dados['quadra_id'] = 1;

        Agendamento::create($dados);

        return redirect()->route('agendamento.index')
            ->with('mensagem', 'Agendamento realizado com sucesso!');
    }
}