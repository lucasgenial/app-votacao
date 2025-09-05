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
                        <a class="btn btn-primary" href="{{route('nova.auditoria')}}" role="button">Nova Auditoria</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped" id="tabela-auditoria" width="100%">
                        <thead>
                            <tr>
                                <th scope="col">id</th>
                                <th scope="col">Número da Ocorrência</th>
                                <th scope="col">Data da Ocorrencia</th>
                                <th scope="col">Data da Auditoria</th>
                                <th scope="col">Usuário</th>
                                <th class="text-center">Ação</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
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
@endsection
