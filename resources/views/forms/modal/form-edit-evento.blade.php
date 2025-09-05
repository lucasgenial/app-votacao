    <!-- Modal Edição de Cadastro de Eventos -->
    <div class="modal fade" id="modalFormEditEvento" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <form id="form-edit-evento" action="{{ route('eventos.atualizar') }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="modal-header">
                        <h6 class="m-0 font-weight-bold text-primary">Cadastro de Evento</h6>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="id">Id</label>
                                    <input name="id" type="number" class="form-control" readonly required>
                                </div>
                            </div>

                            <div class="col-md-10">
                                <div class="form-group">
                                    <label for="nome">Nome do Evento</label>
                                    <input name="nome" type="text" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="descricao">Descrição</label>
                            <textarea name="descricao" class="form-control" id="descricao-editar"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inicio">Data de Início</label>
                                    <input name="inicio" type="date" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="fim">Data de Fim</label>
                                    <input name="fim" type="date" class="form-control" required>
                                </div>
                            </div>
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
