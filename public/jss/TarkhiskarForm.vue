<template>
    <div class="card">
        <div class="card-header">افزودن ترخیص کار</div>
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-md-3">
                    <div class="form-group">
                        <label for="country" class="form-control-label ml-1">موبایل<span
                                class='text-danger'>*</span></label>
                        <input :readonly="isHidden === 2" v-model="mobile" type="text" class="form-control"
                               name="country"
                               v-on:keyup.enter="mobilecheck">
                    </div>
                </div>
                <div class="col-12 col-md-3" v-if="isHidden">
                    <div class="form-group">
                        <label for="country" class="form-control-label ml-1">نام<span
                                class='text-danger'>*</span></label>
                        <input v-model="name" type="text" class="form-control" name="country">
                    </div>
                </div>
                <div class="col-12 col-md-3" v-if="isHidden">
                    <div class="form-group">
                        <label for="country" class="form-control-label ml-1">نام خانوادگی<span
                                class='text-danger'>*</span></label>
                        <input v-model="family" type="text" class="form-control" name="country">
                    </div>
                </div>
                <div class="col-12 col-md-3" v-if="isHidden">
                    <div class="form-group">
                        <label for="country" class="form-control-label ml-1">ایمیل</label>
                        <input v-model="email" type="text" class="form-control" name="country">
                    </div>
                </div>
                <div class="col-12 col-md-3" v-if="isHidden">
                    <div class="form-group">
                        <label for="country" class="form-control-label ml-1">کد ملی</label>
                        <input v-model="meli_code" type="text" class="form-control" name="country">
                    </div>
                </div>

                <div class="row" v-if="isHidden">
                    <div class="col-12 col-md-8">
                        <label for="borders" class="form-control-label ml-1">مرزهای فعال</label>
                        <ul class="list-group flex-md-row" id="borders">
                            <li class="list-group-item" v-for="border in user.border">
                                {{border.name}}
                            </li>
                        </ul>
                    </div>
                </div>


            </div>

            <div class="card-header" v-if="isHidden">افزودن مرز جدید برای ترخیص کار</div>
            <div class="card-body">

                <div class="row">

                    <div class="col-12 col-md-3" v-if="isHidden">
                        <div class="form-group">
                            <label for="country" class="form-control-label ml-1">کشور<span
                                    class='text-danger'>*</span></label>
                            <select v-on:change="countrySelect($event)" v-model="country" class="form-control">
                                <option selected disabled>کشور</option>
                                <option v-for="country in countries" :value="country.name" :data-id="country.id">{{
                                    country.name }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-3" v-if="isHidden">
                        <div class="form-group">
                            <label for="country" class="form-control-label ml-1">نام مرز<span
                                    class='text-danger'>*</span></label>
                            <multiselect v-model="value" :options="filter" :multiple="true"
                                         :close-on-select="false"
                                         :clear-on-select="false" :preserve-search="true"
                                         placeholder="مرز ها را انتخاب کنید" label="name" track-by="name"
                                         :preselect-first="false">
                                <template slot="selection" slot-scope="{ values, search, isOpen }"><span
                                        class="multiselect__single" v-if="values.length &amp;&amp; !isOpen">{{ values.length }}  مورد انتخاب شده</span>
                                </template>
                            </multiselect>
                            <!--<pre class="language-json"><code>{{ value  }}</code></pre>-->

                            <!--<pre class="language-json"><code>{{ value  }}</code></pre>-->
                            <!--<ul>-->
                            <!--<li v-for="border in getBorders">-->
                            <!--<input type="checkbox" :value="border.id" id="borders">-->
                            <!--<label for="borders">{{border.name}}</label>-->
                            <!--</li>-->
                            <!--</ul>-->

                            <!--<select v-model="marz" name="marz" class="form-control">-->
                            <!--<option selected disabled>مرز را مشخص کنید</option>-->
                            <!--<option v-for="border in getBorders" :value="border.id">{{border.name}}</option>-->
                            <!--/*-->
                            <!--&lt;!&ndash;<option v-for="border in borders">{{border}}</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="آستارا">آستارا(20200)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="آمل">آمل(20305)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="اراک">اراک(15200)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="اردبيل">اردبيل(25400)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="اروميه">اروميه(30200)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="اروندكنار">اروندكنار(40302)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="اصفهان">اصفهان(15100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="اهواز">اهواز(40100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="اينچه برون">اينچه برون(20500)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="باجگيران">باجگيران(60300)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه ابادان">بازارچه ابادان(40305)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه باجگيران">بازارچه باجگيران(60301)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه دوغارون">بازارچه دوغارون(60502)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه دوكوهانه">بازارچه دوكوهانه(60601)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه رازي-خوي">بازارچه رازي-خوي(30204)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه ساري سو">بازارچه ساري سو(30102)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه سرو">بازارچه سرو(30301)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه سيرانبند">بازارچه سيرانبند(35304)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه شوشمي">بازارچه شوشمي(35102)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه شيخ صله">بازارچه شيخ صله(35106)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه صنم بلاغي">بازارچه صنم بلاغي(30303)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه كوهك-سراوان">بازارچه كوهك-سراوان(55107)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه كيله سردشت">بازارچه كيله سردشت(30206)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه ماهيرود">بازارچه ماهيرود(60603)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه مرزي جالق">بازارچه مرزي جالق(55110)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه مرزي ريمدان">بازارچه مرزي ريمدان(55112)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه مهران">بازارچه مهران(70201)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه ميرجاوه">بازارچه ميرجاوه(55106)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه ميلک">بازارچه ميلک(55103)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه نوردوز">بازارچه نوردوز(25303)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه يزدان">بازارچه يزدان(60302)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه پرويزخان">بازارچه پرويزخان(35201)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه پيرانشهر-تمرچين">بازارچه پيرانشهر-تمرچين(30202)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه پيشين">بازارچه پيشين(55304)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازارچه گلورده">بازارچه گلورده(60501)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بازرگان">بازرگان(30100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="باشماق">باشماق(35306)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بانه">بانه(35303)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بجنورد">بجنورد(60700)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بناب">بناب(25102)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بندر ريگ">بندر ريگ(45202)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بندر لنگه">بندر لنگه(50300)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بندر نوشهر">بندر نوشهر(20300)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="بيله سوار">بيله سوار(25401)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="تبريز">تبريز(25100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="تست">تست(99999)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="تمرچين پيرانشهر">تمرچين پيرانشهر(30207)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="تهران">تهران(10300)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="تهران-امور نمايشگاهي">تهران-امور نمايشگاهي(10600)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="جاجرم">جاجرم(60800)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="جاسك">جاسك(50500)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="جلفا">جلفا(25300)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="حوزه 3 امانات پستي">حوزه 3 امانات پستي(10400)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="خارک">خارک(45103)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="خرم آباد">خرم آباد(15501)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="خرمشهر">خرمشهر(40200)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="خسروي">خسروي(35200)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="خوي">خوي(30203)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="دوغارون">دوغارون(60500)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="ديلم">ديلم(45201)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="ذوب آهن">ذوب آهن(15101)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="رازي">رازي(30302)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="زابل">زابل(55104)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="زاهدان">زاهدان(55100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="زنجان">زنجان(80100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="ساري">ساري(20303)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="ساوه">ساوه(15201)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="سجافي">سجافي(40402)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="سراوان">سراوان(55102)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="سرخس">سرخس(60200)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="سرو">سرو(30300)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="سمنان">سمنان(15400)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="سنندج">سنندج(35300)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="سومار">سومار(35202)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="شلمچه">شلمچه(40201)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="شهرکرد">شهرکرد(10800)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="شهيد باهنر">شهيد باهنر(50200)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="شيخ صله">شيخ صله(35105)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="عسلويه">عسلويه(45108)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="غرب تهران">غرب تهران(10200)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="فرودگاه اصفهان">فرودگاه اصفهان(15103)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="فرودگاه امام خميني (ره)">فرودگاه امام خميني (ره)(10103)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="فرودگاه تبريز">فرودگاه تبريز(25101)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="فرودگاه شيراز">فرودگاه شيراز(45302)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="فرودگاه لار">فرودگاه لار(45303)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="فريدون کنار">فريدون کنار(20302)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="فولاد مبارکه">فولاد مبارکه(15102)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="قزوين">قزوين(15300)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="قصر شيرين">قصر شيرين(35400)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="قم">قم(90100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="كنگ">كنگ(50301)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="لطف آباد">لطف آباد(60400)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="ماه شهر">ماه شهر(40403)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="ماهيرود">ماهيرود(60604)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="مراغه">مراغه(25500)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="مشهد">مشهد(60100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="ملاير">ملاير(15503)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه آزاد">منطقه آزاد(11111)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه آزاد تجاري اروند - آبادان">منطقه آزاد تجاري اروند - آبادان(40306)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه آزاد تجاري اروند - خرمشهر">منطقه آزاد تجاري اروند - خرمشهر(40202)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه آزاد تجاري انزلي">منطقه آزاد تجاري انزلي(20100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه آزاد تجاري حسن رود انزلي">منطقه آزاد تجاري حسن رود انزلي(20601)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه آزاد تجاري خداآفرين">منطقه آزاد تجاري خداآفرين(25205)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه آزاد تجاري قشم">منطقه آزاد تجاري قشم(50102)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه آزاد تجاري ماکو">منطقه آزاد تجاري ماکو(30209)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه آزاد تجاري چابهار">منطقه آزاد تجاري چابهار(55108)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه آزاد تجاري کيش">منطقه آزاد تجاري کيش(50400)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اسلام اباد غرب">منطقه ويژه اسلام اباد غرب(35107)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي امير آباد">منطقه ويژه اقتصادي امير آباد(20304)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي انرژي پارس">منطقه ويژه اقتصادي انرژي پارس(45400)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي ايرانيان(زرنديه)">منطقه ويژه اقتصادي ايرانيان(زرنديه)(15203)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي بم">منطقه ويژه اقتصادي بم(50605)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي بندر امام خميني (ره)">منطقه ويژه اقتصادي بندر امام خميني (ره)(40400)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي بوشهر 1">منطقه ويژه اقتصادي بوشهر 1(45100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي بوشهر 2">منطقه ويژه اقتصادي بوشهر 2(45110)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي بيرجند">منطقه ويژه اقتصادي بيرجند(60600)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي رفسنجان">منطقه ويژه اقتصادي رفسنجان(50601)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي سرخس">منطقه ويژه اقتصادي سرخس(60201)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي سلفچگان">منطقه ويژه اقتصادي سلفچگان(90101)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي سهلان">منطقه ويژه اقتصادي سهلان(25200)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي سيرجان">منطقه ويژه اقتصادي سيرجان(50602)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي شهيد رجايي">منطقه ويژه اقتصادي شهيد رجايي(50100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي شيراز">منطقه ويژه اقتصادي شيراز(45301)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي لامرد">منطقه ويژه اقتصادي لامرد(45115)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي لاوان">منطقه ويژه اقتصادي لاوان(50307)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي لرستان (ازنا)">منطقه ويژه اقتصادي لرستان (ازنا)(15502)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي نوشهر">منطقه ويژه اقتصادي نوشهر(20306)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي يزد">منطقه ويژه اقتصادي يزد(50901)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي پتروشيمي بندر امام خميني (ره)">منطقه ويژه اقتصادي پتروشيمي بندر امام خميني (ره)(40401)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي پيام">منطقه ويژه اقتصادي پيام(10102)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي کاوه">منطقه ويژه اقتصادي کاوه(15202)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه اقتصادي کشتي سازي خليج فارس">منطقه ويژه اقتصادي کشتي سازي خليج فارس(50101)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه دوغارون">منطقه ويژه دوغارون(60503)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="منطقه ويژه صنايع معدني و فلزي خليج فارس">منطقه ويژه صنايع معدني و فلزي خليج فارس(50800)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="مهاباد">مهاباد(30201)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="مهران">مهران(35104)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="ميرجاوه">ميرجاوه(55200)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="ميلک">ميلک(55105)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="نوردوز">نوردوز(25302)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="همدان">همدان(15500)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="هنديجان">هنديجان(40404)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="ياسوج">ياسوج(15505)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="يزد">يزد(50603)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="پاوه">پاوه(35101)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="پرويز خان">پرويز خان(35500)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="پلدشت">پلدشت(30101)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="پيشين">پيشين(55301)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="چابهار">چابهار(55300)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="چذابه -مرزبستان">چذابه -مرزبستان(40102)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="چوئبده">چوئبده(40303)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="کاشان">کاشان(15104)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="کرمان">کرمان(50600)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="کرمانشاه">کرمانشاه(35100)</option>&ndash;&gt;-->
                            <!--&lt;!&ndash;<option value="گناوه">گناوه(45200)</option>&ndash;&gt;-->

                            <!--</select>*/-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div>
            <div class="row" v-if="isHidden==2">
                <div class="col-12 col-md-3">
                    <button @click="reset()" class="btn btn-danger" type="button">خالی کن</button>
                    <button @click="updateTarkhiskar()" class="btn btn-success" type="button">بروز رسانی</button>
                </div>
            </div>
            <div class="row" v-if="isHidden==1">
                <div class="col-12 col-md-3">

                    <button @click="reset()" class="btn btn-danger" type="button">خالی کن</button>


                    <button @click="insertTarkhiskar()" class="btn btn-success" type="button">افزودن</button>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
    export default {
        props: ["countries", "borders"],
        name: "TarkhiskarForm",

        data: function () {
            return {
                isHidden: '',
                name: '',
                family: '',
                meli_code: '',
                email: '',
                mobile: '',
                marz: '',
                country: "",
                filter: [],
                user: [],
                value: [],
                options: []

            }
        },
        created() {
            // this.isHeaden = true;
            this.isHeaden = 0;
        },
        methods: {
            sendTarkhiskar: function () {
                axios.post('/request/add/tarkhisupdate', {
                    name: this.name,
                    family: this.family,
                    meli_code: this.meli_code,
                    email: this.email,
                    mobile: this.mobile,
                    marz: this.marz,
                    value: this.value
                }).then(response => {
                    if (response.data.status === "failed") {
                        alert(response.data.message);
                    } else {
                        Event.$emit('offTarkhiskar');
                        let object = response.data.tarkhiskar;

                        Event.$emit('UpdateTarkhiskarList', object, this.country, this.marz);
                    }
                }).catch(error => {
                    alert(error);
                });
            },

            reset: function () {
                this.isHidden = '';
                this.name = '';
                this.family = '';
                this.meli_code = '';
                this.email = '';
                this.mobile = '';
                this.marz = '';
                this.country = '';
                this.filter = '';
                this.user = '';
                this.value = '';
                this.options = '';
            },


            insertTarkhiskar: function () {
                axios.post('/request/add/tarkhis', {
                    name: this.name,
                    family: this.family,
                    meli_code: this.meli_code,
                    email: this.email,
                    mobile: this.mobile,
                    marz: this.marz,
                    value: this.value
                }).then(response => {
                    if (response.data.status === "failed") {
                        alert(response.data.message);
                    } else {
                        Event.$emit('offTarkhiskar');
                        let object = response.data.tarkhiskar;

                        Event.$emit('UpdateTarkhiskarList', object, this.country, this.marz);
                    }
                }).catch(error => {
                    alert(error);
                });
            },


            updateTarkhiskar: function () {
                axios.post('/request/add/tarkhisupdate', {
                    name: this.name,
                    family: this.family,
                    meli_code: this.meli_code,
                    email: this.email,
                    mobile: this.mobile,
                    marz: this.marz,
                    value: this.value
                }).then(response => {
                    if (response.data.status === "failed") {
                        alert(response.data.message);
                    } else {
                        Event.$emit('offTarkhiskar');
                        let object = response.data.tarkhiskar;

                        Event.$emit('UpdateTarkhiskarList', object, this.country, this.marz);
                    }
                }).catch(error => {
                    alert(error);
                });
            },


            /*
            avareh->check tarkhiskar    0:create  1:not find   2 find
             */
            mobilecheck: function () {
                axios.post('/request/add/checkmobile', {
                    mobile: this.mobile,
                }).then(response => {
                    if (response.data.status === "success") {
                        if (response.data.tarkhiskar.active === 0) {
                            alert("ترخیص کار مورد نظر غیرفعال است لطفا با مدیریت تماس بگیرید.");
                            return;
                        }
                        // alert(response.data.message);
                        this.isHidden = 2;
                        this.user = response.data.tarkhiskar;

                        this.name = this.user.name;
                        this.family = this.user.family;
                        this.email = this.user.email;
                        this.meli_code = this.user.meli_code;

                    } else {
                        this.isHidden = 1;
                        // this.isHidden = false;
                    }
                }).catch(error => {
                    alert(error);
                });
                this.options = [{name: 'hg', border_id: '91'}, {name: 'hgjgj', border_id: '92'}]
            },
            /*end
          avareh->check tarkhiskar
           */

            /*
                        changemobile: function () {
                                    this.isHidden = true;
                                    this.user = "";

                                    this.name = "";
                                    this.family = "";
                                    this.email = "";
                                    this.meli_code = "";
                                    this.isHidden = false;


                            this.options = [{name: 'hg', border_id: '91'}, {name: 'hgjgj', border_id: '92'}]
                        },


            */

            countrySelect: function (event) {
                if (event.target.options.selectedIndex > -1) {
                    let id = event.target.options[event.target.options.selectedIndex].dataset.id;
                    this.filter = this.borderFilter(id);
                }
            },
            borderFilter: function (id) {
                let filter = this.borders.filter(function (item) {
                    return item.country_id == id;
                });

                console.log(this.isHidden);
                console.log('tessssst');
                if (this.isHidden == 2) {
                    this.user.border.forEach((value) => {
                        let index = -1;
                        filter.find((item, i) => {
                            if (item.id === value.id) {
                                index = i;
                                return i;
                            }
                        });
                        if (index !== -1)
                            filter.splice(index, 1);
                    });
                }

                return filter;
            }
        },
        computed: {
            getBorders: function () {
                this.option = this.filter;
                return this.filter;
            }
        }
    }
</script>

<style scoped>

</style>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" rel="stylesheet"/>

<style src="vue-multiselect/dist/vue-multiselect.min.css"></style>
