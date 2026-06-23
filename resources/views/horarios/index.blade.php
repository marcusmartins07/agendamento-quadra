@extends('template')

@section('tituloDaPagina')
    Horários
@endsection

@section('conteudo')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Horários</h1>

        <a href="{{ route('horario.create') }}" class="btn btn-primary">
            Novo horário
        </a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Início</th>
                <th>Fim</th>
                <th>Ativo</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
            @foreach($horarios as $horario)
                <tr>
                    <td>{{ $horario->hora_inicio }}</td>
                    <td>{{ $horario->hora_fim }}</td>
                    <td>
                        @if($horario->esta_ativo)
                            Sim
                        @else
                            Não
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('horario.edit', $horario->id) }}" class="btn btn-sm btn-warning">
                            Editar
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection