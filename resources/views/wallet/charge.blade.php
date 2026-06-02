@section('header')
    <h3 class="page-title">لیست تراکنش ها</h3>

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">مالی</a></li>
            <li class="breadcrumb-item active" aria-current="page">شارژ کیف پول</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="row">

        <div class="col-lg-4"></div>

        <div class="card col-lg-4">
            <div class="card-body">

                <div class="row">
                    <p style="margin: 0 auto;">میزان موجودی حساب کاربری: {{number_format($factoryWallet, 0)}} تومان</p>
                </div>

                <form style="margin-top: 20px;" method="post">
                    @csrf
                  <div>

        <div class="form-group">
            <label for="factoryName">نام شرکت</label>
            <input type="text" class="form-control text-left" id="factoryName"  dir="ltr"
                 value="{{$factory->name}}"  disabled>
        </div>
        
        <input name="factory_id" type="text" class="form-control text-left"
               value="{{$factory->id}}" dir="ltr" hidden>

        <div class="form-group" style="margin-top: 30px;">
            <label for="price">مبلغ شارژ</label>
            <input name="price" type="number" class="form-control text-left" id="price"
                   placeholder="مبلغ مورد نظر را به تومان وارد کنید" dir="ltr">
        </div>

        <p style="text-align: center;">
         </p>
        <div class="row">
            <button style="margin: 0 auto;" type="submit" class="btn btn-success btn-rounded">پرداخت ...</button>
        </div>
                </form>

            </div>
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
 
    <link rel="stylesheet" href="{{asset('vendors/dataTable/responsive.bootstrap.min.css')}}" type="text/css">

@endsection

@extends('layout.master')
