<template>
    <div class="card">
        <div class="col-xl-12 col-lg-12 col-md-12">
            <div class="widget-content widget-content-area">


                 

                <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                    <h4>اطلاعات تکمیلی</h4>

                </div>

                <div class="card-body">
                    <div class="row">

                            <div class="col-12 col-md-4" style="padding-bottom: 30px;">
                            <div class="form-check">
                                <input type="checkbox" name="driver_call"  class="form-check-input"
                                       id="exampleCheck1" checked>
                                <label class="form-check-label" for="exampleCheck1">به راننده پیامک شود؟</label>
                            </div>
                        </div>

                        <div class="col-12 col-md-4" style="padding-bottom: 30px;">
                            <div class="form-check">
                                <input type="checkbox" name="tarkhis_bijak"  
                                       class="new-control-input" value="" id="defaultCheck2">
                                <label class="form-check-label" for="defaultCheck2" style="    font-size: 14px;">
                                    نام ترخیص کار در پکینگ بیاید؟
                                </label>
                            </div>
                        </div>

                        <div class="col-12 col-md-4" style="padding-bottom: 30px;">
                            <div class="form-check" style="margin-top: 10px;">
                                <input type="checkbox" name="rec_call"   id="defaultCheck3"
                                       class="new-control-input" >
                                <label class="form-check-label" for="defaultCheck3" style="    font-size: 14px;">
                                    به ترخیص کار پیامک شود؟
                                </label>
                            </div>
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="form-group ">
                                <label class="form-control-label ml-1">کشور<span class='text-danger'>*</span></label>
                                <select   onchange="countrySelect($event)"
                                        required
                                        name="country" class="form-control nested">
                                    <option selected disabled value="">کشور را مشخص کنید</option>
                                    <option >
                             
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label class="form-control-label ml-1">مرز<span class='text-danger'>*</span></label>
                                <select ref="borders" disabled  onchange="borderSelect($event)"
                                         required name="border"
                                        class="form-control">
                                    <option value="" selected disabled>مرز را مشخص کنید</option>
                                    <option  >
                                      
                                    </option>
                                </select>
                                <select ref="borders"  
                                         required  name="border" class="form-control">
                                    <option value="" selected disabled>مرز را مشخص کنید</option>
                                    <option  >
                                         
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label class="form-control-label ml-1">نام ترخیص کار<span
                                    class='text-danger'>*</span></label>
                                <select ref="tarkhis" disabled  required 
                                        class="form-control" data-live-search="true" name="tarkhis_id"
                                         >
                                    <option value="" disabled selected>ترخیص کار را مشخص کنید</option>
                                    <option  >
                                    
                                    </option>
                                    <option>سایر</option>
                                </select>
                           
                            </div>

                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label class="form-control-label">آپلود فاکتور</label>
                                <input type="file" class="form-control" name="factor_upload">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <!---->
                                <label for="packing_id" class="form-control-label ml-1">شماره درخواست</label>
                                <input id="packing_id" type="text" class="form-control"  
                                       disabled="disabled" name="request_id">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <!---->
                                <label for="border_price" class="form-control-label ml-1">هزینه باسکول (کیف پول)</label>
                                <input id="border_price" type="text" class="form-control" value=""
                                       disabled="disabled" name="request_id">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="requestdate" class="form-control-label ml-1">تاریخ</label>
                                <input id="requestdate" type="text" class="form-control" 
                                       disabled="disabled"
                                       name="requestdate">
                                <!---->
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="requester_name" class="form-control-label ml-1">نام درخواست دهنده</label>
                                <!---->
                                <input type="text" class="form-control"  
                                       disabled="disabled" name="requester_name">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="requester_name" class="form-control-label ml-1">نام نام خانوادگی صاحب کالا (الزامی
                                    نیست)</label>
                                <input   type="text" class="form-control"
                                       name="requester_receiver_name" id="requester_name">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="requester_name" class="form-control-label ml-1">موبایل صاحب کالا (الزامی
                                    نیست)</label>
                                <input  type="text"
                                       class="form-control"
                                       name="requester_receiver_mobile">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="requester_name" class="form-control-label ml-1">نام نام خانوادگی گیرنده بیجک
                                    (الزامی
                                    )</label>
                                <input   type="text" class="form-control"
                                       name="requester_rec_name"  required >
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="requester_name" class="form-control-label ml-1">تلفن گیرنده بیجک (الزامی
                                    )</label>
                                <input   type="text" class="form-control"
                                       name="requester_rec_mobile"  required >
                            </div>
                        </div>
                    </div>


                    <input v-model="fromStatus" id="form-status" name="status" value="0" hidden/>

                    <div class="row">
                        <div class="col-12 col-md-6">
                            <button class="btn btn-info" @click="saveForm($event)" type="submit">ذخیره</button>
                            <button class="btn btn-success" @click="checkForm($event)" type="submit">ارسال درخواست</button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>
 