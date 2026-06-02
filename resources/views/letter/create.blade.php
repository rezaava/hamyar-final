@section('css')
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/css/samples.css')}}">
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css')}}">
    <link rel="stylesheet" href="{{asset('panel/assets/plugins/bootstrap-select/bootstrap-select.min.css')}}">
@endsection
@section('content')
    <div class="page-titles"><h3>ثبت نامه جدید</h3></div>
    <div class="row">
        <div class="col-12">
            {{-- @include('panel.layout.alert') --}}
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            عنوان نامه
        </div>
    <div class="row">
        @foreach($subjects as $subject)
            <div class="col-md-3 " style="margin-bottom: 3px">
                <a href="/letter/create?type={{$subject->id}}" class="btn btn-primary col-12">{{$subject->name}}
                    {{--<button type="button" onclick="settext('{{$subject->text}}','{{$subject->id}}')" class="btn btn-primary col-12">{{$subject->name}}</button>--}}
                </a>
            </div>
        @endforeach
    </div>
    </div>
    @if(isset($subj))
        <h5 class="text-danger text-center">
            نامه خود را اپلود  یا متن نامه را تکمیل و ارسال کنید.
        </h5>
    <form action="/letter/create" id="importForm" method="post" enctype="multipart/form-data">
        {{csrf_field()}}
        <div class='col-12 col-md-3'>
            <div class="form-group">
                <label class="form-control-label">آپلود نامه</label>
                <input v-validate="'required'" type="file" class="form-control"
                       name="upload">
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="form-group">
                <label for="" class="form-control-label">کوتاژ </label>
                <input type="text" class="form-control"
                   name="kotaj"    >
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                متن نامه
            </div>
            <div class="row justify-content-center">
                <div class="col-md-10">
                <textarea id="text_area" class="form-control" style="height: 300px"
                          name="text"   >{{$subj->text}}</textarea>
                    <input id="subject_id" name="subject_id" hidden required value="{{$subj->id}}">
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <button type="submit" class="btn btn-success col-6">ارسال</button>
        </div>
    </form>
    @endif
@endsection
{{--<script>--}}
    {{--function settext(text,id) {--}}

        {{--var e= document.getElementById('text_area');--}}
         {{--e.value=text.replace(/\n\r?/g, "<br />");--}}

        {{--var d= document.getElementById('subject_id');--}}
        {{--d.value=id;--}}
    {{--}--}}
{{--</script>--}}
@extends('layout.master')
