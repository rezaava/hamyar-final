<template>
    <div id="riderinput" class='riderisset'>
    <hr>
    <div class='row mb-3 riderinput'>
    <div class='col-12'>
        <h3><strong>مشخصات راننده </strong></h3>
        </div>
    </div>
    <div class="row mb-3">
        <div class='col-12 col-md-12'>
            <div class='form-group'>
                <label for='carnumber' class='form-control-label'>شماره ماشین<span class='text-danger'>*</span></label>
                <div class='justify-content-between'>
                    <div class='col-12' id="pelak">
                        <div class="row" style="width: 370px; margin:auto;">
                            <input style="width: 70px !important;" v-validate="'required|numeric'" v-model="part4" type='text' :name="'carnum4'+this.id" id="carnum4" class='form-control w-20 text-center ml-1 ' maxlength='2'>
                            <small>{{ errors.first('carnum4'+this.id) }}</small>
                            <span class='w-5'>&nbsp;&nbsp;</span>
                            <input style="width: 80px !important;" v-validate="'required|numeric'" v-model="part3" type='text' :name="'carnum3'+this.id" id="carnum3" class='form-control w-30 text-center mx-1' maxlength='3'>
                            <small>{{ errors.first('carnum3'+this.id) }}</small>
                            <select v-validate="'required'" v-model="part2" :name="'carnum2'+this.id" class="form-control w-15 text-center mx-1" style='padding:0.375rem 0.45rem;width: 80px !important;'>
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
                            <small>{{ errors.first('carnum2'+this.id) }}</small>
                            <input style="width: 80px !important;" v-validate="'required|numeric'" v-model="part1" type='text' :name="'carnum1'+this.id" id="carnum1" class='form-control w-20 text-center mr-1' maxlength='2'>
                            <small>{{ errors.first('carnum1'+this.id) }}</small>
                        </div>
                        <!--<input v-validate="'required'" v-model="part2" type='text' :name="'carnum2'+this.id" id="carnum2" class='form-control w-15 text-center mx-1' style='padding:0.375rem 0.45rem;' maxlength='1'>-->
                    </div>
                </div>
                <small>مثال : 23 - 533 ع 71</small>
            </div>
        </div>
    </div>
    <div class='row mb-3'>
    <div class='col-12 col-md-3'>
        <label for="ridercode" class='form-control-label'>شماره ترانزیت</label>
        <input v-model="transit" type='text' class='form-control' :name="'ridertransit'+this.id">
    </div>
    <div class='col-12 col-md-3'>
        <label for="ridercode" class='form-control-label'>کد ملی راننده<span class='text-danger'>*</span></label>
        <input v-validate="'required|numeric|length:10'" v-model="meli_code" type='text' class='form-control' id="ridercode" :name="'ridercode'+this.id">
        <small>{{ errors.first('ridercode'+this.id) }}</small>
        </div>
    <div class="col-12 col-md-3">
        <label for="ridercode" class='form-control-label'></label>
        <button @click="search" style="width:100%;margin-top:5px" class="btn btn-danger" type="button">{{ searchBtn }}</button>
    </div>
    <div class='col-12 col-md-3'>
        <label for="ridername" class='form-control-label'>نام راننده<span class='text-danger'>*</span></label>
        <input v-validate="'required'" v-model="name" type='text' :name="'ridername'+this.id" class='form-control'>
        <small>{{ errors.first('ridername'+this.id) }}</small>
        </div>
    <div class='col-12 col-md-3'>
        <label for="ridermobile" class='form-control-label'>شماره موبایل<span class='text-danger'>*</span></label>
        <input v-validate="'required|numeric|length:11'" v-model="mobile" type='text' class='form-control' :name="'ridermobile'+this.id" id="ridermobile">
        <small>{{ errors.first('ridermobile'+this.id) }}</small>
        </div>
    </div>

    <div class='row mb-3'>
    <div class='col-12 col-md-3'>
        <label for="ridertypecar" class='form-control-label'>نوع تریلی<span class='text-danger'>*</span></label>
        <select v-validate="'required'" v-model="type" class='form-control' :name="'ridertypecar'+this.id"  id="ridertypecar">
        <option disabled selected>نوع تریلی را مشخص کنید</option>
        <option>کفی</option>
        <option>لبه</option>
        <option>چادری</option>
        <option>ترانزیت</option>
        <option>کانتینر 20 فوت</option>
        <option>کانتینر 40 فوت</option>
        <option>تریلیر تک</option>
        <option>خاور</option>
        <option>10چرخ</option>
        <option>وانت</option>
        <option>نیسان</option>
        <option>یخچالدر و کمپرسی</option>
        <option>کشنده تیغه</option>
        </select>
        <small>{{ errors.first('ridertypecar'+this.id) }}</small>
        </div>
    <div class='col-12 col-md-3'>
        <label for="riderqtyofpallet" class='form-control-label'>تعداد پالت<span class='text-danger'>*</span></label>
        <input v-validate="'required|numeric'" v-model="pollet_count" type='text' class='form-control' :name="'riderqtyofpallet'+this.id" id="riderqtyofpallet">
        <small>{{ errors.first('riderqtyofpallet'+this.id) }}</small>
        </div>
    <div class='col-12 col-md-3'>
        <label for="riderbaskolnullweight" class='form-control-label'>وزن خالی قبض باسکول<span class='text-danger'>*</span></label>
        <input v-validate="'required|decimal'" v-model="empty_weight" type='text' class='form-control' :name="'riderbaskolnullweight'+this.id">
        <small>{{ errors.first('riderbaskolnullweight'+this.id) }}</small>
        </div>
    <div class='col-12 col-md-3'>
        <label for="riderbaskolfullweight" class='form-control-label'>وزن پر قبض باسکول<span class='text-danger'>*</span></label>
        <input v-validate="'required|decimal'" v-model="full_weight" type='text' class='form-control' :name="'riderbaskolfullweight'+this.id" id="riderbaskolfullweight">
        <small>{{ errors.first('riderbaskolfullweight'+this.id) }}</small>
        </div>
    </div>
    <div class="col-12 col-md-3">
        <div class="form-group">
            <label for="baskol_upload" class="form-control-label ml-1">آپلود قبض باسکول<span class='text-danger'>*</span></label>
            <input id="baskol_upload" v-validate="'required'" type="file" class="form-control" :name="'baskol_upload'+this.id">
            <small>{{ errors.first('baskol_upload'+this.id) }}</small>
        </div>
    </div>
    <div class='row mb-3'>
    <div class='col-12'>

    </div>
    </div>
    </div>
</template>

<script>
    export default {
        name: "DriverInputs",
        props : ['id'],
        data : function() {
            return {
                key : '',
                part1: '',
                part2: 'ع',
                part3: '',
                part4: '',
                meli_code: '',
                mobile : '',
                name: '',
                type: '',
                pollet_count: '',
                empty_weight: '',
                full_weight: '',
                transit : '',
                searchBtn : "جست و جو",
                searching : false
            }
        },
        methods : {
            sendToRow : function () {
                let object = this.$data;
                Event.$emit('updateDriverRow',object);
            },
            search(event) {
                if (this.searching || this.meli_code === '')
                    return;
                this.searching = true;
                this.searchBtn = "صبر کنید";
                axios.post("/request/driver/search",{
                    meli_code : this.meli_code
                }).then(res => {
                    this.searchBtn = "جست و جو";
                    this.searching = false;
                    let driver = res.data;
                    this.name = driver.name;
                    this.transit = driver.transit;
                    this.mobile = driver.phone_number;
                    // this.pollet_count = driver.pallet_count;
                    // this.empty_weight = driver.null_weight;
                    // this.full_weight = driver.full_weight;
                    this.type = driver.trailer_type;
                }).catch(err => {
                    if(err.response.status === 404) {
                        this.searchBtn = "نا موجود";
                        this.searching = false;
                        setTimeout(function(){ this.searchBtn = "جست و جو" }.bind(this), 2000);
                    }
                });
            }
        },
        mounted : function () {
            this.key = this.id;
        },
        watch : {
            part1:function () {
                this.sendToRow();
            },
            part2:function () {
                this.sendToRow();
            },
            part3:function () {
                this.sendToRow();
            },
            part4:function () {
                this.sendToRow();
            },
            transit : function () {
                this.sendToRow()
            },
            meli_code:function () {
                this.sendToRow();
            },
            mobile:function () {
                this.sendToRow();
            },
            name:function () {
                this.sendToRow();
            },
            type:function () {
                this.sendToRow();
            },
            pollet_count:function () {
                this.sendToRow();
            },
            empty_weight:function () {
                this.sendToRow();
            },
            full_weight:function () {
                this.sendToRow();
            },
        },
        created : function () {
            Event.$on("checkRequestForm",function () {
                this.$validator.validateAll().then(status=>{
                    Event.$emit("checkRequestFormResult",status);
                });
            }.bind(this));
        }
    }
</script>

<style scoped>
    #pelak {
        text-align: center;
        background-image: url("https://hamyartarkhis.com/panel/assets/images/pelak.jpeg");
        height:100px;
        background-repeat: no-repeat;
        background-position: center;
        padding-left: 57px;
        padding-top: 32px;
        background-size: contain;
    }
</style>
