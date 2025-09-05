<!-- Modal Edição de Escola -->
<div class="modal fade" id="modalFormEditaEscola" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <form id="formEditarEscola" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="escola_id">

                <div class="modal-header">
                    <h6 class="m-0 font-weight-bold text-primary">Editar Escola</h6>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <label for="edit_nome">Nome da Escola</label>
                        <input name="nome" id="edit_nome" type="text" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_endereco">Endereço</label>
                        <input name="endereco" id="edit_endereco" type="text" class="form-control">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_uf_id">UF</label>
                                <select name="uf_id" id="edit_uf_id" class="form-control" required>
                                    <option value="">Selecione a UF</option>
                                    @foreach(\App\Models\Uf::all() as $uf)
                                        <option value="{{ $uf->id }}">{{ $uf->sigla }} - {{ $uf->nome }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_cidade_id">Cidade</label>
                                <select name="cidade_id" id="edit_cidade_id" class="form-control" required>
                                    <option value="">Selecione a cidade</option>
                                    {{-- Será preenchido via JS após selecionar UF --}}
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_nte">NTE</label>
                        <input name="nte" id="edit_nte" type="text" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_email">E-mail</label>
                        <input name="email" id="edit_email" type="email" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="edit_telefone">Telefone</label>
                        <input name="telefone" id="edit_telefone" type="text" class="form-control">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Atualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
