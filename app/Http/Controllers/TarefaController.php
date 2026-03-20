<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TarefaController extends Controller
{
    public function all()
    {
        $tarefas = Tarefa::with(['categoria'])->get();
        return response()->json([
            'success' => true,
            'message' => 'Operação realizada com sucesso',
            'result' => $tarefas
        ]);
    }

    public function one($id)
    {
        $tarefa = Tarefa::where('id', $id)->with(['categoria'])->first();
        return response()->json([
            'success' => true,
            'message' => 'operação realizada com sucesso',
            'result'  => $tarefa
        ]);
    }

    public function create(Request $request)
    {
        $tarefa = new Tarefa();
        $tarefa->titulo = $request->titulo;
        $tarefa->autor = $request->autor;
        $tarefa->descricao = $request->descricao;
        $tarefa->data_hora = $request->data_hora;
        $tarefa->categoria_id = $request->categoria_id;
        $tarefa->usuario_id = $request->usuario_id;

        $tarefa->save();
        return response()->json([
            'sucess' => true,
            'message' => 'operação realizada  com sucesso',
            'result' => $tarefa
        ]);
    }

    public function update(Request $request, $id)
    {
        //
        $tarefa = Tarefa::where('id', $id)->first();
        $tarefa->titulo = $request->titulo;
        $tarefa->autor = $request->autor;
        $tarefa->descricao = $request->descricao;
        $tarefa->data_hora = $request->data_hora;
        $tarefa->categoria_id = $request->categoria_id;
        $tarefa->usuario_id = $request->usuario_id;

        $tarefa->save();
        return response()->json([
            'sucess' => true,
            'message' => 'Operação realizada  com sucesso',
            'result' => $tarefa
        ]);
    }

    public function delete($id)
    {
        //
        $tarefa = Tarefa::where('id', $id)->first();
        $tarefa->delete();
        return response()->json([
            'sucess' =>  true,
            'message' => 'Operação realizada  com sucesso',
            'result' =>  $tarefa
        ]);
    }
}
