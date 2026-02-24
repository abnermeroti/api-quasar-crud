<?php

use App\Http\Controllers\TarefaController;
use App\Http\Controllers\CategoriaController;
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
