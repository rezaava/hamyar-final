@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">آمار همیار ترخیص</h3>
        </div>
      
    </div>
     

    <div>
        <form action="/hamyar/statistics" method="get">
            <div class="row">
                <div class="col-sm-12 col-md-6">
                    <div class="form-group">
                        <label for="exampleFormControlInput1">تاریخ شروع</label>
                        <input name="start" type="text" @if(isset($start_set) ) value="{{$start_set}}" @endif class="form-control datapicker" id="exampleFormControlInput1" placeholder="">
                    </div>
                </div>
                <div class="col-sm-12 col-md-6">
                    <div class="form-group">
                        <label for="exampleFormControlInput1">تاریخ پایان</label>
                        <input name="end" type="text" @if(isset($end_set) ) value="{{$end_set}}" @endif class="form-control datapicker" id="exampleFormControlInput1" placeholder="">
                    </div>
                </div>
                <div class="col-sm-12 col-md-9" style="padding: 28px;">
                    <button name="subject[]" value="get" type="submit" class="btn btn-info">دریافت آمار</button>
{{--                    <button name="subject[]" value="excel" type="submit" class="btn btn-success">دریافت اکسل</button>--}}
                </div>
            </div>
        </form>
    </div>


        <div class="row">




            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="table-responsive mb-4 mt-4 col-md-12">

                            <table id="my-table" class="table table-striped table-bordered" width="100%">
                                <thead>
                                <tr>
                                    <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                        colspan="1"
                                        aria-label="Position: activate to sort column ascending">#
                                    </th>

                                    <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                        colspan="1"
                                        aria-label="Position: activate to sort column ascending"> کارمند
                                    </th>
                                    <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                        colspan="1"
                                        aria-label="Position: activate to sort column ascending"> تعداد اظهار دانلود
                                    </th>
                                    <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                        colspan="1"
                                        aria-label="Position: activate to sort column ascending"> تعداد اظهار تائید
                                    </th>
                                    <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                        colspan="1"
                                        aria-label="Position: activate to sort column ascending"> تعداد گواهی مبدا دانلود
                                    </th>
                                    <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                        colspan="1"
                                        aria-label="Position: activate to sort column ascending">تعداد گواهی مبدا تائید
                                    </th>
                                    <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                        colspan="1"
                                        aria-label="Position: activate to sort column ascending"> تعداد نامه دانلود
                                    </th>
                                    <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                        colspan="1"
                                        aria-label="Position: activate to sort column ascending">تعداد نامه تائید
                                    </th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($admins as $request)
                                    <tr>
                                        <th scope="row" class="text-center">{{$request->id}}</th>
                                        <td class="text-center">{{$request->name}} {{$request->family}}</td>

                                        <td class="text-center">{{$request['export_seener']}}</td>
                                        <td class="text-center">{{$request['export_seconder']}}</td>
                                        <td class="text-center">{{$request['source_seener']}}</td>
                                        <td class="text-center">{{$request['source_seconder']}}</td>
                                        <td class="text-center">{{$request['letter_seener']}}</td>
                                        <td class="text-center">{{$request['letter_seconder']}}</td>

                                @endforeach



                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
@section('js')
    <script type="text/javascript">
        $(document).ready(function() {
            $(".datapicker").pDatepicker({
                format: 'YYYY/MM/DD',
            });
        });
    </script>
@endsection
@extends('layout.master')
