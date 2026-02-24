<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function all()
    {
        return Categoria::all();
    }

    public function create(Request $request)
    {
        $categoria = new Categoria();
        $categoria->nome = $request->nome;
        $categoria->descricao = $request->descricao;

        $categoria->save();

        return response()->json([
            'sucess' => true,
            'message' => 'operação realizada  com sucesso',
            'result' => $categoria
        ]);
    }

    public function one($id)
    {
        $categoria = Categoria::where('id', $id)->first();

        return response()->json([
            'success' => true,
            'message' => 'operação realizada com sucesso',
            'result'  => $categoria
        ]);
    }

    public function update(Request $request, $id)
    {
        $categoria = Categoria::where('id', $id)->first();

        $categoria->nome = $request->nome;
        $categoria->descricao = $request->descricao;

        $categoria->save();

        return response()->json([
            'success' => true,
            'message' => 'operação realizada com sucesso',
            'result'  => $categoria
        ]);
    }

    public function delete($id)
    {
        $categoria = Categoria::where('id', $id)->first();

        $categoria->delete();
        return response()->json([
            'success' => true,
            'message' => 'categoria excuida com sucesso',
            'result'  => $categoria
        ]);
    }
}
