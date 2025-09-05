/**
 * TABELA EVENTOS
 */
$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

$(document).ready(function () {

    tinymce.init({
        selector: "#descricao, #descricao-editar",
        language: "pt_BR",
        height: 200, // define apenas a altura inicial
        width: '100%', // para responsividade
        statusbar: false,
        menubar: false,
        branding: false,
        toolbar: true,
        toolbar: "undo redo | bold italic",
        promotion: false,
        resize: true, // permite o usuário redimensionar manualmente
        plugins: 'lists link',
    });

    const tabelaEventos = $("#tabela-eventos").DataTable({
        lengthChange: true,
        autoWidth: true,
        searching: true,
        info: true,
        processing: true,
        serverSide: false,
        orderable: true,
        ajax: {
            url: "/app/admin/eventos/listar",
            type: "POST",
        },
        //ajax: "/app/admin/eventos/listar",
        language: {
            url: "/plugins/DataTables/pt_BR.json",
        },
        order: [[0, "desc"]],
        search: {
            regex: true,
        },
        columns: [
            {
                data: "id",
                name: "ID",
                width: "5%"
            },
            {
                data: "nome",
                name: "Nome"
            },
            {
                data: "descricao",
                name: "Descrição",
                render: function (data, type, row) {
                    if (!data) return '';

                    // Remove tags HTML
                    const semTags = data.replace(/<[^>]*>/g, '');

                    // Decodifica entidades HTML
                    const div = document.createElement('div');
                    div.innerHTML = semTags;
                    return div.textContent || div.innerText || '';
                }
            },
            {
                data: "inicio",
                name: "Início",
                render: function (data) {
                    if (!data) return '';
                    const partes = data.split('-');
                    return `${partes[2]}/${partes[1]}/${partes[0]}`;
                }
            },
            {
                data: "fim",
                name: "Fim",
               render: function (data) {
                    if (!data) return '';
                    const partes = data.split('-');
                    return `${partes[2]}/${partes[1]}/${partes[0]}`;
                }
            },
            {
                name: "Ação",
                searchable: false,
                orderable: false,
                width: "10%",
                render: function (data, type, row) {
                    const agora = new Date();
                    const fimEvento = new Date(row.fim);
                    const eventoAtivo = row.status;
                    const eventoEncerrado = fimEvento < agora;

                    let botaoStatus = '';

                    if (!eventoAtivo && eventoEncerrado) {
                        // Evento desativado e já acabou → botão Ativar desabilitado
                        botaoStatus = `<a class="dropdown-item disabled" type="button"><i class="far fa-lightbulb"></i> Ativar</a>`;
                    } else if (!eventoAtivo && !eventoEncerrado) {
                        // Evento desativado mas ainda em andamento → botão Ativar habilitado
                        botaoStatus = `<a class="dropdown-item" type="button" onclick="modificaStatus(event, ${row.id})"><i class="far fa-lightbulb"></i> Ativar</a>`;
                    } else if (eventoAtivo && !eventoEncerrado) {
                        // Evento ativo e ainda em andamento → botão Desativar
                        botaoStatus = `<a class="dropdown-item" type="button" onclick="modificaStatus(event, ${row.id})"><i class="fas fa-lightbulb"></i> Desativar</a>`;
                    } else {
                        // Evento ativo mas já encerrado → botão Desativar desabilitado
                        botaoStatus = `<a class="dropdown-item disabled" type="button"><i class="fas fa-lightbulb"></i> Desativar</a>`;
                    }

                    return (
                        '<div class="btn-group">' +
                        '  <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-toggle="dropdown">Ação</button>' +
                        '  <div class="dropdown-menu dropdown-menu-right">' +
                        `    <a class="dropdown-item" type="button" onclick="visualizarEvento(${row.id})"><i class="fas fa-edit"></i> Editar</a>` +
                        botaoStatus +
                        '  </div>' +
                        '</div>'
                    );
                }
            }
        ],
        createdRow: function (row, data) {
            const agora = new Date();
            const fimEvento = new Date(data.fim);

            if (!data.status) {
                $(row).css("background-color", "#e2525259"); // vermelho claro
            } else if (fimEvento > agora) {
                $(row).css("background-color", "#b2ffc488"); // verde claro
            } else {
                // Evento ativo mas já encerrado → cor padrão (sem highlight)
            }
        }
    });

    /*
    * Evento quando o formulário de edição do Cadastro de Eventos é enviado
    * Atualiza o evento via AJAX e recarrega a tabela
    * Se a atualização for bem-sucedida, fecha o modal e exibe uma mensagem
    * de sucesso com toastr
    */
    $('#form-edit-evento').on('submit', function (e) {
        e.preventDefault();

        const form = $(this);
        const dados = form.serialize();

        $.ajax({
            url: form.attr('action'),
            method: 'PUT',
            data: dados,
            success: function (resposta) {
                if (resposta.status === 'sucesso') {
                    $('#modalFormEditEvento').modal('hide');
                    $('#tabela-eventos').DataTable().ajax.reload();
                    toastr.success(resposta.mensagem);
                }
            },
            error: function (xhr) {
                const resposta = xhr.responseJSON;
                toastr.error(resposta?.mensagem || 'Erro inesperado ao atualizar evento.');
            }
        });
    });


});

function modificaStatus(event, id) {
    event.preventDefault(); // impede o comportamento padrão do <a>

    const botao = event.target.closest('a');

    if (botao.classList.contains('disabled')) {
        toastr.warning("Esta ação não está disponível para este evento.");
        return;
    }

    $.ajax({
        url: `/app/admin/eventos/status/${id}`, // Caminho corrigido!
        type: "PUT",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if (response.status === "ok") {
                toastr.success(response.mensagem);
                $('#tabela-eventos').DataTable().ajax.reload();
            } else {
                toastr.error("Erro ao modificar o status.");
            }
        },
        error: function (xhr) {
            toastr.error("Ocorreu um erro ao tentar atualizar o evento.");
        }
    });
}

function visualizarEvento(id) {
    $.get(`/app/admin/eventos/buscar/${id}`, function (data) {
        const form = $('#form-edit-evento');

        console.log(data);

        // Limpa o formulário antes de preencher
        form[0].reset();

        // Preenche o formulário com os dados do evento
        form.find('input[name="id"]').val(data.id);
        form.find('input[name="nome"]').val(data.nome);
        form.find('input[name="inicio"]').val(formatarDataParaInput(data.inicio));
        form.find('input[name="fim"]').val(formatarDataParaInput(data.fim));
        tinymce.get("descricao-editar").setContent(data.descricao || "Error ao carregar descrição");

        // Atualiza o conteúdo do TinyMCE (é necessário para editar a descrição corretamente)
        // Aguarda modal abrir antes de definir conteúdo do TinyMCE
        /*setTimeout(() => {
            if (tinymce.get("descricao")) {
                tinymce.get("descricao").setContent(data.descricao || "");
            }
        }, 300);*/
        toastr.success("Dados retornados com sucesso!");
        $('#modalFormEditEvento').modal('show');
    }).fail(function () {
        toastr.error("Erro ao buscar dados do evento.");
    });
}

function formatarDataParaInput(dataBr) {
    // De "dd/mm/yyyy" para "yyyy-mm-dd"
    const partes = dataBr.split('/');
    return `${partes[2]}-${partes[1]}-${partes[0]}`;
}
