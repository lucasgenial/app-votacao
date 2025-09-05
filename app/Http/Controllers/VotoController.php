<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use App\Models\Voto;
use App\Models\Evento;
use App\Models\Acervo;
use Illuminate\Http\Request;
use App\Http\Requests\VotoRequest;
use Illuminate\Support\Facades\Log;

class VotoController extends Controller{

    // 1. Mostra lista de eventos com votação ativa
    public function index(){
        $eventos = Evento::where('status', true)->get();

        return view('indexVotacao', [
            'eventos' => $eventos,
            'temEventos' => $eventos->isNotEmpty()
        ]);
    }

    // 2. Página de boas-vindas do evento
    public function viewEvento($id){
        $evento = Evento::findOrFail($id);
        return view('votacao.index', compact('evento'));
    }

    // 3. Mostra um acervo por vez para votação
    public function viewAcervo($idEvento, $indice = 0, Request $request){
        $evento = Evento::findOrFail($idEvento);
        $acervos = $evento->acervos()->get();

        // Se foi enviado via GET, armazena o CPF na sessão
        if ($request->has('cpf')) {
            session()->put("cpf_{$idEvento}", $request->input('cpf'));
            return redirect()->route('votacao.acervo', [
                'id' => $idEvento,
                'indice' => $indice
            ]);
        }

        // Verifica se o CPF está na sessão
        if (!session()->has("cpf_{$idEvento}")) {
            return redirect()->route('votacao.evento', ['id' => $idEvento])
                ->with('erro', 'CPF não informado');
        }

        $acervo = $acervos[$indice] ?? null;

        if (!$acervo) {
            return $this->viewFinalizar($idEvento);
            //return redirect()->route('votacao.finalizar', ['idEvento' => $idEvento]);
        }

        return view('votacao.acervo', [
            'evento' => $evento,
            'acervo' => $acervo,
            'indice' => $indice,
            'total' => $acervos->count()
        ]);
    }

    public function viewFinalizar($idEvento){
        $evento = Evento::findOrFail($idEvento);
        $cpf = session("cpf_{$idEvento}");
        $votos = session("votacao_{$idEvento}", []);

        if (!$cpf || empty($votos)) {
            return redirect()->route('votacao.index')->with('erro', 'Sessão expirada.');
        }

        return view('votacao.finalizar', compact('evento', 'cpf', 'votos'));
    }

    // 4. Armazena o voto na sessão temporariamente
    public function votarTemporario(Request $request, $idEvento, $indice){
        $acervoId = $request->input('acervo_id');
        $tipo = $request->input('tipo');
        $cpf = session("cpf_{$idEvento}");

        if (!in_array($tipo, ['like', 'dislike', 'em_branco'])) {
            return back()->with('erro', 'Tipo de voto inválido.');
        }

        // Armazena o CPF na sessão (para não repetir em cada voto)
        session(["cpf_{$idEvento}" => $cpf]);

        // Salva o voto temporariamente
        $votos = session("votacao_{$idEvento}", []);
        $votos[$acervoId] = [
            'acervo_id' => $acervoId,
            'tipo' => $tipo,
        ];
        session(["votacao_{$idEvento}" => $votos]);

        return redirect()->route('votacao.acervo', ['id' => $idEvento, 'indice' => $indice + 1]);
    }

    // 5. Salva todos os votos no banco de dados
    public function finalizarVotacao(VotoRequest $request, $idEvento){
        $cpf = session("cpf_{$idEvento}");
        $votos = $request->input('votos');

        if (!$cpf || empty($votos)) {
            return redirect()->route('votacao.index')->with('erro', 'Informações ausentes para finalizar a votação.');
        }

        // Registro dos votos no banco principal
        foreach ($votos as $voto) {
            Voto::updateOrCreate(
                ['acervo_id' => $voto['acervo_id'], 'cpf' => $cpf],
                [
                    'tipo' => $voto['tipo'],
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]
            );
        }

        // Salva auditoria
        Auditoria::create([
            'evento_id' => $idEvento,
            'cpf' => $cpf,
            'votos' => json_encode($votos),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'finalizado_em' => now(),
        ]);

        // Limpa sessão
        session()->forget("votacao_{$idEvento}");
        session()->forget("cpf_{$idEvento}");

        return redirect()->route('votacao.index')->with('sucesso', 'Votação finalizada com sucesso!');
    }

}
