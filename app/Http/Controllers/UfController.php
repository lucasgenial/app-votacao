<?php

namespace App\Http\Controllers;

use App\Models\Uf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\UfRequest;
use Yajra\DataTables\DataTables;

class UfController extends Controller{

    public function viewUfs(){
        return view('tabelas.ufs', [
            'titlePage' => 'UFs Cadastradas',
            'menu' => 'cadastro',
            'opcao' => 'ufs'
        ]);
    }

    public function listarUfs(Request $request){
        $ufs = Uf::orderBy('sigla')->get();

        return DataTables::of($ufs)
            ->addColumn('status', function ($uf) {
                return $uf->ativa ? 'Ativa' : 'Inativa';
            })
            ->make(true);
    }

    public function listarUfsAtivas(){
        try {
            $ufs = Uf::where('status', true)
                ->orderBy('nome')
                ->get(['id', 'nome', 'sigla']); // Retorna apenas os campos necessários

            return response()->json($ufs);
        } catch (\Throwable $e) {
            \Log::error('Erro ao listar UFs ativas: ' . $e->getMessage());
            return response()->json(['erro' => 'Erro ao listar UFs'], 500);
        }
    }

    public function novaUf(UfRequest $request){
        try {
            Uf::create($request->validated());
            return response()->json(['sucesso' => 'UF cadastrada com sucesso!']);
        } catch (\Throwable $e) {
            Log::error('Erro ao cadastrar UF: ' . $e->getMessage());
            return response()->json(['erro' => 'Erro ao cadastrar UF.'], 500);
        }
    }

    public function atualizaUf(UfRequest $request){
        try {
            $uf = Uf::findOrFail($request->id);
            $uf->update($request->validated());
            return response()->json(['sucesso' => 'UF atualizada com sucesso!']);
        } catch (\Throwable $e) {
            Log::error('Erro ao atualizar UF: ' . $e->getMessage());
            return response()->json(['erro' => 'Erro ao atualizar UF.'], 500);
        }
    }

    public function buscaUf($id){
        try {
            $uf = Uf::findOrFail($id);
            return response()->json($uf);
        } catch (\Throwable $e) {
            Log::error('Erro ao buscar UF: ' . $e->getMessage());
            return response()->json(['erro' => 'UF não encontrada.'], 404);
        }
    }

    public function atualizarStatus($id){
        try {
            $uf = Uf::findOrFail($id);
            $uf->ativa = !$uf->ativa;
            $uf->save();
            return response()->json(['sucesso' => 'Status atualizado com sucesso!']);
        } catch (\Throwable $e) {
            Log::error('Erro ao atualizar status da UF: ' . $e->getMessage());
            return response()->json(['erro' => 'Erro ao atualizar status.'], 500);
        }
    }
}
