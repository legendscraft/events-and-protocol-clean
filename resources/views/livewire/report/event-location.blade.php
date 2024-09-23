<div>
    <livewire:styles />
    <livewire:scripts />
    <div id="pieChart" style="height: 300px;"></div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts" />
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    var internalCount = {{ $internalEventsCount }};
    var externalCount = {{ $externalEventsCount }};

    var options = {
        chart: {
            type: 'pie',
            width: '70%',
        },
        labels: ['Internal Events', 'External Events'],
        series: [internalEventsCount, externalEventsCount],
        colors: ['#cba052', '#354f9e'],
        legend: {
            position: 'top',
            labels: {
                colors: '#333',
            },
        },
        tooltip: {
            enabled: true,
            y: {
                formatter: function (val) {
                    return val + " events";
                }
            }
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200,
                },
                legend: {
                    position: 'bottom',
                },
            },
        }],
    };

    var pieChart = new ApexCharts(document.querySelector("#pieChart"), options);
    pieChart.render();
</script>
