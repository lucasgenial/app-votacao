/**
 * JAVASCRIPT PARA FORMULÁRIO DE CADASTRO/EDIÇÃO DE ACERVOS
 */
$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

$(document).ready(function () {
    // Inicializa o TinyMCE
    tinymce.init({
        selector: '#descricao_visual, #descricao_curta',
        language: "pt_BR",
        height: 200,
        width: '100%',
        statusbar: false,
        menubar: false,
        branding: false,
        toolbar: "undo redo | bold italic",
        promotion: false,
        resize: true,
        plugins: 'lists link',
    });

    // Preview da imagem
    const inputImagem = document.getElementById("inputImagem");
    const previewImagem = document.getElementById("previewImagem");

    if (inputImagem) {
        inputImagem.addEventListener("change", function () {
            const file = this.files[0];

            if (file && file.type.startsWith("image/")) {
                const url = URL.createObjectURL(file);
                previewImagem.src = url;
                previewImagem.style.display = "block";
                previewImagem.onload = () => URL.revokeObjectURL(url);
            }
        });
    }

    // Função para limpar erros anteriores
    function limparErros() {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
    }

    // Renomear arquivo de imagem
    function normalizarNomeArquivo(nomeOriginal) {
        const extensao = nomeOriginal.split('.').pop();
        const baseNome = nomeOriginal.substring(0, nomeOriginal.lastIndexOf('.'));
        const nomeLimpo = baseNome.normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .replace(/[^a-zA-Z0-9]/g, '-')
            .toLowerCase();
        return `${nomeLimpo}-${Date.now()}.${extensao}`;
    }

    // Submissão por AJAX
    function enviarFormularioAjax(form, method) {
        const formElement = form[0];
        const action = form.attr('action');
        const formData = new FormData(formElement);

        // Atualiza conteúdo do TinyMCE
        formData.set('descricao_visual', tinymce.get("descricao_visual").getContent());
        formData.set('descricao_curta', tinymce.get("descricao_curta").getContent());

        // Verifica imagem
        const imagemInput = formElement.querySelector('#inputImagem');
        if (imagemInput && imagemInput.files.length > 0) {
            const file = imagemInput.files[0];
            const maxSizeMB = 10;
            const maxSizeBytes = maxSizeMB * 1024 * 1024;

            if (file.size > maxSizeBytes) {
                toastr.error(`A imagem excede o limite de ${maxSizeMB}MB. Escolha uma menor.`);
                return;
            }

            const novoNome = normalizarNomeArquivo(file.name);
            const novoArquivo = new File([file], novoNome, { type: file.type });
            formData.delete('imagem');
            formData.append('imagem', novoArquivo);
        } else if (formElement.id === 'form-acervo') {
            toastr.error('A imagem é obrigatória.');
            const $input = $('#inputImagem');
            $input.addClass('is-invalid');
            $input.after('<span class="invalid-feedback d-block">A imagem é obrigatória.</span>');
            return;
        }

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
                        window.location.href = "/app/admin/acervos";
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
                } else if (xhr.status === 413) {
                    toastr.error('A imagem enviada é muito grande. Máximo permitido: 10MB.');
                } else {
                    toastr.error('Erro interno no servidor.');
                }
            }
        });
    }

    // Submissão - Criação
    $('#form-acervo').off('submit').on('submit', function (e) {
        e.preventDefault();
        enviarFormularioAjax($(this), 'POST');
    });

    // Submissão - Edição
    $('#form-edita-acervo').off('submit').on('submit', function (e) {
        e.preventDefault();
        enviarFormularioAjax($(this), 'POST'); // ou 'PUT' se necessário
    });
});
