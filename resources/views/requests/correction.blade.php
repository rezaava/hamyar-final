@extends('panel.layout.layout')
@section('main')
    <form id="editRequestForm" action="/request/resend/{{$eRequest->id}}" method="post">
        @csrf
    <div class="page-titles">اطلاعات درخواست</div>
    <div class="row">
        <div class="col-12">
            @include('panel.layout.alert')
        </div>
    </div>
    <div class="card">
        <input type="hidden" name="pack_count" value="{{sizeof($packs)}}">
        <input type="hidden" name="rider_count" value="{{sizeof($drivers)}}">
        <div class="card-header">اطلاعات پکینگ</div>
        <div class="card-body">
            <?php $i = 1; ?>
            @foreach($packs as $pack)
                <edit-request-form num="{{$i}}" :pack="{{$pack}}"></edit-request-form>
            <?php $i++; ?>
            @endforeach
        </div>
    </div>
    <div class="card">
        <div class="card-header">اطلاعات رانندگان</div>
        <div class="card-body">
            <?php $i = 1; ?>
            @foreach($drivers as $driver)
                <edit-driver-form num="{{$i}}" :driver="{{$driver}}"></edit-driver-form>
                <?php $i++; ?>
            @endforeach

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <label>دلیل رد شدن :</label>
                            <textarea class="col-md-12" readonly="">{{$eRequest->dec_description}}</textarea>
                    </div>
                    <br>
                        <input type="hidden" name="request_id" value="{{$eRequest->id}}" id="request_id">
                        <div class="row">
                            <a href="/request/{{$eRequest->id}}/excel"><button class="btn btn-success" type="button">دانلود پکینگ لیست</button></a>
                            @if($role->name != "admin" && $role->name != "clearance" && $eRequest->status == 3)
                                <a href="/request/accept/cancel/{{$eRequest->id}}"><button style="margin-right: 3px" class="btn btn-danger" type="button">حذف درخواست</button></a>
                            @endif
                            <button style="margin-right: 3px" @click="sendPackingForCheckAgain($event)" class="btn btn-success" type="button">ارسال مجدد</button>
                        </div>
                </div>
            </div>
            @if($role->name != "admin" && $role->name != "clearance")
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12 col-md-3">

                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if($role->name == "admin" || $role->name == "hamyar_admin")
                <div class="card">
                    <div class="card-body">
                        <form id="confireForm" action="{{Route('request.verified_reqstore')}}" method="post" enctype="multipart/form-data">
                            {{csrf_field()}}
                            <input type="hidden" name="request_id" value="{{$eRequest->id}}" id="request_id">
                            <div class="row">
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">وضعیت</label>
                                        <select class="form-control" name="status">
                                            <option disabled selected>وضعیت را مشخص کنید</option>
                                            <option @if($eRequest->final_status == 1) selected @endif value="1">ابطال</option>
                                            <option @if($eRequest->final_status == 2) selected @endif value="2">وصول</option>
                                            <option @if($eRequest->final_status == 3) selected @endif value="3">عدم وصول</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">آپلود گواهی از مبدا</label>
                                        <input type="file" class="form-control" name="certification_upload">
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">آپلود نامه هماهنگی</label>
                                        <input type="file" class="form-control" name="coordinate_upload">
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">آپلود نامه ترانشیپ</label>
                                        <input type="file" class="form-control" name="tranship_upload">
                                    </div>
                                </div>
                                <div class="col-12 col-md-12">
                                    <div class="card-header">جریمه</div>
                                </div>
                                <br><br><br>
                                <div class="col-12 col-md-3"></div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">مبلغ (ریال) : {{$eRequest->penalty_price}}</label>
                                        <input v-validate="penaltyPriceRule" id="penalty_price" type="text" class="form-control" value="" v-model="penalty_price" name="penalty_price">
                                        <small>@{{ errors.first('penalty_price') }}</small>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">بابت : {{$eRequest->penalty_reason}}</label>
                                        <input v-model="penalty_reason" v-validate="penaltyReasonRule" type="text" class="form-control" name="penalty_reason" value="">
                                        <small>@{{ errors.first('penalty_reason') }}</small>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                </div>
                                <div class="col-12 col-md-12">
                                    <div class="card-header">استرداد</div>
                                </div>
                                <br><br><br>
                                <div class="col-12 col-md-3"></div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">شماره کوتاژ واردات : {{$eRequest->esterdad_kotaj_number}}</label>
                                        <input v-model="esterdad_kotaj_number" v-validate="esterdadKotajNumberRule" type="text" class="form-control" value="" name="esterdad_kotaj_number">
                                        <small>@{{ errors.first('esterdad_kotaj_number') }}</small>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">شماره محموله : {{$eRequest->mahmole}}</label>
                                        <input v-model="mahmole" v-validate="esterdadKotajNumberRule" type="text" class="form-control" value="" name="mahmole">
                                        <small>@{{ errors.first('mahmole') }}</small>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">تاریخ : {{$eRequest->esterdad_date}}</label>
                                        <input v-model="esterdad_date" v-validate="esterdadDateRule" type="text" value="" class="form-control" name="esterdad_date">
                                        <small>@{{ errors.first('esterdad_date') }}</small>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                </div>
                                <div class="col-12 col-md-12">
                                    <div class="card-header">ورود از محل موقت</div>
                                </div>
                                <br><br><br>
                                <div class="col-12 col-md-3"></div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">شماره کوتاژ واردات : {{$eRequest->temp_kotaj_number}}</label>
                                        <input v-model="temp_kotaj_number" v-validate="tempKotajNumberRule" type="text" class="form-control" name="temp_kotaj_number" value="">
                                        <small>@{{ errors.first('temp_kotaj_number') }}</small>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">شماره محموله : {{$eRequest->mahmole}}</label>
                                        <input v-model="mahmole" v-validate="tempKotajNumberRule" type="text" class="form-control" name="mahmole" value="">
                                        <small>@{{ errors.first('mahmole') }}</small>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group">
                                        <label for="" class="form-control-label">تاریخ : {{$eRequest->temp_date}}</label>
                                        <input v-model="temp_date" v-validate="tempDateRule" type="text" class="form-control" name="temp_date" value="">
                                        <small>@{{ errors.first('temp_date') }}</small>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <button @click="checkconfiremedForm($event)" name="submitName" value="store" class="btn btn-success" type="submit">ذخیره</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
    </form>
@endsection
