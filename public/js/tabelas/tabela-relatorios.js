/**
 * TABELA RELATÓRIOS
 */
$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

$(document).ready(function () {

    const tabelaRelatorios = $("#tabela-relatorios").DataTable({

        lengthChange: true,
        autoWidth: true,
        info: true,
        processing: true,
        serverSide: false,
        orderable: true,
        searching: true,
        drawCallback: function () {
            setTimeout(() => {
                const $input = $('#tabela-relatorios_filter input[type="search"]');
                const $label = $('#tabela-relatorios_filter label');

                // Adiciona id e name ao input
                if (!$input.attr('id')) {
                    $input.attr('id', 'busca-relatorios').attr('name', 'busca-relatorios');
                }

                // Relaciona o label com o input
                if (!$label.attr('for')) {
                    $label.attr('for', 'busca-relatorios');
                }
            }, 50);
        },
        ajax: {
            url: "relatorios/listar",
            type: "POST",
        },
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
                data: "created_at",
                name: "Data/Hora",
                render: function (data) {
                    if (!data) return '';
                    const dt = new Date(data);
                    const dia = String(dt.getDate()).padStart(2, '0');
                    const mes = String(dt.getMonth() + 1).padStart(2, '0');
                    const ano = dt.getFullYear();
                    const hora = String(dt.getHours()).padStart(2, '0');
                    const minuto = String(dt.getMinutes()).padStart(2, '0');
                    return `${dia}/${mes}/${ano} ${hora}:${minuto}`;
                }
            },
            {
                data: "usuario.nome",
                name: "Usuário"
            },
            {
                data: "evento.nome",
                name: "Evento"
            },
            {
                data: null,
                name: "Período",
                render: function (data, type, row) {
                    const inicio = formatarDataPtBr(row.inicio);
                    const fim = formatarDataPtBr(row.fim);
                    return `${inicio} - ${fim}`;
                }
            },
            {
                data: "tipo",
                name: "Tipo",
                className: "text-center text-uppercase"
            },
            {
                name: "Ação",
                searchable: false,
                orderable: false,
                className: "text-center",
                render: function (data, type, row) {
                    return (
                        '<div class="btn-group">' +
                        `<a href="/storage/${row.caminho_pdf}" class="btn btn-sm btn-danger" target="_blank" title="Download PDF"><i class="fas fa-file-pdf"></i></a>` +
                        `<a href="/storage/${row.caminho_zip}" class="btn btn-sm btn-secondary" target="_blank" title="Download ZIP"><i class="fas fa-file-archive"></i></a>` +
                        `<a href="/${row.caminho_html.replace('index.html', '')}" target="_blank" class="btn btn-sm btn-info" target="_blank" title="Visualizar"><i class="fas fa-eye"></i></a>` +
                        '</div>'
                    );
                }
            }
        ]
    });

});

/**
 * Carrega as opções de eventos em um elemento select HTML.
 * @param {number} selecionada - O ID da opção selecionada (opcional).
 * @param {boolean} edit - true se for para o modo de edição, false caso contrário (opcional).
 */
async function carregaSelectEventosRelatorio() {
    const select = document.getElementById("evento_id");
    select.innerHTML = ""; // limpa tudo

    const defaultOption = new Option("SELECIONE UM EVENTO", "");
    select.appendChild(defaultOption);

    try {
        const response = await fetch("eventos/listar", {
            method: "POST",
            headers: {
                "Content-Type": "application/json;charset=UTF-8",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
            },
        });

        const { data: eventos } = await response.json();

        eventos.forEach(evento => {
            const opt = new Option(evento.nome.toUpperCase(), evento.id);
            select.appendChild(opt);
        });

        if (eventos.length > 0) {
            toastr.success("Eventos carregados.");
        } else {
            toastr.warning("Nenhum evento disponível.");
        }

    } catch (erro) {
        toastr.error("Erro ao carregar os eventos.");
        console.error(erro);
    }
}

// Dispara quando o modal abrir
$('#modalFormNovoRelatorio').on('shown.bs.modal', function () {
    carregaSelectEventosRelatorio();
});


function formatarDataPtBr(data) {
    if (!data) return '';
    const partes = data.split('-');
    return `${partes[2]}/${partes[1]}/${partes[0]}`;
}
