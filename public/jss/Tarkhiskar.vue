<template>
    <div class="form-group">
        <label class="form-control-label ml-1">نام ترخیص کار</label>
        <select class="form-control" data-live-search="true" name="tarkhis_id" v-model="selected">
            <option value="" disabled selected>ترخیص کار را مشخص کنید</option>
            <option v-for="t in gettarkhiskar" v-bind:value="t.id">{{t.name+" "+t.family}}</option>
            <option value="">سایر</option>
        </select>
    </div>
</template>

<script>
    export default {
        name: "Tarkhiskar",
        props : ['lists'],
        data : function(){
            return {
                tarkhiskar : [],
                selected : 'ترخیص کار را مشخص کنید',
            }
        },
        methods : {
            selectChange : function () {
            }
        },
        mounted : function () {
            this.tarkhiskar = this.lists;
        },
        created : function(){
            Event.$on('UpdateTarkhiskarList',function (object) {
                this.tarkhiskar.push(object);
            }.bind(this));
        },
        watch : {
            selected : function (value) {
                if (value === "سایر") {
                    Event.$emit('newTarkhiskar');
                }else{
                    Event.$emit('offTarkhiskar');
                }
            }
        },
        computed : {
            gettarkhiskar : function () {
                return this.tarkhiskar;
            }
        }
    }
</script>

<style scoped>

</style>
