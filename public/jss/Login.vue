<template>
    <div class="login-box card">
        <div class="card-body">
            <form v-on:submit.prevent="beginLogin()" class="form-horizontal form-material" id="loginform" action="" method="post">
                <h3 class="box-title m-b-20">ورود به پنل</h3>
                <div class="form-group ">
                    <div class="col-xs-12">
                        <input v-model="mobile" class="form-control" type="text" name="mobile" required="" placeholder="تلفن همراه">
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-xs-12">
                        <input v-if="codeSent" class="form-control" type="text" name="password" v-model="code" required="" placeholder="کد تایید">
                        </div>
                </div>
                <div class="form-group row">
                    <div class="col-md-6">
                        <a href="/register">ثبت نام</a>
                    </div>
                    <div class="col-md-6">
                        <!--<div class="checkbox checkbox-info float-left p-t-0">-->
                            <!--<input id="checkbox-signup" name="remember" type="checkbox"-->
                                   <!--class="filled-in chk-col-light-blue">-->
                            <!--<label for="checkbox-signup"> یاد آوری </label>-->
                        <!--</div>-->
                    </div>
                    <div class="form-group text-center">
                        <div class="col-xs-12 p-b-20">
                            <button @click="beginLogin()" class="btn btn-block btn-lg btn-info btn-rounded" type="button">ورود</button><br><button type="button" class="btn btn-danger" v-if="codeSent" @click="reset()"><i class="fa fa-reply"></i></button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
    import axios from "axios";
    import swal from "sweetalert";
    export default {
        name: "Login",
        data : function () {
            return {
                mobile : '',
                code : '',
                user_id : '',
                codeSent : false,
                level : 1,
            }
        },
        methods : {
            beginLogin : function () {
                if (this.level === 1) {
                    this.codeSent = false;
                    this.code = "";
                    axios.post('/login', {
                        mobile: this.mobile
                    }).then(response => {
                        if (response.data.status === "failed")
                            swal("Oops", response.data.message, "error");
                        else if (response.data.status === "success") {
                            this.user_id = response.data.user_id;
                            this.codeSent = true;
                            this.level = this.level + 1;
                        }
                    }).catch(error => {
                        alert(error);
                    });
                }else if(this.level === 2){
                    axios.post('/check-code',{
                        user_id : this.user_id,
                        code : this.code,
                    }).then(response => {
                        if (response.data.status === "failed")
                            swal("Oops", response.data.message, "error");
                        else if (response.data.status === "success") {
                            window.location.href = "/";
                        }
                    }).catch(error => {
                        alert(error);
                    });
                }
            },
            reset : function () {
                this.mobile = '';
                this.code = "";
                this.user_id = "";
                this.level = 1;
                this.codeSent = false;
            }
        },
        mounted : function () {

        }
    }
</script>

<style scoped>

</style>
