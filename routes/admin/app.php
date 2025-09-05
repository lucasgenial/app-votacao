<?php

namespace Routes\Admin;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AcervoController;
use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\CidadeController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EscolaController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\UfController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VotoController;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::prefix('app/')->group(function ($router) {
    Route::get('/', fn() => view('login'))->name('login');
    Route::get('login', fn() => view('login'))->name('get.login');
    Route::post('login', [AuthController::class, 'login'])->name("post.login");
    Route::get('logout', [AuthController::class, 'sair']);

    Route::middleware(['auth'])->group(function () {
        // Rotas protegidas que requerem autenticação
        Route::prefix('/admin')->group(function ($router) {
            Route::get('/', [IndexController::class, 'dashboard'])->name('dashboard');
            Route::get('logout', [AuthController::class, 'sair'])->name("logoutApp");
            Route::post('refresh', [AuthController::class, 'refresh'])->name(name: "refreshApp");

            /**
             * ROTAS EVENTOS
             * */
            Route::prefix('/eventos')->name('eventos.')->group(function () {
                Route::get('/', [EventoController::class, 'viewEventos'])->name('view');
                Route::post('/listar', [EventoController::class, 'listarEventos'])->name('listar');

                Route::post('/novo', [EventoController::class, 'novoEvento'])->name('novo');
                Route::put('/atualizar', [EventoController::class, 'atualizaEvento'])->name('atualizar');

                Route::get('/buscar/{id}', [EventoController::class, 'buscarEvento'])->name('buscar');
                Route::put('/status/{id}', [EventoController::class, 'atualizarStatus'])->name('status');
            });

            /**
             * ROTAS ACERVOS
             * */
            Route::prefix('/acervos')->name('acervos.')->group(function () {
                Route::get('/', [AcervoController::class, 'viewAcervos'])->name('view');
                Route::get('/novo', [AcervoController::class, 'viewFormCadastroAcervo'])->name('form.novo');
                Route::post('/novo', [AcervoController::class, 'novoAcervo'])->name('novo');

                Route::get('/editar/{id}', [AcervoController::class, 'viewFormEditarAcervo'])->name('form.editar');
                Route::put('/editar/{id}', [AcervoController::class, 'atualizarAcervo'])->name('atualizar');
                Route::put('/status/{id}', [AcervoController::class, 'atualizarStatus'])->name('status');

                Route::post('/listar', [AcervoController::class, 'listarAcervos'])->name('listar');
                Route::get('/buscar/{id}', [AcervoController::class, 'buscarAcervo'])->name('buscar');
            });

             /**
             * ROTAS RELATÓRIOS
             * */
            Route::prefix('/relatorios')->name('relatorios.')->group(function () {
                Route::get('/', [RelatorioController::class, 'viewTabelaRelatorios'])->name('tabelas');
                Route::post('/listar', [RelatorioController::class, 'listarRelatorios'])->name('listar');
                Route::post('/novo', [RelatorioController::class, 'novoRelatorioSPA'])->name('novo');
                Route::get('/download/{id}', [RelatorioController::class, 'download'])->name('download');
            });

            /**
             * ROTAS ESCOLAS
             * */
            Route::prefix('/escolas')->name('escolas.')->group(function () {
                Route::get('/', [EscolaController::class, 'viewEscolas'])->name('view');
                Route::post('/listar', [EscolaController::class, 'listarEscolas'])->name('listar');

                Route::get('/novo', [EscolaController::class, 'viewFormCadastroEscola'])->name('form.nova');
                Route::post('/novo', [EscolaController::class, 'novaEscola'])->name('nova');

                Route::get('/editar/{id}', [EscolaController::class, 'viewFormEditarEscola'])->name('form.editar');
                Route::put('/editar/{id}', [EscolaController::class, 'atualizarEscola'])->name('atualizar');
                Route::put('/status/{id}', [EscolaController::class, 'atualizarStatus'])->name('status');

                Route::get('/buscar/{id}', [EscolaController::class, 'buscaEscola'])->name('buscar');
            });

            /**
             * ROTAS DE PERFIS DE USUÁRIO
             */
            Route::prefix('/perfis')->name('perfis.')->middleware('auth')->group(function () {

                // Tabela e visualização principal
                Route::get('/', [PerfilController::class, 'viewPerfis'])->name('view');
                Route::post('/listar', [PerfilController::class, 'listarPerfis'])->name('listar');

                // Cadastro
                Route::get('/novo', [PerfilController::class, 'viewFormCadastroPerfil'])->name('form.novo');
                Route::post('/novo', [PerfilController::class, 'novoPerfil'])->name('novo');

                // Edição
                Route::get('/editar/{id}', [PerfilController::class, 'viewFormEditarPerfil'])->name('form.editar');
                Route::put('/editar', [PerfilController::class, 'atualizarPerfil'])->name('editar');

                // Buscar perfil por ID
                Route::get('/buscar/{id}', [PerfilController::class, 'buscarPerfil'])->name('buscar');

                // Ativar / Desativar
                Route::put('/status/{id}', [PerfilController::class, 'atualizarStatus'])->name('status');
            });

            /**
             * ROTAS USUÁRIOS
             * */
            Route::prefix('/usuarios')->name('usuarios.')->middleware('auth')->group(function () {
                Route::get('/', [UsuarioController::class, 'viewUsuarios'])->name('view');
                Route::post('/listar', [UsuarioController::class, 'listarUsuarios'])->name('listar');

                Route::get('/novo', [UsuarioController::class, 'viewFormCadastroUsuario'])->name('form.novo');
                Route::post('/novo', [UsuarioController::class, 'novoUsuario'])->name('novo');

                Route::get('/editar/{id}', [UsuarioController::class, 'viewFormEditarUsuario'])->name('form.editar');
                Route::put('/editar/{id}', [UsuarioController::class, 'atualizarUsuario'])->name('atualizar');
                Route::put('/status/{id}', [UsuarioController::class, 'atualizarStatus'])->name('status');

                Route::get('/buscar/{id}', [UsuarioController::class, 'buscaUsuario'])->name('buscar');
            });

            /**
             * ROTAS UF (Unidades Federativas)
             */
            Route::prefix('/ufs')->name('ufs.')->group(function () {
                Route::get('/', [UfController::class, 'viewUfs'])->name('view');
                Route::post('/listar', [UfController::class, 'listarUfs'])->name('listar');
                Route::get('/listar/ativas', [UfController::class, 'listarUfsAtivas'])->name('listarAtivas');

                Route::post('/novo', [UfController::class, 'novaUf'])->name('novo');
                Route::put('/atualizar', [UfController::class, 'atualizaUf'])->name('atualizar');

                Route::get('/buscar/{id}', [UfController::class, 'buscaUf'])->name('buscar');
                Route::put('/status/{id}', [UfController::class, 'atualizarStatus'])->name('status');
            });

            /**
             * ROTAS CIDADES
             */
            Route::prefix('/cidades')->name('cidades.')->group(function () {
                Route::get('/', [CidadeController::class, 'viewCidades'])->name('view');
                Route::get('/por-uf/{uf_id}', [CidadeController::class, 'listarPorUf'])->name('cidades.poruf');
                Route::post('/listar', [CidadeController::class, 'listarCidades'])->name('listar');

                Route::post('/nova', [CidadeController::class, 'novaCidade'])->name('nova');
                Route::put('/atualizar', [CidadeController::class, 'atualizaCidade'])->name('atualizar');

                Route::get('/buscar/{id}', [CidadeController::class, 'buscaCidade'])->name('buscar');
                Route::put('/status/{id}', [CidadeController::class, 'atualizarStatus'])->name('status');
            });

            /**
             * ROTAS AUDITORIA
             */
            Route::prefix('/auditorias')->name('auditorias.')->group(function () {
                Route::get('/', [AuditoriaController::class, 'viewAuditorias'])->name('view'); // Página da tabela
                Route::post('/listar', [AuditoriaController::class, 'listarAuditorias'])->name('listar'); // AJAX DataTable

                Route::get('/visualizar/{id}', [AuditoriaController::class, 'visualizar'])->name('visualizar'); // Ver detalhes da auditoria
            });

            /**
             * ROTAS VOTOS
             */
            Route::prefix('/votos')->name('votos.')->group(function () {
                Route::get('/', [VotoController::class, 'viewVotos'])->name('view'); // Exibe a página com DataTable
                Route::post('/listar', [VotoController::class, 'listarVotos'])->name('listar'); // Lista via AJAX
                Route::get('/visualizar/{id}', [VotoController::class, 'visualizar'])->name('visualizar'); // Exibe detalhes de um voto
            });


            /**
             * ROTAS PARA O DASHBOARD
             */
            Route::prefix('/dashboard')->group(function () {
                Route::get('/geral', [DashboardController::class, 'dadosGerais']);
                Route::get('/votos-dia', [DashboardController::class, 'votosPorDia']);
                Route::get('/votos-hora', [DashboardController::class, 'votosPorHora']);
                Route::get('/estatisticas', [DashboardController::class, 'estatisticasVotos']);
                Route::get('/grafico-linha', [DashboardController::class, 'graficoVotosLinha']);
                Route::get('/grafico-hora', [DashboardController::class, 'graficoPorHora']);


            });

        });
    });
});


/**
 * ROTAS VOTAÇÃO
 * */
Route::prefix('/votacao')->name('votacao.')->group(function () {

    // Página inicial com cards dos eventos
    Route::get('/', [VotoController::class, 'index'])->name('index');

    // Página com explicação + CPF
    Route::get('/evento_{id}', [VotoController::class, 'viewEvento'])->name('evento');

    // Página de exibição do acervo para votação (um por vez)
    Route::get('/evento_{id}/acervo/{indice}', [VotoController::class, 'viewAcervo'])->name('acervo');

    // Armazena voto temporário em sessão e avança para o próximo
    Route::post('/evento_{id}/acervo/{indice}/votar', [VotoController::class, 'votarTemporario'])->name('votar.temporario');

    // Finaliza e salva os votos no banco
    Route::post('/evento_{id}/finalizar', [VotoController::class, 'finalizarVotacao'])->name('finalizar');

});


/**
 *
 * ROTAS DE RELATÓRIOS PÚBLICOS
 *
 */
Route::get('/relatorios/evento_{evento_id}/{slug}', function ($evento_id, $slug) {
    return redirect("/storage/relatorios/evento_{$evento_id}/{$slug}/index.html");
});

/**
 * Acesso a arquivos estáticos dos relatórios (assets)
 * Ex: /relatorios/evento_1/rel-XYZ/assets/...
 */
Route::get('/relatorios/evento_{evento_id}/{slug}/assets/{path}', function ($evento_id, $slug, $path) {
    $filePath = "relatorios/evento_{$evento_id}/{$slug}/assets/{$path}";

    if (!Storage::disk('public')->exists($filePath)) {
        abort(404);
    }

    return response()->file(storage_path("app/public/{$filePath}"));
})->where('path', '.*');

