@extends('layout.master')
@section('css')
    <title>
        آرشیو - یزد ترخیص</title>
    <link rel="stylesheet" href="{{ url('vendors/dataTable/responsive.bootstrap.min.css') }}" type="text/css">

    <!-- Datepicker -->
    <link rel="stylesheet" href="{{ url('vendors/datepicker-jalali/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ url('vendors/datepicker/daterangepicker.css') }}">
    {{-- <link href="https://unpkg.com/persian-datepicker@latest/dist/css/persian-datepicker.min.css" rel="stylesheet"> --}}

    <script src="js/jquery.js"></script>
    <script src="js/persian.date.js"></script>
    <script src="js/persian.datepicker.js"></script>


    {{-- <script src="https://cdn.ckeditor.com/ckeditor5/12.3.1/classic/ckeditor.js"></script> --}}
@endsection

@section('header')
    <h3 class="page-title">لیست درخواست های تایید شده</h3>

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">درخواست ها</a></li>
            <li class="breadcrumb-item active" aria-current="page">درخواست های تایید شده</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">

            <form id="form" method="get" action="">
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label for="exampleFormControlInput1">تاریخ شروع</label>
                            <input name="start" type="text"
                                @if (isset($old) && $old['start'] != null) value="{{ $old['start'] }}" @endif
                                class="usage form-control datapicker" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="exampleFormControlInput1">تاریخ پایان</label>
                            <input name="end" type="text"
                                @if (isset($old) && $old['end'] != null) value="{{ $old['end'] }}" @endif
                                class="usage form-control datapicker" id="exampleFormControlInput1" placeholder="">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="req_num">شماره درخواست</label>
                            <input name="req_num" type="text"
                                @if (isset($old) && $old['req_num'] != null) value="{{ $old['req_num'] }}" @endif
                                class="form-control form-input" id="req_num" placeholder="">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label for="kotaj_num">شماره کوتاژ</label>
                            <input name="kotaj_num" type="text"
                                @if (isset($old) && $old['kotaj_num'] != null) value="{{ $old['kotaj_num'] }}" @endif
                                class="form-control form-input" id="kotaj_num" placeholder="">
                        </div>
                    </div>
                    <div class="col" style="text-align: center">
                        <button name="subject" value="get" type="submit" class="btn btn-info mt-4">دریافت گزارش</button>
                    </div>
                </div>
            </form>
            <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">

                <form method="get" action="/request/list">
                    <div class="row">
                        {{-- <div class=" col-md-12">
                            <p style="text-align: right">توجه : در صورت انتخاب نکردن تاریخ ۴۰ درخواست آخر نمایش داده می شود.</p>
                        </div>

                        <div class=" col-md-6 col-sm-12">
                            <label for="exampleFormControlInput1">جهت فیلتر تاریخ شروع و پایان را مشخص کنید</label>
                            <div class="input-group mb-8 col-sm-12">
                                <input type="text" class="form-control datapicker" name="start" id="exampleFormControlInput1" placeholder="">
                                <input type="text" class="form-control datapicker" name="end" id="exampleFormControlInput1" placeholder="">
                                <div class="input-group-prepend">
                                    <button class="btn btn-primary" type="submit">فیلتر تاریخ ها</button>
                                </div>
                            </div>
                        </div> --}}

                        <div class="table-responsive mb-4 mt-4">
                            <table id="example1" class="table table-striped table-bordered" width="100%">
                                <thead>
                                    <tr>
                                        @if (Auth::user()->hasRole('clearance'))
                                            <th class="sorting_asc" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1" style="width: 222px;"
                                                aria-label="Name: activate to sort column descending" aria-sort="ascending">
                                                scope="col" class="text-center">#</th>
                                            <th scope="col" class="text-center">نام شرکت</th>
                                            <th scope="col" class="text-center">تاریخ درخواست</th>
                                            <th scope="col" class="text-center">دریافت بیجک</th>
                                            <th scope="col" class="text-center">دریافت اظهارنامه</th>
                                            <th scope="col" class="text-center">شماره کوتاژ</th>
                                            <th scope="col" class="text-center">اعلام وصول</th>
                                            <th scope="col" class="text-center">تعداد ماشین</th>
                                            <th scope="col" class="text-center">تاریخ آخرین ویرایش</th>
                                        @else
                                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1"
                                                colspan="1" aria-label="Position: activate to sort column ascending">#
                                            </th>
                                            <th class="sorting" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1"
                                                aria-label="Position: activate to sort column ascending">نام شرکت</th>
                                            <th class="sorting" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1"
                                                aria-label="Position: activate to sort column ascending">نام درخواست دهنده
                                            </th>
                                            <th class="sorting" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1"
                                                aria-label="Position: activate to sort column ascending">نام مشتری</th>
                                            <th class="sorting" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1"
                                                aria-label="Position: activate to sort column ascending">کشور</th>
                                            <th class="sorting" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1"
                                                aria-label="Position: activate to sort column ascending">مرز</th>
                                            <th class="sorting" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1"
                                                aria-label="Position: activate to sort column ascending">ترخیص کار</th>
                                            <th class="sorting" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1"
                                                aria-label="Position: activate to sort column ascending">شماره کوتاژ</th>
                                            <th class="sorting" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1"
                                                aria-label="Position: activate to sort column ascending">تاریخ درخواست</th>
                                            <th class="sorting" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1"
                                                aria-label="Position: activate to sort column ascending">تاریخ آخرین ویرایش
                                            </th>
                                            <th class="sorting" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1"
                                                aria-label="Position: activate to sort column ascending">عملیات</th>
                                            <th class="sorting" tabindex="0" aria-controls="range-search"
                                                rowspan="1" colspan="1"
                                                aria-label="Position: activate to sort column ascending">وضعیت اظهار</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php use App\User; ?>
                                    @if (Auth::user()->hasRole('clearance'))
                                        @foreach ($requests as $request)
                                            <tr>
                                                <th scope="row" class="text-center">{{ $request->id }}</th>
                                                <td class="text-center">{{ $request->Factory->name }}</td>
                                                <td class="text-center">{{ $request->jalalicreatedat }}</td>
                                                <td class="text-center">
                                                    <a href="{{ asset('file/requests/' . $request->bijak_upload) }}"
                                                        download>
                                                        <button type="button" class="btn btn-success">دانلود
                                                            بیجک</button>
                                                    </a>
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ asset('file/requests/' . $request->declaration_upload) }}"
                                                        download>
                                                        <button type="button" class="btn btn-success">دانلود
                                                            اظهارنامه</button>
                                                    </a>
                                                </td>
                                                <td class="text-center">{{ $request->kotaj_number }}</td>
                                                <td class="text-center">
                                                    @if ($request->final_status == 1)
                                                        ابطال
                                                    @elseif($request->final_status == 2)
                                                        وصول
                                                    @else
                                                        عدم وصول
                                                    @endif
                                                </td>
                                                <td class="text-center">{{ $request->cars_count }}</td>
                                                <td class="text-center">{{ $request->jalaliupdatedat }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        @foreach ($requests as $request)
                                            <tr>
                                                <th scope="row" class="text-center">{{ $request->id }}</th>
                                                <td class="text-center">{{ $request->Factory->name }}</td>
                                                <td class="text-center">{{ $request->User->FullName }}</td>
                                                <td class="text-center">{{ $request->receiver_name }}</td>
                                                <td class="text-center">
                                                    {{ isset($request->keshvar->name) ? $request->keshvar->name : $request->country }}
                                                </td>
                                                <td class="text-center">
                                                    {{ isset($request->marz->name) ? $request->marz->name : $request->border }}
                                                </td>
                                                @php
                                                    $tarkhiskar = \App\Models\User::find($request->tarkhiskar_id);
                                                @endphp
                                                <td class="text-center">
                                                    {{ $tarkhiskar->name . ' ' . $tarkhiskar->family }}
                                                </td>
                                                <td class="text-center">
                                                    @if ($request->status == 3)
                                                        <button class="btn btn-outline-danger">رد شده</button>
                                                    @else
                                                        {{ $request->kotaj_number }}
                                                    @endif
                                                </td>
                                                <td class="text-center">{{ $request->jalalicreatedat }}</td>
                                                <td class="text-center">{{ $request->jalaliupdatedat }}</td>
                                                <td>
                                                    <a class="btn btn-success"
                                                        @if ($request->status == 3) href="/request/{{ $request->id }}/verify">

                                                @else
                                                href="{{ Route('request.show', $request->id) }}"> @endif
                                                        <i class="fas fa- ml-1"></i>مشاهده</a>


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
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        {{ $requests->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </form>



            </div>
        </div>
    </div>
@endsection
@section('js')
    <script type="text/javascript">
        $(document).ready(function() {
            $(".datapicker").pDatepicker();
        });
    </script>

    <!-- DataTable -->
    <script src="{{ url('vendors/dataTable/jquery.dataTables.min.js') }}"></script>
    <script src="{{ url('vendors/dataTable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ url('vendors/dataTable/dataTables.responsive.min.js') }}"></script>
    <script src="{{ url('assets/js/examples/datatable.js') }}"></script>

    <script>
        $('#example1').DataTable({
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
    <script>
        // toastr.success('asdasdasd asd as');
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $(".datapicker").pDatepicker({
                format: 'YYYY/MM/DD',
            });
        });
    </script>
@endsection
