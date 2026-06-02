@section('header')
    <h3 class="page-title">لیست مرخصی ها</h3>

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">مرخصی ها</a></li>
            <li class="breadcrumb-item active" aria-current="page">لیست مرخصی ها</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">درخواست جدید</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <form action="/morakhasi" method="post">
                @csrf

                <div class="row p-2">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="jane">جانشین:</label>
                                <select id="jane" name="janeshin" class="form-control rtl">
                                    @foreach ($janeshinan as $janeshin)
                                        <option value="{{ $janeshin->id }}">{{ $janeshin->name }} {{ $janeshin->family }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="jane">نوع مرخصی:</label>
                                <select id="type" name="type" class="form-control rtl">
                                    <option value="1" selected>استحقاقی</option>
                                    <option value="2">استعلاجی</option>
                                    <option value="3">بدون حقوق</option>
                                </select>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <input class="me-3 ms-1" name="timeType" id="rozane" type="radio" value="1">
                        <label for="rozane">روزانه</label>
                        <input class="me-3 ms-1" name="timeType" id="saati" type="radio" value="2" checked>
                        <label for="saati">ساعتی</label>
                    </div>
                    <p class="text-danger rtl text-right">
                        مرخصی بیش از 3 ساعت را روزانه انتخاب کنید
                    </p>
                </div>


                {{--                    <p class="text-danger rtl text-center"> --}}
                {{--                        اگر مرخصی روزانه هست ، ساعت را وارد نکنید --}}
                {{--                    </p> --}}


                <div class="row p-2">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="startDate">تاریخ شروع را بصورت 1402/12/13 وارد کنید:</label>
                                <input placeholder=" " type="text" class="form-control rtl" id="startDate"
                                    name="startDate" pattern="1403/[0-9]{2}/[0-9]{2}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="startTime">ساعت شروع را بصورت 09:50 وارد کنید:</label>
                                <input placeholder=" " type="text" class="form-control rtl" id="startTime"
                                    name="startTime" pattern="[0-9]{2}:[0-9]{2}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row p-2">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="endDate">تاریخ پایان را بصورت 1402/12/13 وارد کنید:</label>
                                <input placeholder="" type="text" class="form-control rtl" id="endDate" name="endDate"
                                    pattern="1403/[0-9]{2}/[0-9]{2}">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="endTime">ساعت پایان را بصورت 09:50 وارد کنید:</label>
                                <input placeholder="" type="text" class="form-control rtl" id="endTime" name="endTime"
                                    pattern="[0-9]{2}:[0-9]{2}">
                            </div>
                        </div>
                    </div>
                </div>
                {{--                        <div class="form-group"> --}}

                {{--                            <div class="input-group" --}}
                {{--                                 id="roz_kol" --}}
                {{--                            > --}}
                {{--                                <div class="row"> --}}
                {{--                                    <div class="col-12"> --}}
                {{--                                        <label for="days">تعداد روز</label> --}}

                {{--                                    </div> --}}
                {{--                                    <div class="col-12"> --}}

                {{--                                        <input style="display: block" placeholder=" " type="number" class="form-control rtl" --}}
                {{--                                               id="days" name="days" required value="0" readonly --}}
                {{--                                        > --}}

                {{--                                    </div> --}}
                {{--                                </div> --}}
                {{--                            </div> --}}
                {{--                        </div> --}}
                {{--                        <div class="form-group" --}}
                {{--                             id="saat_kol" --}}
                {{--                        > --}}
                {{--                            <div class="input-group"> --}}
                {{--                                <div class="row"> --}}
                {{--                                    <div class="col-12"> --}}
                {{--                                        <label for="hours">تعداد ساعت:</label> --}}
                {{--                                    </div> --}}

                {{--                                    <div class="col-12"> --}}
                {{--                                        <input pattern="[0-3]{1}:[0-9]{2}" style="display: block" type="text" class="form-control rtl" --}}
                {{--                                               id="hours" name="hours" required --}}
                {{--                                               placeholder="2:10" --}}

                {{--                                        > --}}
                {{--                                    </div> --}}
                {{--                                </div> --}}

                {{--                            </div> --}}
                {{--                        </div> --}}
                <button type="submit" class="btn btn-outline-success" style="width: 100%">ذخیره</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">فیلتر درخواست ها</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <form action="/morakhasi" method="get">


                <div class="form-group">
                    <div class="input-group">
                        <label for="jane">نوع درخواست:</label>
                        <select id="type" name="type" class="form-control rtl">
                            <option value="1" selected>همه</option>
                            <option value="2"
                                @if ($typeFilter) @if ($typeFilter == 2) selected @endif
                                @endif
                                >رد
                            </option>
                            <option value="3"
                                @if ($typeFilter) @if ($typeFilter == 3) selected @endif
                                @endif
                                >تائید
                            </option>
                        </select>
                    </div>
                </div>


                <div class="row p-2">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="startDate">تاریخ شروع را بصورت 1402/12/13 وارد کنید:</label>
                                <input placeholder=" " type="text" class="form-control rtl" required id="startDate"
                                    name="startDate" pattern="1403/[0-9]{2}/[0-9]{2}"
                                    @if (isset($startFilter)) value="{{ $startFilter }}" @else   value="1403/01/01" @endif>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="endDate">تاریخ پایان را بصورت 1402/12/13 وارد کنید:</label>
                                <input placeholder="" type="text" class="form-control rtl" required id="endDate"
                                    name="endDate" pattern="1403/[0-9]{2}/[0-9]{2}"
                                    @if (isset($endFilter)) value="{{ $endFilter }}" @else   value="1403/01/01" @endif>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="row p-2">
                    <div class="col-md-5">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="jane">کارمند:</label>
                                <select id="jane" name="user_filter" class="form-control rtl">
                                    <option value="all"
                                        @if (isset($usered)) @if ($usered == 'all')selected @endif
                                        @endif>همه
                                        کارمندان
                                    </option>

                                    @foreach ($janeshinan as $user)
                                        <option
                                            @if (isset($usered)) @if ($usered == $user->id)selected @endif
                                            @endif
                                            value="{{ $user->id }}">{{ $user->name }} {{ $user->family }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row p-3">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-outline-success" style="width: 100%">اعمال فیلتر</button>
                    </div>
                    <div class="col-md-6">
                        <input value="excell" type="submit" class="btn btn-outline-primary w-50" style="width: 100%"
                            name="excell">
                    </div>

                </div>

            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="table-responsive mb-4 mt-4 col-md-12">

                <table id="my-table" class="table table-striped table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">#
                            </th>

                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending"> درخواست دهنده
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending"> سوابق
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending"> جانشین
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending"> نوع
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">تاریخ شروع
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">ساعت
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">تاریخ پایان
                            </th>
                            <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">ساعت پایان
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">وضعیت
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">عملیات
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($morakhasiha as $request)
                            <tr
                                @if ($request->status == 4) style="background-color:#00FF9C7F"
                            @elseif($request->status == 3 || $request->status == 5)
                                style="background-color:#F72C5B7F;" @endif>
                                <th scope="row" class="text-center">{{ $request->id }}</th>
                                <td class="text-center">{{ $request['user'] }}</td>
                                <td class="text-center " style="font-size: 10px">
                                    @if ($request->status != 3 && $request->status != 5)
                                        @if (!$request->days_remain)
                                            @if ($request->type == 1)
                                                {{ $request['estehghaghi'] }} روز
                                                و
                                                {{ intval($request['estehghaghi_h'] / 60) . ':' . intval($request['estehghaghi_h'] % 60) }}
                                                ساعت
                                                <hr>
                                                {{ 21 - $request['estehghaghi'] - intval($request['estehghaghi_h'] / 480) }}
                                                روز
                                                مانده
                                            @elseif($request->type == 2)
                                                {{ $request['estelaji'] }} روز
                                                و
                                                {{ intval($request['estelaji_h'] / 60) . ':' . intval($request['estelaji_h'] % 60) }}
                                                ساعت
                                            @elseif($request->type == 3)
                                                {{ $request['bedon'] }} روز
                                                و
                                                {{ intval($request['bedon_h'] / 60) . ':' . intval($request['bedon_h'] % 60) }}
                                                ساعت
                                                <hr>
                                                {{ 21 - $request['bedon'] - intval($request['bedon_h'] / 480) }} روز مانده
                                            @endif
                                        @else
                                            {{ $request->days_remain }} روز
                                            و
                                            {{ intval($request->minutes_remain / 60) . ':' . intval($request->minutes_remain % 60) }}
                                            ساعت
                                            <hr>
                                            {{ 21 - $request->days_remain - intval($request->minutes_remain / 480) }} روز
                                            مانده
                                        @endif
                                    @endif

                                </td>
                                <td class="text-center">{{ $request['janeshin'] }}

                                </td>
                                <td class="text-center">
                                    @if ($request->type == 1)
                                        استحقاقی
                                    @elseif($request->type == 2)
                                        استعلاجی
                                    @elseif($request->type == 3)
                                        بدون حقوق
                                    @endif
                                    <br>
                                    (@if ($request->time_type == 1)
                                        روزانه
                                    @else
                                        ساعتی
                                    @endif)
                                </td>
                                <td class="text-center">{{ $request->start_date }}</td>
                                <td class="text-center">
                                    {{ $request->start_time }}


                                </td>
                                <td class="text-center">{{ $request->end_date }}</td>
                                <td class="text-center">{{ $request->end_time }}</td>
                                <td class="text-center">{{ $request['vaziat'] }}</td>

                                <td>

                                    @if ($request['operation'] == 1 && $request->status != 2)
                                        <a href="/morakhasi/accept/{{ $request->id }}"
                                            class="btn btn-block btn-success">
                                            تائید
                                        </a>

                                        <a href="/morakhasi/reject/{{ $request->id }}" class="btn btn-block btn-danger">
                                            رد
                                        </a>
                                    @elseif($request['operation'] == 1 && $request->status == 2)
                                        <form action="/morakhasi/accept/{{ $request->id }}" method="get">
                                            <button type="submit" class="btn btn-block btn-success">
                                                تائید
                                            </button>


                                        </form>
                                        <a href="/morakhasi/reject/{{ $request->id }}" class="btn btn-block btn-danger">
                                            رد
                                        </a>
                                    @endif
                                    <p style="font-size: 13px">
                                        {{ $request->days }} روز
                                        <br>
                                        {{ $request->hours }} ساعت
                                    </p>

                                </td>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

@endsection

@section('js')
    <script>
        function setsaat() {
            if (document.getElementById('rozane').checked == 1) {
                document.getElementById('startTime').value = "08:00"
                document.getElementById('endTime').value = "15:20"
                document.getElementById('endTime').readOnly = "true"
                document.getElementById('startTime').readOnly = "true"

                document.getElementById('days').value = ""
                document.getElementById('hours').value = "0:00"
                document.getElementById('days').removeAttribute('readonly')
                document.getElementById('hours').readOnly = "true"


            } else {
                document.getElementById('startTime').value = ""
                document.getElementById('endTime').value = ""
                document.getElementById('endTime').removeAttribute('readonly')
                document.getElementById('startTime').removeAttribute('readonly')


                document.getElementById('days').value = "0"
                document.getElementById('hours').value = ""
                document.getElementById('hours').removeAttribute('readonly')
                document.getElementById('days').readOnly = "true"

            }
        }
    </script>
@endsection

@section('css')
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection

@include('layout.master')
