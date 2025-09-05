/**
 * JAVASCRIPT PARA TRABALHAR NA PÁGINA DE FORMULÁRIO DE
 * CADASTRO E EDIÇÃO DE ESCOLAS
 */
$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

$(document).ready(function () {
    function limparErros() {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
    }

    function enviarFormularioAjax(form, method) {
        const formElement = form[0];
        const action = form.attr('action');
        const formData = new FormData(formElement);

        $.ajax({
            url: action,
            method: method,
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: limparErros,
            success: function (response) {
                if (response.status === 'sucesso') {
                    toastr.success(response.mensagem);
                    setTimeout(() => {
                        window.location.href = "/app/admin/escolas";
                    }, 1500);
                } else {
                    toastr.warning(response.mensagem || 'Algo deu errado!');
                }
            },
            error: function (xhr) {
                limparErros();

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;

                    Object.keys(errors).forEach(function (key) {
                        const input = $('[name="' + key + '"]');
                        input.addClass('is-invalid');

                        const feedback = $('<span class="invalid-feedback d-block">')
                            .text(errors[key][0]);

                        input.after(feedback);
                    });

                    toastr.error('Corrija os erros do formulário.');
                } else {
                    toastr.error('Erro interno no servidor.');
                }
            }
        });
    }

    // Submissão criação
    $('#form-escola').on('submit', function (e) {
        e.preventDefault();
        enviarFormularioAjax($(this), 'POST');
    });

    // Submissão edição
    $('#form-edita-escola').on('submit', function (e) {
        e.preventDefault();
        enviarFormularioAjax($(this), 'POST');
    });

    // Carrega cidades dinamicamente ao selecionar a UF
    function carregarCidadesPorUf(ufId, selectedCidadeId = null) {
        if (!ufId) return;
        $('#cidade_id').html('<option>Carregando...</option>');

        $.get(`../cidades/por-uf/${ufId}`, function (res) {
            let options = '<option value="">Selecione a cidade</option>';
            res.forEach(function (cidade) {
                const selected = selectedCidadeId == cidade.id ? 'selected' : '';
                options += `<option value="${cidade.id}" ${selected}>${cidade.nome}</option>`;
            });
            $('#cidade_id').html(options);
        });
    }

    $('#uf_id').on('change', function () {
        carregarCidadesPorUf(this.value);
    });
});

function carregarCidadesPorUf(ufId, selectedCidadeId = null) {
    if (!ufId) return;
    $('#cidade_id').html('<option>Carregando...</option>');

    $.get(`/app/admin/cidades/por-uf/${ufId}`, function (res) {
        let options = '<option value="">Selecione a cidade</option>';
        let encontrouCidade = false;

        res.forEach(function (cidade) {
            const selected = selectedCidadeId == cidade.id ? 'selected' : '';
            if (selected) encontrouCidade = true;
            options += `<option value="${cidade.id}" ${selected}>${cidade.nome}</option>`;
        });

        $('#cidade_id').html(options);

        if (!encontrouCidade && selectedCidadeId) {
            toastr.warning('A cidade associada à escola não está mais disponível.');
        }
    }).fail(function () {
        toastr.error('Erro ao carregar cidades.');
    });
}


