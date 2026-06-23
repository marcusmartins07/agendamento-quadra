<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Http\Requests\HorarioRequest;

class HorarioController extends Controller
{
    private function verificarAdmin()
    {
        if (session('usuario_tipo') != 'admin') {
            return redirect()->route('home')
                ->with('erro', 'Acesso permitido apenas para administrador.');
        }

        return null;
    }

    public function index()
    {
        $bloqueio = $this->verificarAdmin();

        if ($bloqueio) {
            return $bloqueio;
        }

        $horarios = Horario::all();

        return view('horarios.index', [
            'horarios' => $horarios
        ]);
    }

    public function create()
    {
        $bloqueio = $this->verificarAdmin();

        if ($bloqueio) {
            return $bloqueio;
        }

        return view('horarios.create');
    }

    public function store(HorarioRequest $request)
    {
        $bloqueio = $this->verificarAdmin();

        if ($bloqueio) {
            return $bloqueio;
        }

        $dados = $request->validated();

        $dados['esta_ativo'] = $request->has('esta_ativo');

        Horario::create($dados);

        return redirect()->route('horario.index')
            ->with('mensagem', 'Horário cadastrado com sucesso!');
    }

    public function edit($id)
    {
        $bloqueio = $this->verificarAdmin();

        if ($bloqueio) {
            return $bloqueio;
        }

        $horario = Horario::find($id);

        if (!$horario) {
            return redirect()->route('horario.index')
                ->with('erro', 'Horário não encontrado.');
        }

        return view('horarios.edit', [
            'horario' => $horario
        ]);
    }

    public function update(HorarioRequest $request, $id)
    {
        $bloqueio = $this->verificarAdmin();

        if ($bloqueio) {
            return $bloqueio;
        }

        $horario = Horario::find($id);

        if (!$horario) {
            return redirect()->route('horario.index')
                ->with('erro', 'Horário não encontrado.');
        }

        $dados = $request->validated();
        $dados['esta_ativo'] = $request->has('esta_ativo');

        $horario->update($dados);

        return redirect()->route('horario.index')
            ->with('mensagem', 'Horário atualizado com sucesso!');
    }
}