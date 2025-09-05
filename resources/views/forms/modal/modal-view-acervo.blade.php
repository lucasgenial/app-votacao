    <!-- Modal Cadastro de Cargo -->
    <div class="modal fade" id="modalVisualizarAcervo" tabindex="-1" role="dialog" aria-labelledby="modalLabelVisualizarAcervo" aria-hidden="true" data-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="m-0 font-weight-bold text-primary">Detalhe da Obra</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="conteudoVisualizarAcervo">
                    <div class="row">
                        <!-- Coluna da imagem -->
                        <div class="col-md-5 text-center">
                            <img id="visu-imagem" src="" alt="Imagem da obra" class="img-fluid rounded shadow-sm mb-3 modal-img-preview"/>
                        </div>

                         <!-- Coluna dos detalhes -->
                        <div class="col-md-7">
                            <p><strong>Título:</strong> <span id="visu-titulo"></span></p>
                            <p><strong>Autor:</strong> <span id="visu-autor"></span></p>
                            <p><strong>Evento:</strong> <span id="visu-evento"></span></p>
                            <p><strong>Escola:</strong> <span id="visu-escola"></span></p>
                            <p><strong>Descrição Curta:</strong></p>
                                <div id="visu-descricao-curta" class="modal-descricao"></div>
                            <p>
                                <strong>Descrição Visual:</strong>
                            </p>
                                <div id="visu-descricao-visual" class="modal-descricao"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button id="btn-cancelar" type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
