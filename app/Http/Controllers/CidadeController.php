<?php

namespace App\Http\Controllers;

use App\Models\Cidade;
use App\Http\Requests\CidadeRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class CidadeController extends Controller{

    public function viewCidades(){
        return view('tabelas.cidades', [
            'titlePage' => 'Cidades Cadastradas',
            'menu' => 'cadastro',
            'opcao' => 'cidades'
        ]);
    }

    public function listarCidades(Request $request){
        $cidades = Cidade::with('uf')->orderBy('nome')->get();

        return DataTables::of($cidades)
            ->addColumn('uf', function ($cidade) {
                return $cidade->uf->sigla ?? '-';
            })
            ->addColumn('status', function ($cidade) {
                return $cidade->ativa ? 'Ativa' : 'Inativa';
            })
            ->make(true);
    }

    public function novaCidade(CidadeRequest $request){
        try {
            Cidade::create($request->validated());
            return response()->json(['sucesso' => 'Cidade cadastrada com sucesso!']);
        } catch (\Throwable $e) {
            Log::error('Erro ao cadastrar cidade: ' . $e->getMessage());
            return response()->json(['erro' => 'Erro ao cadastrar cidade.'], 500);
        }
    }

    public function atualizaCidade(CidadeRequest $request){
        try {
            $cidade = Cidade::findOrFail($request->id);
            $cidade->update($request->validated());
            return response()->json(['sucesso' => 'Cidade atualizada com sucesso!']);
        } catch (\Throwable $e) {
            Log::error('Erro ao atualizar cidade: ' . $e->getMessage());
            return response()->json(['erro' => 'Erro ao atualizar cidade.'], 500);
        }
    }

    public function listarPorUf($uf_id){
        try {
            $cidades = Cidade::where('uf_id', $uf_id)
                ->orderBy('nome')
                ->get();

            return response()->json($cidades);
        } catch (\Throwable $e) {
            \Log::error("Erro ao buscar cidades por UF: " . $e->getMessage());
            return response()->json(['erro' => 'Erro ao buscar cidades.'], 500);
        }
    }

    public function buscaCidade($id){
        try {
            $cidade = Cidade::with('uf')->findOrFail($id);
            return response()->json($cidade);
        } catch (\Throwable $e) {
            Log::error('Erro ao buscar cidade: ' . $e->getMessage());
            return response()->json(['erro' => 'Cidade não encontrada.'], 404);
        }
    }

    public function atualizarStatus($id){
        try {
            $cidade = Cidade::findOrFail($id);
            $cidade->ativa = !$cidade->ativa;
            $cidade->save();
            return response()->json(['sucesso' => 'Status atualizado com sucesso!']);
        } catch (\Throwable $e) {
            Log::error('Erro ao atualizar status da cidade: ' . $e->getMessage());
            return response()->json(['erro' => 'Erro ao atualizar status.'], 500);
        }
    }
}
