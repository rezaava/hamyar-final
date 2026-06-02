@extends('panel.layout.layout')
@section('main')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">پروفایل</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">خانه</a></li>
                <li class="breadcrumb-item active">پروفایل</li>
            </ol>
        </div>

    </div>
    <div class="row">
        <div class="col-12">
            @include('panel.layout.alert')
        </div>
    </div>
    
    
     <div class="row">
        <div class="col-sm-12 col-md-4"></div>
        <div class="col-sm-12 col-md-4">
            <div class="card">
                <div class="card-body">
					<form class="form-horizontal form-material" id="registerform" action="" method="post"
						enctype="multipart/form-data">
						<input name="_token" type="hidden"  />
						<h3 class="box-title m-b-20">ویرایش</h3>

						<div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<label>نام</label>
									<input class='form-control' type='text' placeholder='نام' name='fname' value='{{$user->name}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<label>نام خانوادگی</label>
									<input class='form-control' type='text' placeholder='نام خانوادگی' name='lname'
										value='{{$user->family}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<label>تلفن همراه</label>
									<input class='form-control' type='text' placeholder='موبایل' name='user_mobile'
										value='{{$user->mobile}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<label>کد ملی</label>
									<input class='form-control' type='text' placeholder='کد ملی' name='user_meli_code'
										value='{{$user->meli_code}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<label>تاریخ تولد</label>
									<input class='form-control' type='text' placeholder='تاریخ تولد'
										name='user_birth_date' value='{{$user->birthday_date}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<label>نام شرکت</label>
									<input class='form-control' type='text' placeholder='نام شرکت' name='factory_name'
										value='{{$fact->name}}'>
								</div>
							</div>
							<div class='form-group '>
								<div class='col-xs-12'>
									<label>تاریخ ثبت</label>
									<input class='form-control' type='text' placeholder='تاریخ ثبت' name='save_date'
										value='{{$fact->save_date}}'>
								</div>
							</div>
							<div class='form-group '>
								<div class='col-xs-12'>
									<label>شناسه ملی شرکت</label>
									<input class='form-control' type='text' placeholder='شناسه ملی شرکت'
										name='meli_shenasnameh' value='{{$fact->meli_shenasnameh}}'>
								</div>
							</div>
							<div class='form-group '>
								<div class='col-xs-12'>
									<label>کد اقتصادی</label>
									<input class='form-control' type='text' placeholder='کد اقتصادی'
										name='eghtesadi_code' value='{{$fact->eghtesadi_code}}'>
								</div>
							</div>
							<div class='form-group '>
								<div class='col-xs-12'>
									<label>کد پستی</label>
									<input class='form-control' type='text' placeholder='کد پستی' name='post_code'
										value='{{$fact->post_code}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<label>آدرس</label>
									<input class='form-control' type='text' name='address' placeholder='آدرس' 
									value='{{$fact->address}}'>
								</div>
							</div>
							<div class='form-group '>
								<div class='col-xs-12'>
									<label>تلفن شرکت</label>
									<input class='form-control' type='text' name='phone_number' placeholder='تلفن شرکت'
										value='{{$fact->phone_number}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>کارت بازرگانی</lable>
									<input type='file' name='cart_upload' 	value='{{$fact->phone_number}}'>
										@if($fact->bazargani_upload)
									    
									    <a class="btn btn-info" href='/download?address=users/{{$fact->bazargani_upload}}&name={{$fact->bazargani_upload}}'>
									        دانلود
									        </a>
									@endif
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>شماره کارت بازرگانی</lable>
									<input type='text' name='cart_number' 	value='{{$fact->bazargani}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
								    								                                <label  >تاریخ  بصورت 1402/12/13 وارد کنید:</label>
								    								                                								                                <br>


									<lable class='form-control-label'>تاریخ انقضا کارت بازرگانی</lable>
									<input class='form-control' type='text' name='cart_expire'  pattern="140[0-9]{1}/[0-9]{2}/[0-9]{2}" value='{{$fact->engheza_bazargani}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>پروانه استاندارد</lable>
									<input class='form-control' type='file' name='standard_upload'>
									@if($fact->standard_upload)
									    
									    <a class="btn btn-info" href='/download?address=users/standard/{{$fact->standard_upload}}&name={{$fact->standard_upload}}'>
									        دانلود
									        </a>
									@endif
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>شماره پروانه استاندارد</lable>
									<input class='form-control' type='text' name='standard_number' value='{{$fact->parvane_standard}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>تاریخ صدور پروانه استاندارد</lable>
									<input class='form-control' type='text' name='standard_sodor' value='{{$fact->parvane_sodor}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
								                                <label  >تاریخ  بصورت 1402/12/13 وارد کنید:</label>
								                                <br>
									<lable class='form-control-label'>تاریخ انقضا پروانه استاندارد</lable>
									<input class='form-control' type='text' name='standard_expire' pattern="140[0-9]{1}/[0-9]{2}/[0-9]{2}" value='{{$fact->parvane_engheza}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>نام تجاری</lable>
									<input class='form-control' type='text' name='tejari_name' value='{{$fact->tejari}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>وکالت</lable>
									<input class='form-control' type='file' name='vekalat_upload'>
										@if($fact->standard_upload)
									    
									    <a class="btn btn-info" href='/download?address=users/vekalat/{{$fact->vekalat_upload}}&name={{$fact->vekalat_upload}}'>
									        دانلود
									        </a>
									@endif
								</div>
							</div>

							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>شماره تصدیق</lable>
									<input class='form-control' type='text' name='tasdigh'  value='{{$fact->tasdigh}}'>
								</div>
							</div>

							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>تاریخ وکالت</lable>
									<input class='form-control' type='text' name='vekalat_tarikh'  value='{{$fact->vekalat}}'>
								</div>
							</div>

							<div class='form-group'>
								<div class='col-xs-12'>
								    								                                <label  >تاریخ  بصورت 1402/12/13 وارد کنید:</label>
								    								                                								                                <br>


									<lable class='form-control-label'>انقضا وکالت</lable>
									<input class='form-control' type='text' name='vekalat_expire'  pattern="140[0-9]{1}/[0-9]{2}/[0-9]{2}"  value='{{$fact->vekalat_engheza}}'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>پروانه بهره برداری</lable>
									<input class='form-control' type='file' name='exploitation_upload'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>کارت ملی مدیرعامل</lable>
									<input class='form-control' type='file' name='meli_card_upload'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>شناسنامه مدیرعامل</lable>
									<input class='form-control' type='file' name='shenasnameh_upload'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>آگهی تاسیس</lable>
									<input class='form-control' type='file' name='ad_establish_upload'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>آگهی آخرین تغییرات شرکت</lable>
									<input class='form-control' type='file' name='ad_change_upload'>
								</div>
							</div>
							<div class='form-group'>
								<div class='col-xs-12'>
									<lable class='form-control-label'>سربرگ شرکت</lable>
									<input class='form-control' type='file' name='header_upload'>
								</div>
							</div>
						</div>
 							<div class='col-xs-12 p-b-20'>
								<button class='btn btn-block btn-lg btn-info btn-rounded' type='submit'>ثبت </button>
							</div>
 					</form>
                </div>
            </div>
        </div>
    </div>
    
    
    
@endsection