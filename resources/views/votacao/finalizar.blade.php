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
    <!-- Favicon padrão (ico) -->
    <link rel="icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon">

    <!-- Alternativas modernas -->
    <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">

    <!-- Fontes e estilos -->
    <link href="{{ asset('img/favicon.svg') }}" rel="icon" type="image/svg+xml">
    <link href="{{ asset('plugins/fontawesome-6.3.0/css/all.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/sb-admin-2.css') }}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/style-votacao.css') }}?v={{ time() }}">
</head>

<body>
    <header>
        <div class="logos d-flex justify-content-center align-items-center" style="gap: 40px;">
            <img src="{{ asset('images/logo2-sec.png') }}" alt="Logo Bahia">
            <img src="{{ asset('images/logo-ave.png') }}" alt="Logo Evento">
        </div>
    </header>

    <main class="swiper-slide text-center">
        <h2 class="fw-bold mb-3">Finalizar Votação</h2>

        <p class="mb-4" style="font-size: 1.1rem;">
            Sua votação está prestes a ser registrada.<br>
            <strong>Se você já votou anteriormente, esta nova votação irá substituir a anterior.</strong><br>
            Confirme abaixo para concluir ou volte para revisar.
        </p>

        <div class="d-flex justify-content-center gap-3 flex-wrap mt-4">
            {{-- Botão de Finalizar --}}
            <form method="POST" action="{{ route('votacao.finalizar', ['id' => $evento->id]) }}">
                @csrf
                    <input type="hidden" name="cpf" value="{{ $cpf }}">
                @foreach ($votos as $voto)
                    <input type="hidden" name="votos[{{ $voto['acervo_id'] }}][acervo_id]" value="{{ $voto['acervo_id'] }}">
                    <input type="hidden" name="votos[{{ $voto['acervo_id'] }}][tipo]" value="{{ $voto['tipo'] }}">
                @endforeach
                <button type="submit" class="btn btn-success px-4 py-2 fw-bold">
                    <i class="fas fa-check"></i> Finalizar Votação
                </button>
            </form>

            {{-- Botão de Cancelar --}}
            <a href="{{ route('votacao.index') }}" class="btn btn-outline-secondary px-4 py-2 fw-bold">
                <i class="fas fa-arrow-left"></i> Cancelar / Voltar
            </a>
        </div>
    </main>

    <footer class="mt-4">
        <span>Vivarte - Sistema de Votação - Projetos Artísticos</span><br>
        <span>&copy; lmsouza.com - 2025</span>
    </footer>
</body>
</html>
