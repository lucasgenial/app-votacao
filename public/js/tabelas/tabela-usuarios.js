/*
 * Author: Lucas Matos e Souza
 * Date: 06 de Agosto de  2025
 * Description:
    Este é um arquivo utilizado para listar todos os Usuarios cadastrados
 **/
$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

$(document).ready(function () {
    let $perfil = null;

    const $tabelaUsuarios = $("#tabela-usuarios").DataTable({
        lengthChange: true,
        autoWidth: true,
        searching: true,
        info: true,
        processing: true,
        serverSide: false,
        orderable: true,
        ajax: {
            url: "usuarios/listar", // Corrigido o endpoint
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
            { data: "email", name: "Email" },
            { data: "perfil", name: "Perfil", width: "15%" },
            { data: "data_cadastro", name: "Data de Cadastro", width: "15%" },
            {
                data: null,
                name: "Ação",
                orderable: false,
                searchable: false,
                className: "text-center",
                render: function (_, __, item) {
                    return `
                        <div class="btn-group text-center">
                            <button id="btnGroupDrop1" type="button" class="btn btn-secondary btn-sm dropdown-toggle" data-toggle="dropdown">
                                Ação
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="btnGroupDrop1">
                                ${status(item.status, item.id)}
                                <a class="dropdown-item" type="button" onclick="editarUsuario(${item.id})">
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

    function status(ativo, id) {
        return ativo
        ?  `<a class="dropdown-item" type="button" onclick="modificaStatus(${id})"><i class="far fa-lightbulb"></i> Desativar</a>`
        :  `<a class="dropdown-item" type="button" onclick="modificaStatus(${id})"><i class="fas fa-lightbulb"></i> Ativar</a>`;
    }

    $("#modalFormAdicionaUsuario").on("shown.bs.modal", function () {
        document.getElementById("nome").focus();
    });

    $("#modalFormEditaUsuario").on("shown.bs.modal", function () {
        document.getElementById("editar_nome").focus();
    });

    $("#modalFormAdicionaUsuario, #modalFormEditaUsuario").on("hide.bs.modal", function () {
        location.reload();
    });
});

// Atualiza status (ativo/inativo)
function modificaStatus(id) {
    $.ajax({
        type: "PUT",
        url: `usuarios/status/${id}`,
        success: function () {
            toastr.success("Status atualizado com sucesso");
            location.reload(true);
        },
        error: function () {
            toastr.error("Erro ao atualizar o status");
        },
    });
}

// Preenche o modal de edição
function editarUsuario(id) {
    $.ajax({
        type: "GET",
        url: `usuarios/buscar/${id}`,
        success: function (dados) {
            $("#usuario_id").val(dados.id);
            $("#editar_nome").val(dados.nome);
            $("#editar_email").val(dados.email);
            $("#editar_perfil_id").val(dados.perfil_id);
            $('select[name="perfil_id"]').val(dados.perfil_id);
            $("#editar_senha").val("");

            $("#modalFormEditaUsuario").modal("show");
            toastr.success("Dados carregados com sucesso!");
        },
        error: function () {
            toastr.error("Erro ao buscar os dados do usuário.");
        }
    });
}


/**
 * Carrega os perfis no select dos modais de cadastro e edição
 * @param {number|null} perfilSelecionado - ID do perfil selecionado (opcional)
 * @param {boolean} isEdicao - true se for para edição (select-editar), false para cadastro
 */
async function carregaSelectPerfis(perfilSelecionado = null, isEdicao = false) {
    const idSelect = isEdicao ? "editar_perfil_id" : "perfil_id";
    const select = document.getElementById(idSelect);
    select.innerHTML = ""; // limpa as opções

    const optionDefault = new Option("SELECIONE UM PERFIL", "");
    select.appendChild(optionDefault);

    try {
        const response = await fetch("perfis/listar", {
            method: "POST",
            headers: {
                "Content-Type": "application/json;charset=UTF-8",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
            },
        });

        const { data: perfis } = await response.json();

        perfis.forEach(perfil => {
            const opt = new Option(perfil.nome.toUpperCase(), perfil.id);
            if (perfilSelecionado && perfilSelecionado == perfil.id) {
                opt.selected = true;
            }
            select.appendChild(opt);
        });

        if (perfis.length > 0) {
            toastr.success("Perfis carregados.");
        } else {
            toastr.warning("Nenhum perfil disponível.");
        }

    } catch (erro) {
        toastr.error("Erro ao carregar os perfis.");
        console.error(erro);
    }
}

// Dispara quando o modal abrir
$("#modalFormAdicionaUsuario").on("shown.bs.modal", function () {
    document.getElementById("nome").focus();
    carregaSelectPerfis(null, false);
});

$("#modalFormEditaUsuario").on("shown.bs.modal", function () {
    document.getElementById("editar_nome").focus();
    carregaSelectPerfis($("#editar_perfil_id").val(), true);
});


