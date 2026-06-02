<template>
    <div>
        <div v-for="(row,index) in rowsCount" class="row mb-3">
            <div class="col-sm-4">
                <label for="" class='form-control-label'>عنوان<span
                        class='text-danger'>*</span></label>
                <input type='text' v-validate="'required|numeric'" :name="'optional['+index+'][title]'"
                       class='form-control' id="" onkeyup='' />
                <small>{{ errors.first('requestqtyofpallets'+this.id) }}</small>
            </div>
            <div class="col-sm-4">
                <label for="" class='form-control-label'>شرح</label>
                <input type='text' v-validate="'required|numeric'" :name="'optional['+index+'][description]'"
                       class='form-control' id="reuestqtyofpallets" onkeyup=''/>
                <small>{{ errors.first('requestqtyofpallets'+this.id) }}</small>
            </div>
            <div class="col-sm-4">
                <label for="" class='form-control-label'>ضمیمه</label>
                <input type='file' v-validate="'required|numeric'" :name="'optional['+index+'][file]'"
                       class='form-control' id="" onkeyup='' />
                <small>{{ errors.first('requestqtyofpallets'+this.id) }}</small>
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
    export default {
        name: "ShowImport",
        data: function () {
            return {
                rowsCount : 0,
            }
        },
        methods: {
            changeRowsCountValue : function (type) {
                if (type === 'inc') {
                    this.rowsCount = this.rowsCount + 1;
                } else if (type === 'dec') {
                    if (this.rowsCount != 0)
                        this.rowsCount = this.rowsCount - 1;
                }
            }
        },
    }
</script>

<style scoped>

</style>