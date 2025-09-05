@extends('layouts.template-padrao')

@section('metadados')

@section('css-pagina')
    <link href={{asset("plugins/DataTables/datatables.min.css")}} rel="stylesheet" type="text/css"/>
    <link href={{asset("plugins/DataTables/DataTables-1.13.2/css/dataTables.bootstrap4.min.css")}} rel="stylesheet" type="text/css"/>
@endsection

@section('conteudo-principal')
    <div class="container-fluid">

        <!-- Cabeçalho da Página -->
        <x-cabecalho titlePage={{$titlePage}} />
        <!-- Fim do Cabeçalho da Página -->

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row pb-4">
                    <div class="col-2">
                        <a class="btn btn-primary" href="#" role="button" data-toggle="modal"
                            data-target="#modalFormNovoRelatorio">Novo Relatório</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped" id="tabela-relatorios" width="100%">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">DATA REQUISIÇÃO</th>
                                <th scope="col">USUÁRIO</th>
                                <th scope="col">EVENTO</th>
                                <th class="text-center" scope="col">PERÍODO</th>
                                <th class="text-center" scope="col">TIPO</th>
                                <th class="text-center" scope="col">AÇÕES</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <x-modal type="new-relatorio"/>
@endsection

@section('js-pagina')
    <!--Datatables-->
    <script src={{asset("plugins/DataTables/datatables.min.js")}}></script>
    <script src={{asset("plugins/jquery-easing/jquery.easing.min.js")}}></script>
    <script src={{asset("plugins/toastr/toastr.min.js")}}></script>

    <script src="{{ asset('js/tabelas/tabela-relatorios.js') }}?v={{ time() }}"></script>

    @component('components.alert') @endcomponent
@endsection
