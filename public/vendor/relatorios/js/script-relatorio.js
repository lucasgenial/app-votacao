$(document).ready(() => {
    $('#tabela-ranking').DataTable({
		paging: false,         // ❌ desativa paginação
		lengthChange: false,   // ❌ remove o seletor de "exibir X por página"
		info: false,           // ❌ remove a frase "Mostrando de X até Y..."
		ordering: false,       // ❌ desativa ordenação
		responsive: true,
		autoWidth: false,
		ajax: {
            url: 'assets/json/dados.json',
            dataSrc: 'rank'
        },
        columns: [
            { 
				data: null, 
				width: "5%",
				className: 'text-center',
				render: (data, type, row, meta) => meta.row + 1 
			},
            { 
				data: 'titulo',
				width: '50%'
			},
			
            { 
				data: 'autor',
				width: '30%'
			},
            { 
				data: 'like',
				width: 'auto',
				className: 'text-center'
			},
            { 
				data: 'dislike',
				width: 'auto',
				className: 'text-center'
			},
            { 
				data: 'saldo',
				width: 'auto',
				className: 'text-center'
			}
        ],
        language: {
            url: 'assets/json/pt-BR.json'
        }
    });
});
