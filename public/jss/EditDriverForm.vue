<template>
    <div>
        <h3>راننده شماره {{this.num}}</h3>
        <hr>
        <div class="row mb-3">
            <input type="hidden" :name="'carid'+this.num" v-model="id" />
            <div class='col-12 col-md-8'>
                <div class='form-group'>
                    <label for='' class='form-control-label'>شماره ماشین<span class='text-danger'>*</span></label>
                    <div class='justify-content-between'>
                        <div class='col-12'>
                            <input v-validate="'required|numeric'" v-model="part4" type='text' :name="'carnum4'+this.num" id="carnum4" class='form-control w-20 text-center ml-1' maxlength='2'>
                            <small>{{ errors.first('carnum4'+this.num) }}</small>
                            <span class='w-5'>-</span>
                            <input v-validate="'required|numeric'" v-model="part3" type='text' :name="'carnum3'+this.num" id="carnum3" class='form-control w-30 text-center mx-1' maxlength='3'>
                            <small>{{ errors.first('carnum3'+this.num) }}</small>
                            <!--<input v-validate="'required'" v-model="part2" type='text' :name="'carnum2'+this.id" id="carnum2" class='form-control w-15 text-center mx-1' style='padding:0.375rem 0.45rem;' maxlength='1'>-->
                            <select v-validate="'required'" v-model="part2" :name="'carnum2'+this.num" class="form-control w-15 text-center mx-1" style='padding:0.375rem 0.45rem;'>
                                <option value="" disabled selected>انتخاب کنید</option>
                                <option value="الف">الف</option>
                                <option value="ب">ب</option>
                                <option value="پ">پ</option>
                                <option value="ت">ت</option>
                                <option value="ث">ث</option>
                                <option value="ج">ج</option>
                                <option value="چ">چ</option>
                                <option value="ح">ح</option>
                                <option value="خ">خ</option>
                                <option value="د">د</option>
                                <option value="ذ">ذ</option>
                                <option value="ز">ر</option>
                                <option value="ژ">ژ</option>
                                <option value="س">س</option>
                                <option value="ش">ش</option>
                                <option value="ص">ص</option>
                                <option value="ض">ض</option>
                                <option value="ط">ط</option>
                                <option value="ظ">ظ</option>
                                <option value="ع">ع</option>
                                <option value="غ">غ</option>
                                <option value="ف">ف</option>
                                <option value="ق">ق</option>
                                <option value="ک">ک</option>
                                <option value="گ">گ</option>
                                <option value="ل">ل</option>
                                <option value="م">م</option>
                                <option value="ن">ن</option>
                                <option value="و">و</option>
                                <option value="ه">ه</option>
                                <option value="ی">ی</option>
                            </select>
                            <small>{{ errors.first('carnum2'+this.num) }}</small>
                            <input v-validate="'required|numeric'" v-model="part1" type='text' :name="'carnum1'+this.num" id="carnum1" class='form-control w-20 text-center mr-1' maxlength='2'>
                            <small>{{ errors.first('carnum1'+this.num) }}</small>
                        </div>
                    </div>
                    <small>مثال : 23 - 533 ع 71</small>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">کد ملی راننده</label>
                    <input v-validate="'required|numeric|length:10'" :name="'ridercode'+this.num" v-model="meli_code" type="text" class="form-control" value="">
                    <small>{{ errors.first('ridercode'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">نام راننده</label>
                    <input v-validate="'required'" :name="'ridername'+this.num" v-model="name" type="text" class="form-control" value="">
                    <small>{{ errors.first('ridername'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">شماره موبایل</label>
                    <input v-validate="'required|numeric|length:11'" :name="'ridermobile'+this.num" v-model="mobile" type="text" class="form-control" value="">
                    <small>{{ errors.first('ridermobile'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">نوع تریلی</label>
                    <select v-validate="'required'" :name="'ridertypecar'+this.num" v-model="type" type="text" class="form-control" value="">
                        <option disabled selected>نوع تریلی را مشخص کنید</option>
                        <option>کفی</option>
                        <option>لبه</option>
                        <option>چادری</option>
                        <option>ترانزیت</option>
                        <option>کانتینر 20 فوت</option>
                        <option>کانتینر 40 فوت</option>
                    </select>
                    <small>{{ errors.first('ridertypecar'+this.num) }}</small>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">تعداد پالت</label>
                    <input v-validate="'required|numeric'" :name="'riderqtyofpallet'+this.num" v-model="pollet_count" type="text" class="form-control" value="">
                    <small>{{ errors.first('riderqtyofpallet'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">شماره ترانزیت</label>
                    <input :name="'ridertransit'+this.num" v-model="transit" type="text" class="form-control" value="">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">وزن خالی قبض باسکول</label>
                    <input v-validate="'required|decimal'" :name="'riderbaskolnullweight'+this.num" v-model="empty_weight" type="text" class="form-control" value="">
                    <small>{{ errors.first('riderbaskolnullweight'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">وزن پر قبض باسکول</label>
                    <input v-validate="'required|decimal'" :name="'riderbaskolfullweight'+this.num" v-model="full_weight" type="text" class="form-control" value="">
                    <small>{{ errors.first('riderbaskolfullweight'+this.num) }}</small>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-3">
                <br>
                <!--{{asset('file/requests/baskol/'.$driver->ghabzebaskol_name)}}-->
                <a href="" download><button class="btn btn-success">دانلود قبض باسکول</button></a>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "EditDriverForm",
        props : ['driver','num'],
        data : function () {
            return {
                key : '',
                id : 0,
                part1: '',
                part2: '',
                part3: '',
                part4: '',
                meli_code: '',
                mobile : '',
                name: '',
                type: '',
                pollet_count: '',
                empty_weight: '',
                full_weight: '',
                transit : ''
            }
        },
        mounted : function () {
            console.log(this.driver);
            let pl = this.driver.car_number.split(' ');
            console.log(pl);
            this.part1 = pl[2];
            this.part2 = pl[3];
            this.part3 = pl[4];
            this.part4 = pl[0];
            this.meli_code = this.driver.meli_code;
            this.mobile = this.driver.phone_number;
            this.name = this.driver.name;
            this.type = this.driver.trailer_type;
            this.pollet_count = this.driver.pallet_count;
            this.empty_weight = this.driver.null_weight;
            this.full_weight = this.driver.full_weight;
            this.transit = this.driver.transit;
            this.id = this.driver.id;
        },
        created : function () {
            Event.$on("checkEditRequestForm",function () {
                this.$validator.validateAll().then(status=>{
                    Event.$emit("checkEditRequestFormResult",status);
                });
            }.bind(this));
        }
    }
</script>

<style scoped>

</style>