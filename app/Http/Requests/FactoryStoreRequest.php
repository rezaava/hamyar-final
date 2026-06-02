<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FactoryStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fname' => 'required',
            'lname' => 'required',
            'user_mobile' => 'required',
            'user_meli_code' => 'required',
            'user_birth_date' => 'required',
            'save_date' => 'required',
            'meli_shenasnameh' => 'required|unique:factories,meli_shenasnameh',
            'eghtesadi_code' => 'required|unique:factories,eghtesadi_code',
            'address' => 'required',
            'phone_number' => 'required|unique:factories,phone_number',
            'post_code' => 'required|unique:factories,post_code',
            'factory_name' => 'required|regex:/^[\pL\s\-1-9]+$/u|unique:factories,name',
            'cart_upload' => 'required',
            'standard_upload' => 'required',
            'exploitation_upload' => 'required',
            'meli_card_upload' => 'required',
            'shenasnameh_upload' => 'required',
            'ad_establish_upload' => 'required',
        ];
    }
    public function messages()
    {
        return [
            'fname.required' => 'نام را وارد کنید',
            'lname.required' => 'نام خانوادگی را وارد کنید',
            'user_mobile.required' => 'شماره موبایل را وارد کنید',
            'user_meli_code.required' => 'کد ملی را وارد کنید',
            'user_birth_date.required' => 'تاریخ تولد را وارد کنید',
            'save_date.required' => 'تاریخ ثبت کارخانه را وارد کنید',
            'meli_shenasnameh.required' => 'شماره شناسنامه را وارد کنید',
            'meli_shenasnameh.unique' => 'شماره شناسنامه تکراری است',
            'eghtesadi_code.required' => 'کد اقتصادی را وارد کنید',
            'eghtesadi_code.unique' => 'کد اقتصادی تکراری است',
            'address.required' => 'آدرس کارخانه را وارد کنید',
            'phone_number.required' => 'شماره تلفن کارخانه را وارد کنید',
            'phone_number.unique' => 'شماره تلفن تکراری است',
            'post_code.required' => 'کد پستی را وارد کنید',
            'post_code.unique' => 'کد پستی تکراری است',
            'factory_name.required' => 'نام کارخانه را وارد کنید',
            'factory_name.regex' => "نام کارخانه فقط می تواند شامل حروف و اعداد باشد",
            'factory_name.unique' => "نام کارخانه تکراری است",
            'cart_upload.required' => 'بارگذاری کارت بازرگانی الزامی است',
            'standard_upload.required' => 'بارگذاری استاندارد الزامی است',
            'exploitation_upload.required' => 'بارگذاری پروانه بهره برداری الزامی است',
            'meli_card_upload.required' => 'بارگذاری کارت ملی الزامی است',
            'shenasnameh_upload.required' => 'بارگذاری شناسنامه الزامی است',
            'ad_establish_upload.required' => 'بارگذاری آگهی تاسیس الزامی است',
        ];
    }
}
