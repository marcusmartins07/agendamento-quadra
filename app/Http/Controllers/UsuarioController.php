<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function login()
    {
        return view('usuarios.login');
    }

    public function autenticar(Request $request)
    {
        $email = $request->input('email');
        $senha = $request->input('senha');

        $usuario = Usuario::where('email', $email)
            ->where('senha', $senha)
            ->first();

        if (!$usuario) {
            return redirect()->route('usuario.login')
                ->with('erro', 'E-mail ou senha inválidos.');
        }

        session([
            'usuario_id' => $usuario->id,
            'usuario_nome' => $usuario->nome,
            'usuario_tipo' => $usuario->tipo
        ]);

        return redirect()->route('home')
            ->with('mensagem', 'Login realizado com sucesso!');
    }

    public function sair()
    {
        session()->forget('usuario_id');
        session()->forget('usuario_nome');
        session()->forget('usuario_tipo');

        return redirect()->route('home')
            ->with('mensagem', 'Você saiu do sistema.');
    }
}