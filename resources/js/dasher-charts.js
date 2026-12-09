import ApexCharts from 'apexcharts';

const colorContext = document.createElement('canvas').getContext('2d');
const numberFormat = new Intl.NumberFormat('en-US');
const animate = !matchMedia('(prefers-reduced-motion: reduce)').matches;

function chartOptions(element) {
    const { dasherChart: type, chartLabels, chartValues, chartColors, chartName, chartUnit } = element.dataset;
    const labels = JSON.parse(chartLabels);
    const values = JSON.parse(chartValues).map(Number);
    const styles = getComputedStyle(element);
    const colors = chartColors.split(' ').map((color) => {
        colorContext.fillStyle = styles.getPropertyValue(`--dasher-kit-color-${color}`).trim();
        return colorContext.fillStyle;
    });

    const options = {
        chart: {
            type,
            height: element.clientHeight,
            fontFamily: styles.fontFamily,
            foreColor: 'var(--dasher-muted)',
            parentHeightOffset: 0,
            toolbar: { show: false },
            zoom: { enabled: false },
            animations: { enabled: animate, speed: 300 },
        },
        colors,
        labels,
        legend: { show: false },
        dataLabels: { enabled: false },
        tooltip: {
            custom({ seriesIndex, dataPointIndex }) {
                const index = type === 'area' ? dataPointIndex : seriesIndex;
                const tooltip = document.createElement('div');
                tooltip.className = 'dasher-chart-tooltip';
                tooltip.textContent = type === 'area'
                    ? `${labels[index]} · ${chartName}: ${chartUnit}${numberFormat.format(values[index])}`
                    : `${labels[index]}: ${numberFormat.format(values[index])}%`;
                return tooltip;
            },
        },
    };

    if (type === 'area') {
        return {
            ...options,
            series: [{ data: values }],
            markers: { size: values.length === 1 ? 3 : 0 },
            stroke: { curve: 'straight', width: 2, lineCap: 'round' },
            fill: { type: 'solid', opacity: 0.14 },
            grid: { borderColor: 'var(--dasher-border)' },
            xaxis: {
                categories: labels,
                axisBorder: { show: false },
                axisTicks: { show: false },
                crosshairs: { show: false },
                labels: { rotate: 0 },
                tooltip: { enabled: false },
            },
            yaxis: { show: false, min: 0, tickAmount: 3 },
        };
    }

    return {
        ...options,
        series: values.map(value => Math.max(0, type === 'radialBar' ? Math.min(100, value) : value)),
        chart: { ...options.chart, sparkline: { enabled: true } },
        stroke: { width: 0, lineCap: 'round' },
        fill: { type: 'solid' },
        plotOptions: {
            pie: { expandOnClick: false, donut: { size: '72%' } },
            radialBar: {
                startAngle: -135,
                endAngle: 135,
                hollow: { size: '29%', margin: 0, background: 'transparent' },
                track: { background: 'var(--dasher-track)', margin: 5 },
                dataLabels: { show: false },
            },
        },
    };
}

const chartObserver = new ResizeObserver((entries) => {
    for (const { target, contentRect } of entries) {
        if (!contentRect.width) continue;

        chartObserver.unobserve(target);
        new ApexCharts(target, chartOptions(target)).render();
    }
});

for (const chart of document.querySelectorAll('[data-dasher-chart]')) {
    chartObserver.observe(chart);
}
