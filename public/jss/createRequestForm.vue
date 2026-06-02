<template>
    <div id="input" class='isset'>
        <hr>
        <div class='row mb-3 input'>
            <div class='col-12'>
                <h4><strong>ردیف شماره {{ this.id }}</strong></h4>
            </div>
        </div>
        <div class='row'>
            <!--<div class='col-12'>-->
                <!--<div class='form-group'>-->
                    <!--<label for="editor" class='form-control-label'>شرح کالا</label>-->
                    <!--<textarea type='text' :name="'requestdesc'+ this.id" id="editor" class='form-control'-->
                              <!--v-model="description"></textarea>-->
                <!--</div>-->
            <!--</div>-->

            <div class='col-5'>
                <div class='form-group'>
                    <label for="editor" class='form-control-label'>شرح کالا <span class='text-danger'>*</span></label>
                    <textarea type='text' :name="'requestdesc'+ this.id" id="editor" class='form-control' rows="4" v-validate="'required'"
                              v-model="description"></textarea>
                </div>
            </div>
            <div class='col-3'>
                <label class='form-control-label'>درجه کالا <span class='text-danger'>*</span></label>
                <div class="form-group" style="margin-top: 10px;">
                    <input v-on:input="sendToRow" type="text" :id="'test-rang' + this.id" :name="'requestgrade'+ this.id" v-validate="'required'">
                </div>
            </div>
            <div class='col-4'>
                <div class='form-group'>
                    <label for="editor" class='form-control-label'>حواله</label>
                    <textarea type='text' :name="'requesthavale'+ this.id" id="" class='form-control' rows="4"
                              v-model="havale"></textarea>
                </div>
            </div>

        </div>


        <div class='row mb-3'>



            <div class='col-12 col-md-3 input-group'>
                <label for="requestsize" class='form-control-label'>طول و عرض<span v-if="this.type == 2"> و ارتفاع</span><span class='text-danger'>*</span></label>
                <div class="input-group">
                    <input placeholder="طول" type="text" class="form-control" v-bind:name="'requestheight'+this.id" onkeyup='' v-model="height" v-validate="'required|decimal'" id="requestsize">
                    <input placeholder="عرض" type="text" class="form-control" v-validate="'required|decimal'" v-bind:name="'requestwidth'+this.id" id="" onkeyup='' v-model="width" >
                    <input v-if="this.type == 2" placeholder="ارتفاع" type="text" class="form-control" v-validate="'required|decimal'" v-bind:name="'requestlength'+this.id" id="" onkeyup='' v-model="length" >
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <label for="requestqtyofpallets" class='form-control-label'>تعداد پالت ها<span
                    class='text-danger'>*</span></label>
                <input type='text' v-validate="'required|numeric'" v-bind:name="'requestqtyofpallets'+this.id"
                       class='form-control' id="requestqtyofpallets" onkeyup='' v-model="polet_count"/>
            </div>
            <div class='col-12 col-md-3'>
                <label for="requestqtyofcartons" class='form-control-label'>تعداد <span v-if="this.type == 1">کارتن ها</span><span v-if="this.type == 2">هبلکس</span> در هر پالت<span
                    class='text-danger'>*</span></label>
                <input type='text' v-validate="'required|numeric'" class='form-control'
                       :name="'requestqtyofcartons'+this.id" id="requestqtyofcartons" value='1' onkeyup=''
                       v-model="carton_count"/>
            </div>
            <div class='col-12 col-md-3' v-if="this.type == 1">
                <label for="requestqtyoftile" class='form-control-label'>تعداد کاشی در هر کارتن<span
                    class='text-danger'>*</span></label>
                <input type='text' v-validate="'required|numeric'" class='form-control'
                       :name="'requestqtyoftile'+this.id" id="requestqtyoftile" value='1' onkeyup=''
                       v-model="kashi_count">
            </div>
        </div>
        <div class='row mb-3'>
            <div class='col-12 col-md-3'>
                <label for="requestweightofcarton" class='form-control-label'>وزن هر <span v-if="this.type == 1">کارتن</span><span v-if="this.type == 2">هبلکس</span><span
                    class='text-danger'>*</span></label>
                <input type='text' v-validate="'required|decimal'" class='form-control'
                       :name="'requestweightofcarton'+this.id" id="requestweightofcarton" value='1' onkeyup=''
                       v-model="carton_weight">
            </div>
            <div class='col-12 col-md-3'>
                <label for="requestsqmeterincarton" class='form-control-label'>متراژ هر <span v-if="this.type == 1">کارتن</span><span v-if="this.type == 2"> هبلکس (متر مکعب) </span><span
                    class='text-danger'>*</span></label>
                <input type='text' v-validate="'required|decimal'" class='form-control'  readonly
                       :name="'requestsqmeterincarton'+this.id" id="requestsqmeterincarton" v-bind:value="getsq"
                       onkeyup=''/>

            </div>

            <div class='col-12 col-md-3' v-if="kh==0" >
                <label for="requestcartons" class='form-control-label'><span v-if="type == 1">کارتن ها</span><span v-if="type == 2">تعداد هبلکس</span><span
                    class='text-danger'>*</span></label>
                <input type='text' v-validate="'required'" class='form-control' readonly
                       :name="'requestcartons'+this.id" id="requestcartons" v-bind:value='getcartons' onkeyup=''/>
            </div>

            <div class='col-12 col-md-3' v-else>
                <label for="requestcartons" class='form-control-label'><span v-if="type == 1">کارتن ها</span><span v-if="type == 2">تعداد هبلکس</span><span
                    class='text-danger'>*</span></label>
                <input type='text' v-validate="'required'" class='form-control'
                       :name="'requestcartons'+this.id" id="requestcartons"  v-on:input="getcartons"  onkeyup=''/>
            </div>

            <div class='col-12 col-md-3' v-if="kh==0" >
                <label for="requestqtysqm" class='form-control-label'>متراژ کل<span v-if="this.type == 2"> (متر مکعب) </span><span class='text-danger'>*</span></label>
                <input type='text' v-validate="'required'" class='form-control' :name="'requestqtysqm'+this.id"
                       id="requestqtysqm" readonly v-bind:value='getqty' onkeyup=''/>
            </div>
            <div class='col-12 col-md-3' v-else >
                <label for="requestqtysqm" class='form-control-label'>متراژ کل<span v-if="this.type == 2"> (متر مکعب) </span><span class='text-danger'>*</span></label>
                <input type='text' v-validate="'required'" class='form-control' :name="'requestqtysqm'+this.id"
                       :id="'requestqtysqm'+this.id" v-on:input="test"   onkeyup=''/>
            </div>

        </div>
        <div class='row mb-3'>
            <div class='col-12 col-md-3'>
                <label for="requestunitprice" class='form-control-label'>ارزش دلاری<span
                    class='text-danger'>*</span></label>
                <input type='text' v-validate="'required|decimal'" class='form-control'
                       :name="'requestunitprice'+this.id" id="requestunitprice" value='1' onkeyup='' v-model="price"/>
            </div>
            <div class='col-12 col-md-3'>
                <label for="requesttotalprice" class='form-control-label'>مجموع ارزش دلاری<span
                    class='text-danger'>*</span></label>
                <input type='text' readonly class='form-control' :name="'requesttotalprice'+this.id"
                       id="requesttotalprice" v-bind:value='gettotalprice' onkeyup='' />
            </div>
            <div class='col-12 col-md-3'>
                <label for="requestnetweight" class='form-control-label'>وزن خالص<span
                    class='text-danger'>*</span></label>
                <input type='text' v-validate="'required|decimal'" readonly class='form-control'
                       :name="'requestnetweight'+this.id" id="requestnetweight" value='1' onkeyup=''
                       v-bind:value="getNetWeight"/>
            </div>
            <div class='col-12 col-md-3'>
                <label for="requestgrossweight" class='form-control-label'>وزن ناخالص<span class='text-danger'>*</span></label>
                <input type='text' v-validate="'required|decimal'" class='form-control'
                       :name="'requestgrossweight'+this.id" id="requestgrossweight" value='1' onkeyup=''
                       v-model="gross"/>
            </div>
<!--            <div class="btn-group" role="group" aria-label="Basic example">-->
<!--                <button type="button" class="btn btn-warning" id="btnhide" v-on:click="subRow">-->
<!--                    <i class="fa fa-window-minimize"></i>-->
<!--                </button>-->
<!--            </div>-->
        </div>
        <!--<div class='row mb-3'>-->
        <!--<div class='col-12'>-->
        <!--<button class='btn btn-success' id="btn" onclick=''><i class='fas fa-plus'></i></button>-->
        <!--<button class='btn btn-danger mr-2' id="btnhide" onclick=''><i class='fas fa-minus'></i></button>-->
        <!--</div>-->
        <!--</div>-->
    </div>
</template>

<script>
export default {
    name: "createRequestForm",
    props: ['id' , 'type','fa','kh'],
    data: function () {
        return {
            key: '',
            description: '',
            height: '',
            width: '',
            length: '',
            havale : '',
            grade : '',
            polet_count: '',
            carton_count: '',
            kashi_count: '',
            carton_weight: '',
            cartons: '',
            sq: '',
            qty: '',
            price: '',
            total_price: '',
            net_weight: '',
            gross: '',
            fact:'',
        }
    },

    methods: {
        test: function (){
            this.qty = document.getElementById('requestqtysqm' + this.id).value;
        },
        sendToRow: function () {
            this.grade = this.getgrade();
            let object = this.$data;
            Event.$emit('updateRow', object);
        },
        getgrade: function () {
            this.grade = document.getElementById('test-rang' + this.id).value;
            return this.grade;
        },
    },
    watch: {
        description: function () {
            this.sendToRow();
        },
        height: function () {
            this.sendToRow();
        },
        havale : function () {
            this.sendToRow();
        },
        width: function () {
            this.sendToRow();
        },
        length: function () {
            this.sendToRow();
        },
        polet_count: function () {
            this.sendToRow();
        },
        carton_count: function () {

            this.sendToRow();
        },
        kashi_count: function () {
            this.sendToRow();
        },
        carton_weight: function () {
            this.sendToRow();
        },
        sq: function () {
            this.sendToRow();
        },
        cartons: function () {
            this.sendToRow();
        },
        qty: function () {
            this.sendToRow();
        },
        price: function (val) {
            this.sendToRow();
            if (this.price !== "") {
                this.price = parseFloat(temp);
            }
        },
        total_price: function () {
            this.sendToRow();
        },
        grade: function () {
            this.sendToRow();
        },
        net_weight: function () {
            this.sendToRow();
        },
        gross: function () {
            this.sendToRow();
        }
    },
    mounted: function () {
        this.fact=this.fa;
        this.key = this.id;
        // alert("jj");
        var funcSend = this.sendToRow;
        $("#test-rang"+this.id).ionRangeSlider({
            grid: true,
            from: 3,
            grid_num: 1,
            grid_snap: false,
            values: [
                "A", "B", "C", "G", "1", "2", "3" , "4"
            ],
            skin: "round",
            onFinish: function () {
                funcSend();
            }
        });

    },
    computed: {
        //metraj har carton
        getsq: function () {
            // this.sq = ((parseFloat(this.height)*parseFloat(this.width))*parseFloat(this.kashi_count))/10000;
            if (this.type == "1"){
                this.sq = ((parseFloat(this.height) * parseFloat(this.width)) * parseFloat(this.kashi_count)) / 10000;
            } else {
                this.sq = ((parseFloat(this.height) * parseFloat(this.width) * parseFloat(this.length))) / 1000000;
            }
            let temp = this.sq.toString().split(".");
            let size = temp[0].length;
            // alert("old size="+size);
            // alert("fact="+this.fact);

            if((this.fact==61)){
                size = size + 3;
            }else if((this.fact==19)||((this.fact==32)||(this.fact==16))){
                size = size + 4;
            }
            else{
                size = size + 2;
            }
            // alert("size="+size);
            // alert("sq="+this.sq);
            this.sq = this.sq.toPrecision(size);

            // alert("sq="+this.sq);
            return this.sq;
        },
        //tedad carton
        getcartons: function () {
            this.cartons = parseInt(this.polet_count) * parseInt(this.carton_count);
            return this.cartons;
        },
        getqty: function () {
            // this.qty = Math.round(parseFloat(this.cartons) * parseFloat(this.sq) * 1000) / 1000;

            this.qty = parseFloat(this.cartons) * parseFloat(this.sq) ;
            let temp = this.qty.toString().split(".");
            let size = temp[0].length;
              this.qty = this.qty.toPrecision(size+5);


            return this.qty;
        },
        gettotalprice: function () {
            let b = 0;
            if (this.price !== "") {
                b = this.price.toString().replace(/,/g, "");
            } else {
                b = this.price;
            }

            this.total_price = (parseFloat(this.price) * parseFloat(this.qty));
            if (this.total_price !== "") {
                this.total_price = new Intl.NumberFormat().format(this.total_price);
            }
            // this.total_price = new Intl.NumberFormat().format(this.total_price);
            return this.total_price;
        },
        getNetWeight: function () {
            if (this.gross === "")
                return 0;
            this.net_weight = this.gross - (this.polet_count * 10);
            return this.net_weight;
        }
    },
    created: function () {
        Event.$on("checkRequestForm", function () {
            this.$validator.validateAll().then(status => {
                Event.$emit("checkRequestFormResult", status);
            });
        }.bind(this));

    }
}
</script>

<style scoped>

</style>
