@section('css')
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/css/samples.css')}}">
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css')}}">
    <link rel="stylesheet" href="{{asset('panel/assets/plugins/bootstrap-select/bootstrap-select.min.css')}}">
@endsection
@section('content')
    <div class="page-titles"><h3>لیست نامه ها</h3></div>
    <div class="row">
        <div class="col-12">
            {{-- @include('panel.layout.alert') --}}
        </div>
    </div>
    <div class="card">
        <form action='@if(!isset($subj)) /letter/type/create @else /letter/type/edit/{{$subj->id}} @endif' id="importForm" method="post" enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="card">
                <div class="row justify-content-center">
                    <div class=" col-md-4">
                        <div class="form-group">
                            <label for="exampleFormControlInput1">عنوان</label>
                            <input name="type" type="text" class="form-control" @if(isset($subj)) value="{{$subj->name}}" @endif>
                        </div>
                    </div>
                    <div class="col-md-8">
                <textarea id="text_area" class="form-control" style="height: 100px"
                          name="text"  required >@if(isset($subj)) {{$subj->text}} @endif</textarea>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <button type="submit" class="btn btn-success col-5">@if(isset($subj)) ویرایش @else ارسال @endif</button>
                <div class="col-1"></div>
                <a href="/letter/type/list" class="btn btn-primary col-5">خالی کردن</a>
            </div>
        </form>

    </div>
    <div class="card">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered" id="datatable">
                        <thead class="thead-dark">
                        <tr>
                            <th scope="col" class="text-center">#</th>
                            <th scope="col" class="text-center">نوع</th>
                            <th scope="col" class="text-center">ویرایش</th>
                            <th scope="col" class="text-center">حذف</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($subjects as $key => $subject)
                            <tr>
                                <td class="text-center">{{$subject->id}}</td>
                                <td class="text-center">{{ $subject->name }}</td>
                                <td class="text-center">
                                    <a href="/letter/type/list/{{ $subject->id }}"><button class="btn btn-outline-primary">ویرایش</button></a>
                                </td>
                                <td class="text-center">
                                    <a href="/letter/type/delete/{{ $subject->id }}"><button class="btn btn-outline-danger">حذف</button></a>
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
