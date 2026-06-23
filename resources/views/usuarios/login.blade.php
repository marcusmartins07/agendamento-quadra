@extends('template')

@section('tituloDaPagina')
    Login
@endsection

@section('conteudo')
    <div class="card">
        <div class="card-body">
            <h1>Login</h1>

            <form action="{{ route('usuario.autenticar') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">E-mail:</label>
                    <input type="email" name="email" id="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="senha" class="form-label">Senha:</label>
                    <input type="password" name="senha" id="senha" class="form-control">
                </div>

                <button type="submit" class="btn btn-success">Entrar</button>
            </form>
        </div>
    </div>
@endsection