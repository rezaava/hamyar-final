<template>
    <div class="card" id="request">
        <div class="col-xl-12 col-lg-12 col-md-12">
            <div class="widget-content widget-content-area">

                <h3>اطلاعات پکینگ</h3>
                <input name="is_yazd" id="is_yazd1" type="radio" value="1" checked>
                <label for="is_yazd1" >اظهار از یزد</label>
                <input name="is_yazd" id="is_yazd0" type="radio" value="0">
                <label for="is_yazd0">دور اظهاری</label>

                <br/>
                <br/>
                <input name="is_plomp" id="is_plomp0" type="radio" value="0" checked>
                <label for="is_plomp0" >حامل فاقد پلمپ</label>
                <input name="is_plomp" id="is_plomp1" type="radio" value="1">
                <label for="is_plomp1">حامل دارای پلمپ</label>

                <br/>
                <br/>

                <input v-validate="'required'" name="type" type="radio" id="one" value="1" v-model="type" v-on:change="selectType" :disabled="data.requests.length > 0" required>
                <label for="one" >کاشی</label>
                <input name="type" type="radio" id="two" value="2" v-model="type" v-on:change="selectType" :disabled="data.requests.length > 0" required>
                <label for="two">هبلکس</label>

                <input type="text" name="type" v-bind:value="type" hidden/>

                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table  class="table mb-4">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="text-center">#</th>
                                        <th scope="col" class="text-center">درجه</th>
                                        <th scope="col" class="text-center">اندازه</th>
                                        <th scope="col" class="text-center">تعداد پالت ها</th>
                                        <th v-if="type == '1'" scope="col" class="text-center">تعداد کارتن ها در هر پالت</th>
                                        <th v-if="type == '1'" scope="col" class="text-center">تعداد کاشی در هر کارتن</th>
                                        <th v-if="type == '2'" scope="col" class="text-center">تعداد هبلکس در پالت</th>
                                        <th v-if="type == '1'" scope="col" class="text-center">وزن هر کارتن</th>
                                        <th v-if="type == '2'" scope="col" class="text-center">وزن هر هبلکس</th>
                                        <th v-if="type == '1'" scope="col" class="text-center">متراژ هر کارتن</th>
                                        <th v-if="type == '2'" scope="col" class="text-center">متراژ هر هبلکس</th>
                                        <th scope="col" class="text-center">کارتن ها</th>
                                        <th scope="col" class="text-center">متراژ کل</th>
                                        <th scope="col" class="text-center">ارزش دلاری</th>
                                        <th scope="col" class="text-center">مجموع ارزش دلاری</th>
                                        <th scope="col" class="text-center">وزن خالص</th>
                                        <th scope="col" class="text-center">وزن ناخالص</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <requests-row v-for="row in data.requests" :key="row.key"
                                                  :type="type"
                                                  :id="row.key"></requests-row>
                                    <tr class='table-light'>
                                        <td class='text-center'><strong>مجموع</strong></td>
                                        <td class='text-center' id='td2'></td>
                                        <td class='text-center' id='td3'></td>
                                        <td class='text-center' id='td4'></td>
                                        <td class='text-center' id='td5'></td>
                                        <td class='text-center' id='td6'></td>
                                        <td class='text-center' id='td7'></td>
                                        <td class='text-center' id='td8'></td>
                                        <td class='text-center' id='td9'></td>
                                        <td class='text-center' id='td10'></td>
                                        <td class='text-center' id='td11'></td>
                                        <td class='text-center' id='td12'></td>
                                        <td class='text-center' id='td14'></td>
                                        <td v-if="type == '1'" class='text-center' id='td13'></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="pack_count" :value="rowCount" id="pack_count">
                    <div id="requestForm">
                        <create-request-form v-for="request in data.requests"
                                             :key="request.key"
                                             :id="request.key"
                                             :type="type"
                                             :fa="fac"
                                             :kh="khas"

                        ></create-request-form>
                    </div>
                    <p style="margin-top:3em"></p>
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <button  type="button" class="btn btn-success" id="btn" v-on:click="addRow">
                            <i class="fa fa-plus"></i>
                        </button>
                        <button type="button" class="btn btn-warning" id="btnhide" v-on:click="subRow">
                            <i class="fa fa-window-minimize"></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "createRequest",
    props:['factory','khas'],
    data: function () {
        return {
            type: '1',
            fac: '',
            kh:'',
            data: {
                requests: [],
                isTypeSelected: false,
                last_key: 0,
            },
        }
    },
    mounted: function () {
        $('form input').keydown(function (e) {
            if (e.keyCode == 13) {
                e.preventDefault();
                return false;
            }
        });
        this.fac= this.factory;

    },
    methods: {
        addRow: function () {
            this.data.requests.push({
                key: ++this.data.last_key,
                // size : '',
                // polet_count : '',
                // carton_count : '',
                // kashi_count : '',
                // carton_weight : '',
                // sq : '',
                // cartons : '',
                // qty : '',
                // price : '',
                // total_price : '',
                // net_weight : '',
                // gross : '',
            });
        },
        selectType: function () {
            this.data.isTypeSelected = true;
            console.log("etest");
        },
        subRow: function () {
            if (this.data.requests.length >= 1) {
                this.data.requests.pop();
                --this.data.last_key
            }
        }
    },
    computed: {
        getRequests: function () {
            return this.data.requests;
        },
        rowCount: function () {
            return this.data.requests.length;
        }
    }
}
</script>
