<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Voto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller{

    public function dadosGerais(Request $request){
        $eventoId = $request->input('evento_id');

        $query = Voto::query();
        if ($eventoId) {
            $query->where('evento_id', $eventoId);
        }

        $likes = (clone $query)->where('tipo', 'like')->count();
        $dislikes = (clone $query)->where('tipo', 'dislike')->count();
        $totalVotos = (clone $query)->count();
        $cpfsUnicos = (clone $query)->distinct('cpf')->count('cpf');

        return response()->json([
            'likes' => $likes,
            'dislikes' => $dislikes,
            'total_votos' => $totalVotos,
            'cpfs_unicos' => $cpfsUnicos,
        ]);
    }

    public function estatisticasVotos(Request $request){
        return response()->json([
            'likes' => Voto::where('tipo', 'like')->count(),
            'dislikes' => Voto::where('tipo', 'dislike')->count(),
            'total' => Voto::count(),
        ]);
    }

    public function votosPorDia(Request $request){
        $eventoId = $request->input('evento_id');

        $query = Voto::select(DB::raw('DATE(created_at) as dia'), DB::raw('count(*) as total'))
            ->groupBy('dia')
            ->orderBy('dia');

        if ($eventoId) {
            $query->where('evento_id', $eventoId);
        }

        return response()->json($query->get());
    }

    public function votosPorHora(Request $request){
        $eventoId = $request->input('evento_id');
        $data = $request->input('data') ?? Carbon::today()->toDateString();

        $query = Voto::select(DB::raw('HOUR(created_at) as hora'), DB::raw('count(*) as total'))
            ->whereDate('created_at', $data)
            ->groupBy('hora')
            ->orderBy('hora');

        if ($eventoId) {
            $query->where('evento_id', $eventoId);
        }

        return response()->json($query->get());
    }

    public function graficoVotosLinha(){
        $dias = 7;
        $labels = [];
        $likes = [];
        $dislikes = [];
        $emBranco = [];

        for ($i = $dias - 1; $i >= 0; $i--) {
            $dia = Carbon::today()->subDays($i)->format('Y-m-d');
            $labels[] = Carbon::parse($dia)->format('d/m');

            $likes[] = Voto::whereDate('created_at', $dia)->where('tipo', 'like')->count();
            $dislikes[] = Voto::whereDate('created_at', $dia)->where('tipo', 'dislike')->count();
            $emBranco[] = Voto::whereDate('created_at', $dia)->where('tipo', 'em_branco')->count();
        }

        return response()->json([
            'labels' => $labels,
            'likes' => $likes,
            'dislikes' => $dislikes,
            'em_branco' => $emBranco,
        ]);
    }

    public function graficoPorHora(){
        $hoje = Carbon::today();
        $labels = [];
        $valores = [];

        for ($h = 0; $h < 24; $h++) {
            $inicio = $hoje->copy()->setTime($h, 0, 0);
            $fim = $hoje->copy()->setTime($h, 59, 59);

            $labels[] = sprintf('%02d:00', $h); // Ex: 00:00, 01:00...
            $valores[] = Voto::whereBetween('created_at', [$inicio, $fim])->count();
        }

        return response()->json([
            'labels' => $labels,
            'votos' => $valores,
        ]);
    }
}
