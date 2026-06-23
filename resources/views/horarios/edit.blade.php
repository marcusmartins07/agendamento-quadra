@extends('template')

@section('tituloDaPagina')
    Editar Horário
@endsection

@section('conteudo')
    <div class="card">
        <div class="card-body">
            <h1>Editar Horário</h1>

            <form action="{{ route('horario.update', $horario->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="hora_inicio" class="form-label">Hora início:</label>
                    <input type="time" name="hora_inicio" id="hora_inicio" class="form-control" value="{{ $horario->hora_inicio }}">
                </div>

                <div class="mb-3">
                    <label for="hora_fim" class="form-label">Hora fim:</label>
                    <input type="time" name="hora_fim" id="hora_fim" class="form-control" value="{{ $horario->hora_fim }}">
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="esta_ativo" id="esta_ativo" class="form-check-input" @if($horario->esta_ativo) checked @endif>
                    <label for="esta_ativo" class="form-check-label">Horário ativo</label>
                </div>

                <button type="submit" class="btn btn-success">Atualizar</button>
                <a href="{{ route('horario.index') }}" class="btn btn-secondary">Voltar</a>
            </form>
        </div>
    </div>
@endsection