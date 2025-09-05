<!-- Modal para geração de Relatório de Votação -->
<div class="modal fade" id="modalFormNovoRelatorio" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('relatorios.novo') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="m-0 font-weight-bold text-primary">Gerar Novo Relatório de Votação</h6>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label for="titulo">Título do Relatório</label>
                        <input name="titulo" id="titulo" type="text" class="form-control" required placeholder="Ex: Ranking Geral Julho 2025">
                    </div>

                    <div class="form-group">
                        <label for="evento_id">Evento</label>
                        <select name="evento_id" id="evento_id" class="form-control" required>
                            <option>Carregando eventos...</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tipo">Tipo de Relatório</label>
                        <select name="tipo" id="tipo" class="form-control" required>
                            <option value="like">Mais Curtidos</option>
                            <option value="dislike">Mais Descurtidos</option>
                            <option value="saldo">Saldo (Curtidas - Descurtidas)</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label for="inicio">Data Inicial</label>
                            <input name="inicio" id="inicio" type="date" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="fim">Data Final</label>
                            <input name="fim" id="fim" type="date" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Gerar Relatório</button>
                </div>
            </form>
        </div>
    </div>
</div>
