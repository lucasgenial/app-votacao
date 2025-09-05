@extends('layouts.template-padrao')

@section('css-pagina')
    <link href="{{ asset('plugins/DataTables/datatables.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('plugins/DataTables/DataTables-1.13.2/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet"/>
@endsection

@section('conteudo-principal')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">{{ $titlePage }}</h6>
        </div>

        <form id="form-usuario" action="{{ route('usuarios.novo') }}" method="POST">
            @csrf

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nome">Nome completo</label>
                            <input id="nome" name="nome" type="text" class="form-control @error('nome') is-invalid @enderror"
                                   value="{{ old('nome', $usuario->nome ?? '') }}" placeholder="Nome do usuário">
                            @error('nome') <span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $usuario->email ?? '') }}" placeholder="E-mail de acesso">
                            @error('email') <span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="senha">Senha</label>
                            <input id="senha" name="senha" type="password" class="form-control @error('senha') is-invalid @enderror"
                                   placeholder="Deixe em branco para manter a atual">
                            @error('senha') <span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="perfil_id">Perfil de Acesso</label>
                            <select id="perfil_id" name="perfil_id" class="form-control @error('perfil_id') is-invalid @enderror">
                                <option value="">Selecione o perfil</option>
                                @foreach ($perfis as $perfil)
                                    <option value="{{ $perfil->id }}" {{ old('perfil_id', $usuario->perfil_id ?? '') == $perfil->id ? 'selected' : '' }}>
                                        {{ $perfil->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('perfil_id') <span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="row float-right mb-4">
                    <div class="btn-toolbar">
                        <div class="btn-group mr-2">
                            <a class="btn btn-danger" href="{{ route('usuarios.view') }}" id="btn-cancelar">Cancelar</a>
                        </div>
                        <div class="btn-group">
                            <button class="btn btn-primary" type="submit" id="btn-salvar">Salvar</button>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection

@section('js-pagina')
    <!-- Toastr -->
    <script src="{{ asset('plugins/toastr/toastr.min.js') }}"></script>

    <!-- Script específico -->
    <script src="{{ asset('js/forms/form-usuarios.js') }}?v={{ time() }}"></script>
@endsection
