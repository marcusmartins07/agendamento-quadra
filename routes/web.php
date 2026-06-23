<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\ApiController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [UsuarioController::class, 'login'])->name('usuario.login');
Route::post('/login', [UsuarioController::class, 'autenticar'])->name('usuario.autenticar');
Route::get('/sair', [UsuarioController::class, 'sair'])->name('usuario.sair');

Route::get('/horarios', [HorarioController::class, 'index'])->name('horario.index');
Route::get('/horarios/cadastro', [HorarioController::class, 'create'])->name('horario.create');
Route::post('/horarios/salvar', [HorarioController::class, 'store'])->name('horario.store');
Route::get('/horarios/editar/{id}', [HorarioController::class, 'edit'])->name('horario.edit');
Route::put('/horarios/atualizar/{id}', [HorarioController::class, 'update'])->name('horario.update');

Route::get('/agendamentos', [AgendamentoController::class, 'index'])->name('agendamento.index');
Route::get('/agendamentos/cadastro', [AgendamentoController::class, 'create'])->name('agendamento.create');
Route::post('/agendamentos/salvar', [AgendamentoController::class, 'store'])->name('agendamento.store');

Route::get('/api/horarios-disponiveis', [ApiController::class, 'horariosDisponiveis'])->name('api.horarios');