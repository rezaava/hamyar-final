@section('css')
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/css/samples.css')}}">
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css')}}">
    <link rel="stylesheet" href="{{asset('panel/assets/plugins/bootstrap-select/bootstrap-select.min.css')}}">
@endsection
@section('content')
    <div class="page-titles"><h3> بازرسی </h3></div>
    <div class="row">
        <div class="col-12">
            {{-- @include('panel.layout.alert') --}}
        </div>
    </div>

    <div class="row">

        <div class="col-md-3">
            <label for="" class='form-control-label'>نوع بازرسی<span
                        class='text-danger'>*</span></label>
            <input disabled type='text' name="perform" id="editor" class='form-control'
                   value="{{$inspect->type_name}}">

        </div>

        <div class='col-3'>
            <div class='form-group'>
                <label for="editor" class='form-control-label'>شماره پرفورم</label>
                <input disabled type='text' name="perform" id="editor" class='form-control'
                       value="{{$inspect->perform}}">
            </div>
        </div>
        <div class='col-3'>
            <div class='form-group'>
                <label for="editor" class='form-control-label'>شماره تعرفه</label>
                <input type='text' name="fee" id="editor" class='form-control' value="{{$inspect->fee}}" disabled>
            </div>
        </div>
        <div class='col-3'>
            <div class='form-group'>
                <label for="editor" class='form-control-label'>شماره ثبت سفارش</label>
                <input type='text' name="order" id="editor" class='form-control' value="{{$inspect->order_num}}"
                       disabled>
            </div>
        </div>
        <div class='col-12'>
            <div class='form-group'>
                <label for="editor" class='form-control-label'>شرح کالا</label>
                <textarea type='text' name="description" id="editor" class='form-control'
                          disabled>{{$inspect->description}}</textarea>
            </div>
        </div>

        <div class='col-12 col-md-3'>
            <div class="form-group">
                <div class="row">

                    <label class="form-control-label">اینویس<span
                                class='text-danger'>*</span></label>
                </div>
                <a href="{{asset('file/inspection/invoice'.$inspect->invoice_upload)}}" download>
                    <button type="button" class="btn btn-success">دانلود اینویس</button>
                </a>
            </div>
        </div>
        <div class='col-12 col-md-3'>
            <div class="form-group">
                <div class="row">

                    <label class="form-control-label">پکینگ<span
                                class='text-danger'>*</span></label>
                </div>
                <a href="{{asset('file/inspection/packing'.$inspect->packing_upload)}}" download>
                    <button type="button" class="btn btn-success">دانلود پکینگ</button>
                </a>
            </div>
        </div>
        <div class='col-12 col-md-3'>
            <div class="form-group">
                <div class="row">

                    <label class="form-control-label">پرفورم<span
                                class='text-danger'>*</span></label>

                </div>
                <a href="{{asset('file/inspection/perform'.$inspect->perform_upload)}}" download>
                    <button type="button" class="btn btn-success">دانلود پرفورم</button>
                </a>
            </div>
        </div>
        <div class='col-12 col-md-3'>
            <div class="form-group">
                <div class="row">

                    <label class="form-control-label">بارنامه<span
                                class='text-danger'>*</span></label>
                </div>
                <a href="{{asset('file/inspection/load'.$inspect->load_upload)}}" download>
                    <button type="button" class="btn btn-success">دانلود بارنامه</button>
                </a>
            </div>
        </div>
        <div class='col-12 col-md-3'>
            <div class="form-group">
                <div class="row">

                    <label class="form-control-label">بیمه نامه<span
                                class='text-danger'>*</span></label>
                </div>
                <a href="{{asset('file/inspection/ins'.$inspect->ins_upload)}}" download>
                    <button type="button" class="btn btn-success">دانلود بیمه نامه</button>
                </a>
            </div>
        </div>
        <div class='col-12 col-md-3'>
            <div class="form-group">
                <div class="row">
                    <label class="form-control-label">گواهی از مبدا<span
                                class='text-danger'>*</span></label>
                </div>
                <a href="{{asset('file/inspection/source'.$inspect->source_upload)}}" download>
                    <button type="button" class="btn btn-success">دانلود گواهی از مبدا</button>
                </a>
            </div>
        </div>
        <div class='col-12 col-md-3'>
            <div class="form-group">
                <div class="row">

                    <label class="form-control-label">ثبت سفارش<span
                                class='text-danger'>*</span></label>
                </div>
                <a href="{{asset('file/inspection/order'.$inspect->order_upload)}}" download>
                    <button type="button" class="btn btn-success">دانلود ثبت سفارش</button>
                </a>
            </div>
        </div>
        <div class='col-12 col-md-3'>
            <div class="form-group">
                <div class="row">
                    <label class="form-control-label">قبض انبار<span
                                class='text-danger'>*</span></label>
                </div>
                <a href="{{asset('file/inspection/save'.$inspect->save_upload)}}" download>
                    <button type="button" class="btn btn-success">دانلود قبض انبار</button>
                </a>
            </div>
        </div>


        {{--@if(!$letter->answer_upload)--}}
        {{--<div class='col-12 col-md-6'>--}}
        {{--<div class="form-group">--}}
        {{--<label class="form-control-label">آپلود پاسخ<span--}}
        {{--class='text-danger'>*</span></label>--}}
        {{--<input v-validate="'required'" type="file" class="form-control" name="answer_upload">--}}
        {{--</div>--}}
        {{--</div>--}}
        {{--@else--}}
        {{--<div class="col-12 col-md-6">--}}
        {{--<label for="" class="form-control-label">پاسخ</label>--}}
        {{--<a href="{{$path}}{{$letter->answer_upload}}" download>--}}
        {{--<button type="button" class="btn btn-success">دانلود نامه</button>--}}
        {{--</a>--}}
        {{--</div>--}}
        {{--@endif--}}

    </div>

    <form action="/inspection/accept/{{$inspect->id}}" id="requestForm" method="post" enctype="multipart/form-data">
        {{csrf_field()}}
        @if($inspect->status=='1' || Laratrust::hasRole('admin|hamyar_admin'))
            <div class="row">
                <div class='col-3'>
                    <div class='form-group'>
                        <label for="editor" class='form-control-label'>شماره ic</label><span
                                class='text-danger'>*</span>
                        <input type='text' name="ic" id="editor" class='form-control' required
                               @if($inspect->status=='1' ) disabled value="{{$inspect->ic}}" @endif>
                    </div>
                </div>
                <div class='col-3'>
                    <div class='form-group'>
                        <label for="editor" class='form-control-label'>شماره فاکتور</label><span
                                class='text-danger'>*</span>
                        <input type='text' name="factor" id="editor" class='form-control' required
                               @if($inspect->status=='1' ) disabled value="{{$inspect->factor}}" @endif>

                    </div>
                </div>
                <div class='col-3'>
                    <div class='form-group'>
                        <label for="editor" class='form-control-label'>مبلغ واحد</label><span
                                class='text-danger'>*</span>
                        <input type='text' name="unit_price" id="editor" class='form-control' required
                               @if($inspect->status=='1' ) disabled value="{{$inspect->unit_price}}" @endif>

                    </div>
                </div>
                <div class='col-3'>
                    <div class='form-group'>
                        <label for="editor" class='form-control-label'>مبلغ عوارض و مالیات</label><span
                                class='text-danger'>*</span>
                        <input type='text' name="tax_price" id="editor" class='form-control' required
                               @if($inspect->status=='1' )disabled value="{{$inspect->tax_price}}" @endif>

                    </div>
                </div>
                <div class='col-3'>
                    <div class='form-group'>
                        <label for="editor" class='form-control-label'>جمع کل</label><span
                                class='text-danger'>*</span>
                        <input type='text' name="sum_price" id="editor" class='form-control' required
                               @if($inspect->status=='1' ) disabled value="{{$inspect->sum_price}}" @endif>

                    </div>
                </div>
                <div class='col-12 col-md-3'>
                    <div class="form-group">
                        <div class="row">
                        <label class="form-control-label">گواهی بازرسی<span
                                    class='text-danger'>*</span></label>
                        </div>
                        @if($inspect->status=='1' )
                            <a href="{{asset('file/inspection/certificate'.$inspect->certificate_upload)}}" download>
                                <button type="button" class="btn btn-success">دانلود </button>
                            </a>
                        @else
                            <input required type="file" class="form-control" name="certificate_upload">
                        @endif

                    </div>
                </div>
                <div class='col-12 col-md-3'>
                    <div class="form-group">
                        <div class="row">
                        <label class="form-control-label">فاکتور<span
                                    class='text-danger'>*</span></label>
                        </div>
                        @if($inspect->status=='1' )
                            <a href="{{asset('file/inspection/factor'.$inspect->factor_upload)}}" download>
                                <button type="button" class="btn btn-success">دانلود </button>
                            </a>
                        @else
                            <input required type="file" class="form-control" name="factor_upload">
                        @endif
                    </div>
                </div>
                <div class='col-12 col-md-3'>
                    <div class="form-group">
                        <div class="row">
                        <label class="form-control-label">تصویر بازرسی<span
                                    class='text-danger'>*</span></label>
                        </div>
                        @if($inspect->status=='1' )
                            <a href="{{asset('file/inspection/image'.$inspect->image_upload)}}" download>
                                <button type="button" class="btn btn-success">دانلود </button>
                            </a>
                        @else
                            <input required type="file" class="form-control" name="image_upload">
                        @endif
                    </div>
                </div>
            </div>

        @endif
        @if($inspect->status=='0' && Laratrust::hasRole('admin|hamyar_admin') )
        <div class="row" style="margin-top: 5px; ">
            <div class="col-12 col-md-12 " style="">
                <button style="width:100%" class="btn btn-success" type="submit">تائید</button>
            </div>
        </div>
            @endif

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
