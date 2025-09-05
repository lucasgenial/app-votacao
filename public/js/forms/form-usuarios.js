/**
 * JAVASCRIPT PARA FORMULÁRIO DE CADASTRO/EDIÇÃO DE USUÁRIOS (VIA AJAX)
 */
$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

$(document).ready(function () {
    // Função para limpar erros visuais anteriores
    function limparErros() {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
    }

    // Submissão via AJAX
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
                        window.location.href = "/app/admin/usuarios";
                    }, 1500);
                } else {
                    toastr.warning(response.mensagem || 'Algo deu errado!');
                }
            },
            error: function (xhr) {
                limparErros();

                if (xhr.status === 422 && xhr.responseJSON?.errors) {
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

    // Submissão - Criação
    $('#form-usuario').off('submit').on('submit', function (e) {
        e.preventDefault();
        enviarFormularioAjax($(this), 'POST');
    });

    // Submissão - Edição
    $('#form-edita-usuario').off('submit').on('submit', function (e) {
        e.preventDefault();
        enviarFormularioAjax($(this), 'POST'); // @method('PUT') será respeitado
    });
});
