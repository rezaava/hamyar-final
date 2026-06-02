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

    <div class="card">
        <div class="card-body">

            @if(!\Illuminate\Support\Facades\Auth::user()->hasRole('admin|hamyar_admin'))
            <div class="row" style="margin: 10px 20px;">
                <p>میزان موجودی حساب کاربری: {{$factory->wallet}} تومان</p>
                <form style="margin-right: auto;" action="{{url('wallet/charge')}}">
                <button type="submit" class="btn btn-success">شارژ کیف پول</button>
                </form>
            </div>
            @endif

            <table id="example1" class="table table-striped table-bordered" width="100%">
                <thead>
                <tr>
                    <th>کارخانه</th>
                    <th>ورودی</th>
                    <th>خروجی</th>
                </tr>
                </thead>
                <tbody>
                @foreach($factories as $tran)
                    <tr>
                        <td>{{$tran->name}}</td>
                        <td>{{$tran['in']}}</td>
                        <td>{{$tran['out']}}</td>
                    </tr>
                @endforeach
                </tbody>
                
            </table>
        </div>
    </div>

@endsection

@section('js')

    <!-- DataTable -->
    <script src="{{asset('vendors/dataTable/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('vendors/dataTable/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('vendors/dataTable/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('assets/js/examples/datatable.js')}}"></script>
@endsection

@section('css')
    <title>ثبت درخواست جدید - یزد ترخیص</title>

    <link rel="stylesheet" href="{{asset('vendors/dataTable/responsive.bootstrap.min.css')}}" type="text/css">

@endsection

@extends('layout.master')
