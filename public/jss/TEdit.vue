<template>
    <div class="card-body" id="card_inputs">
        <div class="row" id="show_inputs">
            <div class='col-12 col-md-3'>
                <div class='form-group'>
                    <label for='' class='form-control-label'>نام<span class='text-danger'>*</span></label>
                    <input v-model="name" type='text' name='user_name' class='form-control'>
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class='form-group'>
                    <label for='' class='form-control-label'>نام خانوادگی<span class='text-danger'>*</span></label>
                    <input v-model="family" type='text' name='user_family' class='form-control'>
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class='form-group'>
                    <label for='' class='form-control-label'>موبایل<span class='text-danger'>*</span></label>
                    <input v-model="mobile" type='text' name='user_mobile' class='form-control'>
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class='form-group'>
                    <label for='' class='form-control-label'>ایمیل</label>
                    <input v-model="email" type='text' name='user_email' class='form-control'>
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class='form-group'>
                    <label for='' class='form-control-label'>کد ملی<span class='text-danger'></span></label>
                    <input v-model="meli_code" type='text' name='user_meli_code' class='form-control'>
                </div>
            </div>
            <div class='col-12 col-md-3'>
                <div class='form-group'>
                    <label for='' class='form-control-label'>کشور<span class='text-danger'></span></label>
                    <select v-model="keshvar" v-on:change="countrySelect($event)" class="form-control"
                            name="user_country">
                        <option disabled selected value="">نام کشور</option>
                        <option v-for="country in countries" :value="country.id">{{ country.name }}</option>
                    </select>
                </div>
            </div>
            <!--<div class='col-12 col-md-3'>-->
            <!--<div class='form-group'>-->
            <!--<label for='' class='form-control-label'>مرز<span class='text-danger'>*</span></label>-->
            <!--<select v-model="marz" class="form-control" name="user_border">-->
            <!--<option disabled selected value="">نام مرز</option>-->
            <!--<option v-for="border in borders" :value="border.id">{{ border.name }}</option>-->
            <!--</select>-->
            <!--</div>-->
            <!--</div>-->


            <div class="col-12 col-md-3">
                <div class="form-group">
                    <label for="country" class="form-control-label ml-1">نام مرز<span
                            class='text-danger'>*</span></label>
                    <multiselect v-model="value" :options="borders" :multiple="true"
                                 :close-on-select="false"
                                 :clear-on-select="false" :preserve-search="true"
                                 placeholder="مرز ها را انتخاب کنید" label="name" track-by="name"
                                 :preselect-first="false">
                        <template slot="selection" slot-scope="{ values, search, isOpen }"><span
                                class="multiselect__single" v-if="values.length &amp;&amp; !isOpen">{{ values.length }}  مورد انتخاب شده</span>
                        </template>
                    </multiselect>
                    <!--<pre class="language-json"><code>{{ value  }}</code></pre>-->

                </div>
            </div>


        </div>

        <div class="row">
            <div class="col-12 col-md-8">
                <label for="borders" class="form-control-label ml-1">مرزهای فعال</label>
                <ul class="list-group flex-md-row" id="borders">
                    <li class="list-group-item" v-for="border in myborders">
                        {{border.name}}
                    </li>
                </ul>
            </div>
        </div>
        <div class="card-body">

            <div class="row">
                <div class='col-12'>
                    <button @click="updateTarkhiskar" type="button" class='btn btn-success'><i
                            class='fas fa-save ml-1'></i>
                        ثبت کارمند
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "TEdit",
        props: ['user', 'country', 'border', 'myborders'],
        data: function () {
            return {
                id: "",
                name: "",
                family: "",
                mobile: "",
                email: "",
                meli_code: "",
                keshvar: "",
                marz: "",
                borders: [],
                countries: [],
                value: [],
                options: this.options = [{name: 'hg', border_id: '91'}, {name: 'hgjgj', border_id: '92'}],
            }
        },
        mounted() {
            this.id = this.user.id;
            this.name = this.user.name;
            this.family = this.user.family;
            this.mobile = this.user.mobile;
            this.email = this.user.email;
            this.meli_code = this.user.meli_code;
            this.countries = this.country;
            this.borders = this.border;
            this.keshvar = this.user.border.country_id;
            this.marz = this.user.border.id;

        },
        methods: {
            countrySelect: function (event) {
                this.borders = this.borderFilter(event.target.value);
                this.marz = "";
            },
            borderFilter: function (id) {
                console.log(this.borders);
                let filter = this.border.filter(function (item) {
                    return item.country_id == id;
                });
                console.log(this.myborders);
                console.log(filter);
                this.myborders.forEach((value) => {
                    let index = -1;
                    filter.find((item, i) => {
                        if (item.id === value.id) {
                            index = i;
                            return i;
                        }
                    });
                    if (index !== -1)
                        filter.splice(index, 1);
                });
                return filter;

            },


            // borderFilter: function (id) {
            //     let filter = this.border.filter(function (item) {
            //         return item.country_id == id;
            //     });
            //     return filter;
            // },
            updateTarkhiskar: function () {
                axios.post("/user/edit/" + this.id, {
                    name: this.name,
                    family: this.family,
                    meli_code: this.meli_code,
                    email: this.email,
                    mobile: this.mobile,
                    marz: this.marz,
                    value: this.value
                }).then(response => {
                    alert(response.data.message);

                    if (response.data.status === "success") {
                        window.location.href = '/user/edit/' + this.id;
                    }
                    // } else {
                    //     alert(response.data.message);
                    //
                    // }
                }).catch(error => {
                    alert(error);
                });
            }
        }
    }
</script>

<style scoped>

</style>


<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" rel="stylesheet"/>

<style src="vue-multiselect/dist/vue-multiselect.min.css"></style>
