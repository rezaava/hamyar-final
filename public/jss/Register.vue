<template>
    <form class="form-horizontal form-material" id="registerform" action=""
          method="post" enctype="multipart/form-data">
        <input name="_token" type="hidden" v-bind:value="token" />
        <h3 class="box-title m-b-20">ثبت نام</h3>
        <div class="form-group" id="selectrole">
            <div class="col-xs-12">
                <select v-model="type" class="form-control" name="role" id="role" onchange="">
                    <option value="">نوع را انتخاب نمایید...</option>
                    <option value="1">بازرگانی (حقیقی)</option>
                    <option value="2">بازرگانی (حقوقی)</option>
                    <option value="3">تولیدی</option>
                    <option value="5">مشتری</option>
                    <!--{{&#45;&#45;<option value="{{$role->id}}">{{$role->display_name}}</option>&#45;&#45;}}-->
                    <option value="4">ترخیص کار</option>
                </select>
            </div>
        </div>
        <div v-if="type === '1'">
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' placeholder='نام' name='fname' value=''>
                    <small>{{ errors.first('fname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' placeholder='نام خانوادگی' name='lname' value=''>
                    <small>{{ errors.first('lname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required|numeric|length:11'" class='form-control' type='text' placeholder='موبایل' name='user_mobile' value=''>
                    <small>{{ errors.first('user_mobile') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required|numeric|length:10'" class='form-control' type='text' placeholder='کد ملی' name='user_meli_code' value=''>
                    <small>{{ errors.first('user_meli_code') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' placeholder='تاریخ تولد' name='user_birth_date' value=''>
                    <small>{{ errors.first('user_birth_date') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required|regex:[a-zA-Z1-9]'" class='form-control' type='text' placeholder='نام شرکت' name='factory_name' value=''>
                    <small>{{ errors.first('factory_name') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' name='address' placeholder='آدرس' value=''>
                    <small>{{ errors.first('address') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>کارت بازرگانی</lable>
                    <input v-validate="'required'" class='form-control' type='file' name='cart_upload'>
                    <small>{{ errors.first('cart_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>پروانه استاندارد</lable>
                    <input v-validate="'required'" class='form-control' type='file' name='standard_upload'>
                    <small>{{ errors.first('standard_upload') }}</small>
                </div>
            </div>
        </div>
        <div v-if="type === '5'">
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' placeholder='نام' name='fname' value=''>
                    <small>{{ errors.first('fname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' placeholder='نام خانوادگی' name='lname' value=''>
                    <small>{{ errors.first('lname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required|numeric|length:11'" class='form-control' type='text' placeholder='موبایل' name='user_mobile' value=''>
                    <small>{{ errors.first('user_mobile') }}</small>
                </div>
            </div>
            <div class="form-group" id="">
                <div class="col-xs-12">
                    <select   class="form-control" name="semat" id="semat" onchange="">
                        <option value="">سمت را انتخاب نمایید...</option>
                        <option >مشتری</option>
                        <option >بازرگان</option>
                        <option >ترخیص کار</option>
                    </select>
                </div>
            </div>

         </div>
        <div v-if="type === '2' || type === '3'">
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' placeholder='نام' name='fname' value=''>
                    <small>{{ errors.first('fname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' placeholder='نام خانوادگی' name='lname' value=''>
                    <small>{{ errors.first('lname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required|numeric|length:11'" class='form-control' type='text' placeholder='موبایل' name='user_mobile' value=''>
                    <small>{{ errors.first('user_mobile') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required|numeric|length:10'" class='form-control' type='text' placeholder='کد ملی' name='user_meli_code' value=''>
                    <small>{{ errors.first('user_meli_code') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' placeholder='تاریخ تولد' name='user_birth_date' value=''>
                    <small>{{ errors.first('user_birth_date') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required|regex:[a-zA-Z1-9]'" class='form-control' type='text' placeholder='نام شرکت' name='factory_name' value=''>
                    <small>{{ errors.first('factory_name') }}</small>
                </div>
            </div>
            <div class='form-group '>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' placeholder='تاریخ ثبت' name='save_date' value=''>
                    <small>{{ errors.first('save_date') }}</small>
                </div>
            </div>
            <div class='form-group '>
                <div class='col-xs-12'>
                    <input v-validate="'required|length:11'" class='form-control' type='text' placeholder='شناسه ملی شرکت' name='meli_shenasnameh' value=''>
                    <small>{{ errors.first('meli_shenasnameh') }}</small>
                </div>
            </div>
            <div class='form-group '>
                <div class='col-xs-12'>
                    <input v-validate="'required|length:12'" class='form-control' type='text' placeholder='کد اقتصادی' name='eghtesadi_code' value=''>
                    <small>{{ errors.first('eghtesadi_code') }}</small>
                    </div>
                </div>
            <div class='form-group '>
                <div class='col-xs-12'>
                    <input v-validate="'required|length:10'" class='form-control' type='text' placeholder='کد پستی' name='post_code' value=''>
                    <small>{{ errors.first('post_code') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' name='address' placeholder='آدرس' value=''>
                    <small>{{ errors.first('address') }}</small>
                </div>
            </div>
            <div class='form-group '>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' name='phone_number' placeholder='تلفن شرکت' value=''>
                    <small>{{ errors.first('phone_number') }}</small>
                    </div>
                </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>کارت بازرگانی</lable>
                    <input v-validate="'required'" class='form-control' type='file' name='cart_upload'>
                    <small>{{ errors.first('cart_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>پروانه استاندارد</lable>
                    <input v-validate="'required'" class='form-control' type='file' name='standard_upload'>
                    <small>{{ errors.first('standard_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>پروانه بهره برداری</lable>
                    <input v-validate="'required'" class='form-control' type='file' name='exploitation_upload'>
                    <small>{{ errors.first('exploitation_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>کارت ملی مدیرعامل</lable>
                    <input v-validate="'required'" class='form-control' type='file' name='meli_card_upload'>
                    <small>{{ errors.first('meli_card_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>شناسنامه مدیرعامل</lable>
                    <input v-validate="'required'" class='form-control' type='file' name='shenasnameh_upload'>
                    <small>{{ errors.first('shenasnameh_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>آگهی تاسیس</lable>
                    <input v-validate="'required'" class='form-control' type='file' name='ad_establish_upload'>
                    <small>{{ errors.first('ad_establish_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>آگهی آخرین تغییرات شرکت</lable>
                    <input v-validate="" class='form-control' type='file' name='ad_change_upload'>
                </div>
            </div>
        </div>
        <div v-if="type === '4'">
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' placeholder='نام' name='fname' value=''>
                    <small>{{ errors.first('fname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required'" class='form-control' type='text' placeholder='نام خانوادگی' name='lname' value=''>
                    <small>{{ errors.first('lname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'required|numeric|length:11'" class='form-control' type='text' placeholder='موبایل' name='user_mobile' value=''>
                    <small>{{ errors.first('user_mobile') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <input v-validate="'numeric|length:10'" class='form-control' type='text' placeholder='کد ملی' name='user_meli_code' value=''>
                    <small>{{ errors.first('user_meli_code') }}</small>
                </div>
            </div>
            <div class="form-group">
                <div class="col-xs-12">
                    <select v-on:change="countrySelect($event)" v-validate="'required'" class="form-control" name="country">
                        <option selected disabled>کشور</option>
                        <option v-for="country in countries" :value="country.id">{{ country.name }}</option>
                    </select>
                </div>
            </div>
            <div class='form-group' v-if="isCountrySelect">
                <div class='col-xs-12'>
                    <select v-validate="'required'" class="form-control" name="marz">
                        <option disabled selected value="">نام مرز</option>
                        <option v-for="border in getBorders" :value="border.id">{{border.name}}</option>
                    </select>
                </div>
            </div>
            <div class='form-group' v-else>
                <div class='col-xs-12'>
                    <select v-validate="'required'" class="form-control" name="marz">
                        <option disabled selected value="">نام مرز</option>
                        <option value="آستارا">آستارا(20200)</option>
                        <option value="آمل">آمل(20305)</option>
                        <option value="اراک">اراک(15200)</option>
                        <option value="اردبيل">اردبيل(25400)</option>
                        <option value="اروميه">اروميه(30200)</option>
                        <option value="اروندكنار">اروندكنار(40302)</option>
                        <option value="اصفهان">اصفهان(15100)</option>
                        <option value="اهواز">اهواز(40100)</option>
                        <option value="اينچه برون">اينچه برون(20500)</option>
                        <option value="باجگيران">باجگيران(60300)</option>
                        <option value="بازارچه ابادان">بازارچه ابادان(40305)</option>
                        <option value="بازارچه باجگيران">بازارچه باجگيران(60301)</option>
                        <option value="بازارچه دوغارون">بازارچه دوغارون(60502)</option>
                        <option value="بازارچه دوكوهانه">بازارچه دوكوهانه(60601)</option>
                        <option value="بازارچه رازي-خوي">بازارچه رازي-خوي(30204)</option>
                        <option value="بازارچه ساري سو">بازارچه ساري سو(30102)</option>
                        <option value="بازارچه سرو">بازارچه سرو(30301)</option>
                        <option value="بازارچه سيرانبند">بازارچه سيرانبند(35304)</option>
                        <option value="بازارچه شوشمي">بازارچه شوشمي(35102)</option>
                        <option value="بازارچه شيخ صله">بازارچه شيخ صله(35106)</option>
                        <option value="بازارچه صنم بلاغي">بازارچه صنم بلاغي(30303)</option>
                        <option value="بازارچه كوهك-سراوان">بازارچه كوهك-سراوان(55107)</option>
                        <option value="بازارچه كيله سردشت">بازارچه كيله سردشت(30206)</option>
                        <option value="بازارچه ماهيرود">بازارچه ماهيرود(60603)</option>
                        <option value="بازارچه مرزي جالق">بازارچه مرزي جالق(55110)</option>
                        <option value="بازارچه مرزي ريمدان">بازارچه مرزي ريمدان(55112)</option>
                        <option value="بازارچه مهران">بازارچه مهران(70201)</option>
                        <option value="بازارچه ميرجاوه">بازارچه ميرجاوه(55106)</option>
                        <option value="بازارچه ميلک">بازارچه ميلک(55103)</option>
                        <option value="بازارچه نوردوز">بازارچه نوردوز(25303)</option>
                        <option value="بازارچه يزدان">بازارچه يزدان(60302)</option>
                        <option value="بازارچه پرويزخان">بازارچه پرويزخان(35201)</option>
                        <option value="بازارچه پيرانشهر-تمرچين">بازارچه پيرانشهر-تمرچين(30202)</option>
                        <option value="بازارچه پيشين">بازارچه پيشين(55304)</option>
                        <option value="بازارچه گلورده">بازارچه گلورده(60501)</option>
                        <option value="بازرگان">بازرگان(30100)</option>
                        <option value="باشماق">باشماق(35306)</option>
                        <option value="بانه">بانه(35303)</option>
                        <option value="بجنورد">بجنورد(60700)</option>
                        <option value="بناب">بناب(25102)</option>
                        <option value="بندر ريگ">بندر ريگ(45202)</option>
                        <option value="بندر لنگه">بندر لنگه(50300)</option>
                        <option value="بندر نوشهر">بندر نوشهر(20300)</option>
                        <option value="بيله سوار">بيله سوار(25401)</option>
                        <option value="تبريز">تبريز(25100)</option>
                        <option value="تست">تست(99999)</option>
                        <option value="تمرچين پيرانشهر">تمرچين پيرانشهر(30207)</option>
                        <option value="تهران">تهران(10300)</option>
                        <option value="تهران-امور نمايشگاهي">تهران-امور نمايشگاهي(10600)</option>
                        <option value="جاجرم">جاجرم(60800)</option>
                        <option value="جاسك">جاسك(50500)</option>
                        <option value="جلفا">جلفا(25300)</option>
                        <option value="حوزه 3 امانات پستي">حوزه 3 امانات پستي(10400)</option>
                        <option value="خارک">خارک(45103)</option>
                        <option value="خرم آباد">خرم آباد(15501)</option>
                        <option value="خرمشهر">خرمشهر(40200)</option>
                        <option value="خسروي">خسروي(35200)</option>
                        <option value="خوي">خوي(30203)</option>
                        <option value="دوغارون">دوغارون(60500)</option>
                        <option value="ديلم">ديلم(45201)</option>
                        <option value="ذوب آهن">ذوب آهن(15101)</option>
                        <option value="رازي">رازي(30302)</option>
                        <option value="زابل">زابل(55104)</option>
                        <option value="زاهدان">زاهدان(55100)</option>
                        <option value="زنجان">زنجان(80100)</option>
                        <option value="ساري">ساري(20303)</option>
                        <option value="ساوه">ساوه(15201)</option>
                        <option value="سجافي">سجافي(40402)</option>
                        <option value="سراوان">سراوان(55102)</option>
                        <option value="سرخس">سرخس(60200)</option>
                        <option value="سرو">سرو(30300)</option>
                        <option value="سمنان">سمنان(15400)</option>
                        <option value="سنندج">سنندج(35300)</option>
                        <option value="سومار">سومار(35202)</option>
                        <option value="شلمچه">شلمچه(40201)</option>
                        <option value="شهرکرد">شهرکرد(10800)</option>
                        <option value="شهيد باهنر">شهيد باهنر(50200)</option>
                        <option value="شيخ صله">شيخ صله(35105)</option>
                        <option value="عسلويه">عسلويه(45108)</option>
                        <option value="غرب تهران">غرب تهران(10200)</option>
                        <option value="فرودگاه اصفهان">فرودگاه اصفهان(15103)</option>
                        <option value="فرودگاه امام خميني (ره)">فرودگاه امام خميني (ره)(10103)</option>
                        <option value="فرودگاه تبريز">فرودگاه تبريز(25101)</option>
                        <option value="فرودگاه شيراز">فرودگاه شيراز(45302)</option>
                        <option value="فرودگاه لار">فرودگاه لار(45303)</option>
                        <option value="فريدون کنار">فريدون کنار(20302)</option>
                        <option value="فولاد مبارکه">فولاد مبارکه(15102)</option>
                        <option value="قزوين">قزوين(15300)</option>
                        <option value="قصر شيرين">قصر شيرين(35400)</option>
                        <option value="قم">قم(90100)</option>
                        <option value="كنگ">كنگ(50301)</option>
                        <option value="لطف آباد">لطف آباد(60400)</option>
                        <option value="ماه شهر">ماه شهر(40403)</option>
                        <option value="ماهيرود">ماهيرود(60604)</option>
                        <option value="مراغه">مراغه(25500)</option>
                        <option value="مشهد">مشهد(60100)</option>
                        <option value="ملاير">ملاير(15503)</option>
                        <option value="منطقه آزاد">منطقه آزاد(11111)</option>
                        <option value="منطقه آزاد تجاري اروند - آبادان">منطقه آزاد تجاري اروند - آبادان(40306)</option>
                        <option value="منطقه آزاد تجاري اروند - خرمشهر">منطقه آزاد تجاري اروند - خرمشهر(40202)</option>
                        <option value="منطقه آزاد تجاري انزلي">منطقه آزاد تجاري انزلي(20100)</option>
                        <option value="منطقه آزاد تجاري حسن رود انزلي">منطقه آزاد تجاري حسن رود انزلي(20601)</option>
                        <option value="منطقه آزاد تجاري خداآفرين">منطقه آزاد تجاري خداآفرين(25205)</option>
                        <option value="منطقه آزاد تجاري قشم">منطقه آزاد تجاري قشم(50102)</option>
                        <option value="منطقه آزاد تجاري ماکو">منطقه آزاد تجاري ماکو(30209)</option>
                        <option value="منطقه آزاد تجاري چابهار">منطقه آزاد تجاري چابهار(55108)</option>
                        <option value="منطقه آزاد تجاري کيش">منطقه آزاد تجاري کيش(50400)</option>
                        <option value="منطقه ويژه اسلام اباد غرب">منطقه ويژه اسلام اباد غرب(35107)</option>
                        <option value="منطقه ويژه اقتصادي امير آباد">منطقه ويژه اقتصادي امير آباد(20304)</option>
                        <option value="منطقه ويژه اقتصادي انرژي پارس">منطقه ويژه اقتصادي انرژي پارس(45400)</option>
                        <option value="منطقه ويژه اقتصادي ايرانيان(زرنديه)">منطقه ويژه اقتصادي ايرانيان(زرنديه)(15203)</option>
                        <option value="منطقه ويژه اقتصادي بم">منطقه ويژه اقتصادي بم(50605)</option>
                        <option value="منطقه ويژه اقتصادي بندر امام خميني (ره)">منطقه ويژه اقتصادي بندر امام خميني (ره)(40400)</option>
                        <option value="منطقه ويژه اقتصادي بوشهر 1">منطقه ويژه اقتصادي بوشهر 1(45100)</option>
                        <option value="منطقه ويژه اقتصادي بوشهر 2">منطقه ويژه اقتصادي بوشهر 2(45110)</option>
                        <option value="منطقه ويژه اقتصادي بيرجند">منطقه ويژه اقتصادي بيرجند(60600)</option>
                        <option value="منطقه ويژه اقتصادي رفسنجان">منطقه ويژه اقتصادي رفسنجان(50601)</option>
                        <option value="منطقه ويژه اقتصادي سرخس">منطقه ويژه اقتصادي سرخس(60201)</option>
                        <option value="منطقه ويژه اقتصادي سلفچگان">منطقه ويژه اقتصادي سلفچگان(90101)</option>
                        <option value="منطقه ويژه اقتصادي سهلان">منطقه ويژه اقتصادي سهلان(25200)</option>
                        <option value="منطقه ويژه اقتصادي سيرجان">منطقه ويژه اقتصادي سيرجان(50602)</option>
                        <option value="منطقه ويژه اقتصادي شهيد رجايي">منطقه ويژه اقتصادي شهيد رجايي(50100)</option>
                        <option value="منطقه ويژه اقتصادي شيراز">منطقه ويژه اقتصادي شيراز(45301)</option>
                        <option value="منطقه ويژه اقتصادي لامرد">منطقه ويژه اقتصادي لامرد(45115)</option>
                        <option value="منطقه ويژه اقتصادي لاوان">منطقه ويژه اقتصادي لاوان(50307)</option>
                        <option value="منطقه ويژه اقتصادي لرستان (ازنا)">منطقه ويژه اقتصادي لرستان (ازنا)(15502)</option>
                        <option value="منطقه ويژه اقتصادي نوشهر">منطقه ويژه اقتصادي نوشهر(20306)</option>
                        <option value="منطقه ويژه اقتصادي يزد">منطقه ويژه اقتصادي يزد(50901)</option>
                        <option value="منطقه ويژه اقتصادي پتروشيمي بندر امام خميني (ره)">منطقه ويژه اقتصادي پتروشيمي بندر امام خميني (ره)(40401)</option>
                        <option value="منطقه ويژه اقتصادي پيام">منطقه ويژه اقتصادي پيام(10102)</option>
                        <option value="منطقه ويژه اقتصادي کاوه">منطقه ويژه اقتصادي کاوه(15202)</option>
                        <option value="منطقه ويژه اقتصادي کشتي سازي خليج فارس">منطقه ويژه اقتصادي کشتي سازي خليج فارس(50101)</option>
                        <option value="منطقه ويژه دوغارون">منطقه ويژه دوغارون(60503)</option>
                        <option value="منطقه ويژه صنايع معدني و فلزي خليج فارس">منطقه ويژه صنايع معدني و فلزي خليج فارس(50800)</option>
                        <option value="مهاباد">مهاباد(30201)</option>
                        <option value="مهران">مهران(35104)</option>
                        <option value="ميرجاوه">ميرجاوه(55200)</option>
                        <option value="ميلک">ميلک(55105)</option>
                        <option value="نوردوز">نوردوز(25302)</option>
                        <option value="همدان">همدان(15500)</option>
                        <option value="هنديجان">هنديجان(40404)</option>
                        <option value="ياسوج">ياسوج(15505)</option>
                        <option value="يزد">يزد(50603)</option>
                        <option value="پاوه">پاوه(35101)</option>
                        <option value="پرويز خان">پرويز خان(35500)</option>
                        <option value="پلدشت">پلدشت(30101)</option>
                        <option value="پيشين">پيشين(55301)</option>
                        <option value="چابهار">چابهار(55300)</option>
                        <option value="چذابه -مرزبستان">چذابه -مرزبستان(40102)</option>
                        <option value="چوئبده">چوئبده(40303)</option>
                        <option value="کاشان">کاشان(15104)</option>
                        <option value="کرمان">کرمان(50600)</option>
                        <option value="کرمانشاه">کرمانشاه(35100)</option>
                        <option value="گناوه">گناوه(45200)</option>
                    </select>
                    <small>{{ errors.first('marz') }}</small>
                </div>
            </div>
        </div>
        <div v-if="type != ''" class='form-group text-center' id='btn-reg'>
            <div class='col-xs-12 p-b-20'>
                <button @click="checkForm($event)" class='btn btn-block btn-lg btn-info btn-rounded' type='submit'>ثبت نام</button>
            </div>
        </div>
    </form>
</template>

<script>
    export default {
        name: "Register",
        props : ['countries','border'],
        data : function () {
            return {
                type : "",
                token : '',
                borders : [],
                isCountrySelect : true,
            }
        },
        methods : {
            checkForm : function (event) {
                event.preventDefault();
                this.$validator.validateAll().then(status=>{
                    if (status === true)
                        $("#registerform").submit();
                    else
                        swal ( "Oops" ,  "فرم را بررسی کنید!" ,  "error" );
                });

            },
            countrySelect : function (event) {
                this.borders = this.borderFilter(event.target.value);
            },
            borderFilter : function (id) {
                let filter = this.border.filter(function(item){
                    return item.country_id == id;
                });
                return filter;
            }
        },
        mounted : function () {
            this.token = document.head.querySelector('meta[name="csrf-token"]').content;
            this.borders = this.border;
        },
        computed : {
            getBorders : function () {
                return this.borders;
            }
        }
    }
</script>

<style scoped>

</style>
