let grafico;

async function carregarDados() {
  try {
    const response = await fetch('dados.php');
    const dados = await response.json();

  const dias = Object.keys(dados).map(data => {
    const [ano, mes, dia] = data.split('-'); // separa YYYY-MM-DD
    const date = new Date(ano, mes - 1, dia); // cria data no fuso local
    return date.toLocaleDateString('pt-BR', { weekday: 'long' });
  });

    const pesos = Object.values(dados);
    const ctx = document.getElementById('pesoChart').getContext('2d');

    grafico = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: dias,
        datasets: [{
          label: 'Peso total (kg) por dia',
          data: pesos,
          backgroundColor: '#00A4A7',
          borderColor: '#00CED1',
          borderWidth: 2,
          borderRadius: 8
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          datalabels: {
            color: '#fff',
            anchor: 'end',
            align: 'top',
            font: { weight: 'bold', size: 14 },
            formatter: value => value > 0 ? value.toFixed(1) : ''
          },
          title: {
            display: true,
            text: 'Peso Total - Últimos 7 Dias',
            color: '#fff',
            font: { size: 22 }
          },
          legend: {
            labels: {
              color: '#ccc',
              font: { size: 16 }
            },
            position: 'bottom'
          }
        },
        scales: {
          x: {
            ticks: {
              color: '#ccc',
              font: { size: 14 }
            },
            title: {
              display: true,
              text: 'Dia da Semana',
              color: '#fff',
              font: { size: 16 }
            },
            grid: {
              color: 'rgba(255,255,255,0.1)'
            }
          },
          y: {
            beginAtZero: true,
            ticks: {
              color: '#ccc',
              font: { size: 14 }
            },
            title: {
              display: true,
              text: 'Peso (kg)',
              color: '#fff',
              font: { size: 16 }
            },
            grid: {
              color: 'rgba(255,255,255,0.1)'
            }
          }
        }
      },
      plugins: [ChartDataLabels]
    });
  } catch (error) {
    console.error('Erro ao carregar dados:', error);
  }
}

async function atualizarGrafico() {
  try {
    const response = await fetch('dados.php');
    const dados = await response.json();

    grafico.data.labels = Object.keys(dados).map(data => {
      const date = new Date(data);
      return date.toLocaleDateString('pt-BR', { weekday: 'long' });
    });

    grafico.data.datasets[0].data = Object.values(dados);
    grafico.update();
  } catch (error) {
    console.error('Erro ao atualizar gráfico:', error);
  }
}

carregarDados();
setInterval(atualizarGrafico, 30000);