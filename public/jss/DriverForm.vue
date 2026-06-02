<template>
    <div class="card" id="rider">
        <div class="col-xl-12 col-lg-12 col-md-12">
            <div class="widget-content widget-content-area">


                <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                    <h4>اطلاعات رانندگان</h4>

                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table  class="table mb-4">
                                    <thead>
                                    <tr>
                                        <th scope="col" class="text-center">#</th>
                                        <th scope="col" class="text-center">شماره ماشین</th>
                                        <th scope="col" class="text-center">شماره ترانزیت</th>
                                        <th scope="col" class="text-center">کد ملی راننده</th>
                                        <th scope="col" class="text-center">نام راننده</th>
                                        <th scope="col" class="text-center">شماره موبایل</th>
                                        <th scope="col" class="text-center">نوع تریلی</th>
                                        <th scope="col" class="text-center">تعداد پالت</th>
                                        <th scope="col" class="text-center">وزن خالی قبض باسکول</th>
                                        <th scope="col" class="text-center">وزن پر قبض باسکول</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <driver-row v-for="driver in data.drivers" :key="driver.key" :id="driver.key"></driver-row>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <driver-inputs v-for="driver in data.drivers" :key="driver.key" :id="driver.key"></driver-inputs>
                    <input type="hidden" name="rider_count" :value="getCount" id="rider_count">

                    <p style="margin-top:3em"></p>
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-success" id="btn" v-on:click="addRow">
                            <i class="fa fa-plus"></i>
                        </button>
                        <button type="button" class="btn btn-warning" id="btnhide" v-on:click="subRow">
                            <i class="fa fa-window-minimize"></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!--    <div class="card" >-->
    <!--        <div class="card-header">اطلاعات رانندگان</div>-->
    <!--        <div class="card-body">-->
    <!--            <div class="row">-->
    <!--                <div class="col-12">-->
    <!--                    <div class="table-responsive">-->
    <!--                    <table class="table table-bordered table-striped" id="showrider">-->
    <!--                        <thead class="thead-dark">-->
    <!--                        <tr>-->
    <!--                            <th scope="col" class="text-center">#</th>-->
    <!--                            <th scope="col" class="text-center">شماره ماشین</th>-->
    <!--                            <th scope="col" class="text-center">شماره ترانزیت</th>-->
    <!--                            <th scope="col" class="text-center">کد ملی راننده</th>-->
    <!--                            <th scope="col" class="text-center">نام راننده</th>-->
    <!--                            <th scope="col" class="text-center">شماره موبایل</th>-->
    <!--                            <th scope="col" class="text-center">نوع تریلی</th>-->
    <!--                            <th scope="col" class="text-center">تعداد پالت</th>-->
    <!--                            <th scope="col" class="text-center">وزن خالی قبض باسکول</th>-->
    <!--                            <th scope="col" class="text-center">وزن پر قبض باسکول</th>-->
    <!--                        </tr>-->
    <!--                        </thead>-->
    <!--                        <tbody>-->
    <!--                        </tbody>-->
    <!--                    </table>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <driver-inputs v-for="driver in data.drivers" :key="driver.key" :id="driver.key"></driver-inputs>-->
    <!--            <input type="hidden" name="rider_count" :value="getCount" id="rider_count">-->
    <!--            <div class="row" id="riderinput1">-->
    <!--                <div class="col-12">-->
    <!--                    <button class="btn btn-success" id="riderbtn1" onclick=""><i-->
    <!--                        class="fas fa-plus"></i>-->
    <!--                    </button>-->
    <!--                    <button @click="addRow()" class='btn btn-success' type="button"><i class='fas fa-plus'></i></button>-->
    <!--                    <button @click="subRow()" class='btn btn-danger mr-2' type="button"><i class='fas fa-minus'></i></button>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
</template>

<script>
export default {
    name: "DriverForm",
    data : function(){
        return {
            data : {
                drivers: [

                ],
                last_key : 0
            },
        }
    },
    methods : {
        addRow : function () {
            this.data.drivers.push({
                key : ++this.data.last_key,
            });
        },
        subRow : function () {
            if (this.data.drivers.length >= 1) {
                this.data.drivers.pop();
                --this.data.last_key
            }
        }
    },
    computed : {
        getCount : function () {
            return this.data.drivers.length;
        }
    },
    created : function () {

    }
}
</script>

<style scoped>

</style>
