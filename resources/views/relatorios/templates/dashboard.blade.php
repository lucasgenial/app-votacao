@php
	if (substr($_SERVER['HTTP_HOST'], 0, 4) === 'www.') {
		header('Location: http'.(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']=='on' ? 's':'').'://' . substr($_SERVER['HTTP_HOST'], 4).$_SERVER['REQUEST_URI']);
		exit;
	}
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Informações gerais -->
    <meta name="theme-color" content="#00576D">
    <meta name="keywords" content="Auditoria, Ligações, auditoria de ligações, telefonia, gerenciamento">
    <meta name="description" content="Sistema de Auditoria de Ligações.">
    <meta name="author" content="Lucas Matos e Souza, https://lmsouza.com">
    <meta name="robots" content="index,follow">
    <meta name="distribution" content="Global">
    <meta name="rating" content="General">
    <meta name="revisit-after" content="1 days">
    <meta name="HandheldFriendly" content="True">
    <meta name="MobileOptimized" content="320">
    <meta http-equiv="cleartype" content="on">

    <!-- PWA (Progressive Web App) -->
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Vivarte">
    <link rel="manifest" href="{{ asset('manifest.json') }}">

    <!-- Open Graph (para compartilhamento no WhatsApp, Facebook, etc.) -->
    <meta property="og:title" content="Vivarte – App de Votação Artística Escolar">
    <meta property="og:description" content="Vote nas artes escolares com um clique! Uma experiência democrática e criativa.">
    <meta property="og:image" content="{{ asset('images/thumbnail.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!-- Twitter Cards (opcional, mas recomendado) -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Vivarte – App de Votação Artística Escolar">
    <meta name="twitter:description" content="Vote nas artes escolares com um clique!">
    <meta name="twitter:image" content="{{ asset('img/thumbnail.jpg') }}">

    <!-- Título e ícones -->
    <title>Vivarte - Sistema de Votação - Projetos Artísticos</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.ico') }}">
    <link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">

    <!-- Fontes e estilos -->
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/plugins/bootstrap/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/datatables.min.css">
    <link rel="stylesheet" href="assets/css/sb-admin-2.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Cabeçalho -->
    <div class="header">
        <img src="assets/img/logo-governo.png" alt="Logo Governo">
        <div class="info">
            <span>GOVERNO DO ESTADO DA BAHIA</span><br>
            <span>SECRETARIA DA EDUCAÇÃO</span><br>
            <span>NÚCLEO TERRITORIAL DE EDUCAÇÃO 27</span>
        </div>
        <img src="assets/img/logo-ave.png" alt="Logo AVE">
    </div>
    <div class="header-title">
        {{ $relatorio['titulo'] }}<br>
        {{ $relatorio['evento']['nome'] ?? 'Evento Não Informado' }}
    </div>

    <!-- Metadados -->
    <table class="table table-striped table-bordered table-sm mx-auto mt-4 fs-6">
        <tbody>
            <tr>
                <td class="text-start align-middle">
                    <strong>Período:</strong> <br>
                    <span id="visu-titulo">{{ \Carbon\Carbon::parse($relatorio['inicio'])->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($relatorio['fim'])->format('d/m/Y') }}</span>
                </td>
                <td class="text-start align-middle">
                    <strong>Tipo de Relatório:</strong> <br>
                    <span id="visu-titulo">{{ $relatorio['tipo'] }}</span>
                </td>
            </tr>
            <tr>
                <td class="text-start align-middle">
                    <strong>Data de Geração:</strong> <br>
                    <span id="visu-titulo">{{ $relatorio['dataCriacao'] }}</span>
                </td>
                <td class="text-start align-middle">
                    <strong>Solicitante:</strong> <br>
                    <span id="visu-titulo">{{ $relatorio['usuario']['nome'] ?? 'Não informado' }}</span>
                </td>
            </tr>
        </tbody>
    </table>
    <!-- Cards de Resumo -->
	<div class="d-flex gap-3">
		<div class="card-summary green p-3 flex-fill text-white">
			<div class="d-flex justify-content-between align-items-start">
				<span class="fw-bold fs-5 text-uppercase">LIKES</span>
				<i class="fas fa-heart fs-1"></i>
			</div>
			<h2 class="mt-3 fs-1">{{ number_format($resumo['likes'], 0, ',', '.') }}</h2>
		</div>

        <div class="card-summary red p-3 flex-fill text-white">
			<div class="d-flex justify-content-between align-items-start">
				<span class="fw-bold fs-5 text-uppercase">DISLIKES</span>
				<i class="fas fa-thumbs-down fs-1"></i>
			</div>
			<h2 class="mt-3 fs-1">{{ number_format($resumo['dislikes'], 0, ',', '.') }}</h2>
		</div>

        <div class="card-summary blue p-3 flex-fill text-white">
			<div class="d-flex justify-content-between align-items-start">
				<span class="fw-bold fs-5 text-uppercase">Votos</span>
				<i class="fas fa-receipt fs-1"></i>
			</div>
			<h2 class="mt-3 fs-1">{{ number_format($resumo['total'], 0, ',', '.') }}</h2>
		</div>
    </div>

    <!-- Ranking -->
    <h4 class="header-title mt-4">Ranking das Obras</h4>
    <table id="tabela-ranking" class="table table-striped">
        <thead>
            <tr>
                <th>Posição</th>
                <th>Obra</th>
				<th>Autor</th>
                <th>Likes</th>
                <th>Dislikes</th>
                <th>Saldo</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

    <!-- Rodapé -->
    <footer>
        Relatório gerado pelo App de Votações - VIVARTE<br>
        Copyright © lmsouza.com - 2025<br>
        Validação: {{ md5($relatorio['slug']) }}
    </footer>

    <!-- Scripts Offline -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/datatables.js"></script>
    <script src="assets/js/script-relatorio.js"></script>
</body>
</html>
