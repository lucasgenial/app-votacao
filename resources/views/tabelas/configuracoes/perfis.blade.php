@extends('layouts.template-padrao')

@section('metadados')

@section('css-pagina')
    <link href={{asset("plugins/DataTables/datatables.min.css")}} rel="stylesheet" type="text/css"/>
    <link href={{asset("plugins/DataTables/DataTables-1.13.2/css/dataTables.bootstrap4.min.css")}} rel="stylesheet" type="text/css"/>
@endsection

@section('conteudo-principal')
    <div class="container-fluid">

        <!-- Page Heading -->
        <x-cabecalho titlePage={{$titlePage}} />

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row pb-4">
                    <div class="col-2">
                        <a class="btn btn-primary" href="#" role="button" data-toggle="modal"
                            data-target="#modalFormAdicionaPerfil">Novo Cadastro</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped" id="tabela-perfis" width="100%">
                        <thead>
                            <tr>
                                <th scope="col">id</th>
                                <th scope="col">Nome</th>
                                <th class="text-center">Ação</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <x-modal type="new-perfil"/>
    <x-modal type="edit-perfil"/>
@endsection

@section('js-pagina')
    <!--Datatables-->
    <script src={{asset("plugins/DataTables/datatables.min.js")}}></script>

    <!-- Core plugin JavaScript-->
    <script src={{asset("plugins/jquery-easing/jquery.easing.min.js")}}></script>

    <!--TinyMCE-->
    <script src={{asset("plugins/tinymce/tinymce.min.js")}}></script>

    <!-- Toastr -->
    <script src={{asset("plugins/toastr/toastr.min.js")}}></script>
    <script src={{asset("js/tabelas/tabela-perfis.js")}}></script>

    <script>
        $('#modalFormAdicionaPerfil').on('shown.bs.modal', function () {
            $('#nome').trigger('focus')
        })
    </script>
@endsection
