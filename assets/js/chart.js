const ctx = document.getElementById('socialMediaChart').getContext('2d');

const data = {
    labels: ['Facebook', 'Instagram', 'Twitter', 'TikTok', 'YouTube', 'Snapchat'],
    datasets: [{
        label: 'Average Daily Usage (in minutes)',
        data: [40, 35, 25, 50, 60, 20],
        backgroundColor: [
            'rgba(66, 135, 245, 0.6)',  // Facebook
            'rgba(245, 66, 132, 0.6)',  // Instagram
            'rgba(66, 245, 144, 0.6)',  // Twitter
            'rgba(245, 232, 66, 0.6)',  // TikTok
            'rgba(245, 127, 66, 0.6)',  // YouTube
            'rgba(145, 66, 245, 0.6)',  // Snapchat
        ],
        borderColor: [
            'rgba(66, 135, 245, 1)',
            'rgba(245, 66, 132, 1)',
            'rgba(66, 245, 144, 1)',
            'rgba(245, 232, 66, 1)',
            'rgba(245, 127, 66, 1)',
            'rgba(145, 66, 245, 1)',
        ],
        borderWidth: 1
    }]
};

const options = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'top',
        },
        tooltip: {
            callbacks: {
                label: function (context) {
                    return `${context.label}: ${context.raw} minutes`;
                }
            }
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            title: {
                display: true,
                text: 'Minutes'
            },
            ticks: {
                stepSize: 10
            }
        },
        x: {
            title: {
                display: true,
                text: 'Platforms'
            }
        }
    }
};

new Chart(ctx, {
    type: 'bar',
    data: data,
    options: options
});
