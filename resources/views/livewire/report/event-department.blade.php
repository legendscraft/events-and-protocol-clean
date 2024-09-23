<div>
    <livewire:styles />
    <livewire:scripts />
    <div id="bar-chart"></div>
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
                }
            },
            series: [{
                name: 'Events Held',
                data: data,
            }],
            colors: ['#354f9e'],
        };

        var chart = new ApexCharts(document.querySelector("#bar-chart"), options);
        chart.render()

    window.addEventListener('year-updated', event => {
        var labels = event.detail.labels;
        var data = event.detail.data;

        console.log(data);

        var options = {
            chart: {
                type: 'bar',
                height: 350,
                foreColor: '#354f9e',
            },

            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: false,
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: labels,
                labels: {
                    show: true,
                }
            },
            series: [{
                name: 'Events Held',
                data: data,
            }],
            colors: ['#354f9e'],
        };

        var chart = new ApexCharts(document.querySelector("#bar-chart"), options);
        chart.render();
    })
</script>
