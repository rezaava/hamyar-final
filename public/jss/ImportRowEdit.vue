<template>
    <tr id="tr">
        <td class='text-center' id='td2' style="width: 70px">{{description}}</td>
        <td class='text-center' id='td3'>{{rate}}</td>
        <td class='text-center' id='td4'>{{count}}</td>
        <td class='text-center' id='td5'>{{price}}</td>
        <td class='text-center' id='td6'>{{net_weight}}</td>
        <td class='text-center' id='td10'>{{gross_weight}}</td>
    </tr>
</template>
<script>
    export default {
        name: "ImportRowEdit",
        props : ["id","packing"],
        data : function(){
            return {
                description : '',
                rate : '',
                count : '',
                price : '',
                net_weight : '',
                gross_weight : '',
            }
        },
        created : function () {
            this.description = this.packing.description;
            this.rate = this.packing.rate;
            this.count = this.packing.count;
            this.price = this.packing.price;
            this.net_weight = this.packing.net_weight;
            this.gross_weight = this.packing.gross_weight;
            Event.$on('importRow',(object) => {
                if (object.key === this.id){
                    this.description = object.description;
                    this.rate = object.rate;
                    this.count = object.count;
                    this.price = object.price;
                    this.net_weight = object.net_weight;
                    this.gross_weight = object.gross_weight;
                }
            });
        },
        computed : {
        }
    }
</script>
<style scoped>
</style>