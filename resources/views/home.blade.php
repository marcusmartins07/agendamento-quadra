@extends('template')

@section('tituloDaPagina')
    Início
@endsection

@section('conteudo')
    <div class="card">
        <div class="card-body">
            <h1 class="card-title">Agendamento da Quadra</h1>

            <p class="card-text">
                Sistema para agendamento da quadra do Ginásio de Esportes Wadzislau Niemxeski,
                em Camaquã.
            </p>

            @if($temperatura)
                <div class="alert alert-info">
                    Temperatura atual em Camaquã: <strong>{{ $temperatura }} °C</strong>
                </div>
            @endif

            @if($erroTemperatura)
                <div class="alert alert-warning">
                    {{ $erroTemperatura }}
                </div>
            @endif

            <a href="{{ route('agendamento.create') }}" class="btn btn-primary">
                Realizar agendamento
            </a>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-body">
            <h2 class="card-title h4">Feriados nacionais de 2026</h2>
            <p class="card-text text-muted">
                Em feriados durante a semana, a quadra não terá funcionamento.
            </p>

            @if($erroFeriados)
                <div class="alert alert-warning mb-0">
                    {{ $erroFeriados }}
                </div>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($feriados as $feriado)
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span>{{ $feriado->date }} — {{ $feriado->name }}</span>
                            <span class="badge text-bg-secondary">{{ $feriado->weekday }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
