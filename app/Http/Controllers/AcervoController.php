<?php

namespace App\Http\Controllers;

use App\Models\Acervo;
use App\Http\Requests\AcervoRequest;
use App\Models\Escola;
use App\Models\Evento;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;
use Throwable;

class AcervoController extends Controller{

    public function __construct(){
        $this->middleware('auth')->except('login');
    }

    public function viewAcervos(){
        return view('tabelas.acervos', [
            'titlePage' => 'Acervos Cadastrados',
            'menu' => 'cadastro',
            'opcao' => 'acervos'
        ]);
    }

    public function viewFormCadastroAcervo(){
        $hoje = Carbon::today();

            // Verifica se há escolas cadastradas
            $escolas = Escola::select('id', 'nome')->orderBy('nome')->get();
            if ($escolas->isEmpty()) {
                return redirect()->route('acervos.view')->withErrors([
                    'erro' => 'Não há nenhuma escola cadastrada. Cadastre pelo menos uma escola antes de adicionar um acervo.'
                ]);
            }

            // Verifica se há eventos ativos com data final válida
            $eventos = Evento::where('status', true)
                ->whereDate('fim', '>=', $hoje)
                ->select('id', 'nome')
                ->orderBy('nome')
                ->get();

            if ($eventos->isEmpty()) {
                return redirect()->route('acervos.view')->withErrors([
                    'erro' => 'Não há eventos ativos e com prazo válido. Cadastre ou ative um evento que ainda '.
                    'esteja aberto para receber acervos.'
                ]);
            }

            // Se passou nas verificações, renderiza o formulário normalmente
            return view('forms.pages.form-acervo', [
                'titlePage' => 'Novo Acervo',
                'menu' => 'cadastro',
                'opcao' => 'acervos',
                'escolas' => $escolas,
                'eventos' => $eventos,
            ]);
        }


    public function viewFormEditarAcervo($id){
        $acervo = Acervo::findOrFail($id);
        $escolas = Escola::all();  // se estiver usando escola_id no form
        $eventos = Evento::all();  // se estiver usando evento_id no form

        return view('forms.pages.form-edit-acervo', [
            'titlePage' => 'Editar Acervo',
            'menu' => 'cadastro',
            'opcao' => 'acervos',
            'acervo' => $acervo,
            'escolas' => $escolas,
            'eventos' => $eventos,
        ]);
    }

    public function novoAcervo(AcervoRequest $request){

        try {
                $acervo = new Acervo();
                $acervo->titulo = $request->titulo;
                $acervo->autor = $request->autor;
                $acervo->descricao_curta = $request->descricao_curta;
                $acervo->descricao_visual = $request->descricao_visual;
                $acervo->escola_id = $request->escola_id;
                $acervo->evento_id = $request->evento_id;
                $acervo->slug = Str::slug($request->titulo . '-' . Str::uuid());

                if ($request->hasFile('imagem')) {
                    $imagem = $request->file('imagem');
                    $nomeImagem = Str::slug(pathinfo($imagem->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . Str::uuid() . '.' . $imagem->getClientOriginalExtension();
                    $path = $imagem->storeAs('acervos/artes/evento_' . $request->evento_id, $nomeImagem, 'public');
                    $acervo->imagem = $path;
                }

                $acervo->save();

                Log::info("Acervo {$acervo->id} cadastrado com sucesso!");

                return response()->json([
                    'status' => 'sucesso',
                    'mensagem' => 'Acervo cadastrado com sucesso.',
                ]);
            } catch (Throwable $th) {
                Log::error("Erro ao cadastrar acervo: {$th->getMessage()}");

                return response()->json([
                    'status' => 'erro',
                    'mensagem' => 'Erro interno ao cadastrar acervo.',
                ], 500);
            }

    }

    public function atualizarAcervo(AcervoRequest $request){

        $acervo = Acervo::findOrFail($request->id);

        $acervo->titulo = $request->titulo;
        $acervo->autor = $request->autor;
        $acervo->descricao_curta = $request->descricao_curta;
        $acervo->descricao_visual = $request->descricao_visual;
        $acervo->escola_id = $request->escola_id;
        $acervo->evento_id = $request->evento_id;
        $acervo->slug = Str::slug($request->titulo . '-' . $acervo->id);

        if ($request->hasFile('imagem')) {
            // Remove imagem antiga
            if ($acervo->imagem && Storage::disk('public')->exists($acervo->imagem)) {
                Storage::disk('public')->delete($acervo->imagem);
            }

            $novoCaminho = $request->file('imagem')->store('acervos/artes/evento_' . $request->evento_id, 'public');
            $acervo->imagem = $novoCaminho;
        }

        try {
            $acervo->save();
            Log::info("Acervo {$acervo->id} atualizado com sucesso!");

            return response()->json([
                'status' => 'sucesso',
                'mensagem' => 'Acervo cadastrado com sucesso.'
            ]);
        } catch (Throwable $th) {
            Log::error("Erro ao atualizar acervo: {$th->getMessage()}");

            return redirect()->back()
                ->withErrors(['erro' => 'Erro ao atualizar acervo.'])
                ->withInput();
        }
    }

    public function listarAcervos(){
        $acervos = DB::table('acervos')
                    ->join('escolas', 'acervos.escola_id', '=', 'escolas.id')
                    ->join('eventos', 'acervos.evento_id', '=', 'eventos.id')
                    ->select([
                        'acervos.id',
                        'acervos.titulo',
                        'acervos.autor',
                        'acervos.descricao_curta',
                        'acervos.imagem',
                        'acervos.status',
                        'escolas.nome as escola',
                        'eventos.nome as evento',
                        DB::raw("DATE_FORMAT(acervos.created_at, '%d/%m/%Y') as data_cadastro"),
                        DB::raw("eventos.fim >= CURDATE() as evento_ativo") // true ou false
                    ]);

        return DataTables::of($acervos)
            ->addIndexColumn()
            ->addColumn('Ação', fn($row) => "")
            ->rawColumns(['Ação'])
            ->make();
    }

    public function buscarAcervo($id){
        $acervo = DB::table('acervos')
            ->join('escolas', 'acervos.escola_id', '=', 'escolas.id')
            ->join('eventos', 'acervos.evento_id', '=', 'eventos.id')
            ->select([
                'acervos.id',
                'acervos.titulo',
                'acervos.autor',
                'acervos.descricao_curta',
                'acervos.descricao_visual',
                'acervos.imagem',
                'acervos.status',
                'escolas.nome as escola_nome',
                'eventos.nome as evento_nome',
                DB::raw("DATE_FORMAT(acervos.created_at, '%d/%m/%Y') as data_cadastro"),
                DB::raw("eventos.fim >= CURDATE() as evento_ativo")
            ])
            ->where('acervos.id', $id)
            ->first();

        if (!$acervo) {
            return response()->json(['erro' => 'Acervo não encontrado'], 404);
        }

        return response()->json($acervo);
    }

    public function atualizarStatus($id){
        $acervo = Acervo::findOrFail($id);
        $acervo->status = !$acervo->status;
        $acervo->save();

        return response()->json([
            'status' => 'ok',
            'mensagem' => $acervo->status
                ? 'Acervo ATIVADO com sucesso!'
                : 'Acervo DESATIVADO com sucesso!',
            'status' => $acervo->status,
        ]);
    }
}
