<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('tituloDaPagina')</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Ginásio Wadzislau Niemxeski</a>

            <div>
                <a class="btn btn-outline-light btn-sm" href="{{ route('home') }}">Início</a>
                <a class="btn btn-outline-light btn-sm" href="{{ route('agendamento.index') }}">Agendamentos</a>
                <a class="btn btn-outline-light btn-sm" href="{{ route('agendamento.create') }}">Agendar</a>

                @if(session('usuario_tipo') == 'admin')
                    <a class="btn btn-outline-light btn-sm" href="{{ route('horario.index') }}">Horários</a>
                @endif

                @if(session('usuario_id'))
                    <span class="text-light ms-2">
                        {{ session('usuario_nome') }}
                    </span>

                    <a class="btn btn-warning btn-sm ms-2" href="{{ route('usuario.sair') }}">Sair</a>
                @else
                    <a class="btn btn-success btn-sm" href="{{ route('usuario.login') }}">Login</a>
                @endif
            </div>
        </div>
    </nav>

    <main class="container">
        @include('componentes.mensagens')

        @yield('conteudo')
    </main>

    <footer class="text-center mt-5 mb-3 text-muted">
        <small>Sistema de Agendamento de Quadra - Camaquã/RS</small>
    </footer>

    @yield('scripts')

</body>

</html>