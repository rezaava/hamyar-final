<template>
    <div>
        <div v-for="(index,key) in rowsCount" class="row mb-3">
            <div class="col-md-6">
                <label for="" class='form-control-label'>پلاک<span
                        class='text-danger'>*</span></label>
                <div id="pelak">
                    <input style="width: 70px !important;" v-validate="'required|numeric'" v-model="part4" type='text' :name="'driver['+key+'][tag][part4]'" id="carnum4" class='form-control w-20 text-center ml-1 ' maxlength='2'>
                    <small>{{ errors.first('driver['+key+'][tag][part4]') }}</small>
                    <span class='w-5'>&nbsp;&nbsp;</span>
                    <input style="width: 80px !important;" v-validate="'required|numeric'" v-model="part3" type='text' :name="'driver['+key+'][tag][part3]'" id="carnum3" class='form-control w-30 text-center mx-1' maxlength='3'>
                    <small>{{ errors.first('driver['+key+'][tag][part3]') }}</small>
                    <!--<input v-validate="'required'" v-model="part2" type='text' :name="'carnum2'+this.id" id="carnum2" class='form-control w-15 text-center mx-1' style='padding:0.375rem 0.45rem;' maxlength='1'>-->
                    <select v-validate="'required'" v-model="part2" :name="'driver['+key+'][tag][part2]'" class="form-control w-15 text-center mx-1" style='padding:0.375rem 0.45rem;width: 80px !important;'>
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
                    <small>{{ errors.first('driver['+key+'][tag][part2]') }}</small>
                    <input style="width: 80px !important;" v-validate="'required|numeric'" v-model="part1" type='text' :name="'driver['+key+'][tag][part1]'" id="carnum1" class='form-control w-20 text-center mr-1' maxlength='2'>
                    <small>{{ errors.first('driver['+key+'][tag][part1]') }}</small>
                </div>
<!--                <small>{{ errors.first('requestqtyofpallets'+this.id) }}</small>-->
            </div>
            <div class="col-md-6">
                <label for="" class='form-control-label'>نام و نام خانوادگی</label>
                <input type='text' v-validate="'required'" :name="'driver['+key+'][full_name]'"
                       class='form-control' id="reuestqtyofpallets" onkeyup=''/>
                <small>{{ errors.first('driver['+key+'][full_name]') }}</small>
            </div>
            <div class="col-md-6">
                <label for="" class='form-control-label'>تلفن همراه</label>
                <input type='text' v-validate="'required'" :name="'driver['+key+'][mobile]'"
                       class='form-control' max="11" id="" onkeyup='' />
                <small>{{ errors.first('driver['+index+'][mobile]') }}</small>
            </div>
            <div class="col-sm-12 col-md-6">
                <label for="" class='form-control-label'>قبض</label>
                <table class="table table-bordered">
                    <thead class="thead-dark" style="background-color: #000000">
                    <tr>
                        <th scope="col" style="text-align: center">نوع</th>
                        <th scope="col" style="text-align: center">تاریخ</th>
                        <th scope="col" style="text-align: center">عدد</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td scope="col" style="text-align: center">خالی</td>
                        <td scope="col" style="text-align: center">
                            <input readonly :value="getDate()" type='text' :name="'driver['+key+'][bill][empty][date]'"
                                   class='form-control' onkeyup='' />
                        </td>
                        <td scope="col" style="text-align: center">
                            <input v-model="empty" type='text' :name="'driver['+key+'][bill][empty][number]'"
                                   class='form-control' onkeyup=''/>
                        </td>
                    </tr>
                    <tr>
                        <td scope="col" style="text-align: center">پر</td>
                        <td scope="col" style="text-align: center">
                            <input readonly :value="getDate()" type='text' :name="'driver['+key+'][bill][full][date]'"
                                   class='form-control' onkeyup='' />
                        </td>
                        <td scope="col" style="text-align: center">
                            <input v-model="full" type='text' :name="'driver['+key+'][bill][full][number]'"
                                   class='form-control' onkeyup='' />
                        </td>
                    </tr>
                    <tr>
                        <td scope="col" style="text-align: center">خالص</td>
                        <td scope="col" style="text-align: center">
                            ***
                            <!-- <input readonly :value="getDate()" type='text' :name="'driver['+key+'][bill][net][date]'"
                                   class='form-control' onkeyup='' /> -->
                        </td>
                        <td scope="col" style="text-align: center">
                            <input readonly type='text' :value="full - empty" :name="'driver['+key+'][bill][net][number]'"
                                   class='form-control' onkeyup='' />
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-6">
                <div class="row">
                    <div class="col-sm-6">
                        <button @click="changeRowsCountValue('inc')" style="width:100%" class="btn btn-danger" type="button">+</button>
                    </div>
                    <div class="col-sm-6">
                        <button @click="changeRowsCountValue('dec')" style="width:100%" class="btn btn-warning" type="button">-</button>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <button v-if="rowsCount !== 0" style="width:100%" class="btn btn-success" @click="checkForm($event)" type="submit">ذخیره</button>
            </div>
        </div>
    </div>
</template>

<script>
    import swal from "sweetalert";

    export default {
        name: "ImportDriver",
        data: function () {
            return {
                rowsCount : 0,
                full : "",
                empty : ""
            }
        },
        mounted() {

        },
        methods : {
            changeRowsCountValue : function (type) {
                if (type === 'inc') {
                    this.rowsCount = this.rowsCount + 1;
                } else if (type === 'dec') {
                    if (this.rowsCount !== 0)
                        this.rowsCount = this.rowsCount - 1;
                }
            },
            checkForm : function(event) {
                event.preventDefault();
                this.$validator.validateAll().then(status => {
                    if (status)
                        $("#driverForm").submit();
                    else
                        swal("Oops", "فرم را بررسی کنید!", "error");
                });
            },
            getDate : function() {
                let week = new Array("يكشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه", "شنبه")
                let months = new Array("فروردين", "ارديبهشت", "خرداد", "تير", "مرداد", "شهريور", "مهر", "آبان", "آذر", "دي", "بهمن", "اسفند");
                let today = new Date();
                let d = today.getDay();
                let day = today.getDate();
                let month = today.getMonth() + 1;
                let year = today.getYear();
                year = (window.navigator.userAgent.indexOf('MSIE') > 0) ? year : 1900 + year;
                if (year == 0) {
                    year = 2000;
                }
                if (year < 100) {
                    year += 1900;
                }
                let y = 1;
                for (let i = 0; i < 3000; i += 4) {
                    if (year == i) {
                        y = 2;
                    }
                }
                for (let i = 1; i < 3000; i += 4) {
                    if (year == i) {
                        y = 3;
                    }
                }
                if (y == 1) {
                    year -= ((month < 3) || ((month == 3) && (day < 21))) ? 622 : 621;
                    switch (month) {
                    case 1:
                        (day < 21) ? (month = 10, day += 10) : (month = 11, day -= 20);
                    break;
                    case 2:
                        (day < 20) ? (month = 11, day += 11) : (month = 12, day -= 19);
                    break;
                    case 3:
                        (day < 21) ? (month = 12, day += 9) : (month = 1, day -= 20);
                    break;
                    case 4:
                        (day < 21) ? (month = 1, day += 11) : (month = 2, day -= 20);
                    break;
                    case 5:
                    case 6:
                        (day < 22) ? (month -= 3, day += 10) : (month -= 2, day -= 21);
                    break;
                    case 7:
                    case 8:
                    case 9:
                        (day < 23) ? (month -= 3, day += 9) : (month -= 2, day -= 22);
                    break;
                    case 10:
                        (day < 23) ? (month = 7, day += 8) : (month = 8, day -= 22);
                    break;
                    case 11:
                    case 12:
                        (day < 22) ? (month -= 3, day += 9) : (month -= 2, day -= 21);
                    break;
                    default:
                    break;
                    }
                }
                if (y == 2) {
                    year -= ((month < 3) || ((month == 3) && (day < 20))) ? 622 : 621;
                    switch (month) {
                        case 1:
                            (day < 21) ? (month = 10, day += 10) : (month = 11, day -= 20);
                        break;
                        case 2:
                            (day < 20) ? (month = 11, day += 11) : (month = 12, day -= 19);
                        break;
                        case 3:
                            (day < 20) ? (month = 12, day += 10) : (month = 1, day -= 19);
                        break;
                        case 4:
                            (day < 20) ? (month = 1, day += 12) : (month = 2, day -= 19);
                        break;
                        case 5:
                            (day < 21) ? (month = 2, day += 11) : (month = 3, day -= 20);
                        break;
                        case 6:
                            (day < 21) ? (month = 3, day += 11) : (month = 4, day -= 20);
                        break;
                        case 7:
                            (day < 22) ? (month = 4, day += 10) : (month = 5, day -= 21);
                        break;
                        case 8:
                            (day < 22) ? (month = 5, day += 10) : (month = 6, day -= 21);
                        break;
                        case 9:
                            (day < 22) ? (month = 6, day += 10) : (month = 7, day -= 21);
                        break;
                        case 10:
                            (day < 22) ? (month = 7, day += 9) : (month = 8, day -= 21);
                        break;
                        case 11:
                            (day < 21) ? (month = 8, day += 10) : (month = 9, day -= 20);
                        break;
                        case 12:
                            (day < 21) ? (month = 9, day += 10) : (month = 10, day -= 20);
                        break;
                        default:
                        break;
                    }
                }
                if (y == 3) {
                    year -= ((month < 3) || ((month == 3) && (day < 21))) ? 622 : 621;
                    switch (month) {
                    case 1:
                        (day < 20) ? (month = 10, day += 11) : (month = 11, day -= 19);
                    break;
                    case 2:
                        (day < 19) ? (month = 11, day += 12) : (month = 12, day -= 18);
                    break;
                    case 3:
                        (day < 21) ? (month = 12, day += 10) : (month = 1, day -= 20);
                    break;
                    case 4:
                        (day < 21) ? (month = 1, day += 11) : (month = 2, day -= 20);
                    break;
                    case 5:
                    case 6:
                        (day < 22) ? (month -= 3, day += 10) : (month -= 2, day -= 21);
                    break;
                    case 7:
                    case 8:
                    case 9:
                        (day < 23) ? (month -= 3, day += 9) : (month -= 2, day -= 22);
                    break;
                    case 10:
                        (day < 23) ? (month = 7, day += 8) : (month = 8, day -= 22);
                    break;
                    case 11:
                    case 12:
                        (day < 22) ? (month -= 3, day += 9) : (month -= 2, day -= 21);
                    break;
                    default:
                    break;
                    }
                }
                return day + "/" + month + "/" + year;
            }
        }
    }
</script>

<style scoped>
    #pelak {
        text-align: center;
        background-image: url("https://hamyartarkhis.com/panel/assets/images/pelak.jpeg");
        /*background-image: url("http://localhost:8000/panel/assets/images/pelak.jpeg");*/
        height:100px;
        background-repeat: no-repeat;
        background-position: center;
        padding-left: 57px;
        padding-top: 32px;
        background-size: contain;
    }
</style>