new Chart(document.getElementById('barChart'), {

    type: 'bar',

    data: {

        labels: labels,

        datasets: [

            {
                label: 'Surat Masuk',
                data: dataMasuk,
                backgroundColor: '#2d2c8d',
                borderRadius: 8
            },

            {
                label: 'Surat Keluar',
                data: dataKeluar,
                backgroundColor: '#6366f1',
                borderRadius: 8
            }

        ]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {
            legend: {
                position: 'top'
            }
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

new Chart(document.getElementById('pieChart'), {

    type: 'doughnut',

    data: {

        labels: [
            'Surat Masuk',
            'Surat Keluar'
        ],

        datasets: [{
            data: [
                totalMasuk,
                totalKeluar
            ],

            backgroundColor: [
                '#2d2c8d',
                '#6366f1'
            ],

            borderWidth: 0
        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {
                position: 'bottom'
            }

        }

    }

});