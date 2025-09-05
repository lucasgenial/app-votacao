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
    <link href="{{ asset('plugins/fontawesome-6.3.0/css/all.css') }}"  rel="stylesheet" type="text/css">
    <link href="{{ asset('css/sb-admin-2.css') }}" rel="stylesheet" type="text/css">

    <link rel="stylesheet" href="{{ asset('css/style-acervo.css') }}?v={{ time() }}">
</head>

<body>
    <header>
        <div class="logos d-flex justify-content-center align-items-center" style="gap: 40px;">
            <img src="{{ asset('images/logo2-sec.png') }}" alt="Logo Bahia">
            <img src="{{ asset('images/logo-ave.png') }}" alt="Logo Evento">
        </div>
    </header>

    <div class="barra-progresso-wrapper">
        <div class="progress barra-progresso">
            <div class="progress-bar" role="progressbar"
                style="width: {{ round((($indice + 1) / $total) * 100, 1) }}%;">
            </div>
        </div>
    </div>

    <main class="swiper-slide">
        {{-- Imagem com zoom --}}
        <div class="swiper-zoom-container imagem-com-legenda">
            <img src="{{ asset('storage/' . $acervo->imagem) }}" alt="{{ $acervo->titulo }}" class="zoomable" data-zoomable>
            <div class="zoom-instruction">Clique para expandir 🔍</div>
        </div>

        {{-- Informações da arte --}}
        <div class="tinder-info text-center mt-3">
            <h3 class="fw-bold">{{ $acervo->titulo }}</h3>
            <p>{{ $acervo->autor }}</p>
        </div>

        {{-- Botões --}}
        <div class="buttons">
            {{-- Voltar (desabilitado se for o primeiro) --}}
            @if ($indice > 0)
                <form method="GET" action="{{ route('votacao.acervo', ['id' => $evento->id, 'indice' => $indice - 1]) }}">
                    <input type="hidden" name="cpf" value="{{ request('cpf') }}">
                    <button type="submit" class="nav-btn btn-prev"><i class="fas fa-arrow-left"></i></button>
                </form>
            @endif

            {{-- Dislike --}}
            <form method="POST" action="{{ route('votacao.votar.temporario', ['id' => $evento->id, 'indice' => $indice]) }}">
                @csrf
                <input type="hidden" name="acervo_id" value="{{ $acervo->id }}">
                <input type="hidden" name="tipo" value="dislike">
                <input type="hidden" name="cpf" value="{{ request('cpf') }}">
                <button type="submit" class="vote-btn dislike"><i class="fas fa-times"></i></button>
            </form>

            {{-- Like --}}
            <form method="POST" action="{{ route('votacao.votar.temporario', ['id' => $evento->id, 'indice' => $indice]) }}">
                @csrf
                <input type="hidden" name="acervo_id" value="{{ $acervo->id }}">
                <input type="hidden" name="tipo" value="like">
                <input type="hidden" name="cpf" value="{{ request('cpf') }}">
                <button type="submit" class="vote-btn like"><i class="fas fa-heart"></i></button>
            </form>

            {{-- Avançar (em branco) --}}
            <form method="POST" action="{{ route('votacao.votar.temporario', ['id' => $evento->id, 'indice' => $indice]) }}">
                @csrf
                <input type="hidden" name="acervo_id" value="{{ $acervo->id }}">
                <input type="hidden" name="tipo" value="em_branco">
                <input type="hidden" name="cpf" value="{{ request('cpf') }}">
                <button type="submit" class="nav-btn btn-next"><i class="fas fa-arrow-right"></i></button>
            </form>
        </div>
    </main>

    <footer>
        <span>Vivarte - Sistema de Votação - Projetos Artísticos</span><br>
        <span>Copyright &copy; lmsouza.com - 2025</span>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/medium-zoom@1.1.0/dist/medium-zoom.min.js"></script>
    <script>
        mediumZoom('[data-zoomable]', {
            background: 'rgba(0, 0, 0, 0.8)',
            scrollOffset: 0,
            container: document.body,
        });
    </script>
</body>
</html>
