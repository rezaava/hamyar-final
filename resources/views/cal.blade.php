@extends('layout.master')

@section('header')
    <h3 class="page-title">لیست درخواست های تایید نشده</h3>

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">درخواست ها</a></li>
            <li class="breadcrumb-item active" aria-current="page">درخواست های تایید نشده</li>
        </ol>
    </nav>
@endsection

@section('css')
    <title>تقویم - همیار ترخیص</title>
@endsection
@section('content')
   <link rel="stylesheet" href="{{asset('static/css/main.css')}}">

  <div class="container">


    <div class="calendar-wrapper">
      <div class="calendar-base">

        <div class="year-wrapper">
        </div>

        <div class="months">
          <span class="month-hover month-letter month-letter-1" data-num="1">فروردین</span>
          <span class="month-hover month-letter month-letter-2" data-num="2">اردیبهشت</span>
          <span class="month-hover month-letter month-letter-3" data-num="3">خرداد</span>
          <span class="month-hover month-letter month-letter-4" data-num="4">تیر</span>
          <span class="month-hover month-letter month-letter-5" data-num="5">مرداد</span>
          <span class="month-hover month-letter month-letter-6" data-num="6">شهریور</span>
          <span class="month-hover month-letter month-letter-7" data-num="7">مهر</span>
          <span class="month-hover month-letter month-letter-8" data-num="8">آبان</span>
          <span class="month-hover month-letter month-letter-9" data-num="9">آذر</span>
          <span class="month-hover month-letter month-letter-10" data-num="10">دی</span>
          <span class="month-hover month-letter month-letter-11" data-num="11">بهمن</span>
          <span class="month-hover month-letter month-letter-12" data-num="12">اسفند</span>
        </div>
        <hr class="month-line" />

        <div class="days">
          <ul class="weeks">
            <li>شنبه</li>
            <li>یکشنبه</li>
            <li>دوشنبه</li>
            <li>سه شنبه</li>
            <li>چهارشنبه</li>
            <li>پنجشنبه</li>
            <li>جمعه</li>
            <div class="clearfix"></div>
          </ul>
        </div>

        <div class="num-dates"></div>

      </div>

      <div class="calendar-left active-season">

        <div class="num-date">X</div>
        <div class="day">X</div>



      </div>
    </div>
    <div class="clearfix"></div>


  </div>


  <script src="{{asset('static/js/calendarObject.js')}}"></script>
  <script src="{{asset('static/js/app.js')}}"></script>

@endsection
@section('js')

 

@endsection
