
@section('content')
<div class="row">
    <div class="col-12">
        <div id="chart" style="min-height: 300px !important; height: 50vh !important;">
        </div>
    </div>
</div>

@endsection
@section('css')
    <script src="{{asset('apexcharts.js')}}"></script>

@endsection
@section('js')
    <script>

        var options = {
            chart: {
                height: 380,
                width: "100%",
                type: "area",
            },

            series: [
                {

                    name: "Series 1",
                    data: [

                        @foreach($amar as $key=>$item)
                        {
                            x: '{{$key}}',
                            y: {{$amar_c[$key]}},
                            matn: '{!! $matn[$key]!!}',

                        },
                        @endforeach
                    ]
                }
            ],

            tooltip: {
                custom: function({series, seriesIndex, dataPointIndex, w}) {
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
@endsection
@include('layout.master')
