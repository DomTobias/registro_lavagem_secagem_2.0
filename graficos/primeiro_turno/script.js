let grafico; // variável global

async function carregarDados() {
    try {
        const response = await fetch('dados.php', { cache: "no-store" });
        const dados = await response.json();

        const horas = ['06h','07h','08h','09h','10h','11h','12h','13h','14:20h'];
        const pesos = [];
        for (let h = 6; h <= 14; h++) {
            pesos.push(dados[h] || 0);
        }

        const ctx = document.getElementById('pesoChart').getContext('2d');

        // Cria o gráfico apenas uma vez
        grafico = new Chart(ctx, {
            type: 'line',
            data: {
                labels: horas,
                datasets: [{
                    label: 'Peso (kg) por hora',
                    data: pesos,
                    fill: false,
                    borderColor: '#00A4A7',
                    backgroundColor: '#00A4A7',
                    tension: 0.3,
                    pointRadius: 6,
                    pointBackgroundColor: '#00A4A7',
                    pointBorderColor: '#fff',
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 0 // remove animação inicial
                },
                plugins: {
                    datalabels: { color: '#fff', align: 'top', font: { weight: 'bold', size: 14 }, formatter: v => v>0?v:'' },
                    title: { display: true, text: 'Gráfico de Peso Primeiro Turno', color: '#fff', font: { size: 24 } },
                    legend: { labels: { color: '#ccc', font: { size: 25 } }, position: 'bottom' }
                },
                scales: {
                    x: { ticks: { color: '#ccc', font: { size: 14 } }, grid: { display: false } },
                    y: { ticks: { color: '#ccc', font: { size: 14 } }, grid: { color: 'rgba(255,255,255,0.1)' }, beginAtZero: true,  
                        
                    afterDataLimits(scale) {
                        const padding = 5; // adiciona 10 unidades acima do maior valor
                        scale.max += padding;
                    }
                }
            }
        },
            plugins: [ChartDataLabels]
        });

        // Atualiza o gráfico a cada 3 segundos
        setInterval(atualizarGrafico, 3000);

    } catch (error) {
        console.error('Erro ao carregar dados:', error);
    }
}

async function atualizarGrafico() {
    if (!grafico) return;

    try {
        const response = await fetch('dados.php', { cache: "no-store" });
        const dados = await response.json();

        const valores = [];
        for (let h = 6; h <= 14; h++) {
            valores.push(dados[h] || 0);
        }

        // Atualiza os dados existentes, sem recriar o gráfico
        grafico.data.datasets[0].data = valores;
        grafico.update();

    } catch (error) {
        console.error('Erro ao atualizar gráfico:', error);
    }
}

// Inicializa
carregarDados();
