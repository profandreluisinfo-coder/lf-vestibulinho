(() => {
    const modal = document.getElementById('scoreDistributionModal');
    const canvas = document.getElementById('scoreDistributionChart');
    const dataElement = document.getElementById('scoreDistributionData');

    if (!modal || !canvas || !dataElement || typeof Chart === 'undefined') return;

    const distribution = JSON.parse(dataElement.textContent);
    let chart;

    modal.addEventListener('shown.bs.modal', () => {
        if (chart) {
            chart.resize();
            return;
        }

        chart = new Chart(canvas, {
            type: 'bar',
            data: {
                labels: distribution.map(bucket => bucket.label),
                datasets: [
                    {
                        label: 'Classificados',
                        data: distribution.map(bucket => bucket.classified),
                        backgroundColor: '#198754',
                        borderRadius: 4,
                    },
                    {
                        label: 'Eliminados',
                        data: distribution.map(bucket => bucket.eliminated),
                        backgroundColor: '#dc3545',
                        borderRadius: 4,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    x: {
                        stacked: true,
                        title: { display: true, text: 'Faixa de pontuação' },
                        grid: { display: false },
                    },
                    y: {
                        stacked: true,
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        title: { display: true, text: 'Candidatos' },
                    },
                },
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: { mode: 'index', intersect: false },
                },
            },
        });
    });
})();
