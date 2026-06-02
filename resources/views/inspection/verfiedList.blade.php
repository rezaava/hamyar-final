@section('css')
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/css/samples.css')}}">
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css')}}">
    <link rel="stylesheet" href="{{asset('panel/assets/plugins/bootstrap-select/bootstrap-select.min.css')}}">
@endsection
@section('content')
    <div class="page-titles"><h3>لیست درخواست ها</h3></div>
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
                        <thead class="thead-dark" style="background-color: #ffffff">
                        <tr>
                            <th scope="col" class="text-center">#</th>
                            <th scope="col" class="text-center">تاریخ درخواست</th>
                            <th scope="col" class="text-center">کارخانه</th>
                            <th scope="col" class="text-center">شرح کالا</th>
                            <th scope="col" class="text-center">شماره IC</th>
                            <th scope="col" class="text-center">شماره پرفورم</th>
                            <th scope="col" class="text-center">شماره فاکتور</th>
                                                        <th scope="col" class="text-center">بررسی کننده</th>

                            <th scope="col" class="text-center">مشاهده</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($letters as $key => $letter)
                            <tr>
                                <td class="text-center">{{$letter->id}}</td>
                                <td class="text-center">{{ $letter->jalalicreatedat }}</td>
                                <td class="text-center">{{ $letter->factoryname }} </td>
                                <td class="text-center">{{ $letter->description}} </td>
                                <td class="text-center">{{ $letter->ic }} </td>
                                <td class="text-center">{{ $letter->perform}} </td>
                                <td class="text-center">{{ $letter->factor}} </td>
                                                                <td class="text-center">{{ $letter['seener']}} </td>

                                <td class="text-center">
                                    <a href="/inspection/show/{{ $letter->id }}"><button class="btn btn-outline-danger">مشاهده</button></a>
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
