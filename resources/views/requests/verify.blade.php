@section('css')
    <link rel="stylesheet" href="{{ asset('panel/ckeditor/samples/css/samples.css') }}">
    <link rel="stylesheet" href="{{ asset('panel/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css') }}">
    <link rel="stylesheet" href="{{ asset('panel/assets/plugins/bootstrap-select/bootstrap-select.min.css') }}">
@endsection
@section('content')
    <div class="page-titles">
        <h3>تایید درخواست</h3>
    </div>
    <div class="row">

    </div>
    <div class="card" id="request">
        <div class="card-header">اطلاعات پکینگ لیست</div>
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
            <?php $i = 1; ?>
            <hr>
            @foreach ($drivers as $driver)
                <h3>راننده شماره {{ $i }}</h3>
                <hr>
                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">شماره ماشین</label>
                            <input type="text" class="form-control" value="{{ $driver->car_number }}"
                                disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">کد ملی راننده</label>
                            <input type="text" class="form-control" value="{{ $driver->meli_code }}"
                                disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">نام راننده</label>
                            <input type="text" class="form-control" value="{{ $driver->name }}" disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">شماره موبایل</label>
                            <input type="text" class="form-control" value="{{ $driver->phone_number }}"
                                disabled="disabled">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">نوع تریلی</label>
                            <input type="text" class="form-control" value="{{ $driver->trailer_type }}"
                                disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">تعداد پالت</label>
                            <input type="text" class="form-control" value="{{ $driver->pallet_count }}"
                                disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">شماره ترانزیت</label>
                            <input type="text" class="form-control" value="{{ $driver->transit }}"
                                disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">وزن خالی قبض باسکول</label>
                            <input type="text" class="form-control" value="{{ $driver->null_weight }}"
                                disabled="disabled">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="" class="form-control-label">وزن پر قبض باسکول</label>
                            <input type="text" class="form-control" value="{{ $driver->full_weight }}"
                                disabled="disabled">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">

                        @if (file_exists($driver->ghabzebaskol_name))
                            <a href="{{ asset($driver->ghabzebaskol_name) }}" download target="blank"><button
                                    class="btn btn-success">
                                    دانلود قبض باسکول
                                    1
                                </button></a>
                        @else
                            <a href="{{ asset('http://dl.hamyartarkhis.com/file/requests/baskol/' . $driver->ghabzebaskol_name) }}"
                                target="_blank"
                                @if ($driver->seen == 0) class="btn btn-success"
                               @else
                               class="btn btn-outline-primary" @endif
                                type="button">دانلود قبض باسکول</a>
                        @endif
                        {{-- <a href="{{asset('file/requests/baskol/'.$driver->ghabzebaskol_name)}}"><button class="btn btn-success" type="button">دانلود قبض باسکول</button></a> --}}
                        {{-- <a href="{{ asset($driver->ghabzebaskol_name) }}" target="_blank"
                            @if ($driver->seen == 0) class="btn btn-success"
                               @else
                               class="btn btn-outline-primary" @endif
                            type="button">دانلود قبض باسکول</a> --}}
                        {{-- <a href="/baskol/{{ $driver->id }}/{{ $driver->file_name }}" target="_blank"
                            @if ($driver->seen == 0) class="btn btn-success"
                               @else
                               class="btn btn-outline-primary" @endif
                            type="button">دانلود قبض باسکول</a> --}}

                    </div>
                </div>
                <?php $i++; ?>
            @endforeach
            @if ($myRole->name == 'admin' || $myRole->name == 'hamyar_admin')
                {{-- <hr> --}}
                {{-- <h4>اطلاعات درخواست</h4> --}}
                {{-- <hr> --}}
                {{-- <div class="row"> --}}
                {{-- <div class="col-12 col-md-3"> --}}
                {{-- <div class="form-group"> --}}
                {{-- <label for="" class="form-control-label">شماره کوتاژ</label> --}}
                {{-- <input type="text" class="form-control" value="{{$eRequest->kotaj_number}}" --}}
                {{-- disabled="disabled"> --}}
                {{-- </div> --}}
                {{-- </div> --}}
                {{-- </div> --}}

                <div class="card">
                    <div class="card-header">تکمیل اطلاعات</div>
                    <div class="card-body">
                        <form action="{{ Route('request.verified_reqstore') }}" method="post"
                            enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <input type="hidden" name="request_id" value="{{ $eRequest->id }}" id="request_id">
                            <div class="row">
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label"><span style="color: red"> *
                                            </span>شماره کوتاژ</label>
                                        <input type="text" class="form-control" name="kotaj_number"
                                            value="{{ $eRequest->kotaj_number }}">
                                        @error('kotaj_number')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">شماره محموله</label>
                                        <input type="text" class="form-control" name="mahmole"
                                            value="{{ $eRequest->mahmole }}">
                                        @error('mahmole')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                {{--                    new --}}
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">کد گمرک خروجی</label>
                                        <input type="text" class="form-control" name="gomrok_khoroji"
                                            value="{{ $eRequest->gomrok_khoroji }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">نرخ ارز</label>
                                        <input type="text" class="form-control" name="arz"
                                            value="{{ $eRequest->arz }}">
                                    </div>
                                </div>

                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">ارزش قلم کالا</label>
                                        <input type="text" class="form-control" name="arzesh_ghalam"
                                            value="{{ $eRequest->arzesh_ghalam }}">
                                    </div>
                                </div>


                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">ارزش گمرکی قلم کالا</label>
                                        <input type="text" class="form-control" name="arzesh_gomroki"
                                            value="{{ $eRequest->arzesh_gomroki }}">
                                    </div>
                                </div>



                                {{--                    end new --}}
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label"><span style="color: red"> *
                                            </span>آپلود بیجک</label>
                                        <input type="file" class="form-control" name="bijak_upload">
                                        @error('bijak_upload')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                        @if ($eRequest->bijak_upload)
                                            <small>ذخیره شده</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label"><span style="color: red"> *
                                            </span>آپلود اظهارنامه</label>
                                        <input type="file" class="form-control" name="declaration_upload">
                                        @error('declaration_upload')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                        @if ($eRequest->declaration_upload)
                                            <small>ذخیره شده</small>
                                        @endif
                                    </div>
                                </div>
                                {{-- <div class="col-12 col-md-3"> --}}
                                {{-- <div class="form-group"> --}}
                                {{-- <label for="" class="form-control-label">آپلود اظهارنامه</label> --}}
                                {{-- <input type="file" class="form-control" name="declaration_upload"> --}}
                                {{-- </div> --}}
                                {{-- </div> --}}
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">آپلود گواهی از مبدا</label>
                                        <input type="file" class="form-control" name="certification_upload">
                                        @if ($eRequest->certification_upload)
                                            <small>ذخیره شده</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">آپلود نامه هماهنگی</label>
                                        <input type="file" class="form-control" name="coordinate_upload">
                                        @if ($eRequest->coordinate_upload)
                                            <small>ذخیره شده</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">آپلود نامه ترانشیپ</label>
                                        <input type="file" class="form-control" name="tranship_upload">
                                        @if ($eRequest->tranship_upload)
                                            <small>ذخیره شده</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">وضعیت</label>
                                        <select class="form-control" name="status">
                                            <option value="0" selected>وضعیت را مشخص کنید</option>
                                            <option @if ($eRequest->final_status == 1) selected @endif value="1">ابطال
                                            </option>
                                            <option @if ($eRequest->final_status == 2) selected @endif value="2">وصول
                                            </option>
                                            <option @if ($eRequest->final_status == 3) selected @endif value="3">عدم
                                                وصول</option>
                                            <option @if ($eRequest->final_status == 4) selected @endif value="4">درب
                                                خروج</option>
                                            <option @if ($eRequest->final_status == 5) selected @endif value="5">درب
                                                خروج وصول(دور اظهاری)</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3"></div>
                                <div class="col-12 col-md-12">
                                    <div class="card-header">رد درخواست</div>
                                </div>
                                <br><br><br>
                                <div class="col-12 col-md-12">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">توضیح رد درخواست</label>
                                        <textarea type="text" class="form-control" name="dec_description"></textarea>
                                    </div>
                                </div>
                                <div class="col-12 col-md-12">

                                </div>
                                <div class="col-12 col-md-5">
                                    <button class="btn btn-success" name="submitName" value="store"
                                        type="submit">ذخیره</button>
                                    <a href="{{ Route('request.verify', $eRequest->id) }}" class="btn btn-primary">تایید
                                        درخواست</a>
                                    <button name="submitName" value="cancel" class="btn btn-danger" type="submit">رد
                                        درخواست</button>
                                </div>
                            </div>
                            <p style="text-align: right"><span style="color: red"> * </span>لطفا ابتدا ذخیره و سپس تایید
                                کنید</p>
                        </form>
                    </div>
                </div>
            @endif
            @if ($eRequest->factor_upload)
                @if (file_exists($eRequest->factor_upload))
                    <a href="{{ asset($eRequest->factor_upload) }}" download target="blank"><button
                            class="btn btn-success">
                            دانلود فاکتور
                            1
                        </button></a>
                @else
                    <a href="{{ 'HTTP://dl.hamyartarkhis.com/file/requests/factor/' . $eRequest->factor_upload }}"
                        download><button type="button" class="btn btn-success">دانلود فاکتور</button></a>
                @endif
            @endif
            <a href="/request/{{ $eRequest->id }}/excel"><button class="btn btn-info" type="button">دانلود پکینگ
                    لیست</button></a>
            @if (Auth::user()->roles()->first()->name != 'admin' &&
                    Auth::user()->roles()->first()->name != 'clearance' &&
                    Auth::user()->roles()->first()->name != 'hamyar_admin')
                <a href="/request/cancel/{{ $eRequest->id }}"><button class="btn btn-danger" type="button">انصراف
                        درخواست</button></a>
            @endif
            @if ($eRequest->status == -1)
                <a href="/request/{{ $eRequest->id }}/resend"><button class="btn btn-success" type="button">ارسال
                        درخواست</button></a>
            @endif


        </div>
        <a href="/request/{{ $eRequest->id }}/excel"><button class="btn btn-success" type="button">دانلود پکینگ
                لیست</button></a>
    </div>
@endsection
@section('js')
    <script src="{{ asset('panel/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('panel/ckeditor/samples/js/sample.js') }}"></script>
    <script src="{{ asset('panel/ckeditor/adapters/jquery.js') }}"></script>
    <script src="{{ asset('panel/assets/plugins/bootstrap-select/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('panel/js/mc.js') }}"></script>
    <script>
        $('.selectpicker').selectpicker();
    </script>
@endsection
@extends('layout.master')
