let grafico; // variável global

async function carregarDados() {
    try {
        const response = await fetch('dados.php', { cache: "no-store" });
        const dados = await response.json();

        // Horas do segundo turno: 14:20 até 00:00
        const horas = ['14:20h', '15h', '16h', '17h', '18h', '19h', '20h', '21h', '22h', '23h', '00h'];
        const pesos = [];

        // Pega as horas de 14 até 23 e adiciona 0h (meia-noite)
        for (let h = 14; h <= 23; h++) {
            pesos.push(dados[h] || 0);
        }
        pesos.push(dados[0] || 0); // adiciona valor das 00h

        const ctx = document.getElementById('pesoChart').getContext('2d');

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
                animation: { duration: 0 },
                plugins: {
                    datalabels: { 
                        color: '#fff', 
                        align: 'top', 
                        font: { weight: 'bold', size: 14 }, 
                        formatter: v => v > 0 ? v : '' 
                    },
                    title: { 
                        display: true, 
                        text: 'Gráfico de Peso Segundo Turno', 
                        color: '#fff', 
                        font: { size: 24 } 
                    },
                    legend: { 
                        labels: { color: '#ccc', font: { size: 25 } }, 
                        position: 'bottom' 
                    }
                },
                scales: {
                    x: { 
                        ticks: { color: '#ccc', font: { size: 14 } }, 
                        grid: { display: false } 
                    },
                    y: { 
                        ticks: { color: '#ccc', font: { size: 14 } }, 
                        grid: { color: 'rgba(255,255,255,0.1)' }, 
                        beginAtZero: true,

                        afterDataLimits(scale) {
                            const padding = 5; 
                            scale.max += padding;
                        }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });

        // Atualiza o gráfico automaticamente a cada 3 segundos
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

        for (let h = 14; h <= 23; h++) {
            valores.push(dados[h] || 0);
        }
        valores.push(dados[0] || 0); // meia-noite

        grafico.data.datasets[0].data = valores;
        grafico.update();

    } catch (error) {
        console.error('Erro ao atualizar gráfico:', error);
    }
}

// Inicializa
carregarDados();
