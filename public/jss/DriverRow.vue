<template>
    <tr id="ridertr">
    <td class='text-center' id='td1'>{{this.id}}</td>
    <td class='text-center' id='td2' style="width: 122px">{{getPluck}}</td>
    <td class='text-center' id='td1.5'>{{transit}}</td>
    <td class='text-center' id='td3'>{{meli_code}}</td>
    <td class='text-center' id='td4'>{{name}}</td>
    <td class='text-center' id='td5'>{{mobile}}</td>
    <td class='text-center' id='td6'>{{type}}</td>
    <td class='text-center' id='td7'>{{pollet_count}}</td>
    <td class='text-center' id='td8'>{{empty_weight}}</td>
    <td class='text-center' id='td9'>{{full_weight}}</td>
    </tr>
</template>

<script>
    export default {
        name: "DriverRow",
        props : ['id'],
        data : function() {
            return {
                part1: '',
                part2: '',
                part3: '',
                part4: '',
                transit : '',
                meli_code: '',
                mobile : '',
                name: '',
                type: '',
                pollet_count: '',
                empty_weight: '',
                full_weight: '',
            }
        },
        created : function () {
            Event.$on('updateDriverRow',function (object) {
                if (object.key === this.id) {
                    this.part1 = object.part1;
                    this.part2 = object.part2;
                    this.part3 = object.part3;
                    this.part4 = object.part4;
                    this.transit = object.transit;
                    this.meli_code = object.meli_code;
                    this.mobile = object.mobile;
                    this.name = object.name;
                    this.type = object.type;
                    this.pollet_count = object.pollet_count;
                    this.empty_weight = object.empty_weight;
                    this.full_weight = object.full_weight;
                }
            }.bind(this));
        },
        computed : {
            getPluck : function () {
                return this.part1+" "+this.part2+" "+this.part3+" - "+this.part4;
            }
        }
    }
</script>

<style scoped>

</style>
