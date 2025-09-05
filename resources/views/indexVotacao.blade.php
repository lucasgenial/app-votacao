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
    <link rel="stylesheet" href="{{asset('plugins/fontawesome-6.3.0/css/all.css')}}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{asset('css/sb-admin-2.css')}}" rel="stylesheet" type="text/css">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style-votacao.css') }}?v={{ time() }}">
</head>

<body>
    <header>
        <div class="logos d-flex justify-content-center align-items-center" style="gap: 40px;">
            <img src="{{ asset('images/logo2-sec.png') }}" alt="Logo Bahia">
            <img src="{{ asset('images/logo-ave.png') }}" alt="Logo Evento">
        </div>
    </header>

    <main class="container my-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Vivarte – Sistema de Votação dos Projetos Artísticos</h2>
            <strong><p class="text-warning">Bem-vindo, escolha um evento abaixo para iniciar sua votação</p></strong>
        </div>

        @if ($temEventos)
            <div class="row justify-content-center g-4">
                @foreach ($eventos as $evento)
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title text-primary">{{ $evento->nome }}</h5>
                                <p class="card-text">{!! \Illuminate\Support\Str::limit($evento->descricao, 200) !!}</p>
                                <p class="small"><strong>Encerra em:</strong> {{ \Carbon\Carbon::parse($evento->fim)->endOfDay()->format('d/m/Y H:i') }}</p>
                                <a href="{{ route('votacao.evento', ['id' => $evento->id]) }}" class="btn btn-warning text-white">
                                    Iniciar Votação
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info text-center">
                Nenhum evento disponível para votação no momento. Por favor, volte mais tarde.
            </div>
        @endif
    </main>

    <footer>
        <span>Vivarte - Sistema de Votação - Projetos Artísticos</span><br>
        <span>Copyright &copy; lmsouza.com - 2025</span>
    </footer>
</body>

</html>
