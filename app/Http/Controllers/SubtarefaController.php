<?php

namespace App\Http\Controllers;

use App\Models\Subtarefa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SubtarefaController extends Controller
{
    public function all()
    {
        return Subtarefa::all();
    }

    public function create(Request $request)
    {
        $subtarefa = new Subtarefa();
        $subtarefa->nome = $request->nome;
        $subtarefa->descricao = $request->descricao;
        $subtarefa->tarefa_id = $request->tarefa_id;
        $subtarefa->feito = false;


        $subtarefa->save();

        return response()->json([
            'sucess' => true,
            'message' => 'operação realizada  com sucesso',
            'result' => $subtarefa
        ]);
    }

    public function subtarefasDaTarefa($id)
    {
        $subtarefas = Subtarefa::where('tarefa_id', $id)->get();

        return response()->json([
            'sucess' => true,
            'message' => 'operação realizada  com sucesso',
            'result' => $subtarefas
        ]);
    }

    public function one($id)
    {
        $subtarefa = Subtarefa::where('id', $id)->first();

        return response()->json([
            'success' => true,
            'message' => 'operação realizada com sucesso',
            'result'  => $subtarefa
        ]);
    }

    public function update($id)
    {
        $subtarefa = Subtarefa::where('id', $id)->first();

        $subtarefa->feito = true;
        $subtarefa->data_hora_feito = Carbon::now();

        $subtarefa->save();

        $subtarefa->refresh();

        return response()->json([
            'success' => true,
            'message' => 'operação realizada com sucesso',
            'result'  => $subtarefa
        ]);
    }

    public function delete($id)
    {
        $subtarefa = Subtarefa::where('id', $id)->first();

        $subtarefa->delete();
        return response()->json([
            'success' => true,
            'message' => 'categoria excuida com sucesso',
            'result'  => $subtarefa
        ]);
    }
}
