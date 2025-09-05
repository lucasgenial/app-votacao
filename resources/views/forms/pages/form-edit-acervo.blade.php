@extends('layouts.template-padrao')

@section('css-pagina')
    <link href="{{ asset('plugins/DataTables/datatables.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('plugins/DataTables/DataTables-1.13.2/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('plugins/cropperjs/cropper.min.css') }}" rel="stylesheet" />
@endsection

@section('conteudo-principal')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">{{ $titlePage }}</h6>
        </div>

        <form id="form-edita-acervo" action="{{ route('acervos.atualizar', $acervo->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="titulo">Título da Obra</label>
                            <input id="titulo" name="titulo" type="text" class="form-control @error('titulo') is-invalid @enderror"
                                value="{{ old('titulo', $acervo->titulo) }}" placeholder="Título da obra">
                            @error('titulo') <span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="autor">Autor</label>
                            <input id="autor" name="autor" type="text" class="form-control @error('autor') is-invalid @enderror"
                                value="{{ old('autor', $acervo->autor) }}" placeholder="Nome do autor">
                            @error('autor') <span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="form-group">
                            <label for="escola_id">Escola</label>
                            <select id="escola_id" name="escola_id" class="form-control select2 @error('escola_id') is-invalid @enderror">
                                <option value="">Selecione a escola</option>
                                @foreach ($escolas as $escola)
                                    <option value="{{ $escola->id }}" {{ old('escola_id', $acervo->escola_id) == $escola->id ? 'selected' : '' }}>
                                        {{ $escola->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('escola_id') <span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="evento_id">Evento</label>
                            <select id="evento_id" name="evento_id" class="form-control select2 @error('evento_id') is-invalid @enderror">
                                <option value="">Selecione o evento</option>
                                @foreach ($eventos as $evento)
                                    <option value="{{ $evento->id }}" {{ old('evento_id', $acervo->evento_id) == $evento->id ? 'selected' : '' }}>
                                        {{ $evento->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('evento_id') <span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="descricao_curta">Descrição Curta</label>
                            <textarea id="descricao_curta" name="descricao_curta" rows="3" class="form-control @error('descricao_curta') is-invalid @enderror">{{ old('descricao_curta', $acervo->descricao_curta) }}</textarea>
                            @error('descricao_curta') <span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="descricao_visual">Descrição Visual (acessibilidade)</label>
                            <textarea id="descricao_visual" name="descricao_visual" class="form-control @error('descricao_visual') is-invalid @enderror">{{ old('descricao_visual', $acervo->descricao_visual) }}</textarea>
                            @error('descricao_visual') <span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group text-center">
                            <label for="inputImagem" class="font-weight-bold mb-2 d-block">Imagem da Obra</label>

                            <label for="inputImagem" class="btn btn-outline-primary">
                                <i class="fas fa-upload mr-1"></i> Escolher imagem
                            </label>
                            <input type="file" name="imagem" id="inputImagem" accept="image/*"
                                class="d-none @error('imagem') is-invalid @enderror">
                                @error('imagem') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror

                            @if ($acervo->imagem)
                                <div class="mt-3 d-flex justify-content-center">
                                    <img id="previewImagem" src="{{ asset('storage/' . $acervo->imagem) }}"
                                        class="img-fluid shadow-sm"
                                        style="max-height: 300px;"
                                        alt="Imagem atual da obra">
                                </div>
                            @endif

                            @error('imagem') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="row float-right mb-4">
                    <div class="btn-toolbar">
                        <div class="btn-group mr-2">
                            <a class="btn btn-danger" href="{{ URL::previous() }}" id="btn-cancelar">Cancelar</a>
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
    <!-- Core plugin JavaScript-->
    <script src={{asset("plugins/jquery-easing/jquery.easing.min.js")}} ></script>

    <!--TinyMCE-->
    <script src={{asset("plugins/tinymce/tinymce.min.js")}} ></script>

    <!-- Toastr -->
    <script src={{asset("plugins/toastr/toastr.min.js")}} ></script>

    <!-- CropperJS -->
    <script src={{asset("plugins/cropperjs/cropper.min.js")}} ></script>

    <script src="{{ asset('js/forms/form-acervos.js') }}?v={{ time() }}"></script>
@endsection
