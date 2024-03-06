<div>
    <livewire:styles />
    <livewire:scripts />
    <div id="bar-chart"></div>
</div>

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
                horizontal: true,
            }
        },
        xaxis: {
            categories: labels,
        },
        series: [{
            name: 'Events Held',
            data: data,
        }],
        colors: ['#354f9e'],
    };

    var chart = new ApexCharts(document.querySelector("#bar-chart"), options);
    chart.render();
</script>
