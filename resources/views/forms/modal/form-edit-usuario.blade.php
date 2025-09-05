<!-- Modal Edição de Usuários -->
<div class="modal fade" id="modalFormEditaUsuario" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <form action="#" method="POST" id="formEditarUsuario">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="usuario_id">

                <div class="modal-header">
                    <h6 class="m-0 font-weight-bold text-primary">Editar Usuário</h6>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="editar_nome">Nome Completo</label>
                            <input name="nome" id="editar_nome" type="text" class="form-control @error('nome') is-invalid @enderror" required>
                            @error('nome') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="editar_email">E-mail (usado no login)</label>
                            <input name="email" id="editar_email" type="email" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="editar_senha">Senha</label>
                            <input name="senha" id="editar_senha" type="password" class="form-control @error('senha') is-invalid @enderror" placeholder="Deixe em branco para não alterar">
                            <small class="text-muted">Preencha apenas se desejar alterar a senha</small>
                            @error('senha') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="editar_perfil_id">Perfil de Acesso</label>
                            <select name="perfil_id" id="editar_perfil_id" class="form-control @error('perfil_id') is-invalid @enderror" required>
                                <option value="">Selecione um perfil...</option>
                                @foreach ($perfis ?? [] as $perfil)
                                    <option value="{{ $perfil->id }}">{{ $perfil->nome }}</option>
                                @endforeach
                            </select>
                            @error('perfil_id') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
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
