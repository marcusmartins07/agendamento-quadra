<?php

namespace App\Http\Controllers;

use App\DTOs\FeriadoDTO;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class HomeController extends Controller
{
    public function index()
    {
        $temperatura = null;
        $erroTemperatura = null;
        $feriados = [];
        $erroFeriados = null;

        try {
            $resposta = Http::timeout(5)->get(
                'https://api.open-meteo.com/v1/forecast?latitude=-30.86070259627569&longitude=-51.80363950140275&current=temperature_2m&timezone=America/Sao_Paulo'
            );

            if ($resposta->successful()) {
                $dados = $resposta->json();

                if (isset($dados['current']['temperature_2m'])) {
                    $temperatura = $dados['current']['temperature_2m'];
                }
            } else {
                $erroTemperatura = 'Não foi possível consultar a temperatura.';
            }
        } catch (ConnectionException $e) {
            $erroTemperatura = 'O serviço de temperatura demorou para responder.';
        }

        try {
            $resposta = Http::timeout(5)->get('https://brasilapi.com.br/api/feriados/v1/2026');

            if ($resposta->successful()) {
                $feriados = collect($resposta->json())
                    ->map(fn (array $feriado) => FeriadoDTO::fromApi($feriado))
                    ->all();
            } else {
                $erroFeriados = 'Não foi possível carregar os feriados de 2026.';
            }
        } catch (ConnectionException $e) {
            $erroFeriados = 'Não foi possível carregar os feriados de 2026.';
        }

        return view('home', [
            'temperatura' => $temperatura,
            'erroTemperatura' => $erroTemperatura,
            'feriados' => $feriados,
            'erroFeriados' => $erroFeriados,
        ]);
    }
}
