@extends('layouts.template-padrao')

@section('metadados')

@section('css-pagina')

@section('conteudo-principal')
    <div class="container-fluid">
        <!-- Cabeçalho da Página -->
        <x-cabecalho titlePage={{$titlePage}} />
        <!-- Fim do Cabeçalho da Página -->

        <x-dashboard/>
    </div>
@endsection

@section('js-pagina')
    <script type="text/javascript" src={{asset("plugins/chart.js/Chart.min.js")}}></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Dashboard personalizado -->
    <script type="text/javascript" src="{{asset('js/dashboard.js')}}?v={{ time() }}"></script>

    <script type="text/javascript" >
        $.widget.bridge('uibutton', $.ui.button)

        $(document).ajaxStart(function() {
            $("#principal").introLoader({
                animation: {
                    name: 'cssLoader',
                    options: {
                        stop: true,
                        fixed: false
                    }
                }
            });
        }).ajaxStop(function() {
            var loader = $('#principal').data('introLoader');
            loader.stop();
        });
    </script>


    @component('components.alert') @endcomponent

@endsection
