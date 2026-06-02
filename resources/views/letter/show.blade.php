@section('content')
    <div class="page-titles">نامه نگاری</div>
    <div class="row">
        <div class="col-12">
            {{-- @include('panel.layout.alert') --}}
        </div>
    </div>
    <div class="row">
    <div class="card">
        <div class="card-body">
            <form action="/letter/accept/{{$letter->id}}" id="requestForm" method="post" enctype="multipart/form-data">
                {{csrf_field()}}
                <div class="row">

                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">شماره </label>
                            <input type="text" class="form-control" value="{{ $letter->id }}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">کوتاژ </label>
                            <input type="text" class="form-control" value="{{ $letter->kotaj }}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">تاریخ </label>
                            <input type="text" class="form-control" value="{{ $letter->jalalicreatedat }}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">کارخانه</label>
                            <input type="text" class="form-control" value="{{ $letter->factoryname }}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">موضوع </label>
                            <input type="text" class="form-control" value="{{ $letter->subjectname }}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="row">
                        <label for="" class="form-control-label">نامه</label>
                        </div>

                        @if(! $letter->upload)
                        <a href="/letter/merge/{{$letter->id}}" class="btn btn-success">
                            دانلود نوشته شده
                        </a>
                        @else
                            <a class="btn btn-success" href="{{'http://dl.hamyartarkhis.com/file/letter/'.$letter->upload}}" download>دانلود اپلود شده</a>

                            @endif
                    @if(!$manager->header_upload)
                         <span style="color: red"> سربرگ وجود ندارد</span>

                        @endif

                    </div>
{{--                    @if(Laratrust::hasRole('admin|hamyar_admin'))--}}
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">شناسه نامه </label>
                                <input type="text" class="form-control" value="{{ $letter->letter_id }}"
                                       name="letter_id">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">مبلغ جریمه </label>
                                <input type="text" class="form-control" value="{{ $letter->penalty }}"
                                       name="penalty">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">شناسه پرداخت </label>
                                <input type="text" class="form-control" value="{{ $letter->pardakht_id }}"
                                       name="pardakht_id">
                            </div>
                        </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">وضعیت </label>
                            <select name="vaziat" id="" >
                                <option value="1" >در حال بررسی</option>
                                <option value="2" @if($letter->vaziat==2)selected @endif>دریافت شناسه</option>
                                <option value="3" @if($letter->vaziat==3)selected @endif>در صف پرداخت</option>
                                <option value="4" @if($letter->vaziat==4)selected @endif>در صف گمرک</option>
                                <option value="5" @if($letter->vaziat==5)selected @endif>اتمام فرایند</option>
                            </select>
                        </div>
                    </div>

                        @if(!$letter->answer_upload)
                            <div class='col-12 col-md-3'>
                                <div class="form-group">
                                    <label class="form-control-label">آپلود پاسخ<span
                                            class='text-danger'>*</span></label>
                                    <input v-validate="'required'" type="file" class="form-control"
                                           name="answer_upload">
                                </div>
                            </div>
                        @else
                            <div class="col-12 col-md-3">
                                <div class="row">
                                    <label for="" class="form-control-label">پاسخ</label>
                                </div>
                                <a href="{{$path}}{{$letter->answer_upload}}" download>
                                    <button type="button" class="btn btn-success">دانلود نامه</button>
                                </a>
                            </div>
                        @endif
                        @if(!$letter->jarime_upload)
                            <div class='col-12 col-md-3'>
                                <div class="form-group">
                                    <label class="form-control-label">آپلود فیش جریمه<span
                                            class='text-danger'>*</span></label>
                                    <input v-validate="'required'" type="file" class="form-control"
                                           name="jarime_upload">
                                </div>
                            </div>
                        @else
                            <div class="col-12 col-md-3">
                                <div class="row">
                                    <label for="" class="form-control-label">فیش جریمه</label>
                                </div>
                                <a href="{{$path}}{{$letter->jarime_upload}}" download>
                                    <button type="button" class="btn btn-success">دانلود فیش جریمه</button>
                                </a>
                            </div>
                        @endif
                </div>
                <div class="col-12 col-md-6">
                    <div class="form-group">
                        <label for="" class="form-control-label">توضیح</label>
                        <textarea name="description" >{{$letter->description}}</textarea>
                    </div>
                </div>
                @if(Laratrust::hasRole('admin|hamyar_admin'))
                 @if($letter->status=='0')
                    <div class="row" style="margin-top: 5px; ">
                        <div class="col-12 col-md-12 " style="">
                            <button style="width:100%" class="btn btn-success" type="submit">ذخیره</button>
                        </div>
                    </div>

                        <div class="row" style="margin-top: 5px; ">
                            <div class="col-12 col-md-12 " style="">
                                <a href="/letter/final-accept/{{$letter->id}}" style="width:100%" class="btn btn-primary" type="submit">تائید</a>
                            </div>
                        </div>
                 @endif
                @endif
            </form>
        </div>
        </div>
@endsection
@extends('layout.master')
