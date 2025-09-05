<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Http\Requests\PerfilRequest;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Throwable;
use Yajra\DataTables\DataTables;

class PerfilController extends Controller{

    public function __construct(){
        $this->middleware('auth')->except('login');
    }

    public function viewPerfis(){
        return view('tabelas.perfis', [
            'titlePage' => 'Perfis Cadastrados',
            'menu' => 'usuarios',
            'opcao' => 'perfis'
        ]);
    }

    public function viewFormCadastroPerfil(){
        return view('forms.pages.form-perfil', [
            'titlePage' => 'Novo Perfil',
            'menu' => 'usuarios',
            'opcao' => 'perfis'
        ]);
    }

    public function viewFormEditarPerfil($id){
        $perfil = Perfil::findOrFail($id);

        return view('forms.pages.form-edit-perfil', [
            'titlePage' => 'Editar Perfil',
            'menu' => 'usuarios',
            'opcao' => 'perfis',
            'perfil' => $perfil,
        ]);
    }

    public function novoPerfil(PerfilRequest $request){
        try {
            Perfil::create($request->validated());
            return response()->json(['status' => 'sucesso', 'mensagem' => 'Perfil cadastrado com sucesso.']);
        } catch (Throwable $th) {
            Log::error("Erro ao cadastrar perfil: {$th->getMessage()}");
            return response()->json(['status' => 'erro', 'mensagem' => 'Erro ao cadastrar perfil.'], 500);
        }
    }

    public function atualizarPerfil(PerfilRequest $request){
        $perfil = Perfil::findOrFail($request->id);

        try {
            $perfil->update($request->validated());
            return response()->json(['status' => 'sucesso', 'mensagem' => 'Perfil atualizado com sucesso.']);
        } catch (Throwable $th) {
            Log::error("Erro ao atualizar perfil: {$th->getMessage()}");
            return response()->json(['status' => 'erro', 'mensagem' => 'Erro ao atualizar perfil.'], 500);
        }
    }

    public function listarPerfis(){
        $perfis = DB::table('perfis')
            ->select('id', 'nome', 'status', DB::raw("DATE_FORMAT(created_at, '%d/%m/%Y') as data_cadastro"));

        return DataTables::of($perfis)
            ->addIndexColumn()
            ->addColumn('Ação', fn($row) => '')
            ->rawColumns(['Ação'])
            ->make();
    }

    public function buscarPerfil($id){
        $perfil = Perfil::select('id', 'nome', 'status', 'created_at')
            ->where('id', $id)
            ->first();

        if (!$perfil) {
            return response()->json(['erro' => 'Perfil não encontrado'], 404);
        }

        return response()->json($perfil);
    }

    public function atualizarStatus($id){
        $perfil = Perfil::findOrFail($id);
        $perfil->status = !$perfil->status;
        $perfil->save();

        return response()->json([
            'status' => 'ok',
            'mensagem' => $perfil->status ? 'Perfil ATIVADO com sucesso!' : 'Perfil DESATIVADO com sucesso!',
            'status' => $perfil->status,
        ]);
    }
}
