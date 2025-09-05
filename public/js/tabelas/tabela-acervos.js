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
        //max_height: 140,
        //width: 760,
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

    const tabelaAcervos = $("#tabela-acervos").DataTable({
        lengthChange: true,
        autoWidth: true,
        searching: true,
        info: true,
        processing: true,
        serverSide: false,
        ajax: {
            url: "/app/admin/acervos/listar",
            type: "POST",
        },
        language: {
            url: "/plugins/DataTables/pt_BR.json",
        },
        order: [[0, "desc"]],
        columns: [
            {
                data: "id",
                name: "ID",
                width: "5%"
            },
            {
                data: "autor",
                name: "AUTOR"
            },
            {
                data: "escola",
                name: "ESCOLA"
            },
            {
                data: "evento",
                name: "EVENTO"
            },
            {
                data: "data_cadastro",
                name: "DATA CADASTRO"
            },
            {
                name: "Ação",
                searchable: false,
                orderable: false,
                width: "10%",
                className: "text-center",
                render: function (data, type, row) {
                    const eventoAtivo = row.evento_ativo;
                    const acervoAtivo = row.status;

                    let botaoStatus = `<a class="dropdown-item text-muted disabled">
                                            <i class="fas fa-ban"></i> Evento finalizado
                                        </a>`;

                    if (eventoAtivo) {
                        botaoStatus = `<a class="dropdown-item" type="button" onclick="modificaStatus(event, ${row.id})">
                                            <i class="fas fa-lightbulb"></i> ${acervoAtivo ? 'Desativar' : 'Ativar'}
                                        </a>
                                        <a class="dropdown-item" type="button" onclick="editarAcervo(${row.id})">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>`;
                    }

                    return `<div class="btn-group">
                                <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-toggle="dropdown">Ação</button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" type="button" onclick="verAcervo(${row.id})">
                                        <i class="fas fa-eye"></i> Ver Acervo
                                    </a>
                                    ${botaoStatus}
                                </div>
                            </div>
                        `;
                }

            }
        ],
        createdRow: function (row, data) {
            const eventoAtivo = data.evento_ativo;
            const acervoAtivo = data.status;

            if (!eventoAtivo) {
                // evento finalizado – mantém padrão
                return;
            }

            if (!acervoAtivo) {
                $(row).css("background-color",  "#e2525259"); // desativado
            } else if (eventoAtivo && acervoAtivo) {
                $(row).css("background-color", "#b2ffc488"); // ativado e evento ativo
            }
        }

    });

});


function modificaStatus(event, id) {
    event.preventDefault();

    $.ajax({
        url: `acervos/status/${id}`,
        type: "PUT",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            toastr.success(response.mensagem);
            $('#tabela-acervos').DataTable().ajax.reload();
        },
        error: function () {
            toastr.error("Erro ao tentar atualizar status do acervo.");
        }
    });
}

function editarAcervo(id) {
    window.location.href = `acervos/editar/${id}`;
}

function verAcervo(id) {
    $.get(`acervos/buscar/${id}`, function (data) {
        $("#visu-titulo").text(data.titulo);
        $("#visu-autor").text(data.autor);
        $("#visu-evento").text(data.evento_nome);
        $("#visu-escola").text(data.escola_nome);
        $("#visu-descricao-curta").html(data.descricao_curta);
        $("#visu-descricao-visual").html(data.descricao_visual);
        $("#visu-imagem").attr("src", `/storage/${data.imagem}`);

        $("#modalVisualizarAcervo").modal("show");
    }).fail(() => {
        toastr.error("Erro ao carregar os dados do acervo.");
    });
}

function formatarDataParaInput(dataBr) {
    // De "dd/mm/yyyy" para "yyyy-mm-dd"
    const partes = dataBr.split('/');
    return `${partes[2]}-${partes[1]}-${partes[0]}`;
}
