@extends('layouts.template-padrao')

@section('metadados')

@section('css-pagina')
    <link href="{{asset('plugins/DataTables/datatables.min.css')}}" rel="stylesheet" type="text/css"/>
    <link href="{{asset('plugins/DataTables/DataTables-1.13.2/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" type="text/css"/>
@endsection

@section('conteudo-principal')
    <div class="container-fluid">
        <x-cabecalho titlePage={{$titlePage}} />

        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row pb-4">
                    <div class="col-2">
                        <a class="btn btn-primary" href="#" role="button" data-toggle="modal"
                            data-target="#modalFormAdicionaEvento">Novo Evento</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped" id="tabela-eventos" width="100%">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">NOME</th>
                                <th scope="col">DESCRIÇÃO</th>
                                <th class="text-center"scope="col">INÍCIO</th>
                                <th class="text-center" scope="col">FIM</th>
                                <th class="text-center" scope="col">AÇÕES</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <x-modal type="new-evento"/>
    <x-modal type="edit-evento" />
@endsection

@section('js-pagina')
    <script src="{{asset('plugins/DataTables/datatables.min.js')}}"></script>
    <script src="{{asset('plugins/jquery-easing/jquery.easing.min.js')}}"></script>
    <script src="{{asset('plugins/tinymce/tinymce.min.js')}}"></script>
    <script src="{{asset('plugins/toastr/toastr.min.js')}}"></script>

    <script src="{{ asset('js/tabelas/tabela-eventos.js') }}?v={{ time() }}"></script>

    @component('components.alert') @endcomponent
@endsection
