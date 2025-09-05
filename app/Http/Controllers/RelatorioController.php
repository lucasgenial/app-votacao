<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Http\Requests\RelatorioRequest;
use App\Models\Relatorio;
use App\Models\Voto;
use App\Models\Evento;
use ZipArchive;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class RelatorioController extends Controller{

    public function __construct(){
        $this->middleware('auth')->except('login');
    }

    public function viewTabelaRelatorios(){
        return view('tabelas.relatorios', [
            'titlePage' => 'Relatórios Cadastrados',
            'menu' => 'cadastro',
            'opcao' => 'eventos'
        ]);
    }

    public function novoRelatorioSPA(RelatorioRequest $request){
        $usuario = Auth::user();

        // Slug aleatório do relatório
        $slug = 'rel-' . Str::random(16);

        $evento_id = $request->evento_id;

        $path = "relatorios/evento_{$evento_id}/{$slug}";

        // Cria o diretório caso não exista
        if (!Storage::disk('public')->exists($path)) {
            Storage::disk('public')->makeDirectory($path);

            Log::info("Diretório criado: storage/app/public/{$path}");
        }

        // Coleta dos votos com relação ao evento
        $votos = Voto::with('acervo')
            ->whereHas('acervo', fn($query) => $query->where('evento_id', $evento_id))
            ->whereBetween('created_at', [$request->inicio, $request->fim])
            ->get();

        // Agrupamento e rank
        $rank = $votos->groupBy('acervo_id')->map(function ($group) use ($request) {
            $like = $group->where('tipo', 'like')->count();
            $dislike = $group->where('tipo', 'dislike')->count();
            $saldo = $like - $dislike;

            return [
                'titulo'  => optional($group->first()->acervo)->titulo,
                'autor'  => optional($group->first()->acervo)->autor,
                'like'    => $like,
                'dislike' => $dislike,
                'saldo'   => $saldo,
            ];
        })->sortByDesc($request->tipo)->values()->all();

        // Resumo geral
        $resumo = [
            'likes' => $votos->where('tipo', 'like')->count(),
            'dislikes' => $votos->where('tipo', 'dislike')->count(),
            'total' => $votos->count()
        ];

        // Dados do relatório no array
        $relatorioArray = [
            'titulo'        => $request->titulo,
            'slug'          => $slug,
            'inicio'        => $request->inicio,
            'fim'           => $request->fim,
            'tipo'          => $request->tipo,
            'dataCriacao'   => now()->format('d/m/Y H:i'),
            'evento'        => Evento::findOrFail($evento_id),
            'usuario'   => [
                'id'    => $usuario->id,
                'nome'  => $usuario->nome,
                'email' => $usuario->email,
            ]
        ];

        // Copia arquivos estáticos para pasta assets/
        $assetsOrigem = public_path('vendor/relatorios');
        $assetsDestino = storage_path("app/public/{$path}/assets");

        if (File::exists($assetsOrigem)) {
            File::copyDirectory($assetsOrigem, $assetsDestino);
            Log::info("Assets copiados para: {$assetsDestino}");
        } else {
            Log::warning("Diretório de assets não encontrado em: {$assetsOrigem}");
        }

        // Grava JSON
        Storage::disk('public')->put("{$path}/assets/json/dados.json", json_encode([
            'relatorio' => $relatorioArray,
            'rank'      => $rank
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Gera HTML
        $html = view('relatorios.templates.dashboard', [
            'relatorio' => $relatorioArray,
            'rank'      => $rank,
            'resumo'    => $resumo   // <- adiciona o resumo aqui
        ])->render();
        Storage::disk('public')->put("{$path}/index.html", $html);

        /*
        // Gera PDF
        try {
            // Caminho do HTML gerado
            $urlRelatorio = secure_url("storage/{$path}/index.html");

            //dd($urlRelatorio);

            $local = storage_path("app/public/relatorios/evento_{$evento_id}/{$slug}/relatorio.pdf");

            $resultado = $this->gerarPdfViaNode($urlRelatorio, $local, 'A4', '5mm', '10mm', '15mm', '10mm', 'landscape');

            // Log com string tratada corretamente
            Log::info("PDF gerado com sucesso em: ".$resultado['caminho']);
        } catch (\Exception $e) {
            Log::error("Erro ao gerar PDF: " . $e->getMessage());

            return redirect()->back()->with('erro', 'Erro ao gerar PDF: ' . $e->getMessage());
        }
            */

        // Gera ZIP
        $zip = new ZipArchive();

        // Caminho absoluto da pasta do relatório (onde está a pasta assets/)
        $publicPath = storage_path("app/public/{$path}");

        // Caminho completo do arquivo ZIP
        $zipFullPath = "{$publicPath}/relatorio.zip";

        if ($zip->open($zipFullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            // Adiciona o index.html
            $zip->addFromString("index.html", $html);

            // Adiciona o PDF
            //$zip->addFromString("relatorio.pdf", $pdfFullPath);
            //$zip->addFile($resultado['caminho'], 'relatorio.pdf');

            // Adiciona a pasta assets inteira
            $assetsDir = "{$publicPath}/assets";

            if (is_dir($assetsDir)) {
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($assetsDir, RecursiveDirectoryIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::SELF_FIRST
                );

                foreach ($files as $file) {
                    $realPath = $file->getRealPath();
                    $relativePath = 'assets/' . substr($realPath, strlen($assetsDir) + 1);

                    if ($file->isDir()) {
                        $zip->addEmptyDir($relativePath);
                    } else {
                        $zip->addFile($realPath, $relativePath);
                    }
                }
            }

            $zip->close();

        } else {
            Log::error("Erro ao criar o arquivo ZIP para o relatório {$slug}");
        }

        // Salva no banco de dados
        $relatorio = new Relatorio([
            'titulo'        => $request->titulo,
            'slug'          => $slug,
            'inicio'        => $request->inicio,
            'fim'           => $request->fim,
            'tipo'          => $request->tipo,
            'evento_id'     => $evento_id,
            'usuario_id'    => $usuario->id,
            'caminho_html'  => "{$path}/index.html",
            'caminho_pdf'   => "{$path}/relatorio.pdf",
            'caminho_json'  => "{$path}/assets/json/dados.json",
            'caminho_zip'   => "{$path}/relatorio.zip",
        ]);

        $relatorio->save();

        return redirect()->route('relatorios.tabelas')->with('sucesso', 'Relatório gerado com sucesso!');
    }

    public function gerarPdfViaNode(
                                    string $urlRelatorio,
                                    string $caminhoSaida,
                                    string $formatoPagina,
                                    string $margemTopo,
                                    string $margemDireita,
                                    string $margemBaixo,
                                    string $margemEsquerda,
                                    string $orientacao
                                ): array{


        $script = '/usr/local/bin/gerar-relatorio-pdf.sh';
        $scriptNode = base_path('gerar-pdf/gerar-pdf.cjs');

        $comando = "sudo -u lucasdev {$script} {$scriptNode} " .
        escapeshellarg($caminhoSaida) . ' ' .
        escapeshellarg($urlRelatorio) . ' ' .
        escapeshellarg($formatoPagina) . ' ' .
        escapeshellarg($margemTopo) . ' ' .
        escapeshellarg($margemDireita) . ' ' .
        escapeshellarg($margemBaixo) . ' ' .
        escapeshellarg($margemEsquerda) . ' ' .
        escapeshellarg($orientacao);

        Log::info("Comando Node.js: {$comando}");

        //$output = exec($comando, $output, $status);
        $output = shell_exec($comando);
        Log::info("Saída Node.js: {$output}");

        if (!file_exists($caminhoSaida)) {
            throw new \Exception("PDF não foi gerado corretamente. Verifique a saída do comando.");
        }

        return [
            'sucesso' => true,
            'caminho' => $caminhoSaida,
            'mensagem' => 'PDF gerado com sucesso.'
        ];
    }

    public function listarRelatorios(){
        $relatorios = Relatorio::with('evento','usuario')->latest()->get();

        return app(DataTables::class)->make($relatorios)
            ->addIndexColumn()
            ->addColumn('Ação', fn($row) => "")
            ->rawColumns(['Ação'])
            ->make();
    }

    public function download($id){
        $relatorio = Relatorio::findOrFail($id);
        $filePath = storage_path('app/public/' . $relatorio->caminho_pdf);
        return response()->download($filePath);
    }

}
