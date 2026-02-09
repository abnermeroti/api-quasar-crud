<?php

use App\Http\Controllers\TarefaController;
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
