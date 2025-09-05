@extends('layouts.template-padrao')

@section('metadados')

@section('css-pagina')
    <link href="{{ asset('plugins/DataTables/datatables.min.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('plugins/DataTables/DataTables-1.13.2/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css"/>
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
                        <a class="btn btn-primary" href="{{ route('escolas.form.novo') }}" role="button">Nova Escola</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped" id="tabela-escolas" width="100%">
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

    <x-modal type="new-cargo"/>
    <x-modal type="edit-cargo" />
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

    <script src={{asset("js/tabelas/tabela-cargos.js")}}></script>

    <script>
        @if($errors->any() and Session::get('id'))
            $('#modalFormEditCargo').modal('show');
        @elseif ($errors->any())
            $('#modalFormAdicionaCargo').modal('show');
        @endif
    </script>

    @component('components.alert') @endcomponent
@endsection
