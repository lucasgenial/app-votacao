$(document).ready(function () {
    $.ajax({
        url: '/app/admin/dashboard/estatisticas',
        method: 'GET',
        dataType: 'json',
        success: function (data) {
            $('#card-likes').text(data.likes.toLocaleString('pt-BR'));
            $('#card-dislikes').text(data.dislikes.toLocaleString('pt-BR'));
            $('#card-total').text(data.total.toLocaleString('pt-BR'));

            renderGraficoPizza(data);
        },
        error: function () {
            console.error("Erro ao carregar estatísticas");
        }
    });

    function renderGraficoPizza(data) {
        const ctx = document.getElementById('graficoPizza').getContext('2d');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Likes', 'Dislikes'],
                datasets: [{
                    data: [data.likes, data.dislikes],
                    backgroundColor: ['#28a745', '#dc3545'],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    $.ajax({
        url: '/app/admin/dashboard/grafico-linha',
        method: 'GET',
        dataType: 'json',
        success: function (data) {
            const ctx = document.getElementById('graficoLinha').getContext('2d');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Likes',
                            data: data.likes,
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.2)',
                            fill: true,
                            tension: 0.3
                        },
                        {
                            label: 'Dislikes',
                            data: data.dislikes,
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.2)',
                            fill: true,
                            tension: 0.3
                        },
                        {
                            label: 'Em Branco',
                            data: data.em_branco,
                            borderColor: '#6c757d',
                            backgroundColor: 'rgba(108, 117, 125, 0.2)',
                            fill: true,
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'top' },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        },
        error: function () {
            console.error("Erro ao carregar gráfico de linha");
        }
    });

    /**
     * GRAFICOS POR HORA - Atualiza a cada 30 segundos
     */
    function carregarGraficoHora() {
        $.ajax({
            url: '/app/admin/dashboard/grafico-hora',
            method: 'GET',
            dataType: 'json',
            success: function (data) {
                const ctx = document.getElementById('graficoHora').getContext('2d');

                if (window.graficoHoraInstance) {
                    window.graficoHoraInstance.destroy();
                }

                window.graficoHoraInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Votos por Hora (Hoje)',
                            data: data.votos,
                            borderColor: '#007bff',
                            backgroundColor: 'rgba(0, 123, 255, 0.2)',
                            tension: 0.3,
                            fill: true,
                            pointRadius: 3,
                            pointBackgroundColor: '#007bff'
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            },
            error: function () {
                console.error("Erro ao carregar gráfico por hora");
            }
        });
    }

    carregarGraficoHora(); // Carrega imediatamente
    setInterval(carregarGraficoHora, 30000); // Atualiza a cada 30 segundos
});
