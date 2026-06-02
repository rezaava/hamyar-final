<template>
    <div>
        <h3>پکینگ شماره {{number_of_pack}}</h3>
        <hr>
        <div class="row">
            <input type="hidden" :name="'requestid'+this.num" v-model="id" />
            <div class="col-12 col-md-1">
                <div class="form-group">
                    <label for="" class="form-control-label">طول</label>
                    <input v-validate="'required|decimal'" v-bind:name="'requestheight'+this.num" v-model="height" type="text" class="form-control" value="">
                    <small>{{ errors.first('requestheight' + this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-1">
                <div class="form-group">
                    <label for="" class="form-control-label">عرض</label>
                    <input v-model="width" type="text" class="form-control" v-validate="'required|decimal'" v-bind:name="'requestwidth'+this.num">
                    <small>{{ errors.first('requestwidth'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">تعداد پالت ها</label>
                    <input v-validate="'required|numeric'" v-model="polet_count" type="text" class="form-control" v-bind:name="'requestqtyofpallets'+this.num">
                    <small>{{ errors.first('requestqtyofpallets'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">تعداد کارتن ها در هر پالت</label>
                    <input v-validate="'required|numeric'" :name="'requestqtyofcartons'+this.num" v-model="carton_count" type="text" class="form-control" value="">
                    <small>{{ errors.first('requestqtyofcartons'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">تعداد کاشی در هر کارتن</label>
                    <input v-validate="'required|numeric'" v-model="kashi_count" type="text" class="form-control" :name="'requestqtyoftile'+this.num">
                    <small>{{ errors.first('requestqtyoftile'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">وزن هر کارتن</label>
                    <input v-validate="'required|decimal'" :name="'requestweightofcarton'+this.num" v-model="carton_weight" type="text" class="form-control" value="">
                    <small>{{ errors.first('requestweightofcarton'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">متر مربع در هر کارتن</label>
                    <input v-bind:value="getsq" type="text" class="form-control" readonly :name="'requestsqmeterincarton'+this.num">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">کارتن ها</label>
                    <input v-bind:value="getcartons" v-validate="'required'" :name="'requestcartons'+this.num" type="text" class="form-control" readonly>
                    <small>{{ errors.first('requestcartons'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">متراژ کل</label>
                    <input v-validate="'required'" :name="'requestqtysqm'+this.num" v-bind:value="getqty" type="text" class="form-control" readonly>
                    <small>{{ errors.first('requestqtysqm'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">قیمت واحد</label>
                    <input v-validate="'required|decimal'" :name="'requestunitprice'+this.num" v-model="price" type="text" class="form-control">
                    <small>{{ errors.first('requestunitprice'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">قیمت مجموع</label>
                    <input v-bind:value="gettotalprice" type="text" class="form-control" readonly :name="'requesttotalprice'+this.num">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">وزن خالص</label>
                    <input v-validate="'required|decimal'" :name="'requestnetweight'+this.num" v-bind:value="getNetWeight" type="text" class="form-control" readonly>
                    <small>{{ errors.first('requestnetweight'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="" class="form-control-label">وزن ناخالص</label>
                    <input v-validate="'required|numeric'" v-model="gross" type="text" :name="'requestgrossweight'+this.num" class="form-control" value="">
                    <small>{{ errors.first('requestgrossweight'+this.num) }}</small>
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label for="" class="form-control-label">شرح کالا</label>
                    <textarea v-model="description" class="form-control"></textarea>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "EditRequestForm",
        props : ['pack','num'],
        data : function(){
            return {
                number_of_pack : 0,
                id : 0,
                description : '',
                height : '',
                width : '',
                polet_count : '',
                carton_count : '',
                kashi_count : '',
                carton_weight : '',
                cartons : '',
                sq : '',
                qty : '',
                price : '',
                total_price : '',
                net_weight : '',
                gross : '',
            }
        },
        mounted : function () {
            this.number_of_pack = this.num;
            console.log(this.pack);
            let pack = this.pack.size;
            let size = pack.split("*");
            this.height = size[0];
            this.width = size[1];
            this.polet_count = this.pack.pallet_count;
            this.carton_count = this.pack.carton_in_pallet_count;
            this.carton_weight = this.pack.carton_weight;
            this.kashi_count = this.pack.tile_in_carton_count;
            this.price = this.pack.unit_price;
            this.gross = this.pack.gross_weight;
            this.id = this.pack.id;
        },
        computed : {
            getsq : function () {
                // this.sq = ((parseFloat(this.height)*parseFloat(this.width))*parseFloat(this.kashi_count))/10000;
                // return this.sq;
                this.sq = ((parseFloat(this.height)*parseFloat(this.width))*parseFloat(this.kashi_count))/10000;
                let temp = this.sq.toString().split(".");
                let size = temp[0].length;
                size = size + 2;
                this.sq = this.sq.toPrecision(size);
                return this.sq;
            },
            getcartons : function () {
                this.cartons = parseInt(this.polet_count)*parseInt(this.carton_count);
                return this.cartons;
            },
            getqty : function () {
                this.qty = Math.round(parseFloat(this.cartons)*parseFloat(this.sq)*100)/100;
                return this.qty;
            },
            gettotalprice : function () {
                let b = 0;
                if (this.price !== "") {
                    b = this.price.toString().replace(/,/g, "");
                }else {
                    b = this.price;
                }
                this.total_price = (parseFloat(this.price) * parseFloat(this.qty));
                if (this.total_price !== "") {
                    this.total_price = new Intl.NumberFormat().format(this.total_price);
                }
                // this.total_price = new Intl.NumberFormat().format(this.total_price);
                return this.total_price;
            },
            getNetWeight : function () {
                if (this.gross === "")
                    return 0;
                this.net_weight = this.gross - (this.polet_count * 10);
                return this.net_weight;
            }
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
