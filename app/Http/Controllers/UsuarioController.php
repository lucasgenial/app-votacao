<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Perfil;
use Illuminate\Routing\Controller;
use App\Http\Requests\UsuarioRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\DataTables;

class UsuarioController extends Controller{

    public function viewUsuarios(){
        return view('tabelas.configuracoes.usuarios', [
            'titlePage' => 'Usuários Cadastrados',
            'menu' => 'configuracoes',
            'opcao' => 'usuarios'
        ]);
    }

    public function listarUsuarios(Request $request){
        $dados = DB::table('usuarios')
            ->join('perfis', 'usuarios.perfil_id', '=', 'perfis.id')
            ->select([
                'usuarios.id',
                'usuarios.nome',
                'usuarios.email',
                'perfis.nome as perfil',
                'usuarios.status',
                DB::raw("DATE_FORMAT(usuarios.created_at, '%d/%m/%Y') as data_cadastro")
            ]);

        return DataTables::of($dados)->make(true);
    }

    public function viewFormCadastroUsuario(){
        return view('forms.pages.form-usuario', [
            'titlePage' => 'Novo Usuário',
            'menu' => 'configuracoes',
            'opcao' => 'usuarios',
            'perfis' => Perfil::all()
        ]);
    }

    public function novoUsuario(UsuarioRequest $request){
        try {
            $usuario = new Usuario();
            $usuario->nome = $request->nome;
            $usuario->email = $request->email;
            $usuario->perfil_id = $request->perfil_id;
            $usuario->status = true;

            if ($request->filled('senha')) {
                $usuario->senha = Hash::make($request->senha);
            }

            $usuario->save();

            Log::info("Usuário {$usuario->id} cadastrado com sucesso.");

            return response()->json([
                'status' => 'sucesso',
                'mensagem' => 'Usuário cadastrado com sucesso.'
            ]);
        } catch (Throwable $th) {
            Log::error("Erro ao cadastrar usuário: {$th->getMessage()}");
            return response()->json([
                'status' => 'erro',
                'mensagem' => 'Erro ao cadastrar o usuário.'
            ], 500);
        }
    }

    public function viewFormEditarUsuario($id){
        return view('forms.pages.form-usuario', [
            'titlePage' => 'Editar Usuário',
            'menu' => 'configuracoes',
            'opcao' => 'usuarios',
            'usuario' => Usuario::findOrFail($id),
            'perfis' => Perfil::all()
        ]);
    }

    public function atualizarUsuario(UsuarioRequest $request, $id){
        try {
            $usuario = Usuario::findOrFail($id);
            $usuario->nome = $request->nome;
            $usuario->email = $request->email;
            $usuario->perfil_id = $request->perfil_id;

            if ($request->filled('senha')) {
                $usuario->senha = Hash::make($request->senha);
            }

            $usuario->save();

            Log::info("Usuário {$usuario->id} atualizado com sucesso.");

            return response()->json([
                'status' => 'sucesso',
                'mensagem' => 'Usuário atualizado com sucesso.'
            ]);
        } catch (Throwable $th) {
            Log::error("Erro ao atualizar usuário: {$th->getMessage()}");
            return response()->json([
                'status' => 'erro',
                'mensagem' => 'Erro ao atualizar o usuário.'
            ], 500);
        }
    }

    public function buscaUsuario($id){
        $usuario = Usuario::select('id', 'nome', 'email', 'perfil_id', 'status')
            ->where('id', $id)
            ->firstOrFail();

        return response()->json($usuario);
    }

    public function atualizarStatus($id){
        try {
            $usuario = Usuario::findOrFail($id);
            $usuario->status = !$usuario->status;
            $usuario->save();

            return response()->json([
                'success' => true,
                'status' => $usuario->status
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
