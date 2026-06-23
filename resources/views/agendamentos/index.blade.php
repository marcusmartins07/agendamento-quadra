@extends('template')

@section('tituloDaPagina')
    Agendamentos
@endsection

@section('conteudo')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Agendamentos</h1>

        <a href="{{ route('agendamento.create') }}" class="btn btn-primary">
            Novo agendamento
        </a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Data</th>
                <th>Horário</th>
                <th>Quadra</th>
                <th>Solicitante</th>

                @if(session('usuario_tipo') == 'admin')
                    <th>Telefone</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @foreach($agendamentos as $agendamento)
                <tr>
                    <td>{{ $agendamento->data }}</td>

                    <td>
                        {{ $agendamento->horario->hora_inicio }}
                        às
                        {{ $agendamento->horario->hora_fim }}
                    </td>

                    <td>{{ $agendamento->quadra->nome }}</td>

                    <td>{{ $agendamento->usuario->nome }}</td>

                    @if(session('usuario_tipo') == 'admin')
                        <td>{{ $agendamento->usuario->telefone }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection