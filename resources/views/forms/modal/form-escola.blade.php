<!-- Modal Cadastro de Escola -->
<div class="modal fade" id="modalFormAdicionaEscola" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <form action="{{ route('escolas.nova') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="m-0 font-weight-bold text-primary">Cadastro de Escola</h6>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <label for="nome">Nome da Escola</label>
                        <input name="nome" type="text" class="form-control @error('nome') is-invalid @enderror" value="{{ old('nome') }}" required>
                        @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="endereco">Endereço</label>
                        <input name="endereco" type="text" class="form-control @error('endereco') is-invalid @enderror" value="{{ old('endereco') }}">
                        @error('endereco')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="uf_id">UF</label>
                                <select name="uf_id" id="uf_id" class="form-control @error('uf_id') is-invalid @enderror" required>
                                    <option value="">Selecione a UF</option>
                                    @foreach(\App\Models\Uf::all() as $uf)
                                        <option value="{{ $uf->id }}" {{ old('uf_id') == $uf->id ? 'selected' : '' }}>
                                            {{ $uf->sigla }} - {{ $uf->nome }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('uf_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cidade_id">Cidade</label>
                                <select name="cidade_id" id="cidade_id" class="form-control @error('cidade_id') is-invalid @enderror" required>
                                    <option value="">Selecione a cidade</option>
                                    {{-- O JS irá popular conforme a UF --}}
                                </select>
                                @error('cidade_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nte">NTE</label>
                        <input name="nte" type="text" class="form-control @error('nte') is-invalid @enderror" value="{{ old('nte') }}">
                        @error('nte')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="telefone">Telefone</label>
                        <input name="telefone" type="text" class="form-control @error('telefone') is-invalid @enderror" value="{{ old('telefone') }}">
                        @error('telefone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>


