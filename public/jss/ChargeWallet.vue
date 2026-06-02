<template>

    <div>

        <div class="form-group">
            <label for="factoryName">نام شرکت</label>
            <input type="text" class="form-control text-left" id="factoryName" v-bind:value="this.factory_name" dir="ltr"
                   disabled>
        </div>
        <div class="form-group">
            <label for="userName">کاربر</label>
            <input type="text" class="form-control text-left" id="userName"
                   v-bind:value="this.user_name" dir="ltr" disabled>
        </div>
        <input name="factory_id" type="text" class="form-control text-left"
               v-bind:value="this.factory_id" dir="ltr" hidden>

        <div class="form-group" style="margin-top: 30px;">
            <label for="price">مبلغ شارژ</label>
            <input name="price" type="number" class="form-control text-left" id="price" v-model.number="price"
                   placeholder="مبلغ مورد نظر را به تومان وارد کنید" dir="ltr">
        </div>

        <p style="text-align: center;">
<!--            مبلغ وارد شده: <span>{{price}}</span><br/>-->
<!--            مالیات بر ارزش افزوده: <span>{{ ((price * 9) / 100).toFixed(0) }}</span> تومان<br/>-->
<!--            مجموع مبلغ پرداختی شما: <span>{{ ((price * 109) / 100).toFixed(0) }}</span> تومان-->
        </p>
        <div class="row">
            <button style="margin: 0 auto;" type="submit" class="btn btn-success btn-rounded">پرداخت ...</button>
        </div>
        <p style="text-align: center; margin-top: 30px; color: gray;">
            موجودی شما بعد از پرداخت: <span>{{ parseInt(this.current_value) + price }}</span> تومان
        </p>

    </div>
</template>

<script>
export default {
    name: "ChargeWallet",
    props : ['user_name' , 'factory_name' , 'factory_id' , 'current_value'],
    data: function () {
        return {
            price: '',
        }
    },
}
</script>

<style scoped>

</style>
