document.addEventListener("DOMContentLoaded", () => {
    const { pendapatan, total, belanja } = window.apbdesData;

    // CHART PENDAPATAN
    const pendapatanData = {
        labels: ['Dana Desa', 'ADD', 'PAD', 'Lain-lain'],
        datasets: [{
            data: pendapatan,
            backgroundColor: ['#3da05d', '#2b7a4b', '#d3a31a', '#6b6b6b'],
            hoverOffset: 4
        }]
    };

    if (total > 0) {
        new Chart(document.getElementById('pendapatanChart'), {
            type: 'pie',
            data: pendapatanData,
            options: { responsive: true, maintainAspectRatio: false }
        });
    }

    // CHART BELANJA
    const belanjaLabels = [
        'Pembangunan Desa',
        'Penyelenggaraan Pemerintah',
        'Pemberdayaan Masyarakat',
        'Mendesak & Bencana'
    ];

    const belanjaValues = [
        Number(belanja.pembangunan || 0),
        Number(belanja.pemerintahan || 0),
        Number(belanja.pemberdayaan || 0),
        Number(belanja.bencana || 0)
    ];

    const belanjaData = {
        labels: belanjaLabels,
        datasets: [{
            label: 'Persentase Belanja (%)',
            data: belanjaValues,
            backgroundColor: ['#3da05d', '#2b7a4b', '#d3a31a', '#ef4444'],
            borderWidth: 1
        }]
    };

    if (belanjaValues.reduce((a, b) => a + b, 0) > 0) {
        new Chart(document.getElementById('belanjaChart'), {
            type: 'bar',
            data: belanjaData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, max: 100 } },
                plugins: { legend: { display: false } }
            }
        });
    }
});
