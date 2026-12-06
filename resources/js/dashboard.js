import ApexCharts from 'apexcharts';

document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('points-chart');
    const source = document.getElementById('points-chart-data');
    if (!el || !source) return;

    const data = JSON.parse(source.textContent);

    new ApexCharts(el, {
        chart: { type: 'area', height: 300, toolbar: { show: false }, fontFamily: 'inherit' },
        series: [{ name: 'Points recognised', data: data.map((d) => d.value) }],
        xaxis: {
            categories: data.map((d) => d.label),
            labels: { style: { colors: 'rgba(94, 96, 110, .6)' } },
            axisBorder: { show: false },
            axisTicks: { show: false },
        },
        yaxis: { min: 0, forceNiceScale: true, labels: { formatter: (v) => Math.round(v).toLocaleString() } },
        dataLabels: { enabled: false },
        stroke: { curve: 'monotoneCubic', width: 2 },
        colors: ['#7888fc'],
        fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.02 } },
        grid: { borderColor: 'rgba(94, 96, 110, .1)', strokeDashArray: 4 },
        tooltip: { y: { formatter: (v) => `${v.toLocaleString()} pts` } },
    }).render();
});
