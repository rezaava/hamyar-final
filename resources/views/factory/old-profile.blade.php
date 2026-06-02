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
                    <profile ptype="{{$type}}" pname="{{$user->name}}"
                             pfamily="{{$user->family}}" pmobile="{{$user->mobile}}"
                             pmelicode="{{$user->meli_code}}" pbirthdate="{{$user->birthday_date}}"
                             pfactoryname="{{$fact->name}}" psavedate="{{$fact->save_date}}"
                             pshenasname="{{$fact->meli_shenasnameh}}" peghtesadi="{{$fact->eghtesadi_code}}"
                             ppostalcode="{{$fact->post_code}}" paddress="{{$fact->address}}"
                             ptell="{{$fact->phone_number}}" pcartupload="{{asset('cart_upload')}}"
                             pstandardupload="{{asset('standard_upload')}}"  pheaderupload="{{asset('header_upload')}}"
                             ptokenn="{{$token}}"></profile>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-4"></div>
    </div>
@endsection
