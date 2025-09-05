<!-- Modal Cadastro de Usuários -->
<div class="modal fade" id="modalFormAdicionaUsuario" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <form action="{{ route('usuarios.novo') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="m-0 font-weight-bold text-primary">Cadastro de Usuário</h6>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="nome">Nome Completo</label>
                            <input name="nome" id="nome" type="text" class="form-control @error('nome') is-invalid @enderror" required>
                            @error('nome') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="email">E-mail (usado no login)</label>
                            <input name="email" id="email" type="email" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="senha">Senha</label>
                            <input name="senha" id="senha" type="password" class="form-control @error('senha') is-invalid @enderror" placeholder="Informe a senha" required>
                            <small class="text-muted">Mínimo de 6 caracteres</small>
                            @error('senha') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="perfil_id">Perfil de Acesso</label>
                            <select name="perfil_id" id="perfil_id" class="form-control @error('perfil_id') is-invalid @enderror" required>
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
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>
