<div>
    <livewire:styles />
    <livewire:scripts />
    <div id="chart"></div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts" />
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    var labels = @json($labels);
    var data = @json($data);

    var options = {
        chart: {
            type: 'bar',
            height: 400,
            foreColor: '#354f9e',
        },
        plotOptions: {
            bar: {
                horizontal: false,
            }
        },

        xaxis: {
            categories: labels,
            labels: {
                show: true,
            },
        },
        series: [{
            name: 'Events Held',
            data: data,
        }],
        colors: ['#354f9e','#ff9900', '#33cc33', '#9933cc', '#ff6666', '#0099cc', '#ffcc00', '#669900', '#cc33ff', '#ff5050'],
    };

    var chart = new ApexCharts(document.querySelector("#chart"), options);
    chart.render();
</script>
