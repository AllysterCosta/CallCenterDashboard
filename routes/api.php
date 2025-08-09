<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* Controllers criados */
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\OperacaoController;
use App\Http\Controllers\Api\GestorController;
use App\Http\Controllers\Api\OperadorController;
use App\Http\Controllers\Api\IndicadorController;
use App\Http\Controllers\Api\MetaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Teste de conexão
Route::get('/ping', fn () => response()->json(['status' => 'ok']));
// Lista de operações
Route::get('/operacoes', [OperacaoController::class, 'index']);
// Lista de gestores por operação (passa ID da operação)
Route::get('/gestores/{operacao_id}', [GestorController::class, 'byOperacao']);
// Lista de operadores por gestor
Route::get('/operadores/{gestor_id}', [OperadorController::class, 'index']);
// Indicadores por operador e mês (pode passar params por query string)
Route::get('/indicadores/{operador_id}', [IndicadorController::class, 'porOperador']);
// Metas por operador
Route::get('/metas/{operador_id}', [MetaController::class, 'porOperador']);
// Atualização de meta (inline)
Route::put('/metas/{id}', [MetaController::class, 'update']);