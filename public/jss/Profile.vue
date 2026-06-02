<template>
    <div>
    <form class="form-horizontal form-material" id="registerform" action=""
          method="post" enctype="multipart/form-data">
        <input name="_token" type="hidden" v-bind:value="token" />
        <h3 class="box-title m-b-20">ویرایش</h3>
        <div v-if="type === '1'">
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>نام</label>
                    <input v-model="name" v-validate="'required'" class='form-control' type='text' placeholder='نام' name='fname' value=''>
                    <small>{{ errors.first('fname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>نام خانوادگی</label>
                    <input v-model="family" v-validate="'required'" class='form-control' type='text' placeholder='نام خانوادگی' name='lname' value=''>
                    <small>{{ errors.first('lname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>تلفن همراه</label>
                    <input v-model="mobile" v-validate="'required|numeric|length:11'" class='form-control' type='text' placeholder='موبایل' name='user_mobile' value=''>
                    <small>{{ errors.first('user_mobile') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>کد ملی</label>
                    <input v-model="meli_code" v-validate="'required|numeric|length:10'" class='form-control' type='text' placeholder='کد ملی' name='user_meli_code' value=''>
                    <small>{{ errors.first('user_meli_code') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>تاریخ تولد</label>
                    <input v-model="birthdate" v-validate="'required'" class='form-control' type='text' placeholder='تاریخ تولد' name='user_birth_date' value=''>
                    <small>{{ errors.first('user_birth_date') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>نام شرکت</label>
                    <input v-model="factory_name" v-validate="'required|regex:[a-zA-Z1-9]'" class='form-control' type='text' placeholder='نام شرکت' name='factory_name' value=''>
                    <small>{{ errors.first('factory_name') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>آدرس</label>
                    <input v-model="address" v-validate="'required'" class='form-control' type='text' name='address' placeholder='آدرس' value=''>
                    <small>{{ errors.first('address') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>کارت بازرگانی</lable>
                    <input v-validate="" class='form-control' type='file' name='cart_upload'>
                    <small>{{ errors.first('cart_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>پروانه استاندارد</lable>
                    <input v-validate="" class='form-control' type='file' name='standard_upload'>
                    <small>{{ errors.first('standard_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>سربرگ شرکت</lable>
                    <input v-validate="" class='form-control' type='file' name='header_upload'>
                </div>
            </div>
        </div>
        <div v-if="type === '2' || type === '3'">
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>نام</label>
                    <input v-model="name" v-validate="'required'" class='form-control' type='text' placeholder='نام' name='fname' value=''>
                    <small>{{ errors.first('fname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>نام خانوادگی</label>
                    <input v-model="family" v-validate="'required'" class='form-control' type='text' placeholder='نام خانوادگی' name='lname' value=''>
                    <small>{{ errors.first('lname') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>تلفن همراه</label>
                    <input v-model="mobile" v-validate="'required|numeric|length:11'" class='form-control' type='text' placeholder='موبایل' name='user_mobile' value=''>
                    <small>{{ errors.first('user_mobile') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>کد ملی</label>
                    <input v-model="meli_code" v-validate="'required|numeric|length:10'" class='form-control' type='text' placeholder='کد ملی' name='user_meli_code' value=''>
                    <small>{{ errors.first('user_meli_code') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>تاریخ تولد</label>
                    <input v-model="birthdate" v-validate="'required'" class='form-control' type='text' placeholder='تاریخ تولد' name='user_birth_date' value=''>
                    <small>{{ errors.first('user_birth_date') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>نام شرکت</label>
                    <input v-model="factory_name" v-validate="'required|regex:[a-zA-Z1-9]'" class='form-control' type='text' placeholder='نام شرکت' name='factory_name' value=''>
                    <small>{{ errors.first('factory_name') }}</small>
                </div>
            </div>
            <div class='form-group '>
                <div class='col-xs-12'>
                    <label>تاریخ ثبت</label>
                    <input v-model="save_date" v-validate="'required'" class='form-control' type='text' placeholder='تاریخ ثبت' name='save_date' value=''>
                    <small>{{ errors.first('save_date') }}</small>
                </div>
            </div>
            <div class='form-group '>
                <div class='col-xs-12'>
                    <label>شناسه ملی شرکت</label>
                    <input v-model="shenasname" v-validate="'required|length:11'" class='form-control' type='text' placeholder='شناسه ملی شرکت' name='meli_shenasnameh' value=''>
                    <small>{{ errors.first('meli_shenasnameh') }}</small>
                </div>
            </div>
            <div class='form-group '>
                <div class='col-xs-12'>
                    <label>کد اقتصادی</label>
                    <input v-model="eghtesadi" v-validate="'required|length:12'" class='form-control' type='text' placeholder='کد اقتصادی' name='eghtesadi_code' value=''>
                    <small>{{ errors.first('eghtesadi_code') }}</small>
                    </div>
                </div>
            <div class='form-group '>
                <div class='col-xs-12'>
                    <label>کد پستی</label>
                    <input v-model="postal_code" v-validate="'required|length:10'" class='form-control' type='text' placeholder='کد پستی' name='post_code' value=''>
                    <small>{{ errors.first('post_code') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <label>آدرس</label>
                    <input v-model="address" v-validate="'required'" class='form-control' type='text' name='address' placeholder='آدرس' value=''>
                    <small>{{ errors.first('address') }}</small>
                </div>
            </div>
            <div class='form-group '>
                <div class='col-xs-12'>
                    <label>تلفن شرکت</label>
                    <input v-model="tell" v-validate="'required'" class='form-control' type='text' name='phone_number' placeholder='تلفن شرکت' value=''>
                    <small>{{ errors.first('phone_number') }}</small>
                    </div>
                </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>کارت بازرگانی</lable>
                    <input v-validate="" class='form-control' type='file' name='cart_upload'>
                    <small>{{ errors.first('cart_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>شماره کارت بازرگانی</lable>
                    <input v-validate="" class='form-control' type='text' name='cart_number'>
                    <small>{{ errors.first('cart_number') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>تاریخ انقضا کارت بازرگانی</lable>
                    <input v-validate="" class='form-control' type='text' name='cart_expire'>
                    <small>{{ errors.first('cart_expire') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>پروانه استاندارد</lable>
                    <input v-validate="" class='form-control' type='file' name='standard_upload'>
                    <small>{{ errors.first('standard_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>شماره پروانه استاندارد</lable>
                    <input v-validate="" class='form-control' type='text' name='standard_number'>
                    <small>{{ errors.first('standard_number') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>تاریخ صدور پروانه استاندارد</lable>
                    <input v-validate="" class='form-control' type='text' name='standard_sodor'>
                    <small>{{ errors.first('standard_sodor') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>تاریخ انقضا پروانه استاندارد</lable>
                    <input v-validate="" class='form-control' type='text' name='standard_expire'>
                    <small>{{ errors.first('standard_expire') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>نام تجاری</lable>
                    <input v-validate="" class='form-control' type='text' name='tejari_name'>
                    <small>{{ errors.first('tejari_name') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>وکالت</lable>
                    <input v-validate="" class='form-control' type='file' name='vekalat_upload'>
                    <small>{{ errors.first('vekalat_upload') }}</small>
                </div>
            </div>

            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>شماره تصدیق</lable>
                    <input v-validate="" class='form-control' type='text' name='vekalat_number'>
                    <small>{{ errors.first('vekalat_number') }}</small>
                </div>
            </div>

            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>تاریخ وکالت</lable>
                    <input v-validate="" class='form-control' type='text' name='vekalat_tarikh'>
                    <small>{{ errors.first('vekalat_tarikh') }}</small>
                </div>
            </div>

            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>انقضا وکالت</lable>
                    <input v-validate="" class='form-control' type='text' name='vekalat_expire'>
                    <small>{{ errors.first('vekalat_expire') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>پروانه بهره برداری</lable>
                    <input v-validate="" class='form-control' type='file' name='exploitation_upload'>
                    <small>{{ errors.first('exploitation_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>کارت ملی مدیرعامل</lable>
                    <input v-validate="" class='form-control' type='file' name='meli_card_upload'>
                    <small>{{ errors.first('meli_card_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>شناسنامه مدیرعامل</lable>
                    <input v-validate="" class='form-control' type='file' name='shenasnameh_upload'>
                    <small>{{ errors.first('shenasnameh_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>آگهی تاسیس</lable>
                    <input v-validate="" class='form-control' type='file' name='ad_establish_upload'>
                    <small>{{ errors.first('ad_establish_upload') }}</small>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>آگهی آخرین تغییرات شرکت</lable>
                    <input v-validate="" class='form-control' type='file' name='ad_change_upload'>
                </div>
            </div>
            <div class='form-group'>
                <div class='col-xs-12'>
                    <lable class='form-control-label'>سربرگ شرکت</lable>
                    <input v-validate="" class='form-control' type='file' name='header_upload'>
                </div>
            </div>
        </div>
        <div v-if="type != ''" class='form-group text-center' id='btn-reg'>
            <div class='col-xs-12 p-b-20'>
                <button @click="checkForm($event)" class='btn btn-block btn-lg btn-info btn-rounded' type='submit'>ثبت </button>
            </div>
        </div>
    </form>
    <form v-if="tokenn === '' || token === null" action="/token" method="post" class="form-horizontal form-material">
        <input name="_token" type="hidden" v-bind:value="token" />
        <h3 class="box-title m-b-20">دریافت توکن Api</h3>
        <div class='form-group text-center'>
            <div class='col-xs-12 p-b-20'>
                <button class='btn btn-block btn-lg btn-success btn-rounded' type='submit'>دریافت</button>
            </div>
        </div>
    </form>
    <div v-else class="form-horizontal form-material">
        <h3 class="box-title m-b-20">دریافت توکن Api</h3>
        <div class='form-group'>
            <div class='col-xs-12'>
                <lable class='form-control-label'>توکن</lable>
                <textarea readonly class='form-control' placeholder='دریافت نشده'>{{tokenn}}</textarea>
            </div>
        </div>
    </div>
    </div>
</template>

<script>
    export default {
        name: "Panel",
        props : ['ptype','pname','pfamily','pmobile','pmelicode','pbirthdate','pfactoryname','psavedate',
        'pshenasname','peghtesadi','ppostalcode','paddress','ptell','pstandardupload','pcartupload','ptokenn'],
        data : function () {
            return {
                type : "",
                token : '',
                name : "",
                family : "",
                mobile : "",
                meli_code : "",
                birthdate : "",
                factory_name : "",
                save_date : "",
                shenasname : "",
                eghtesadi : "",
                postal_code : "",
                address : "",
                tell : "",
                cartupload : "",
                standardupload : "",
                headerupload : "",
                tokenn : "",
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

            }
        },
        created : function(){
        },
        mounted : function () {
            this.token = document.head.querySelector('meta[name="csrf-token"]').content;
            this.type = this.ptype;
            this.name = this.pname;
            this.family = this.pfamily;
            this.mobile = this.pmobile;
            this.meli_code = this.pmelicode;
            this.birthdate = this.pbirthdate;
            this.factory_name = this.pfactoryname;
            this.save_date = this.psavedate;
            this.shenasname = this.pshenasname;
            this.eghtesadi = this.peghtesadi;
            this.postal_code = this.ppostalcode;
            this.address = this.paddress;
            this.tell = this.ptell;
            this.cartupload = this.pcartupload;
            this.headerupload = this.pheaderupload;
            this.standardupload = this.pstandardupload;
            this.tokenn = this.ptokenn;
        }
    }
</script>

<style scoped>

</style>
