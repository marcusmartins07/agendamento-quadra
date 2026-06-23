<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class HomeController extends Controller
{
    public function index()
    {
        $temperatura = null;
        $erroTemperatura = null;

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

        return view('home', [
            'temperatura' => $temperatura,
            'erroTemperatura' => $erroTemperatura
        ]);
    }
}