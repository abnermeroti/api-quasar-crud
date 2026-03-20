<?php

use App\Http\Controllers\TarefaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\SubtarefaController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Stateless (SEM sessão e SEM CSRF)
|--------------------------------------------------------------------------
*/

Route::get('/ping', function () {
    return response()->json(['pong' => true]);
});

Route::get('/tarefas', [TarefaController::class, 'all']);
Route::get('/tarefa/{id}', [TarefaController::class, 'one']);
Route::post('/tarefa', [TarefaController::class, 'create']);
Route::put('/tarefa/{id}', [TarefaController::class, 'update']);
Route::delete('/tarefa/{id}', [TarefaController::class, 'delete']);

Route::get('/categorias', [CategoriaController::class, 'all']);
Route::get('/categorias/{id}', [CategoriaController::class, 'one']);
Route::post('/categorias', [CategoriaController::class, 'create']);
Route::put('/categorias/{id}', [CategoriaController::class, 'update']);
Route::delete('/categorias/{id}', [CategoriaController::class, 'delete']);

Route::get('/subtarefas', [SubtarefaController::class, 'all']);
Route::get('/subtarefas/{id}', [SubtarefaController::class, 'one']);
Route::get('/subtarefas-da-tarefa/{id}', [SubtarefaController::class, 'subtarefasDaTarefa']);
Route::post('/subtarefas', [SubtarefaController::class, 'create']);
Route::put('/subtarefas/{id}', [SubtarefaController::class, 'update']);
Route::delete('/subtarefas/{id}', [SubtarefaController::class, 'delete']);

Route::get('/usuarios', [UsuarioController::class, 'all']);
Route::get('/usuarios/{id}', [UsuarioController::class, 'one']);
Route::post('/usuarios', [UsuarioController::class, 'create']);
Route::put('/usuarios/{id}', [UsuarioController::class, 'update']);
Route::delete('/usuarios/{id}', [UsuarioController::class, 'delete']);
