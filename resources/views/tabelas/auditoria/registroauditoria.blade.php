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
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped" id="tabela-registro-auditoria" width="100%">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Id</th>
                                <th>IP</th>
                                <th>Endereço Acessado</th>
                                <th>Data</th>
                                <th>Registro Modificado</th>
                                <th>Tipo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <div id="principal"></div>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js-pagina')
    <!--Datatables-->
    <script src={{asset("plugins/DataTables/datatables.min.js")}}></script>
    <script src={{asset("js/tabelas/tabela-audios-auditados.js")}}></script>

    <style>
        td.details-control {
            background: url( {{ asset("/img/details_open.png") }} ) no-repeat center center;
            cursor: pointer;
        }

        tr.details td.details-control {
            background: url( {{ asset("/img/details_close.png") }} ) no-repeat center center;
        }
    </style>
@endsection
