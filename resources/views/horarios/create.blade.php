@extends('template')

@section('tituloDaPagina')
    Cadastrar Horário
@endsection

@section('conteudo')
    <div class="card">
        <div class="card-body">
            <h1>Cadastrar Horário</h1>

            <form action="{{ route('horario.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="hora_inicio" class="form-label">Hora início:</label>
                    <input type="time" name="hora_inicio" id="hora_inicio" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="hora_fim" class="form-label">Hora fim:</label>
                    <input type="time" name="hora_fim" id="hora_fim" class="form-control">
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="esta_ativo" id="esta_ativo" class="form-check-input" checked>
                    <label for="esta_ativo" class="form-check-label">Horário ativo</label>
                </div>

                <button type="submit" class="btn btn-success">Salvar</button>
                <a href="{{ route('horario.index') }}" class="btn btn-secondary">Voltar</a>
            </form>
        </div>
    </div>
@endsection