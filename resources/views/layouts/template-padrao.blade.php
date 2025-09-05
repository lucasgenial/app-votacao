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
    <title>{{ env('TITLE_APP') }} | {{ $titlePage }}</title>

    <!-- Favicon padrão (ico) -->
    <link rel="icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon">

    <!-- Alternativas modernas -->
    <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">

    <!-- Fontes e estilos -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('plugins/fontawesome-6.3.0/css/all.css')}}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{asset('css/sb-admin-2.min.css')}}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="{{asset('css/style.css')}}?v={{ time() }}" rel="stylesheet" type="text/css">

    <!-- Toastr -->
    <link rel="stylesheet" href={{asset("/plugins/toastr/toastr.min.css")}}>

    <!-- CSS ESPECIFICO DA PÁGINA -->
    @yield('css-pagina')

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Navbar Esquerdo -->
        @component('components.navbar-esquerdo') @endcomponent
        <!-- Fim Navbar Esquerdo -->

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <!-- Topbar -->
                @component('components.topbar') @endcomponent
                <!-- Fim do Topbar -->

                <!-- Conteúdo da página -->
                @yield('conteudo-principal')
                <!-- Fim do conteúdo da página -->

            </div>

            <!-- Footer -->
            <x-footer></x-footer>
            <!-- End of Footer -->
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- JS PADRÃO -->
    <!-- Bootstrap core JavaScript-->
    <script type="text/javascript" src={{asset("plugins/jquery/jquery.min.js")}}></script>
    <script type="text/javascript" src={{asset("plugins/bootstrap/js/bootstrap.bundle.min.js")}}></script>

    <!-- Core plugin JavaScript-->
    <script type="text/javascript" src={{asset("plugins/jquery-easing/jquery.easing.min.js")}}></script>

    <!-- Custom scripts for all pages-->
    <script type="text/javascript" src={{asset("js/sb-admin-2.min.js")}}></script>

    <!-- Toastr -->
    <script src={{asset("plugins/toastr/toastr.min.js")}}></script>

    @yield('js-pagina')

</body>
</html>
