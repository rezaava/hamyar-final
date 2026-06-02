@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
    <div class="page-titles"><h3>ویرایش کارمند</h3></div>
    <div class="row">
        <div class="col-12">
            {{-- @include('panel.layout.alert') --}}
        </div>
    </div>
    <form action="{{Route('user.store',['id'=>$user->id])}}" method="post">
        @csrf
        {{--<div class="card">--}}
        {{--<div class="card-body">--}}
        {{--<div class="row">--}}
        {{--<div class="col-12 col-md-3">--}}
        {{--<div class="form-group">--}}
        {{--<label for="tarkhisname" class="form-control-label ml-1">نوع کارمند را انتخاب--}}
        {{--نمایید.</label>--}}
        {{--<select class="form-control" name="role"--}}
        {{--onchange="selectrole('{{Route('user.showinputs')}}','{{csrf_token()}}')" id="srole">--}}
        {{--<option value="" selected disabled>کارمند خود را انتخاب نمایید</option>--}}
        {{--@foreach($sroles as $srole)--}}
        {{--<option value="{{$srole->id}}">{{$srole->display_name}}</option>--}}
        {{--@endforeach--}}
        {{--</select>--}}
        {{--</div>--}}
        {{--</div>--}}
        {{--</div>--}}
        {{--</div>--}}
        {{--</div>--}}
        <div class="card" id="fcar" style="">
            <div class="card-header" id="c_header">
                @if($role->id == 2)
                    {{'اطلاعات کارمند . (بازرگانی)'}}
                @elseif($role->id == 3)
                    {{'اطلاعات کارمند . (مالی)'}}
                @elseif($role->id == 4)
                    {{'اطلاعات کارمند . (صادرات)'}}
                @endif
            </div>
            <div class="card-body" id="card_inputs">
                <div class="row" id="show_inputs">
                    <div class='col-12 col-md-3'>
                        <div class='form-group'>
                            <label for='' class='form-control-label'>نام کارمند<span
                                        class='text-danger'>*</span></label>
                            <input type='text' name='user_name' class='form-control' value='{{$user->name}}'>
                        </div>
                    </div>
                    <div class='col-12 col-md-3'>
                        <div class='form-group'>
                            <label for='' class='form-control-label'>نام خانوادگی کارمند<span
                                        class='text-danger'>*</span></label>
                            <input type='text' name='user_family' class='form-control' value='{{$user->family}}'>
                        </div>
                    </div>
                    <div class='col-12 col-md-3'>
                        <div class='form-group'>
                            <label for='' class='form-control-label'>موبایل کارمند<span
                                        class='text-danger'>*</span></label>
                            <input type='text' name='user_mobile' class='form-control' value='{{$user->mobile}}'>
                        </div>
                    </div>
                    <div class='col-12 col-md-3'>
                        <div class='form-group'>
                            <label for='' class='form-control-label'>ایمیل کارمند</label>
                            <input type='text' name='user_email' class='form-control' value='{{$user->email}}'>
                        </div>
                    </div>
                    <div class='col-12 col-md-3'>
                        <div class='form-group'>
                            <label for='' class='form-control-label'>کد ملی کارمند<span
                                        class='text-danger'>*</span></label>
                            <input type='text' name='user_meli_code' class='form-control' value='{{$user->meli_code}}'>
                        </div>
                    </div>
                    <div class='col-12 col-md-3'>
                        <div class='form-group'>
                            <label for='' class='form-control-label'>تاریخ تولد کارمند<span class='text-danger'>*</span></label>
                            <input type='text' name='user_birth_date' class='form-control'
                                   value='{{$user->birthday_date}}'>
                        </div>
                    </div>
                </div>
                <div class='col-12'>
                    <button type='submit' class='btn btn-success'><i class='fas fa-save ml-1'></i>ثبت کارمند</button>
                </div>
            </div>
        </div>
    </form>
@endsection
@section('js')
    {{--<script>--}}
    {{--// function selectrole(url, token) {--}}
    {{--var role = "{{$role->id}}";--}}
    {{--var formData = new FormData();--}}
    {{--formData.append('role_id', role);--}}
    {{--$.ajaxSetup({--}}
    {{--headers: {--}}
    {{--'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
    {{--}--}}
    {{--});--}}
    {{--$.ajax({--}}
    {{--_token: "{{csrf_token()}}",--}}
    {{--url: "{{Route('user.showinputs')}}",--}}
    {{--type: 'POST',--}}
    {{--data: formData,--}}
    {{--contentType: false,--}}
    {{--processData: false,--}}
    {{--success: function (data) {--}}
    {{--$('#fcar').css('display','block');--}}
    {{--$('#c_header').html(data.sheader);--}}
    {{--$('#show_inputs').html(data.sdata);--}}
    {{--},--}}
    {{--});--}}
    {{--// }--}}
    {{--// </script>--}}
@endsection
@extends('layout.master')
