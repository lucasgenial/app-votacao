<?php

namespace App\Http\Controllers;

use Throwable;
use App\Http\Requests\EventoRequest;
use App\Models\Evento;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class EventoController extends Controller{

    public function __construct(){
        $this->middleware('auth')->except('login');
    }

    public function viewEventos(){
        return view('tabelas.eventos', [
            'titlePage' => 'Eventos Cadastrados',
            'menu' => 'cadastro',
            'opcao' => 'eventos'
        ]);
    }

    public function viewFormCadastroEvento(){
        return view('formularios.cadastro-evento', [
            'titlePage' => 'Novo Evento',
            'menu' => 'cadastro',
            'opcao' => 'eventos'
        ]);
    }

    public function novoEvento(EventoRequest $request){
        $evento = new Evento();

        $evento->nome = $request->nome;
        $evento->descricao = $request->descricao;
        $evento->inicio = $request->inicio;
        $evento->fim = $request->fim;

        try {
            $evento->save();
            Log::info("Evento {$evento->id} cadastrado com sucesso!");

            return redirect()->route('eventos.view')->with('sucesso', 'Cadastro efetuado com sucesso!');
        } catch (Throwable $th) {
            Log::error("Erro ao cadastrar evento: {$th->getMessage()}");
            return redirect()->back()->withErrors(['erro' => 'Erro ao cadastrar evento.'])->withInput();
        }
    }

    public function atualizaEvento(EventoRequest $request){
        $evento = Evento::findOrFail($request->id);

        $evento->nome = $request->nome;
        $evento->descricao = $request->descricao;
        $evento->inicio = $request->inicio;
        $evento->fim = $request->fim;

        try {
            $evento->save();
            Log::info("Evento {$evento->id} atualizado com sucesso!");

            return response()->json([
                'status' => 'sucesso',
                'mensagem' => 'Evento atualizado com sucesso!'
            ]);
        } catch (Throwable $th) {
            Log::error("Erro ao atualizar evento: {$th->getMessage()}");

            return response()->json([
                'status' => 'erro',
                'mensagem' => 'Erro ao atualizar evento.'
            ], 422);
        }
    }

    public function listarEventos(){
        $lista = DB::table('eventos')
            ->select(['id', 'nome', 'descricao', 'inicio', 'fim', 'status']);

        return app(DataTables::class)->make($lista)
            ->addIndexColumn()
            ->addColumn('Ação', fn($row) => "")
            ->rawColumns(['Ação'])
            ->make();
    }

    public function buscarEvento($id){
        $evento = Evento::findOrFail($id);
        return response()->json($evento);
    }

    public function atualizarStatus($id){
        $evento = Evento::findOrFail($id);
        $hoje = now();

        // Se evento está desativado e já terminou, impede reativação
        if (!$evento->status && $evento->fim < $hoje) {
            return response()->json([
                'status' => 'erro',
                'mensagem' => 'Este evento já foi encerrado e não pode mais ser reativado.',
            ], 403);
        }

        // Alterna o status
        $evento->status = !$evento->status;
        $evento->save();

        return response()->json([
            'status' => 'ok',
            'mensagem' => $evento->status
                ? 'Evento ATIVADO com sucesso!'
                : 'Evento DESATIVADO com sucesso!',
            'status' => $evento->status,
        ]);
    }
}
