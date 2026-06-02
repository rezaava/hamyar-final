@section('content')
    <div class="row page-titles">
        {{-- <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">پروفایل</h3>
        </div> --}}
    </div>
    <div class="row"></div>
    <div class="row">
        <div class="col-sm-12 col-md-4"></div>
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="box-title m-b-20">شرکت جدید</h3>
                    <form method='post' action='{{ route('factory.store') }}' enctype='multipart/form-data'>
                        @csrf
                        <div class="row">
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <label>نام </label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' placeholder='نام' name='fname'
                                        value='{{ old('fname') }}'>
                                    @error('fname')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <label>نام خانوادگی</label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' placeholder='نام خانوادگی' name='lname'
                                        value='{{ old('lname') }}'>
                                    @error('lname')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <label>تلفن همراه</label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' placeholder='موبایل' name='user_mobile'
                                        value='{{ old('user_mobile') }}'>
                                    @error('user_mobile')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <label>کد ملی</label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' placeholder='کد ملی' name='user_meli_code'
                                        value='{{ old('user_meli_code') }}'>
                                    @error('user_meli_code')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <label>تاریخ تولد</label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' placeholder='تاریخ تولد'
                                        name='user_birth_date' value='{{ old('user_birth_date') }}'>
                                    @error('user_birth_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <label>نام شرکت</label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' placeholder='نام شرکت' name='factory_name'
                                        value='{{ old('factory_name') }}'>
                                    @error('factory_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3 '>
                                <div class=''>
                                    <label>تاریخ ثبت</label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' placeholder='تاریخ ثبت' name='save_date'
                                        value='{{ old('save_date') }}'>
                                    @error('save_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3 '>
                                <div class=''>
                                    <label>شناسه ملی شرکت</label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' placeholder='شناسه ملی شرکت'
                                        name='meli_shenasnameh' value='{{ old('meli_shenasnameh') }}'>
                                    @error('meli_shenasnameh')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3 '>
                                <div class=''>
                                    <label>کد اقتصادی</label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' placeholder='کد اقتصادی'
                                        name='eghtesadi_code' value='{{ old('eghtesadi_code') }}'>
                                    @error('eghtesadi_code')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3 '>
                                <div class=''>
                                    <label>کد پستی</label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' placeholder='کد پستی' name='post_code'
                                        value='{{ old('post_code') }}'>
                                    @error('post_code')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <label>آدرس</label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' name='address' placeholder='آدرس'
                                        value='{{ old('address') }}'>
                                    @error('address')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3 '>
                                <div class=''>
                                    <label>تلفن شرکت</label><span class="text-danger">*</span>
                                    <input class='form-control' type='text' name='phone_number' placeholder='تلفن شرکت'
                                        value='{{ old('phone_number') }}'>
                                    @error('phone_number')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>کارت بازرگانی</lable><span class="text-danger">*</span>
                                    <input type='file' class="form-control" name='cart_upload'>
                                    @error('cart_upload')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>شماره کارت بازرگانی</lable>
                                    <input type='text' class="form-control" name='cart_number'
                                        value='{{ old('cart_number') }}'>
                                    @error('cart_number')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    {{-- <label>تاریخ بصورت 1402/12/13 وارد کنید:</label>
                                    <br> --}}
                                    <lable class='form-control-label'>تاریخ انقضا کارت بازرگانی</lable>
                                    <input class='form-control' type='text' name='cart_expire'
                                        pattern="140[0-9]{1}/[0-9]{2}/[0-9]{2}" value='{{ old('cart_expire') }}'>
                                    @error('cart_expire')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>پروانه استاندارد</lable><span class="text-danger">*</span>
                                    <input class='form-control' type='file' name='standard_upload'>
                                    @error('standard_upload')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>شماره پروانه استاندارد</lable>
                                    <input class='form-control' type='text' name='standard_number'
                                        value='{{ old('standard_number') }}'>
                                    @error('standard_number')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>تاریخ صدور پروانه استاندارد</lable>
                                    <input class='form-control' type='text' name='standard_sodor'
                                        value='{{ old('standard_sodor') }}'>
                                    @error('standard_sodor')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    {{-- <label>تاریخ بصورت 1402/12/13 وارد کنید:</label>
                                    <br> --}}
                                    <lable class='form-control-label'>تاریخ انقضا پروانه استاندارد</lable>
                                    <input class='form-control' type='text' name='standard_expire'
                                        pattern="140[0-9]{1}/[0-9]{2}/[0-9]{2}" value='{{ old('standard_expire') }}'>
                                    @error('standard_expire')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>نام تجاری</lable>
                                    <input class='form-control' type='text' name='tejari_name'
                                        value='{{ old('tejari_name') }}'>
                                    @error('tejari_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>وکالت</lable>
                                    <input class='form-control' type='file' name='vekalat_upload'>
                                    @error('vekalat_upload')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>شماره تصدیق</lable>
                                    <input class='form-control' type='text' name='tasdigh'
                                        value='{{ old('tasdigh') }}'>
                                    @error('tasdigh')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>تاریخ وکالت</lable>
                                    <input class='form-control' type='text' name='vekalat_tarikh'
                                        value='{{ old('vekalat_tarikh') }}'>
                                    @error('vekalat_tarikh')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    {{-- <label>تاریخ بصورت 1402/12/13 وارد کنید:</label>
                                    <br> --}}
                                    <lable class='form-control-label'>انقضا وکالت</lable>
                                    <input class='form-control' type='text' name='vekalat_expire'
                                        pattern="140[0-9]{1}/[0-9]{2}/[0-9]{2}" value='{{ old('vekalat_expire') }}'>
                                        @error('vekalat_expire')
                                        <small class="text-danger">{{ $message }}</small>

                                        @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>پروانه بهره برداری</lable><span class="text-danger">*</span>
                                    <input class='form-control' type='file' name='exploitation_upload'>
                                    @error('exploitation_upload')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>کارت ملی مدیرعامل</lable><span class="text-danger">*</span>
                                    <input class='form-control' type='file' name='meli_card_upload'>
                                    @error('meli_card_upload')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>شناسنامه مدیرعامل</lable><span class="text-danger">*</span>
                                    <input class='form-control' type='file' name='shenasnameh_upload'>
                                    @error('shenasnameh_upload')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>آگهی تاسیس</lable><span class="text-danger">*</span>
                                    <input class='form-control' type='file' name='ad_establish_upload'>
                                    @error('ad_establish_upload')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>آگهی آخرین تغییرات شرکت</lable>
                                    <input class='form-control' type='file' name='ad_change_upload'>
                                    @error('ad_change_upload')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class='col-md-4 mt-3'>
                                <div class=''>
                                    <lable class='form-control-label'>سربرگ شرکت</lable>
                                    <input class='form-control' type='file' name='header_upload'>
                                    @error('header_upload')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary w-25 m-3">ذخیره</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-4"></div>
    </div>
@endsection

@extends('layout.master')
