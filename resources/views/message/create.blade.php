 @section('css')
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/css/samples.css')}}">
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css')}}">
    <link rel="stylesheet" href="{{asset('panel/assets/plugins/bootstrap-select/bootstrap-select.min.css')}}">
@endsection
@section('content')
<div>
    اطلاعیه
</div>
    <section class="content">
        <div class="container-fluid">
            <form action="/message/create" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-12">

                        <div class="card card-danger">
                            <div class="card-header">
                                <h3 class="card-title">افزودن اطلاعیه</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa fa-header"></i></span>
                                        </div>
                                        <input placeholder="عنوان را وارد کنید" type="text" class="form-control rtl"
                                               name="title" value="{{ old('title') }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                <textarea id="compose-textarea" class="form-control" style="height: 300px"
                                          name="message" placeholder="متن">
                                    {{ old('message') }}
                                </textarea>

                                </div>
                                <div class="form-group">
                                    <div class="input-group">
                                        <label>لینک</label>
                                        <div class="md-form form-line">
                                            <input type="file" class="form-control"
                                                   name="link">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group">
                                        <label>عکس</label>
                                        <div class="md-form form-line">
                                            <input type="file" class="form-control"
                                                   name="image">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if ($errors->any()&& $errors->first('title'))
                                <p class="mt-2 text-danger mr-1">{{$errors->first('title')}}</p>
                        @endif



                        <!-- /.input group -->
                        </div>
                        <!-- /.form group -->

                        <!-- Date mm/dd/yyyy -->

                        @if ($errors->any()&& $errors->first('message'))
                            <p class="mt-2 text-danger mr-1">{{$errors->first('message')}}</p>
                    @endif
                    <!-- /.form group -->
                        <!-- phone mask -->
                        <div class="form-group">

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                </div>
                                <input placeholder="از تاریخ ..." class="normal-example form-control"
                                       name="start" value="{{ old('start') }}"/>
                            </div>
                            @if ($errors->any()&& $errors->first('start'))
                                <p class="mt-2 text-danger mr-1">{{$errors->first('start')}}</p>
                        @endif
                        <!-- /.input group -->
                        </div>
                        <div class="form-group">

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                </div>
                                <input placeholder="تا تاریخ ..." class="normal-example form-control"
                                       name="end" value="{{ old('end') }}"/>
                            </div>
                            @if ($errors->any()&& $errors->first('end'))
                                <p class="mt-2 text-danger mr-1">{{$errors->first('end')}}</p>
                        @endif
                        <!-- /.input group -->
                        </div>
                    {{--<div class="form-group">--}}
                    {{--<label>--}}
                    {{--<input type="radio" name="r3" class="flat-red" checked>--}}
                    {{--</label>--}}
                    {{--<label>--}}
                    {{--<input type="radio" name="r3" class="flat-red">--}}
                    {{--</label>--}}
                    {{--<label>--}}
                    {{--<input type="radio" name="r3" class="flat-red" disabled>--}}
                    {{--قالب فلت سبز رادیو--}}
                    {{--</label>--}}
                    {{--</div>--}}
                    <!-- /.form group -->

                        <!-- IP mask -->
                        <!-- /.form group -->

                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->

                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <button type="submit" class="btn btn-block btn-outline-danger">ارسال</button>
                    </div>
                </div>
                <!-- /.row -->
            </form>
        </div><!-- /.container-fluid -->
    </section>
@endsection
@section("js")
    <!-- Persian Data Picker -->
{{--    <script src="{{asset("panel/js/persian-date.min.js")}}"></script>--}}
{{--    <script src="{{asset("panel/js/persian-datepicker.min.js")}}"></script>--}}
    {{--<script src="{{asset("panel/ckeditor/ckeditor.js")}}"></script>--}}
    <script src="https://cdn.ckeditor.com/ckeditor5/12.3.1/classic/ckeditor.js"></script>
    <script>
        $('.normal-example').persianDatepicker({
            initialValue: false,
            format: 'YYYY/MM/DD',

        });
        $(function () {
            //Add text editor
            ClassicEditor
                .create(document.querySelector('#compose-textarea'), {
                    toolbar: ['bold', 'italic']
                })
                .then(function (editor) {
                    // The editor instance
                })
                .catch(function (error) {
                    console.error(error)
                })

//    $('#compose-textarea').wysihtml5()
        });
    </script>
@endsection

@extends('layout.master')
