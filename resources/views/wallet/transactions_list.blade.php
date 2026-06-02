@section('header')
    <h3 class="page-title">لیست تراکنش ها</h3>

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">مالی</a></li>
            <li class="breadcrumb-item active" aria-current="page">لیست تراکنش ها</li>
        </ol>
    </nav>
@endsection

@section('content')
    <form id="form" method="get" action="">
        <div class="row">
            <div class="col-sm-12 col-md-3">
                <div class="form-group">
                    <label for="exampleFormControlInput1">تاریخ شروع</label>
                    <input name="start" type="text"
                        @if (isset($old) && $old['start'] != null) value="{{ $old['start'] }}" @endif
                        class="usage form-control datapicker" id="exampleFormControlInput1" placeholder="">
                </div>
            </div>
            <div class="col-sm-12 col-md-3">
                <div class="form-group">
                    <label for="exampleFormControlInput1">تاریخ پایان</label>
                    <input name="end" type="text"
                        @if (isset($old) && $old['end'] != null) value="{{ $old['end'] }}" @endif
                        class="usage form-control datapicker" id="exampleFormControlInput1" placeholder="">
                </div>
            </div>
            <div class="col-sm-12 col-md-3" style="padding: 28px;text-align: center">
                <button name="subject" value="get" type="submit" class="btn btn-info">دریافت گزارش</button>
            </div>
        </div>
    </form>
    <div class="card">
        <div class="card-body">
            @if (!\Illuminate\Support\Facades\Auth::user()->hasRole('admin|hamyar_admin'))
                <div class="row" style="margin: 10px 20px;">
                    <p>میزان موجودی حساب کاربری: {{ $factory->wallet }} تومان</p>
                    <form style="margin-right: auto;" action="{{ url('wallet/charge') }}">
                        <button type="submit" class="btn btn-success">شارژ کیف پول</button>

                        @if (app('request')->input('start'))
                            <a href="/wallet/download/{{ $factory->factory_id }}?start={{ app('request')->input('start') }}&end={{ app('request')->input('end') }}"
                                class="btn btn-primary text-white">دانلود اکسل</a>
                        @else
                            <a href="/wallet/download/{{ $factory->factory_id }}" class="btn btn-primary text-white">دانلود
                                اکسل</a>
                        @endif
                    </form>
                </div>
            @endif


            <table id="example1" class="table table-striped table-bordered" width="100%">
                <tr>

                    <th colspan="6"></th>
                    <th colspan="2">مانده بر خط</th>


                </tr>
                <tr>
                    <th>شناسه</th>
                    <th>تاریخ</th>
                    <th>ساعت</th>
                    <th>توضیحات</th>

                    <th>بدهکار</th>
                    <th>بستانکار</th>
                    <th>بدهکار </th>
                    <th>بستانکار </th>


                </tr>

                @foreach ($transactions as $tran)
                    <tr>
                        <td>{{ $tran->id }}</td>
                        <td>{{ $tran['jalali_date'] }}</td>
                        <td>{{ $tran['jalali_time'] }}</td>

                        <td>{{ $tran->description }}</td>
                        {{--            <td>@if ($tran->user_id) --}}
                        {{--                    {{$tran->user->name." ".$tran->user->family}} --}}
                        {{--                @endif</td> --}}

                        {{--            <td>{{$tran->factory}}</td> --}}

                        @if ($tran->price > 0)
                            <td>{{ number_format($tran->price) }}</td>
                            <td>0</td>
                        @else
                            <td>0</td>
                            <td>{{ number_format($tran->price) }}</td>
                        @endif
                        <td>{{ number_format($tran->remain) }}</td>
                        <td></td>
                        {{--            <td> --}}

                        {{--                {{$tran->code}} --}}

                        {{--            </td> --}}
                    </tr>
                @endforeach
            </table>
        </div>
        {{$transactions->appends(request()->query())->links('pagination::bootstrap-5')}}
    </div>

@endsection

@section('js')
    <!-- DataTable -->
    <script src="{{ asset('vendors/dataTable/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendors/dataTable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('vendors/dataTable/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/js/examples/datatable.js') }}"></script>

    <script type="text/javascript" src="{{ asset('panel/datatable/datatables.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                "order": [
                    [0, "desc"]
                ]
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $(".datapicker").pDatepicker({
                format: 'YYYY/MM/DD',
            });
            $("#form").submit(function() {
                $("#factories").prop('disabled', true);
                return true;
            });
        });

        function changeFromAction() {
            var e = document.getElementById("factories");
            var id = e.options[e.selectedIndex].value;
            $("#form").attr('action', '/financial/turnover/' + id);
        }
    </script>
@endsection

@section('css')
    <title>ثبت درخواست جدید - یزد ترخیص</title>

    <link rel="stylesheet" href="{{ asset('vendors/dataTable/responsive.bootstrap.min.css') }}" type="text/css">
@endsection

@extends('layout.master')
