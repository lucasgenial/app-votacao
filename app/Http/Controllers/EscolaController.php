<?php

namespace App\Http\Controllers;

use App\Models\Escola;
use App\Models\Uf;
use App\Models\Cidade;
use App\Http\Requests\EscolaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\DataTables;

class EscolaController extends Controller{

    /**
     * Exibe a tabela de escolas
     */
    public function viewEscolas(){
        return view('tabelas.escolas', [
            'titlePage' => 'Escolas Cadastradas',
            'menu' => 'cadastro',
            'opcao' => 'escolas'
        ]);
    }

    /**
     * Retorna dados para DataTables
     */
    public function listarEscolas(Request $request){
        $dados = Escola::with(['cidade', 'uf'])->select('escolas.*');
        return DataTables::of($dados)->make(true);
    }

    /**
     * Exibe o formulário de cadastro
     */
    public function viewFormCadastroEscola(){
        return view('forms.pages.form-escola', [
            'titlePage' => 'Nova Escola',
            'ufs' => Uf::where('status', true)->orderBy('nome')->get()
        ]);
    }

    /**
     * Salva nova escola
     */
    public function novaEscola(EscolaRequest $request){
        try {
            $escola = new Escola();
            $escola->nome = $request->nome;
            $escola->endereco = $request->endereco;
            $escola->cidade_id = $request->cidade_id;
            $escola->uf_id = $request->uf_id;
            $escola->nte = $request->nte;
            $escola->email = $request->email;
            $escola->telefone = $request->telefone;
            $escola->status = true;

            $escola->save();

            Log::info("Escola {$escola->id} cadastrada com sucesso!");

            return response()->json([
                'status' => 'sucesso',
                'mensagem' => 'Escola cadastrada com sucesso.',
            ]);
        } catch (Throwable $th) {
            Log::error("Erro ao cadastrar escola: {$th->getMessage()}");

            return response()->json([
                'status' => 'erro',
                'mensagem' => 'Erro interno ao cadastrar escola.',
            ], 500);
        }
    }

    /**
     * Exibe formulário de edição
     */
    public function viewFormEditarEscola($id){
        $escola = Escola::findOrFail($id);
        $ufs = Uf::where('status', true)->orderBy('nome')->get();
        $cidades = Cidade::where('uf_id', $escola->uf_id)
            ->where('status', true)
            ->orderBy('nome')
            ->get();

        return view('forms.pages.form-edit-escola', [
            'titlePage' => 'Editar Escola',
            'escola' => $escola,
            'ufs' => $ufs,
            'cidades' => $cidades
        ]);
    }

    /**
     * Atualiza escola existente
     */
    public function atualizarEscola(EscolaRequest $request, $id){
        $escola = Escola::findOrFail($id);

        $escola->nome = $request->nome;
        $escola->endereco = $request->endereco;
        $escola->cidade_id = $request->cidade_id;
        $escola->uf_id = $request->uf_id;
        $escola->nte = $request->nte;
        $escola->email = $request->email;
        $escola->telefone = $request->telefone;
        $escola->status = $request->filled('status') ? $request->status : true;

        // Se tiver imagem de logo (caso implemente isso)
        if ($request->hasFile('logo')) {
            if ($escola->logo && Storage::disk('public')->exists($escola->logo)) {
                Storage::disk('public')->delete($escola->logo);
            }

            $path = $request->file('logo')->store('logos/escolas', 'public');
            $escola->logo = $path;
        }

        try {
            $escola->save();
            Log::info("Escola {$escola->id} atualizada com sucesso!");

            return response()->json([
                'status' => 'sucesso',
                'mensagem' => 'Escola atualizada com sucesso.'
            ]);
        } catch (Throwable $th) {
            Log::error("Erro ao atualizar escola: {$th->getMessage()}");

            return response()->json([
                'status' => 'erro',
                'mensagem' => 'Erro ao atualizar escola.'
            ], 500);
        }
    }

    /**
     * Retorna dados de uma escola para AJAX
     */
    public function buscaEscola($id){
        return Escola::with('cidade', 'uf')->findOrFail($id);
    }

    /**
     * Alterna o status da escola (ativa/inativa)
     */
    public function atualizarStatus($id){
        try {
            $escola = Escola::findOrFail($id);
            $escola->status = !$escola->status;
            $escola->save();

            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
