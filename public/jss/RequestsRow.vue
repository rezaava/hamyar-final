<template>
    <tr id="tr">
    <td class='text-center' id='td1'>{{this.id}}</td>
    <td class='text-center' id='td1'>{{grade}}</td>
    <td class='text-center' id='td2' style="width: 70px">{{size}}</td>
    <td class='text-center' id='td3'>{{polet_count}}</td>
    <td class='text-center' id='td4'>{{carton_count}}</td>
    <td v-if="this.type == '1'" class='text-center' id='td5'>{{kashi_count}}</td>
    <td class='text-center' id='td6'>{{carton_weight}}</td>
    <td class='text-center' id='td7'>{{getsq}}</td>
    <td class='text-center' id='td8'>{{getcartons}}</td>
    <td class='text-center' id='td9'>{{getqty}}</td>
    <td class='text-center' id='td10'>{{price}}</td>
    <td class='text-center' id='td11'>{{total_price}}</td>
    <td class='text-center' id='td12'>{{net_weight}}</td>
    <td class='text-center' id='td13'>{{gross}}</td>
    </tr>
</template>

<script>
    export default {
        name: "RequestsRow",
        props: ['id' , 'type'],
        data : function(){
            return {
                size : '',
                grade : '',
                height : 0,
                width : 0,
                length : 0,
                polet_count : '',
                carton_count : '',
                kashi_count : '',
                bolok_count : '',
                carton_weight : '',
                sq : '',
                qty : '',
                price : '',
                total_price : '',
                net_weight : '',
                gross : '',
            }
        },
        created : function () {
            Event.$on('updateRow',(object) => {
                if (object.key === this.id){
                    if (this.type == "1"){
                        this.size = object.height+"*"+object.width;
                    } else {
                        this.size = object.height+"*"+object.width+"*"+object.length;
                        this.length = object.length;
                    }
                    this.size = parseFloat(this.size).toFixed(2);
                    this.height = object.height;
                    this.width = object.width;
                    this.grade = object.grade;
                    this.polet_count = object.polet_count;
                    this.carton_count = object.carton_count;
                    if (this.type == "1"){
                        this.kashi_count = object.kashi_count;
                    } else {
                        this.bolok_count = object.bolok_count;
                    }
                    this.carton_weight = object.carton_weight;
                    this.qty = object.qty;
                    this.price = object.price;
                    this.total_price = object.total_price;
                    this.net_weight = object.net_weight;
                    this.gross = object.gross;
                }
            });
        },
        computed : {
            getsq : function () {
                if (this.type == "1") {
                    return parseFloat(((parseFloat(this.height) * parseFloat(this.width)) * parseFloat(this.kashi_count)) / 10000).toFixed(2);
                } else {
                    return parseFloat(((parseFloat(this.height) * parseFloat(this.width) * parseFloat(this.length))) / 1000000).toFixed(2);
                }
            },
            getcartons : function () {
                return parseInt(this.polet_count)*parseInt(this.carton_count);
            },
            getqty : function () {
                return Math.round(this.qty * 100) / 100;
            }
        }
    }
</script>

<style scoped>

</style>
