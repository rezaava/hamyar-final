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
                    </form>
                </div>
            @endif

            <table id="example1" class="table table-striped table-bordered" width="100%">
                <thead>
                    <tr>
                        <th>شناسه</th>
                        <th>توضیحات</th>
                        <th>کاربر</th>
                        <th>کارخانه</th>
                        <th>شماره کوتاژ</th>
                        <th>تعداد ماشین</th>
                        <th>مبلغ</th>
                        <th>تاریخ</th>
                        <th>موجودی کارخانه</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $tran)
                        <tr>
                            <td>{{ $tran->id }}</td>
                            <td>{{ $tran->description }}</td>
                            <td>
                                @if ($tran->user_id)
                                    {{ App\Models\User::find($tran->user_id)->name . ' ' . App\Models\User::find($tran->user_id)->family }}
                                @endif
                            </td>
                            <td>{{ $tran->factory }}</td>
                            <td>{{ $tran->kotaj }}</td>
                            <td>{{ $tran->cars }}</td>
                            <td>{{ $tran->price }}</td>
                            <td>{{ Morilog\Jalali\Jalalian::forge($tran->created_at)->format('%B %d، %Y') }}</td>
                            <td>{{ $tran->remain }}</td>
                        </tr>
                    @endforeach
                </tbody>
                {{-- <tfoot>
                    <tr>
                        <th>شناسه</th>
                        <th>توضیحات</th>
                        <th>کاربر</th>
                        <th>مبلغ</th>
                        <th>تاریخ</th>
                        <th>موجودی کارخانه</th>
                    </tr>
                </tfoot> --}}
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
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('vendors/dataTable/responsive.bootstrap.min.css') }}" type="text/css">
@endsection

@include('layout.master')
