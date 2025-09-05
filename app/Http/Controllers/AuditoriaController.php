<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Log;

class AuditoriaController extends Controller{

    public function viewAuditorias(){
        return view('tabelas.auditorias', [
            'titlePage' => 'Auditorias de Votação',
            'menu' => 'relatorios',
            'opcao' => 'auditorias'
        ]);
    }

    public function listarAuditorias(Request $request){
        $auditorias = Auditoria::with('evento')->latest()->get();

        return DataTables::of($auditorias)
            ->addColumn('evento', fn ($auditoria) => $auditoria->evento->nome ?? '—')
            ->addColumn('data', fn ($auditoria) => $auditoria->created_at->format('d/m/Y H:i'))
            ->addColumn('acao', function ($auditoria) {
                return '<a href="' . route('auditorias.visualizar', $auditoria->id) . '" class="btn btn-sm btn-outline-primary">Visualizar</a>';
            })
            ->rawColumns(['acao'])
            ->make(true);
    }

    public function visualizar($id){
        try {
            $auditoria = Auditoria::with('evento')->findOrFail($id);
            return view('visualizacoes.visualizar-auditoria', compact('auditoria'));
        } catch (\Throwable $e) {
            Log::error("Erro ao visualizar auditoria: " . $e->getMessage());
            return redirect()->route('auditorias.view')->with('erro', 'Auditoria não encontrada.');
        }
    }
}
