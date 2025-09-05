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

        <form id="form-escola" action="{{ route('escolas.atualizar', $escola->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="form-group">
                    <label for="nome">Nome da Escola</label>
                    <input name="nome" type="text" class="form-control @error('nome') is-invalid @enderror" value="{{ old('nome', $escola->nome) }}" required>
                    @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="endereco">Endereço</label>
                    <input name="endereco" type="text" class="form-control @error('endereco') is-invalid @enderror" value="{{ old('endereco', $escola->endereco) }}">
                    @error('endereco') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="uf_id">UF</label>
                            <select name="uf_id" id="uf_id" class="form-control @error('uf_id') is-invalid @enderror" required>
                                <option value="">Selecione a UF</option>
                                @foreach($ufs as $uf)
                                    <option value="{{ $uf->id }}" {{ old('uf_id', $escola->uf_id) == $uf->id ? 'selected' : '' }}>{{ $uf->sigla }} - {{ $uf->nome }}</option>
                                @endforeach
                            </select>
                            @error('uf_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="cidade_id">Cidade</label>
                            <select name="cidade_id" id="cidade_id" class="form-control @error('cidade_id') is-invalid @enderror" required>
                                <option value="">Selecione a cidade</option>
                                @foreach($cidades as $cidade)
                                    <option value="{{ $cidade->id }}" {{ old('uf_id', $escola->cidade_id) == $cidade->id ? 'selected' : '' }}>{{ $cidade->nome }}</option>
                                @endforeach
                            </select>
                            @error('cidade_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="nte">NTE</label>
                    <input name="nte" type="text" class="form-control @error('nte') is-invalid @enderror" value="{{ old('nte', $escola->nte) }}">
                    @error('nte') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $escola->email) }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="telefone">Telefone</label>
                    <input name="telefone" type="text" class="form-control @error('telefone') is-invalid @enderror" value="{{ old('telefone', $escola->telefone) }}">
                    @error('telefone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="card-footer text-right">
                <a class="btn btn-secondary" href="{{ route('escolas.view') }}">Cancelar</a>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js-pagina')
    <script src="{{ asset('plugins/toastr/toastr.min.js') }}"></script>
    <script src="{{ asset('js/forms/form-escolas.js') }}?v={{ time() }}"></script>

    <script>
        // Carrega cidades no carregamento da página se já houver uma UF e cidade selecionadas
        const ufSelecionada = {{ old('uf_id', $escola->uf_id) ?? 'null' }};
        const cidadeSelecionada = {{ old('cidade_id', $escola->cidade_id) ?? 'null' }};

        if (ufSelecionada) {
            carregarCidadesPorUF(ufSelecionada, '#cidade_id', cidadeSelecionada);
        }
    </script>
@endsection
