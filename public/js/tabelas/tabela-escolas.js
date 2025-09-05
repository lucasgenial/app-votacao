/*
 * Author: Lucas Matos e Souza
 * Date: 06 de Agosto de 2025
 * Description:
    Este é um arquivo utilizado para listar todas as Escolas cadastradas
 **/
$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

$(document).ready(function () {
    const $tabelaEscolas = $("#tabela-escolas").DataTable({
        lengthChange: true,
        autoWidth: true,
        searching: true,
        info: true,
        processing: true,
        serverSide: false,
        orderable: true,
        ajax: {
            url: "escolas/listar",
            type: "POST"
        },
        language: {
            url: "/plugins/DataTables/pt_BR.json",
        },
        order: [[0, "asc"]],
        search: {
            regex: true,
        },
        columns: [
            { data: "id", name: "ID", width: "5%" },
            { data: "nome", name: "Nome" },
            { data: "cidade.nome", name: "Cidade" },
            { data: "uf.sigla", name: "UF", width: "5%" },
            { data: "nte", name: "NTE" },
            {
                data: "status",
                name: "Status",
                className: "text-center",
                render: function (data) {
                    return data ? '<span class="badge badge-success">Ativa</span>' : '<span class="badge badge-danger">Inativa</span>';
                }
            },
            {
                data: null,
                name: "Ações",
                orderable: false,
                searchable: false,
                className: "text-center",
                render: function (_, __, item) {
                    return `
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-toggle="dropdown">
                                Ação
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                ${verificaStatus(item.status, item.id)}
                                <a class="dropdown-item" type="button" onclick="editarEscola(${item.id})">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                            </div>
                        </div>
                    `;
                }
            }
        ],
        createdRow: function (row, data) {
            if (!data.status) {
                $(row).addClass("table-danger");
            }
        }
    });

    //Adiciona os botões pelo status
    function verificaStatus(ativo, id) {
        if (!ativo) {
            return (
                '<a class="dropdown-item" type="button" onclick="modificaStatus('+id+')"><i class="far fa-lightbulb"></i> Habilitar</a>'
            );
        } else {
            return (
                '<a class="dropdown-item" type="button" onclick="modificaStatus('+id+')"><i class="fas fa-lightbulb"></i> Desabilitar</a>'
            );
        }
    }
});

// Atualiza status (ativa/inativa)
function modificaStatus(id) {
    $.ajax({
        type: "PUT",
        url: `escolas/status/${id}`,
        success: function () {
            toastr.success("Status atualizado com sucesso");
            location.reload();
        },
        error: function () {
            toastr.error("Erro ao atualizar o status");
        }
    });
};

// Abre formulário para edição  Escola
function editarEscola(id) {
    window.location.href = `escolas/editar/${id}`;
}
