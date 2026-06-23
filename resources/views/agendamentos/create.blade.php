@extends('template')

@section('tituloDaPagina')
    Novo Agendamento
@endsection

@section('conteudo')
    <div class="card">
        <div class="card-body">
            <h1>Novo Agendamento</h1>

            <form action="{{ route('agendamento.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Quadra:</label>
                    <input type="text" class="form-control" value="{{ $quadra->nome }}" disabled>
                </div>

                <div class="mb-3">
                    <label for="data" class="form-label">Data:</label>
                    <input type="date" name="data" id="data" class="form-control" oninput="carregarHorariosDisponiveis()">
                    <small class="text-muted">Agendamentos disponíveis apenas de segunda a sexta-feira.</small>
                </div>

                <div class="mb-3">
                    <label for="horario_id" class="form-label">Horário disponível:</label>
                    <select name="horario_id" id="horario_id" class="form-control">
                        <option value="">Selecione uma data primeiro</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Solicitante:</label>
                    <input type="text" class="form-control" value="{{ session('usuario_nome') }}" disabled>
                </div>

                <button type="submit" class="btn btn-success">Confirmar agendamento</button>
                <a href="{{ route('agendamento.index') }}" class="btn btn-secondary">Voltar</a>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
function carregarHorariosDisponiveis() {
    let data = document.getElementById('data').value;
    let campoHorario = document.getElementById('horario_id');

    campoHorario.innerHTML = '<option value="">Carregando...</option>';

    if (data === '') {
        campoHorario.innerHTML = '<option value="">Selecione uma data primeiro</option>';
        return;
    }

    let xhr = new XMLHttpRequest();
    let url = "{{ route('api.horarios') }}" + "?data=" + data;

    xhr.open('GET', url, true);

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                let horarios = JSON.parse(xhr.responseText);

                campoHorario.innerHTML = '';

                if (horarios.length === 0) {
                    campoHorario.innerHTML = '<option value="">Nenhum horário disponível</option>';
                    return;
                }

                campoHorario.innerHTML = '<option value="">Selecione um horário</option>';

                for (let i = 0; i < horarios.length; i++) {
                    let horario = horarios[i];

                    let option = document.createElement('option');
                    option.value = horario.id;
                    option.text = horario.hora_inicio + ' às ' + horario.hora_fim;

                    campoHorario.appendChild(option);
                }
            } else {
                campoHorario.innerHTML = '<option value="">Erro ao carregar horários</option>';
            }
        }
    };

    xhr.send();
}
</script>
@endsection