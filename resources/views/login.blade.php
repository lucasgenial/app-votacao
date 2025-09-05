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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{--<meta name="csrf-token" content="{{ csrf_token() }}">--}}
    <meta name="theme-color" content="#84baec">
    <meta name="keywords" content="Auditoria, Ligações, auditoria de ligações, telefonia, gerenciamento">
    <meta name="description" content="Vivarte - Plataforma de Avaliação Artística Escolar.">
    <meta name="author" content="https://lmsouza.com">
    <meta name="robots" content="index,follow">
    <meta name="distribution" content="Global">
    <meta name="rating" content="General">
    <meta name="revisit-after" content="1 days">
    <meta name="HandheldFriendly" content="True">
    <meta name="MobileOptimized" content="320">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta http-equiv="cleartype" content="on">
    <title>{{ env('TITLE_APP') }} | Login </title>
    <link rel="icon" type="image/png" href={{asset("img/favicon.ico")}}>
    <link rel="icon" href={{asset("img/favicon.svg")}} type="image/svg+xml">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link rel="stylesheet" href={{asset("plugins/fontawesome-6.3.0/css/all.css")}} rel="stylesheet" type="text/css">
    <link rel="stylesheet" href={{asset("css/sb-admin-2.min.css")}} rel="stylesheet" type="text/css">
    <link rel="stylesheet" href={{asset("/css/login.css")}} rel="stylesheet" type="text/css">

    <!-- Toastr -->
    <link rel="stylesheet" href={{asset("/plugins/toastr/toastr.min.css")}}>

</head>

<body class="bg-gradient-primary">

    <div class="container">
        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-6 col-lg-6 col-md-8">

                <div class="card o-hidden border-0 shadow-lg my-5">

                    <div class="card-body p-0">

                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="logo">
                                        <!-- Sidebar - Brand -->
                                        <a class="d-flex align-items-center justify-content-center" href="/">
                                            <div class="icone-logo">
                                                <img src="{{ asset('img/logo-vivarte-azul.png') }}" alt="Logo Vivarte" style="height: 100px;">
                                            </div>
                                            <div class="sidebar-brand-text texto mx-3">{{ env('TITLE_APP') }}</div>
                                        </a>

                                    </div>

                                    <form id="formLogin" action="{{ route('post.login') }}" method="POST">
                                        @csrf

                                        <div class="card-body">
                                            <div class="form-group">
                                                <label for="email">Login</label>
                                                <input type="text" name="email" class="form-control  @error('email') is-invalid @enderror" id="email" placeholder="email">
                                                @error('email')
                                                    <span id="login-error">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="senha">Senha</label>
                                                <input type="password" name="senha" class="form-control  @error('senha') is-invalid @enderror" id="senha" placeholder="senha">
                                                @error('senha')
                                                    <span id="senha-error">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            {{--<a href="{{ route('registra.usuario') }}">Novo Usuário</a>--}}
                                            <!--<a href="/novo/usuario">Novo Usuário</a>-->
                                            <!-- /.card-body -->
                                            <div class="row float-right">
                                                <div class="col-1">
                                                    <button class="btn btn-primary" id="btn-entrar" title="Entrar">Entrar</button>
                                                </div>
                                            </div>
                                        <div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <x-footer></x-footer>
                        <!-- End of Footer -->
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- JS PADRÃO -->
    <!-- Bootstrap core JavaScript-->
    <script src={{asset("plugins/jquery/jquery.min.js")}}></script>
    <script src={{asset("plugins/bootstrap/js/bootstrap.bundle.min.js")}}></script>

    <!-- Core plugin JavaScript-->
    <script src={{asset("plugins/jquery-easing/jquery.easing.min.js")}}></script>

    <!-- Toastr -->
    <script src={{asset("plugins/toastr/toastr.min.js")}}></script>

    @component('components.alert') @endcomponent

</body>

</html>
