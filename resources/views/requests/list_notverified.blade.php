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
    <title>لیست درخواست های تایید نشده - یزد ترخیص</title>
    <link rel="stylesheet" href="{{ url('vendors/dataTable/responsive.bootstrap.min.css') }}" type="text/css">
    {{--    <link rel="stylesheet" href="{{asset('css/chat.css')}}"> --}}

    {{-- <script src="https://cdn.ckeditor.com/ckeditor5/12.3.1/classic/ckeditor.js"></script> --}}
@endsection
@section('content')
    <div class="card">
        <div class="card-body">

            <form id="form" method="get" action="">
                <div class="row">
                    <div class="col-sm-12 col-md-3">
                        <div class="form-group">
                            <label for="exampleFormControlInput1">تاریخ شروع</label>
                            <input name="start" type="text"
                                @if (isset($old) && $old['start'] != null) value="{{ $old['start'] }}" @endif
                                class="usage form-control datapicker" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                        <div class="form-group">
                            <label for="exampleFormControlInput2">تاریخ پایان</label>
                            <input name="end" type="text"
                                @if (isset($old) && $old['end'] != null) value="{{ $old['end'] }}" @endif
                                class="usage form-control datapicker" id="exampleFormControlInput2" placeholder="">
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                        <div class="form-group">
                            <label for="req_num">شماره درخواست</label>
                            <input name="req_num" type="text"
                                @if (isset($old) && $old['req_num'] != null) value="{{ $old['req_num'] }}" @endif
                                class="form-control form-input" id="req_num" placeholder="">
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3" style="padding: 28px;text-align: center">
                        <button name="subject" value="get" type="submit" class="btn btn-info">دریافت گزارش</button>
                    </div>
                </div>
            </form>
            <div class="table-responsive mb-4 mt-4 col-md-12">
                <table id="my-table" class="table table-striped table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                                aria-label="Position: activate to sort column ascending">#
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                                aria-label="Position: activate to sort column ascending">نام شرکت
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                                aria-label="Position: activate to sort column ascending">نام درخواست دهنده
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                                aria-label="Position: activate to sort column ascending">کشور
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                                aria-label="Position: activate to sort column ascending">مرز
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                                aria-label="Position: activate to sort column ascending">ترخیص کار
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                                aria-label="Position: activate to sort column ascending">تاریخ درخواست
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                                aria-label="Position: activate to sort column ascending">بررسی کننده
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                                aria-label="Position: activate to sort column ascending">عملیات
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                                aria-label="Position: activate to sort column ascending">وضعیت اظهار
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php use App\Models\User; ?>
                        @foreach ($requests as $request)
                            @if ($request->status == 0 || !Laratrust::hasRole('admin|hamyar_admin'))
                                <tr>
                                    <th scope="row" class="text-center">{{ $request->id }}</th>
                                    <td class="text-center">{{ $request->Factory->name }}</td>
                                    <td class="text-center">{{ $request->User->FullName }}</td>
                                    @if ($request['keshvar'])
                                        <td class="text-center">{{ $request['keshvar']->name }}</td>
                                        <td class="text-center">{{ $request['marz']->name }}</td>
                                    @else
                                        <td class="text-center">{{ $request->country }}</td>
                                        <td class="text-center">{{ $request->border }}</td>
                                    @endif
                                    @php
                                        $tarkhiskar = User::find($request->tarkhiskar_id);
                                    @endphp
                                    <td class="text-center">{{ $tarkhiskar->name . ' ' . $tarkhiskar->family }}</td>
                                    <td class="text-center">{{ $request->jalalicreatedat }}</td>
                                    <td class="text-center">
                                        @if ($request->status == 0)
                                            <button class="btn btn-outline-danger">
                                                @if ($request->seener_name)
                                                    {{ $request->seener_name }}
                                                @else
                                                    -----
                                                @endif

                                                @if ($request->dec_description)
                                                    (اصلاحی)
                                                @endif
                                            </button>
                                        @elseif ($request->status == 3)
                                            <p style="color: red; font-weight: bold; font-size: 16px;">
                                                درخواست رد شده!
                                            </p>
                                        @else
                                            <p style="color: red; font-weight: bold; font-size: 16px;">
                                                درخواست ارسال نشده!
                                            </p>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($myRole->id == 5)
                                            <a class="btn btn-success"
                                                href="{{ Route('request.verified_req', $request->id) }}">تایید کردن</a>
                                        @else
                                            <a class="btn btn-success"
                                                href="{{ Route('request.verified_req', $request->id) }}">مشاهده</a>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($request->final_status == 1)
                                            ابطال
                                        @elseif($request->final_status == 2)
                                            وصول
                                        @elseif($request->final_status == 3)
                                            عدم وصول
                                        @elseif($request->final_status == 4)
                                            درب خروج
                                        @elseif($request->final_status == 5)
                                            درب خروج وصول(دور اظهاری)
                                        @else
                                            نامشخص
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $requests->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
@section('js')
    <!-- DataTable -->
    <script src="{{ url('vendors/dataTable/jquery.dataTables.min.js') }}"></script>
    <script src="{{ url('vendors/dataTable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ url('vendors/dataTable/dataTables.responsive.min.js') }}"></script>
    <script src="{{ url('assets/js/examples/datatable.js') }}"></script>

    <script>
        $('#my-table').DataTable({
            responsive: true,
            order: [
                [0, "desc"]
            ],
            "pageLength": 20,
            "bPaginate": false,
            language: {
                "sEmptyTable": "هیچ داده ای در جدول وجود ندارد",
                "sInfo": "نمایش _START_ تا _END_ از _TOTAL_ رکورد",
                "sInfoEmpty": "نمایش 0 تا 0 از 0 رکورد",
                "sInfoFiltered": "(فیلتر شده از _MAX_ رکورد)",
                "sInfoPostFix": "",
                "sInfoThousands": ",",
                "sLengthMenu": "نمایش _MENU_ رکورد",
                "sLoadingRecords": "در حال بارگزاری...",
                "sProcessing": "در حال پردازش...",
                "sSearch": "جستجو:",
                "sZeroRecords": "رکوردی با این مشخصات پیدا نشد",
                "oPaginate": {
                    "sFirst": "ابتدا",
                    "sLast": "انتها",
                    "sNext": "بعدی",
                    "sPrevious": "قبلی"
                },
                "oAria": {
                    "sSortAscending": ": فعال سازی نمایش به صورت صعودی",
                    "sSortDescending": ": فعال سازی نمایش به صورت نزولی"
                }
            }
        });
    </script>
@endsection
