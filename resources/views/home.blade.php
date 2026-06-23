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
@endsection