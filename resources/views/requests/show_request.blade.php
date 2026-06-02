@extends('layout.master')
@section('content')
    <div class="page-titles">اطلاعات درخواست</div>
    <div class="row">
        <div class="col-12">
{{--            @include('panel.layout.alert')--}}
        </div>
    </div>
    <div class="card">
        <div class="card-header">اطلاعات پکینگ</div>
        <div class="card-body">
                       @if($factory->type == 2)
                <?php $i = 1; ?>
                @foreach ($packs as $pack)
                    <h3>پکینگ شماره {{ $i }}</h3>
                    <hr>
                    <div class="row">
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">سایز</label>
                                <input type="text" class="form-control" value="{{ $pack->size }}" disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">  وزن</label>
                                <input type="text" class="form-control" value="{{ $pack->vazen }}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">   قطر</label>
                                <input type="text" class="form-control" value="{{ $pack->gotre }}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">ارزش افزوده </label>
                                <input type="text" class="form-control" value="{{ $pack->value_added}}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-7">
                            <div class="form-group">
                                <label for="" class="form-control-label">توضیحات</label>
                                <textarea class="form-control" disabled="disabled">{{ $pack->description }}</textarea>
                            </div>
                        </div>
                    </div>
        </div>
                    <?php $i++; ?>
                @endforeach
            @else
                <?php $i = 1; ?>
                @foreach ($packs as $pack)
                    <h3>پکینگ شماره {{ $i }}</h3>
                    <hr>
                    <div class="row">
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">اندازه</label>
                                <input type="text" class="form-control" value="{{ $pack->size }}" disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">تعداد پالت ها</label>
                                <input type="text" class="form-control" value="{{ $pack->pallet_count }}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">تعداد کارتن ها در هر پالت</label>
                                <input type="text" class="form-control" value="{{ $pack->carton_in_pallet_count }}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">تعداد کاشی در هر کارتن</label>
                                <input type="text" class="form-control" value="{{ $pack->tile_in_carton_count }}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">وزن هر کارتن</label>
                                <input type="text" class="form-control" value="{{ $pack->carton_weight }}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">متر مربع در هر کارتن</label>
                                <input type="text" class="form-control" value="{{ $pack->carton_sqmeter }}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">کارتن ها</label>
                                <input type="text" class="form-control" value="{{ $pack->carton_count }}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">متراژ کل</label>
                                <input type="text" class="form-control" value="{{ $pack->sqm_count }}" disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">قیمت واحد</label>
                                <input type="text" class="form-control" value="{{ $pack->unit_price }}" disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">قیمت مجموع</label>
                                <input type="text" class="form-control" value="{{ $pack->total_price }}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">وزن خالص</label>
                                <input type="text" class="form-control" value="{{ $pack->net_weight }}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="" class="form-control-label">وزن ناخالص</label>
                                <input type="text" class="form-control" value="{{ $pack->gross_weight }}"
                                    disabled="disabled">
                            </div>
                        </div>
                        <div class="col-7">
                            <div class="form-group">
                                <label for="" class="form-control-label">توضیحات</label>
                                <textarea class="form-control" disabled="disabled">{{ $pack->description }}</textarea>
                            </div>
                        </div>
                        <div class="col-5">
                            <div class="form-group">
                                <label for="" class="form-control-label">حواله</label>
                                <textarea class="form-control" disabled="disabled">{{ $pack->havale }}</textarea>
                            </div>
                        </div>
                        <div class="col-5">
                            <div class="form-group">
                                <label for="" class="form-control-label">شماره محموله</label>
                                <input type="text" class="form-control" value="{{ $pack->mahmole }}"
                                    disabled="disabled">
                            </div>
                        </div>
                    </div>
                    <?php $i++; ?>
                @endforeach
            @endif
        </div>
    </div>
    <div class="card">
        <div class="card-header">اطلاعات رانندگان</div>
        <div class="card-body">
            <?php $i = 1; ?>
            @foreach($drivers as $driver)
                <h3>راننده شماره {{$i}}</h3>
                <hr>
                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">شماره ماشین</label>
                            <input type="text" class="form-control" value="{{$driver->car_number}}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">کد ملی راننده</label>
                            <input type="text" class="form-control" value="{{$driver->meli_code}}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">نام راننده</label>
                            <input type="text" class="form-control" value="{{$driver->name}}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">شماره موبایل</label>
                            <input type="text" class="form-control" value="{{$driver->phone_number}}"
                                   disabled="disabled">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">نوع تریلی</label>
                            <input type="text" class="form-control" value="{{$driver->trailer_type}}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">تعداد پالت</label>
                            <input type="text" class="form-control" value="{{$driver->pallet_count}}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">شماره ترانزیت</label>
                            <input type="text" class="form-control" value="{{$driver->transit}}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">وزن خالی قبض باسکول</label>
                            <input type="text" class="form-control" value="{{$driver->null_weight}}"
                                   disabled="disabled">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">وزن پر قبض باسکول</label>
                            <input type="text" class="form-control" value="{{$driver->full_weight}}"
                                   disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                    
                    
                    
                      @if(file_exists('file/requests/baskol/'.$driver->ghabzebaskol_name))
                        
                        <a href="{{asset('http://dl.hamyartarkhis.com/file/requests/baskol/'.$driver->ghabzebaskol_name)}}" download target="blank"><button class="btn btn-success">
                            دانلود قبض باسکول
                            1
                            </button></a>
                        @else
                      
                      
                      
                        <a href="{{asset('http://dl.hamyartarkhis.com/file/requests/baskol/'.$driver->ghabzebaskol_name)}}" download target="blank"><button class="btn btn-success">دانلود قبض باسکول</button></a
                        
                        >
                                                @endif

                    </div>
                </div>
                <?php $i++; ?>
            @endforeach
            <div class="card">
                <div class="card-header">تکمیل اطلاعات</div>
                <div class="card-body">
                    <form action="{{Route('request.verified_reqstore')}}" method="post" enctype="multipart/form-data">
                        {{csrf_field()}}
                        <input type="hidden" name="request_id" value="{{$eRequest->id}}" id="request_id">
                        <div class="row">
                            <div class="col-12 col-md-3">
                                <div class="form-group">
                                    <label for="" class="form-control-label">شماره کوتاژ</label>
                                    <input type="text" disabled class="form-control" name="kotaj_number"
                                           value="{{$eRequest->kotaj_number}}">
                                </div>
                                <div class="form-group">
                                    <label for="" class="form-control-label">شماره محموله</label>
                                    <input type="text" disabled class="form-control" name="mahmole"
                                           value="{{$eRequest->mahmole}}">
                                </div>
                                <div class="form-group">
                                    <label for="" class="form-control-label">وضعیت</label>
                                    <select disabled class="form-control" name="status">
                                        <option value="100"  selected>وضعیت را مشخص کنید</option>
                                        <option @if($eRequest->final_status == 1) selected @endif value="1">ابطال</option>
                                        <option @if($eRequest->final_status == 2) selected @endif value="2">وصول</option>
                                        <option @if($eRequest->final_status == 3) selected @endif value="3">عدم وصول</option>
                                                                                <option @if($eRequest->final_status == 4) selected @endif value="4">درب خروج</option>
                                        <option @if($eRequest->final_status == 5) selected @endif value="5">درب خروج وصول(دور اظهاری)</option>

                                    </select>
                                </div>
                            </div>
                            @php
                            $format = substr($eRequest->bijak_upload,-3);
                            @endphp
                            <div class="col-12 col-md-3">
                                <label for="" class="form-control-label">بیجک</label>
                              

                                @if(file_exists('file/requests/'.$eRequest->bijak_upload))
                                                      
                                                  <a href="{{'/file/requests/'.$eRequest->bijak_upload}}" download>  
                                                   @if($format == "jpg" || $format == "peg" || $format == "png")
                                        <img height="100%" width="100%" src="{{'/file/requests/'.$eRequest->bijak_upload}}">
                                    @else
                                        <button type="button" class="btn btn-success">دانلود بیجک</button>
                                    @endif
                        
@else
                                <a href="{{'http://dl.hamyartarkhis.com/file/requests/'.$eRequest->bijak_upload}}" download>
                                     @if($format == "jpg" || $format == "peg" || $format == "png")
                                        <img height="100%" width="100%" src="{{'http://dl.hamyartarkhis.com/file/requests/'.$eRequest->bijak_upload}}">
                                    @else
                                        <button type="button" class="btn btn-success">دانلود بیجک</button>
                                    @endif
     @endif
                                



                                </a>
                            </div>
                            @php
                                $format = substr($eRequest->bijak_upload,-3);
                            @endphp
                            <div class="col-12 col-md-3">
                                <div class="form-group">
                                    <label for="" class="form-control-label">اظهارنامه</label>
                                  
                                    
                                    @if(file_exists('file/requests/'.$eRequest->declaration_upload))
                                                                      
                                    <a href="{{'/file/requests/'.$eRequest->declaration_upload}}" download>  
                                                      @if($format == "jpg" || $format == "peg" || $format == "png")
                                            <img height="100%" width="100%" src="{{'/file/requests/'.$eRequest->declaration_upload}}">
                                        @else
                                            <button type="button" class="btn btn-success">دانلود اظهارنامه</button>
                                        @endif
                                                     @else
                                                     
                                    <a href="{{'http://dl.hamyartarkhis.com/file/requests/'.$eRequest->declaration_upload}}" download>
 @if($format == "jpg" || $format == "peg" || $format == "png")
                                            <img height="100%" width="100%" src="{{'http://dl.hamyartarkhis.com/file/requests/'.$eRequest->declaration_upload}}">
                                        @else
                                            <button type="button" class="btn btn-success">دانلود اظهارنامه</button>
                                        @endif
@endif
                                        @if($format == "jpg" || $format == "peg" || $format == "png")
                                            <img height="100%" width="100%" src="{{'http://dl.hamyartarkhis.com/file/requests/'.$eRequest->declaration_upload}}">
                                        @else
                                            <button type="button" class="btn btn-success">دانلود اظهارنامه</button>
                                        @endif



                                    </a>
                                </div>
                            </div>
                            @php
                                $format = substr($eRequest->bijak_upload,-3);
                            @endphp
                            <div class="col-12 col-md-3">
                                @if($eRequest->factor_upload)
                                <label for="" class="form-control-label">فاکتور</label>
                                <a href="{{'http://dl.hamyartarkhis.com/file/requests/factor/'.$eRequest->factor_upload}}" download>
                                    @if($format == "jpg" || $format == "peg" || $format == "png")
                                        <img height="100%" width="100%" src="{{'http://dl.hamyartarkhis.com/file/requests/factor/'.$eRequest->factor_upload}}">
                                    @else
                                        <button type="button" class="btn btn-success">دانلود فاکتور</button>
                                    @endif
                                </a>
                                @endif
                            </div>







                              <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="requester_name" class="form-control-label ml-1">نام نام
                                                    خانوادگی صاحب کالا </label>
                                                <input type="text" class="form-control"
                                                    name="" disabled id="requester_name"
                                                    value="{{$eRequest->owner_name}} {{$eRequest->owner_family}}"
                                                    >
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="requester_name" class="form-control-label ml-1">موبایل صاحب
                                                    کالا </label>
                                                <input type="text" class="form-control" disabled
                                                    name=""
                                                    value="{{$eRequest->owner_mobile}} "
                                                    >
                                            </div>
                                        </div>












                        </div>
                    </form>
                </div>
            </div>
                    <div class="card">
                        <div class="card-body">
                            <form action="" method="post" enctype="multipart/form-data">
                                {{csrf_field()}}
                                <input type="hidden" name="request_id" value="{{$eRequest->id}}" id="request_id">
                                <div class="row">
                                    <div class="col-12 col-md-3">
                                    </div>
                                    <div class="col-12 col-md-3">
                                        @if($eRequest->certification_upload != null)
                                        <label for="" class="form-control-label">گواهی از مبدا</label>
                                            <a href="{{'http://dl.hamyartarkhis.com/file/requests/certification/'.$eRequest->certification_upload}}" download>
                                            @if($format == "jpg" || $format == "peg" || $format == "png")
                                                <img height="100%" width="100%" src="{{'http://dl.hamyartarkhis.com/file/requests/certification/'.$eRequest->certification_upload}}">
                                            @else
                                                    <button type="button" class="btn btn-success">دانلود گواهی از مبدا</button>
                                            @endif
                                            </a>
                                        @endif
                                    </div>
                                    {{--<div class="col-12 col-md-3">--}}
                                        {{--<div class="form-group">--}}
                                            {{--@if($eRequest->coordinate_upload != null)--}}
                                            {{--<label for="" class="form-control-label">نامه هماهنگی</label>--}}
                                            {{--<a href="{{'http://dl.hamyartarkhis.com/file/requests/coordinate/'.$eRequest->coordinate_upload}}" download>--}}
                                                {{--@if($format == "jpg" || $format == "peg" || $format == "png")--}}
                                                    {{--<img height="100%" width="100%" src="{{'http://dl.hamyartarkhis.com/file/requests/coordinate/'.$eRequest->coordinate_upload}}">--}}
                                                {{--@else--}}
                                                    {{--<button type="button" class="btn btn-success">دانلود نامه هماهنگی</button>--}}
                                                {{--@endif--}}
                                            {{--</a>--}}
                                            {{--@endif--}}
                                        {{--</div>--}}
                                    {{--</div>--}}
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            @if($eRequest->tranship_upload != null)
                                            <label for="" class="form-control-label">نامه ترانشیپ</label>
                                            <a href="{{'http://dl.hamyartarkhis.com/file/requests/tranship/'.$eRequest->tranship_upload}}" download>
                                                @if($format == "jpg" || $format == "peg" || $format == "png")
                                                    <img height="100%" width="100%" src="{{'http://dl.hamyartarkhis.com/file/requests/tranship/'.$eRequest->tranship_upload}}"></a>
                                                @else
                                                    <button type="button" class="btn btn-success">دانلود نامه ترانشیپ</button>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3"></div>
                                    @if(!Auth::user()->hasRole("admin") && !Auth::user()->hasRole("hamyar_admin"))
                                    <div class="col-12 col-md-12">
                                        <div class="card-header">جریمه</div>
                                    </div>
                                    <br><br><br>
                                    <div class="col-12 col-md-3"></div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">مبلغ (ریال)</label>
                                            <input value="{{$eRequest->penalty_price}}" disabled type="text" class="form-control" name="penalty_price">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">بابت</label>
                                            <input value="{{$eRequest->penalty_reason}}" disabled type="text" class="form-control" name="penalty_reason">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                    </div>
                                        <div class="col-12 col-md-12">
                                            <div class="card-header">نامه هماهنگی</div>
                                        </div>
                                        <br><br><br>
                                        <div class="col-12 col-md-3">
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                @if($eRequest->coordinate_upload != null)
                                                    <label for="" class="form-control-label">نامه هماهنگی</label>
                                                    <a href="{{'http://dl.hamyartarkhis.com/file/requests/coordinate/'.$eRequest->coordinate_upload}}" download>
                                                        @if($format == "jpg" || $format == "peg" || $format == "png")
                                                            <img height="100%" width="100%" src="{{'http://dl.hamyartarkhis.com/file/requests/coordinate/'.$eRequest->coordinate_upload}}">
                                                        @else
                                                            <button type="button" class="btn btn-success">دانلود نامه هماهنگی</button>
                                                        @endif
                                                    </a>
                                                @else
                                                    {{--<div class="col-12 col-md-3">--}}
                                                    <div class="form-group">
                                                        <label for="" class="form-control-label">نامه هماهنگی</label>
                                                        <input type="file" class="form-control" name="coordinate_upload">
                                                    </div>
                                                    {{--</div>--}}
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="" class="form-control-label">شناسه نامه</label>
                                                <input value="{{$eRequest->shenase_nameh}}" type="text" class="form-control" name="shenase_nameh">
                                            </div>
                                        </div>
                                    <div class="col-12 col-md-3">
                                    </div>
                                    <div class="col-12 col-md-12">
                                        <div class="card-header">ورود از محل موقت</div>
                                    </div>
                                    <br><br><br>
                                    <div class="col-12 col-md-3"></div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">شماره کوتاژ واردات</label>
                                            <input value="{{$eRequest->temp_kotaj_number}}" disabled type="text" class="form-control" name="temp_kotaj_number">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">تاریخ</label>
                                            <input value="{{$eRequest->temp_date}}" disabled type="text" class="form-control" name="temp_date">
                                        </div>
                                    </div>
                                        @if(!Auth::user()->hasRole( "admin") && !Auth::user()->hasRole( "clearance") && $eRequest->status == 3)
                                    <div class="col-12 col-md-12">
                                        <div class="card-header">رد درخواست</div>
                                    </div>
                                    <br><br><br>
                                    <div class="col-12 col-md-12">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">توضیح رد درخواست</label>
                                            <textarea disabled type="text" class="form-control" name="dec_description">{{$eRequest->dec_description}}</textarea>
                                        </div>
                                    </div>
                                    @endif
                                    @endif
                                    <a href="/request/{{$eRequest->id}}/excel"><button class="btn btn-success" type="button">دانلود پکینگ لیست</button></a>
                                    <a href="/invoice/{{$eRequest->id}}/excel"><button class="btn btn-danger" type="button">دانلود Invoice</button></a>
                                    @if(!Auth::user()->hasRole("admin") && !Auth::user()->hasRole("hamyar_admin"))
                                    <a href="/request/{{$eRequest->id}}/verify"><button class="btn btn-info" type="button">اصلاحیه</button></a>
                                    @endif
                                    @if(!Auth::user()->hasRole( "admin") && !Auth::user()->hasRole( "clearance") && $eRequest->status == 3)
                                    <a href="/request/accept/cancel/{{$eRequest->id}}"><button style="margin-right: 3px" class="btn btn-danger" type="button">حذف درخواست</button></a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                @if(!Auth::user()->hasRole( "admin") && !Auth::user()->hasRole( "clearance"))
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-3">

                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                @if(Auth::user()->hasRole( "admin") || Auth::user()->hasRole( "hamyar_admin"))
                    <div class="card">
                        <div class="card-body">
                            <form id="confireForm" action="{{Route('request.verified_reqstore')}}" method="post" enctype="multipart/form-data">
                                {{csrf_field()}}
                                <input type="hidden" name="request_id" value="{{$eRequest->id}}" id="request_id">



                                <div class="row">
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">وضعیت</label>
                                            <select class="form-control" name="status">
                                                <option value="100" selected>وضعیت را مشخص کنید</option>
                                             <option @if($eRequest->final_status == 1) selected @endif value="1">ابطال</option>
                                            <option @if($eRequest->final_status == 2) selected @endif value="2">وصول</option>
                                            <option @if($eRequest->final_status == 3) selected @endif value="3">عدم وصول</option>
                                            <option @if($eRequest->final_status == 4) selected @endif value="4">درب خروج</option>
                                            <option @if($eRequest->final_status == 5) selected @endif value="5">درب خروج وصول(دور اظهاری)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">آپلود گواهی از مبدا</label>
                                            <input type="file" class="form-control" name="certification_upload">
                                        </div>
                                    </div>
                                    {{--<div class="col-12 col-md-3">--}}
                                        {{--<div class="form-group">--}}
                                            {{--<label for="" class="form-control-label">آپلود نامه هماهنگی</label>--}}
                                            {{--<input type="file" class="form-control" name="coordinate_upload">--}}
                                        {{--</div>--}}
                                    {{--</div>--}}
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">آپلود نامه ترانشیپ</label>
                                            <input type="file" class="form-control" name="tranship_upload">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3"></div>
                                    <div class="col-12 col-md-12">
                                        <div class="card-header"> </div>
                                        {{--<div class="card-header">جریمه</div>--}}
                                    </div>
                                    <br><br><br>
                                    <div class="col-12 col-md-3"></div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">مبلغ (ریال) : {{$eRequest->penalty_price}}</label>
                                        <input v-validate="penaltyPriceRule" id="penalty_price" type="text" class="form-control" value="" v-model="penalty_price" name="penalty_price">
                                            <small>@{{ errors.first('penalty_price') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">بابت : {{$eRequest->penalty_reason}}</label>
                                            <input v-model="penalty_reason" v-validate="penaltyReasonRule" type="text" class="form-control" name="penalty_reason" value="">
                                            <small>@{{ errors.first('penalty_reason') }}</small>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">تاریخ : {{$eRequest->date}}</label>
                                            <input type="text" class="form-control" name="penaltydate" value="">
                                            <small>@{{ errors.first('date') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">شناسه : {{$eRequest->pay_id}}</label>
                                            <input type="text" class="form-control" name="penaltypayid" value="">
                                            <small>@{{ errors.first('pay_id') }}</small>
                                        </div>
                                    </div>




                                    <div class="col-12 col-md-3">
                                    </div>
                                    <div class="col-12 col-md-12">
                                        <div class="card-header">نامه هماهنگی</div>
                                    </div>
                                    <br><br><br>
                                    <div class="col-12 col-md-3">
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            @if($eRequest->coordinate_upload != null)
                                                <label for="" class="form-control-label">نامه هماهنگی</label>
                                                <a href="{{'http://dl.hamyartarkhis.com/file/requests/coordinate/'.$eRequest->coordinate_upload}}" download>
                                                    @if($format == "jpg" || $format == "peg" || $format == "png")
                                                        <img height="100%" width="100%" src="{{'http://dl.hamyartarkhis.com/file/requests/coordinate/'.$eRequest->coordinate_upload}}">
                                                    @else
                                                        <button type="button" class="btn btn-success">دانلود نامه هماهنگی</button>
                                                    @endif
                                                </a>
                                            @else
                                                {{--<div class="col-12 col-md-3">--}}
                                                    <div class="form-group">
                                                        <label for="" class="form-control-label">نامه هماهنگی</label>
                                                        <input type="file" class="form-control" name="coordinate_upload">
                                                    </div>
                                                {{--</div>--}}
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">شناسه نامه</label>
                                            <input value="{{$eRequest->shenase_nameh}}" type="text" class="form-control" name="shenase_nameh">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                    </div>
                                    <div class="col-12 col-md-12">
                                        <div class="card-header">ورود از محل موقت</div>
                                    </div>
                                    <br><br><br>
                                    <div class="col-12 col-md-3"></div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">شماره کوتاژ واردات : {{$eRequest->temp_kotaj_number}}</label>
                                            <input v-model="temp_kotaj_number" v-validate="tempKotajNumberRule" type="text" class="form-control" name="temp_kotaj_number" value="">
                                            <small>@{{ errors.first('temp_kotaj_number') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="" class="form-control-label">تاریخ : {{$eRequest->temp_date}}</label>
                                            <input v-model="temp_date" v-validate="tempDateRule" type="text" class="form-control" name="temp_date" value="">
                                            <small>@{{ errors.first('temp_date') }}</small>
                                        </div>
                                    </div>
                                </div>




                                <hr>
                                <button @click="checkconfiremedForm($event)" name="submitName" value="store" class="btn btn-success" type="submit">ذخیره</button>
                            </form>
                        </div>
                    </div>
            @endif
        </div>
    </div>
@endsection
