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
        name: "ImportRow",
        props : ["id"],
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