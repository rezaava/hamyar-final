<div class="row">
    <div class="col-12">
        <div id="chart">
        </div>
    </div>
</div>




<script src="{{ asset('apexcharts.js') }}"></script>
<script>
    var options = {
        chart: {
            height: '96%',
            width: "98%",
            type: "area",
        },

        series: [{

            name: "Series 1",
            data: [

                @foreach ($amar as $key => $item)
                    {
                        x: '{{ $key }}',
                        y: {{ $amar_c[$key] }},
                        matn: '{!! $matn[$key] !!}',

                    },
                @endforeach
            ]
        }],

        tooltip: {
            custom: function({
                series,
                seriesIndex,
                dataPointIndex,
                w
            }) {
                var data = w.globals.initialSeries[seriesIndex].data[dataPointIndex];

                return '<ul>' +

                    '<li>' + data.matn + '</li>' +
                    '</ul>';
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#chart"), options);

    chart.render();
</script>
