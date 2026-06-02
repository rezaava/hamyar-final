@section('content')
    {{-- <div id="chart" style="min-height: 300px !important; height: 50vh !important;">
            </div> --}}
    <div class="position-relative" style="max-width: 100%; height: 360px;">
        <!-- لودینگ -->
        <div id="loader" class="position-absolute top-50 start-50 translate-middle">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">در حال بارگذاری...</span>
            </div>
        </div>

        <!-- iframe -->
        <iframe id="myIframe" src="{{ route('dashboard.chart') }}" frameborder="0" class="w-100 h-100 border-0" style="display: none;" onload="hideLoader()"
            title="نمودار ترخیصی ها"></iframe>
    </div>

    <div class="row">
        @if ($engheza_vekalat < 15)
            <div class="card card-primary card-outline col-md-12">

                <div class="card card-primary card-outline "style="border-bottom: 2px solid blue">

                    <div class="card-body ">
                        <h3 class="card-title mb-2 text-bold">هشدار</h3>

                        <p class="card-text">



                            پروانه وکالت شما
                            @if ($engheza_vekalat < 1)
                                منقضی شده است
                            @else
                                تا
                                {{ $engheza_vekalat }}
                                روز پایان میرسد
                            @endif
                        </p>

                    </div>
                </div><!-- /.card -->

            </div><!-- /.card -->
        @endif

        @if ($engheza_parvane < 15)
            <div class="card card-primary card-outline col-md-12">

                <div class="card card-primary card-outline "style="border-bottom: 2px solid blue">

                    <div class="card-body ">
                        <h3 class="card-title mb-2 text-bold">هشدار</h3>

                        <p class="card-text">
                            پروانه استاندارد شما
                            @if ($engheza_parvane < 1)
                                منقضی شده است
                            @else
                                تا
                                {{ $engheza_parvane }}
                                روز پایان میرسد
                            @endif
                        </p>

                    </div>
                </div><!-- /.card -->

            </div><!-- /.card -->
        @endif

        @if ($engheza_bazargani < 15)
            <div class="card card-primary card-outline col-md-12">

                <div class="card card-primary card-outline "style="border-bottom: 2px solid blue">

                    <div class="card-body ">
                        <h3 class="card-title mb-2 text-bold">هشدار</h3>

                        <p class="card-text">
                            پروانه بازرگانی شما
                            @if ($engheza_bazargani < 1)
                                منقضی شده است
                            @else
                                تا
                                {{ $engheza_bazargani }}
                                روز پایان میرسد
                            @endif
                        </p>

                    </div>
                </div><!-- /.card -->

            </div><!-- /.card -->
        @endif






        @if (sizeof($notifications) > 0)
            <div class="card card-primary card-outline col-md-12">

                @foreach ($notifications as $notification)
                    <div class="card card-primary card-outline "style="border-bottom: 2px solid blue">

                        <div class="card-body ">
                            <h3 class="card-title mb-2 text-bold">{{ $notification->title }}</h3>

                            <p class="card-text">
                                {!! $notification->message !!}
                            </p>
                            @if (isset($notification->image))
                                <div class="row">

                                    <a target="_blank" style="margin: auto"
                                        href="{{ url('files/message/' . $notification->image) }}"><img
                                            src="{{ asset('files/message/' . $notification->image) }}"
                                            style="height: 300px;"></a>
                                </div>
                            @endif
                            @if (isset($notification->link))
                                <div class="row">
                                    <a download style="width: 100%;"
                                        href="{{ asset('files/message/' . $notification->link) }}"
                                        class="btn btn-success">دانلود</a>
                                </div>
                            @endif
                        </div>
                    </div><!-- /.card -->
                @endforeach

            </div><!-- /.card -->
        @endif

    </div>
@endsection
@section('js')
    <script>
        function hideLoader() {
            document.getElementById("loader").style.display = "none"; // مخفی کردن لودینگ
            document.getElementById("myIframe").style.display = "block";
            // document.getElementById("myIframe").classList.remove("d-none"); // نمایش iframe
        }
    </script>
@endsection
{{-- @section('css')
    <script src="{{ asset('apexcharts.js') }}"></script>
@endsection
@section('js')
    <script>
        var options = {
            chart: {
                height: 380,
                width: "100%",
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
@endsection --}}
@include('layout.master')
