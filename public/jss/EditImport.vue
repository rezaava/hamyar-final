<template>
    <div>
        <div class="card">
            <div class="card-header">اطلاعات پکینگ لیست</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="showrequests">
                                <thead class="thead-dark">
                                <tr>
                                    <th scope="col" class="text-center">شرح کالا</th>
                                    <th scope="col" class="text-center">تعرفه</th>
                                    <th scope="col" class="text-center">تعداد</th>
                                    <th scope="col" class="text-center">قیمت</th>
                                    <th scope="col" class="text-center">وزن خالص</th>
                                    <th scope="col" class="text-center">وزن ناخالص</th>
                                </tr>
                                </thead>
                                <tbody>
<!--                                <requests-row v-for="row in requests" :key="row.key" :id="row.key"></requests-row>-->
                                <import-row-edit v-for="pack in packings_init" :key="pack.id" :id="pack.id" :packing="pack"></import-row-edit>
                                <import-row v-for="row in requests" :key="row.key" :id="row.key"></import-row>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="pack_count" id="pack_count">
                <div id="requestForm">
<!--                    <create-request-form v-for="request in data.requests"-->
<!--                                         :key="request.key"-->
<!--                                         :id="request.key"-->
<!--                    ></create-request-form>-->
                    <import-form-edit v-for="pack in packings_init"
                                 :key="pack.id"
                                 :id="pack.id"
                                 :packing="pack"></import-form-edit>
                                 <import-form v-for="request in requests"
                                 :key="request.key"
                                 :id="request.key"></import-form>
                </div>
                <div class="row" id="input1">
                    <div class="col-12">
                        <button type="button" class='btn btn-success' id="btn" @click="addRow"><i class='fas fa-plus'></i></button>
                        <button type="button" class='btn btn-danger mr-2' id="btnhide" @click="subRow"><i class='fas fa-minus'></i></button>
                    </div>
                </div>
            </div>
        </div>
    <div class="card">
        <div class="card-header">اطلاعات</div>
        <div class="card-body">
<!--            <div class="row">-->
<!--                <div class="form-group">-->
<!--            <div class='row mb-3'>-->
<!--                <div class='col-12 col-md-6'>-->
<!--                    <label for="requestqtyofpallets" class='form-control-label'>شماره بارنامه<span-->
<!--                            class='text-danger'>*</span></label>-->
<!--                    <input type='text' v-validate="'required'" name="freight_number"-->
<!--                           class='form-control' id="" onkeyup='' />-->
<!--                    <small>{{ errors.first('freight_number') }}</small>-->
<!--                </div>-->

<!--            </div>-->
                    <div class='row mb-3'>
                        <div class='col-12 col-md-6'>
                            <label for="requestqtyofpallets" class='form-control-label'>شماره invoice<span
                                    class='text-danger'>*</span></label>
                            <input v-model="import_init.invoice_number" type='text' v-validate="'required'" name="invoice_number"
                                   class='form-control' id="" onkeyup='' />
                            <small>{{ errors.first('invoice_number') }}</small>
                        </div>
                        <div class='col-12 col-md-6'>

                            <div class="form-group">
                                <label class="form-control-label"> آپلود invoice<span
                                        class='text-danger'>*</span></label>
                                <input type="file" class="form-control" name="invoice_file">
                                <small>{{ errors.first('invoice_file') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class='row mb-3'>
                        <div class='col-12 col-md-6'>
                            <label for="requestqtyofpallets" class='form-control-label'>شماره پکینگ لیست<span
                                    class='text-danger'>*</span></label>
                            <input v-model="import_init.packing_number" type='text' v-validate="'required'" name="packing_number"
                                   class='form-control' id="" onkeyup=''/>
                            <small>{{ errors.first('packing_number') }}</small>
                        </div>
                        <div class='col-12 col-md-6'>
                            <div class="form-group">
                                <label class="form-control-label">آپلود پکینگ لیست <span
                                        class='text-danger'>*</span></label>
                                <input type="file" class="form-control" name="packing_file">
                                <small>{{ errors.first('packing_file') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class='row mb-3'>
                            <div class='col-12 col-md-6'>
                                <label for="requestqtyofpallets" class='form-control-label'>شماره ثبت سفارش <span
                                        class='text-danger'>*</span><span
                                        class='text-danger'>*</span></label>
                                <input v-model="import_init.order_number" type='text' v-validate="'required'" name="order_number"
                                       class='form-control' id="" onkeyup=''/>
                                <small>{{ errors.first('order_number') }}</small>
                            </div>
                            <div class='col-12 col-md-6'>

                                <div class="form-group">
                                    <label class="form-control-label">آپلود ثبت سفارش<span
                                            class='text-danger'>*</span></label>
                                    <input type="file" class="form-control" name="order_file">
                                    <small>{{ errors.first('order_file') }}</small>
                                </div>
                            </div>
                    </div>
                    <div class='row mb-3'>
                            <div class='col-12 col-md-6'>
                                <label for="requestqtyofpallets" class='form-control-label'>شماره بارنامه<span
                                        class='text-danger'>*</span></label>
                                <input v-model="import_init.lading_number" type='text' v-validate="'required'" name="lading_number"
                                       class='form-control' id="" onkeyup=''/>
                                <small>{{ errors.first('lading_number') }}</small>
                            </div>
                            <div class='col-12 col-md-6'>
                                <div class="form-group">
                                    <label class="form-control-label">آپلود بارنامه<span
                                            class='text-danger'>*</span></label>
                                    <input type="file" class="form-control" name="lading_file">
                                    <small>{{ errors.first('lading_file') }}</small>
                                </div>
                            </div>
                    </div>
                    <div class='row mb-3'>
                        <div class='col-12 col-md-6'>
                            <label for="requestqtyofpallets" class='form-control-label'>شماره پرفورم<span
                                    class='text-danger'>*</span></label>
                            <input v-model="import_init.perform_number" type='text' v-validate="'required'" name="perform_number"
                                   class='form-control' id="" onkeyup='' />
                            <small>{{ errors.first('perform_number') }}</small>
                        </div>
                        <div class='col-12 col-md-6'>
                            <div class="form-group">
                                <label class="form-control-label">آپلود پرفورم<span
                                        class='text-danger'>*</span></label>
                                <input type="file" class="form-control" name="perform_file">
                                <small>{{ errors.first('perform_file') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class='row mb-3'>
                        <div class='col-12 col-md-6'>
                            <label for="requestqtyofpallets" class='form-control-label'>شماره بیمه نامه<span
                                    class='text-danger'>*</span></label>
                            <input v-model="import_init.policy_number" type='text' v-validate="'required'" name="policy_number"
                                   class='form-control' id="" onkeyup='' />
                            <small>{{ errors.first('policy_number') }}</small>
                        </div>
                        <div class='col-12 col-md-6'>

                            <div class="form-group">
                                <label class="form-control-label">آپلود بیمه نامه<span
                                        class='text-danger'>*</span></label>
                                <input type="file" class="form-control" name="policy_file">
                                <small>{{ errors.first('policy_file') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class='row mb-3'>

                        <div class='col-12 col-md-6'>
                            <label for="requestqtyofpallets" class='form-control-label'>شماره گواهی بازرسی<span
                                    class='text-danger'>*</span></label>
                            <input v-model="import_init.inspection_number" type='text' v-validate="'required'" name="inspection_number"
                                   class='form-control' id="" onkeyup=''/>
                            <small>{{ errors.first('inspection_number') }}</small>
                        </div>
                        <div class='col-12 col-md-6'>

                            <div class="form-group">
                                <label class="form-control-label">آپلود گواهی بازرسی<span
                                        class='text-danger'>*</span></label>
                                <input type="file" class="form-control" name="inspection_file">
                                <small>{{ errors.first('inspection_file') }}</small>
                            </div>
                        </div>
                    </div>
<!--                    <div class='row mb-3'>-->
<!--                        <div class='col-12 col-md-6'>-->
<!--                            <label for="requestqtyofpallets" class='form-control-label'>مانیفست<span-->
<!--                                    class='text-danger'>*</span></label>-->
<!--                            <input type='file' v-validate="'required'" name="manifest"-->
<!--                                   class='form-control' id="" onkeyup='' />-->
<!--                            <small>{{ errors.first('manifest') }}</small>-->
<!--                        </div>-->
<!--                        <div class='col-12 col-md-6'>-->
<!--                            <label for="requestqtyofpallets" class='form-control-label'>نامه تجمیع<span-->
<!--                                    class='text-danger'>*</span></label>-->
<!--                            <input type='file' v-validate="'required'" name="integration_file"-->
<!--                                   class='form-control' id="" onkeyup=''/>-->
<!--                            <small>{{ errors.first('integration_file') }}</small>-->
<!--                        </div>-->
<!--                    </div>-->
                    <div class='row mb-3'>
<!--                        <div class='col-12 col-md-6'>-->
<!--                            <label for="requestqtyofpallets" class='form-control-label'>قبض انبار<span-->
<!--                                    class='text-danger'>*</span></label>-->
<!--                            <input type='file' v-validate="'required'" name="bill_file"-->
<!--                                   class='form-control' id="" onkeyup=''/>-->
<!--                            <small>{{ errors.first('bill_file') }}</small>-->
<!--                        </div>-->
                        <div class='col-12 col-md-6'>
                            <label for="requestqtyofpallets" class='form-control-label'>گواهی از مبدا<span
                                    class='text-danger'>*</span></label>
                            <input type='file' name="origin_file"
                                   class='form-control' id="requestqtyofpallets" onkeyup=''/>
                            <small>{{ errors.first('origin_file') }}</small>
                        </div>
                    </div>
                    <div class='row mb-3'>
                        <div class='col-12 col-md-6'>
                            <label for="requestqtyofpallets" class='form-control-label'>شرح<span
                                    class='text-danger'>*</span></label>
                            <input v-model="import_init.description" type='text' v-validate="'required'" name="description"
                                   class='form-control' id="" onkeyup=''/>
                            <small>{{ errors.first('description') }}</small>
                        </div>
                        <div class='col-12 col-md-6'>
                            <label for="requestqtyofpallets" class='form-control-label'>وزن کالا<span
                                    class='text-danger'>*</span></label>
                            <input v-model="import_init.weight" type='text' v-validate="'required|decimal'" name="weight"
                                   class='form-control' id="requestqtyofpallets" onkeyup=''/>
                            <small>{{ errors.first('weight') }}</small>
                        </div>
                    </div>
                    <div class='row mb-3'>
                        <div class='col-12 col-md-6'>
                            <div class="form-group">
                                <label for="requestqtyofpallets" class='form-control-label'>کشور<span
                                        class='text-danger'>*</span></label>
                                <select v-validate="'required'" name="country" ref="country" @change="countrySelect" class="custom-select">
                                    <option disabled value="0">انتخاب کنید</option>
                                    <option :selected="country.id == import_init.country_id" v-for="country in this.countries" :key="country.id" :value="country.id">{{ country.name }}</option>
                                </select>
                                <small>{{ errors.first('country') }}</small>
<!--                                <div class="invalid-feedback">Example invalid custom select feedback</div>-->
                            </div>
                        </div>
                        <div class='col-12 col-md-6'>
                            <div class="form-group">
                                <label for="requestqtyofpallets" class='form-control-label'>مرز<span
                                        class='text-danger'>*</span></label>
                                <select v-validate="'required'" name="border" ref="border" class="custom-select">
                                    <option disabled value="">انتخاب کنید</option>
                                    <option :selected="border.id == import_init.border_id" v-for="border in borders.content" :key="border.id" :value="border.id">{{ border.name }}</option>
                                </select>
                                <small>{{ errors.first('border') }}</small>
<!--                                <div class="invalid-feedback">Example invalid custom select feedback</div>-->
                            </div>
                        </div>
                    </div>
            <div class='row mb-3'>
<!--                <div class='col-12 col-md-6'>-->
<!--                    <label for="requestqtyofpallets" class='form-control-label'>شماره ثبت سفارش<span-->
<!--                            class='text-danger'>*</span></label>-->
<!--                    <input type='text' v-validate="'required'" name="order_registration_number"-->
<!--                           class='form-control' id="" onkeyup='' />-->
<!--                    <small>{{ errors.first('order_registration_number') }}</small>-->
<!--                </div>-->
                <div class='col-12 col-md-12'>
                    <div class="form-group">
                        <label class="form-control-label">فروشنده</label>
                        <input v-model="import_init.seller" v-validate="'required'" type="text" class="form-control" name="seller">
                        <small>{{ errors.first('seller') }}</small>
                    </div>
                </div>
            </div>
                    <input type="hidden" name="countOfOptional" :value="rowsCount">
                    <div v-for="(row,index) in rowsCount" class="row mb-3">
                        <div class="col-sm-4">
                            <label for="requestqtyofpallets" class='form-control-label'>عنوان<span
                                    class='text-danger'>*</span></label>
                            <input type='text' v-validate="'required'" :name="'optional['+index+'][title]'"
                                   class='form-control' id="" onkeyup=''/>
                            <small>{{ errors.first('optional['+index+'][title]') }}</small>
                        </div>
                        <div class="col-sm-4">
                            <label for="requestqtyofpallets" class='form-control-label'>شرح</label>
                            <input type='text' v-validate="'required'" :name="'optional['+index+'][description]'"
                                   class='form-control' id="reuestqtyofpallets" onkeyup=''/>
                            <small>{{ errors.first('optional['+index+'][description]') }}</small>
                        </div>
                        <div class="col-sm-4">
                            <label for="requestqtyofpallets" class='form-control-label'>ضمیمه</label>
                            <input type='file' v-validate="'required'" :name="'optional['+index+'][file]'"
                                   class='form-control' id="" onkeyup=''/>
                            <small>{{ errors.first('optional['+index+'][file]') }}</small>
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
                            <button style="width:100%" class="btn btn-success" @click="checkForm($event)" type="submit">ذخیره</button>
                        </div>
                    </div>
<!--                </div>-->
            </div>
        </div>
    </div>
</template>

<script>
    import swal from 'sweetalert';
    import ImportRowEdit from "./ImportRowEdit";
    import ImportFormEdit from "./ImportFormEdit";
    import ImportRow from "./ImportRow";
    import ImportForm from "./ImportForm";
    export default {
        name: "EditImport",
        components: {ImportFormEdit, ImportRowEdit,ImportForm,ImportRow},
        props: ['countries','import','packings',"bord"],
        data: function () {
            return {
                rowsCount : 0,
                borders : {
                    countrySelected : false,
                    content : [],
                },
                import_init : [],
                packings_init : [],
                requests: [],
                last_key : -1,
                errorCount : 0,
            }
        },
        methods: {
            addRow : function () {
                this.requests.push({
                    key : ++this.last_key,
                });
            },
            subRow : function () {
                if (this.packings_init.length > 0 && this.requests.length == 0) {
                    this.packings_init.pop();
                } else if (this.requests.length >= 1) {
                    this.requests.pop();
                    --this.last_key
                }
            },
            changeRowsCountValue : function (type) {
                if (type === 'inc') {
                    this.rowsCount = this.rowsCount + 1;
                } else if (type === 'dec') {
                    if (this.rowsCount != 0)
                        this.rowsCount = this.rowsCount - 1;
                }
            },
            countrySelect() {
                let country = this.$refs.country.value;
                if (country === "0") {
                    this.borders.countrySelected = false;
                    this.borders.content = [];
                    return;
                }
                axios.get("/import/create?country_id="+country).then(res => {
                    let data = res.data.borders;
                    this.borders.content = data;
                    this.borders.countrySelected = true;
                }).catch(err => {
                    alert("خطا در ارتباط با سرور")
                });
            },
            checkForm: function (event) {
                event.preventDefault();
                if (this.requests.length + this.packings_init.length == 0) {
                    swal("Oops", "حداقل یک پکینگ باید وارد شود!", "error");
                    return;
                }
                this.errorCount = 0;
                Event.$emit('checkImportForm');
                this.$validator.validateAll().then(status => {
                    Event.$emit("checkImportFormResult", status);
                });
                setTimeout(function () {
                    if (this.errorCount === 0)
                        $("#importForm").submit();
                    else
                        swal("Oops", "فرم را بررسی کنید!", "error");
                }.bind(this), 1500);
            },
        },
        mounted: function () {
            this.borders.countrySelected = true;
            this.borders.content = this.bord;
            this.import_init = this.import;
            this.packings_init = this.packings;
            Event.$on("checkImportFormResult", function (status) {
                if (status === false) {
                    ++this.errorCount;
                }
            }.bind(this));
        },
        created: function () {

        },
        watch: {

        },
        computed: {

        }
    }
</script>

<style scoped>

</style>
