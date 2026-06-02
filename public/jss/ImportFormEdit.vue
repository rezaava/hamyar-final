<template>
    <div id="input" class='isset'>
        <hr>
        <input type="hidden" v-bind:name="'packing['+this.id+'][id]'" v-model="key">
        <div class='row mb-3'>
            <div class='col-12 col-md-3'>
                <label for="requestqtyofpallets" class='form-control-label'>شرح کالا<span class='text-danger'>*</span></label>
                <input @keyup="sendToRow" type='text' v-validate="'required'" v-bind:name="'packing['+this.id+'][description]'" class='form-control' id="" onkeyup='' v-model="description"/>
                <small>{{ errors.first('packing['+this.id+'][description]') }}</small>
            </div>
            <div class='col-12 col-md-3'>
                <label for="requestqtyofpallets" class='form-control-label'>تعرفه<span class='text-danger'>*</span></label>
                <input @keyup="sendToRow" type='text' v-validate="'required'" v-bind:name="'packing['+this.id+'][rate]'" class='form-control' id="requestqtyofpallets" onkeyup='' v-model="rate"/>
                <small>{{ errors.first('packing['+this.id+'][rate]') }}</small>
            </div>
            <div class='col-12 col-md-3'>
                <label for="requestqtyofcartons" class='form-control-label'>تعداد<span class='text-danger'>*</span></label>
                <input @keyup="sendToRow" type='text' v-validate="'required'" class='form-control' :name="'packing['+this.id+'][count]'" id="requestqtyofcartons" value='1' onkeyup='' v-model="count"/>
                <small>{{ errors.first('packing['+this.id+'][count]') }}</small>
            </div>
            <div class='col-12 col-md-3'>
                <label for="requestweightofcarton" class='form-control-label'>قیمت<span class='text-danger'>*</span></label>
                <input @keyup="sendToRow" type='text' v-validate="'required|decimal'" class='form-control' :name="'packing['+this.id+'][price]'" id="requestweightofcarton" value='1' onkeyup='' v-model="price">
                <small>{{ errors.first('packing['+this.id+'][price]') }}</small>
            </div>
        </div>
        <div class='row mb-3'>
            <div class='col-12 col-md-3'>
            <label for="requestsqmeterincarton"  class='form-control-label'>وزن خالص<span class='text-danger'>*</span></label>
            <input @keyup="sendToRow" type='text' v-validate="'required'" v-model="net_weight" class='form-control' :name="'packing['+this.id+'][net_weight]'" id="requestsqmeterincarton" onkeyup=''/>
                <small>{{ errors.first('packing['+this.id+'][net_weight]') }}</small>
        </div>
            <div class='col-12 col-md-3'>
                <label for="requestcartons" class='form-control-label'>وزن ناخالص<span class='text-danger'>*</span></label>
                <input @keyup="sendToRow" type='text' v-validate="'required'" class='form-control' v-model="gross_weight" :name="'packing['+this.id+'][gross_weight]'"  id="requestcartons" onkeyup=''/>
                <small>{{ errors.first('packing['+this.id+'][gross_weight]') }}</small>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "ImportForm",
        props : ["packing"],
        data : function () {
            return {
                key : '',
                description : '',
                rate : '',
                count : '',
                price : '',
                net_weight : '',
                gross_weight : '',
            }
        },
        mounted : function() {
            this.key = this.packing.id;
            this.description = this.packing.description;
            this.rate = this.packing.rate;
            this.count = this.packing.count;
            this.price = this.packing.price;
            this.net_weight = this.packing.net_weight;
            this.gross_weight = this.packing.gross_weight;
            // this.key = this.id;
            Event.$on("checkImportForm",function () {
                this.$validator.validateAll().then(status=>{
                    Event.$emit("checkImportFormResult",status);
                });
            }.bind(this));
        },
        methods : {
            sendToRow() {
                let object = this.$data;
                Event.$emit('importRow',object);
            },
        },
        watch : {

        }
    }
</script>

<style scoped>

</style>