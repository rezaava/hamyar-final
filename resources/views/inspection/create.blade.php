@section('css')
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/css/samples.css')}}">
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css')}}">
    <link rel="stylesheet" href="{{asset('panel/assets/plugins/bootstrap-select/bootstrap-select.min.css')}}">
@endsection
@section('content')
    <div class="page-titles"><h3>ثبت بازرسی جدید</h3></div>
    <div class="row">
        <div class="col-12">
            {{-- @include('panel.layout.alert') --}}
        </div>
    </div>
    <form action="/inspection/create" id="requestForm" method="post" enctype="multipart/form-data">
        {{csrf_field()}}
        <div class="row">

            <div class="col-md-3">
                <label for="" class='form-control-label'>نوع بازرسی<span
                            class='text-danger'>*</span></label>
                <div id="type">
                    <select class="form-control  text-center " required name="type">
                        <option value="" disabled selected>انتخاب کنید</option>
                        <option value="1">بازرسی در مبدا</option>
                        <option value="2">بازرسی در مقصد</option>
                        <option value="3">نامه پذیرش بانک</option>
                    </select>
                </div>
            </div>

            <div class='col-3'>
                <div class='form-group'>
                    <label for="editor" class='form-control-label'>شماره پرفورم</label><span
                            class='text-danger'>*</span>
                    <input type='text' name="perform" id="editor" required  class='form-control' >
                </div>
            </div>
            <div class='col-3'>
                <div class='form-group'>
                    <label for="editor" class='form-control-label'>شماره تعرفه</label><span
                            class='text-danger'>*</span>
                    <input type='text' name="fee" id="editor" required  class='form-control' >
                </div>
            </div>
            <div class='col-3'>
                <div class='form-group'>
                    <label for="editor" class='form-control-label'>شماره ثبت سفارش</label><span
                            class='text-danger'>*</span>
                    <input type='text' name="order" id="editor" required  class='form-control' >
                </div>
            </div>
            <div class='col-12'>
                <div class='form-group'>
                    <label for="editor" class='form-control-label'>شرح کالا</label><span
                            class='text-danger'>*</span>
                    <textarea type='text' name="description" id="editor" class='form-control' ></textarea>
                </div>
            </div>

            <div class='col-12 col-md-3'>
                <div class="form-group">
                    <label class="form-control-label">اینویس<span
                                class='text-danger'>*</span></label>
                    <input required type="file" class="form-control"  name="invoice_upload">
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class="form-group">
                    <label class="form-control-label">پکینگ<span
                                class='text-danger'>*</span></label>
                    <input required type="file" class="form-control" name="packing_upload">
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class="form-group">
                    <label class="form-control-label">پرفورم<span
                                class='text-danger'>*</span></label>
                    <input required type="file" class="form-control" name="perform_upload">
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class="form-group">
                    <label class="form-control-label">بارنامه<span
                                class='text-danger'>*</span></label>
                    <input required type="file" class="form-control" name="load_upload">
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class="form-group">
                    <label class="form-control-label">بیمه نامه<span
                                class='text-danger'>*</span></label>
                    <input required type="file" class="form-control" name="ins_upload">
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class="form-group">
                    <label class="form-control-label">گواهی از مبدا<span
                                class='text-danger'>*</span></label>
                    <input required type="file" class="form-control" name="source_upload">
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class="form-group">
                    <label class="form-control-label">ثبت سفارش<span
                                class='text-danger'>*</span></label>
                    <input required type="file" class="form-control" name="order_upload">
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class="form-group">
                    <label class="form-control-label">قبض انبار<span
                                class='text-danger'>*</span></label>
                    <input required type="file" class="form-control" name="save_upload">
                </div>
            </div>
        </div>
        <div class="row" style="margin-top: 5px; ">
            <div class="col-12 col-md-12 " style="">
                <button style="width:100%" class="btn btn-success" type="submit">ثبت</button>
            </div>
        </div>
    </form>
@endsection
<script>
    function settext(text, id) {
        var e = document.getElementById('text_area');
        e.value = text;
        var d = document.getElementById('subject_id');
        d.value = id;

    }
</script>
@extends('layout.master')
