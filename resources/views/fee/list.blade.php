@section('css')
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/css/samples.css')}}">
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css')}}">
    <link rel="stylesheet" href="{{asset('panel/assets/plugins/bootstrap-select/bootstrap-select.min.css')}}">
@endsection
@section('content')
    <div class="page-titles"><h3>لیست فی </h3></div>
    <div class="card-body">
        <form action="/fee/create/{{$id}}" id="importForm" method="post" enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="col-md-12">
                <div class="row ">
                    <div class=" col-md-4">
                        <div class="form-group">
                            <label for="exampleFormControlInput1">تاریخ شروع</label>
                            <input name="start" type="text" class="form-control datapicker"
                                   id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class=" col-md-4">
                        <div class="form-group">
                            <label for="exampleFormControlInput1">تاریخ پایان</label>
                            <input name="end" type="text" class="form-control datapicker"
                                   id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class=" col-md-4">
                        <div class="form-group">
                            <label for="exampleFormControlInput1">مبلغ</label>
                            <input name="price" type="number" class="form-control">
                        </div>
                    </div>


                </div>
            </div>
            <div class="row justify-content-center">
                <button type="submit" class="btn btn-success col-6">ارسال</button>
            </div>
        </form>

    </div>
    <div class="row">
     
    </div>

    <div class="card">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered" id="datatable">
                        <thead class="thead-dark" style="background-color: #000000">
                        <tr>
                            <th scope="col" class="text-center">#</th>
                            <th scope="col" class="text-center">تاریخ شروع</th>
                            <th scope="col" class="text-center">تاریخ پایان</th>
                            <th scope="col" class="text-center">مبلغ</th>
                            <th scope="col" class="text-center">حذف</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($fees  as $key => $fee)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td class="text-center">{{ $fee->jalalistart}}</td>
                                <td class="text-center">{{ $fee->jalaliend}}</td>
                                <td class="text-center">{{ $fee->price}}</td>
                                <td class="text-center">
                                    <a href="/fee/delete/{{ $fee->id }}">
                                        <button class="btn btn-outline-danger">حذف</button>
                                    </a>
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
                "order": [[1, "desc"]]
            });
        });
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            $(".datapicker").pDatepicker({
                format: 'YYYY/MM/DD',
            });
        });
    </script>
@endsection
@extends('layout.master')

