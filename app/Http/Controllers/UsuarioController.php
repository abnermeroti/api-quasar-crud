<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function all()
    {
        return Usuario::all();
    }

    public function create(Request $request)
    {
        $usuario = new Usuario();
        $usuario->nome = $request->nome;
        $usuario->email = $request->email;
        $usuario->telefone = $request->telefone;
        $usuario->ativo = true;

        $usuario->save();

        return response()->json([
            'sucess' => true,
            'message' => 'operação realizada  com sucesso',
            'result' => $usuario
        ]);
    }

    public function one($id)
    {
        $usuario = Usuario::where('id', $id)->first();

        return response()->json([
            'success' => true,
            'message' => 'operação realizada com sucesso',
            'result'  => $usuario
        ]);
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::where('id', $id)->first();

        $usuario->nome = $request->nome;
        $usuario->email = $request->email;
        $usuario->telefone = $request->telefone;

        $usuario->save();

        return response()->json([
            'success' => true,
            'message' => 'operação realizada com sucesso',
            'result'  => $usuario
        ]);
    }

    public function delete($id)
    {
        $usuario = Usuario::where('id', $id)->first();

        $usuario->delete();
        return response()->json([
            'success' => true,
            'message' => 'categoria excuida com sucesso',
            'result'  => $usuario
        ]);
    }
}
