@extends('layouts.template-padrao')

@section('metadados')

@section('css-pagina')
    <link href="{{ asset('plugins/DataTables/datatables.min.css') }}" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('plugins/DataTables/DataTables-1.13.2/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css"/>
@endsection

@section('conteudo-principal')
    <div class="container-fluid">
        <x-cabecalho titlePage="{{ $titlePage }}" />

        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row pb-4">
                    <div class="col-2">
                        <a class="btn btn-primary" href="{{ route('escolas.form.nova') }}" role="button" >Nova Escola</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped" id="tabela-escolas" width="100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NOME</th>
                                <th>CIDADE</th>
                                <th>UF</th>
                                <th>NTE</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-center">AÇÕES</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <x-modal type="new-escola" />
    <x-modal type="edit-escola" />
@endsection

@section('js-pagina')
    <script src="{{ asset('plugins/DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('plugins/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('plugins/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('plugins/toastr/toastr.min.js') }}"></script>

    <script src="{{ asset('js/tabelas/tabela-escolas.js') }}?v={{ time() }}"></script>

    @if ($errors->any())
    <script>
        $(document).ready(function () {
            $('#modalFormAdicionaEscola').modal('show');
        });
    </script>
    @endif

    @component('components.alert') @endcomponent
@endsection
