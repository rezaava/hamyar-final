@section('css')
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/css/samples.css')}}">
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css')}}">
    <link rel="stylesheet" href="{{asset('panel/assets/plugins/bootstrap-select/bootstrap-select.min.css')}}">
@endsection
@section('content')
    <div class="page-titles"><h3>لیست درخواست های تائید نشده</h3></div>
    <div class="row">
        <div class="col-12">
            {{-- @include('panel.layout.alert') --}}
        </div>
    </div>
    <div class="card">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered" id="datatable">
                        <thead class="thead-dark">
                        <tr>
                            <th scope="col" class="text-center">#</th>
                            <th scope="col" class="text-center">تاریخ درخواست</th>
                            <th scope="col" class="text-center">کارخانه</th>
                            <th scope="col" class="text-center">شناسه نامه</th>
                            <th scope="col" class="text-center">موضوع</th>
                            <th scope="col" class="text-center">بررسی کننده</th>
                            <th scope="col" class="text-center">وضعیت</th>
                            <th scope="col" class="text-center">مشاهده</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($letters as $key => $letter)
                            <tr>
                                 <td class="text-center">{{$letter->id}}</td>
                                <td class="text-center">{{ $letter->jalalicreatedat }}</td>
                                <td class="text-center">{{ $letter->factoryname }} </td>
                                <td class="text-center">{{$letter->pardakht_}} </td>
                                <td class="text-center">{{ $letter->subjectname }} </td>
                                <td class="text-center">{{$letter['seen']}} </td>
                                <td class="text-center">
                                    @if($letter->vaziat==1) درحال بررسی
                                    @elseif($letter->vaziat==2) دریافت شناسه
                                    @elseif($letter->vaziat==3) در صف پرداخت
                                    @elseif($letter->vaziat==4) در صف گمرک
                                    @elseif($letter->vaziat==5) اتمام فرایند
                                        @endif

                                </td>
                                <td class="text-center">
                                    <a href="/letter/show/{{ $letter->id }}"><button class="btn btn-outline-danger">مشاهده</button></a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script type="text/javascript" src="{{asset('panel/datatable/datatables.min.js')}}"></script>
    <script>
        $(document).ready(function () {
            $('#datatable').DataTable({
                "order": [[ 1, "desc" ]]
            });
        });
    </script>
@endsection
@extends('layout.master')
