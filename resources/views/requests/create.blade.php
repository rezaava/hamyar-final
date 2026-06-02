@section('header')
    <h3 class="page-title">ثبت درخواست جدید</h3>


    <!-- Range slider -->
    <link rel="stylesheet" href="{{ asset('vendors/range-slider/css/ion.rangeSlider.min.css') }}" type="text/css">
    <link href='{{ asset('behzadidatepicker/css/fontawesome/css/font-awesome.min.css') }}' rel='stylesheet' />
    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">درخواست ها</a></li>
            <li class="breadcrumb-item active" aria-current="page">ایجاد درخواست جدید</li>
        </ol>
    </nav>
@endsection
{{-- @php
dd(session()->all());
@endphp --}}
@section('content')
    <!-- مودال -->
    <div class="modal fade" id="addMoreModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">افزودن گزینه جدید</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="ajaxForm">
                        <div class="mb-3">
                            <label for="tarkhis_mobile" class="form-label">شماره موبایل</label>
                            <input type="number" class="form-control" id="tarkhis_mobile" required>
                        </div>
                        <button type="button" id="searchButton" class="btn btn-secondary">جستجو</button>
                        <div id="modal_information" style="display: none;">
                            <div class="mb-3">
                                <label for="tarkhis_name" class="form-label">نام</label>
                                <input type="text" class="form-control" id="tarkhis_name">
                            </div>
                            <div class="mb-3">
                                <label for="tarkhis_family" class="form-label">نام خانوادگی</label>
                                <input type="text" class="form-control" id="tarkhis_family">
                            </div>

                            <div class="col-12">
                                <div class="form-group ">
                                    <label for="modal_country" class="form-control-label ml-1">کشور<span
                                            class='text-danger'>*</span></label>
                                    <select onchange="countrySelect2()" name="country" id="modal_country"
                                        class="form-control nested">
                                        <option selected value="">کشور را مشخص کنید</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}">{{ $country->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('country')
                                        <p class="text-danger">
                                            {{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-control-label ml-1">مرز<span class='text-danger'>*</span></label>
                                    <select name="border" id="modal_border" class="form-control nested">
                                        <option value="" selected>مرز را مشخص کنید</option>
                                        <option value="1">مرز 2را مشخص کنید</option>
                                    </select>
                                    @error('border')
                                        <p class="text-danger">
                                            {{ $message }}</p>
                                    @enderror

                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3 w-100">افزودن</button>
                        </div>
                    </form>
                    <div id="resultMessage" class="mt-3"></div>
                </div>
            </div>
        </div>

        <script>
            function countrySelect2() {
                // alert('ko');
                country = document.getElementById('modal_country')
                var xhttp = new XMLHttpRequest();
                xhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        text = ' <option value="" selected >مرز را مشخص کنید</option>'
                        // alert(this.responseText);
                        for (border of JSON.parse(this.responseText)) {

                            text += '<option value="' + border.id + '" >' + border.name + '</option>'
                        }
                        document.getElementById('modal_border').innerHTML = text
                    }
                };
                xhttp.open("GET", "/request/borders?id=" + country.value, true);
                xhttp.send();
            }
        </script>
    </div>
    <form action="{{ Route('request.store') }}" id="requestForm" method="post" enctype="multipart/form-data">
        @CSRF

        {{-- @if ($errors->any())
            @foreach ($errors->all() as $error)
                <h1>{{ $error }}</h1>
            @endforeach
        @endif --}}
        <input name='status' value='{{ $status }}' hidden>
        <input name='rider_count' id='ridercount' value='1' hidden>
        <input name='pack_count' id='packcount' value='1' hidden>
        <div class="card">
            <div class="card-body wizard">
                <div class="steps">
                    <ul role="tablist">
                        <li role="tab" class="first disabled " aria-disabled="false" aria-selected="true"
                            onclick="setTab(0)" id="wizard1-t-0">
                            <a href="#wizard1-h-0" aria-controls="wizard1-p-0" class="d-flex">
                                <span class="current-info audible">قدم کنونی: </span>۱. اطلاعات پکینگ
                                @if ($errors->has('packing.*'))
                                    <p class="text-danger mx-3">خطا</p>
                                @endif
                            </a>
                        </li>
                        <li role="tab" class="disabled" id="wizard1-t-1">
                            <a id="wizard1-t-1" onclick="setTab(1)" class="d-flex">۲.
                                اطلاعات
                                رانندگان
                                @if ($errors->has('rider.*'))
                                    <p class="text-danger mx-3">خطا</p>
                                @endif
                            </a>
                        </li>
                        <li role="tab" class="last disabled" id="wizard1-t-2" aria-disabled="true"
                            onclick="setTab(2)">
                            <a aria-controls="wizard1-p-2" class="d-flex">۳.
                                اطلاعات نهایی
                                @if (
                                    $errors->has('country') or
                                        $errors->has('border') or
                                        $errors->has('tarkhis_id') or
                                        $errors->has('factor_upload') or
                                        $errors->has('requester_rec_name') or
                                        $errors->has('requester_rec_mobile'))
                                    <p class="text-danger mx-3">خطا</p>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
                <p style="margin-top:7em"></p>
                <div id="wizard-from-tab1">
                    <div class="card" id="request">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div class="widget-content widget-content-area">
                                @if (old('packing'))
                                    <div class="table-responsive-sm">
                                        <table class="table mt-2 text-center" id="packing_table">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>اندازه</th>
                                                    <th>تعداد پالت</th>
                                                    <th>تعداد کارتن در هر پالت</th>
                                                    <th>تعداد کاشی در هر کارتن</th>
                                                    <th>ورن هر کارتن</th>
                                                    <th>متراژ هر کارتن</th>
                                                    <th>کارتن ها</th>
                                                    <th>متراژ کل</th>
                                                    <th>ارزش دلاری</th>
                                                    <th>مجموع ارزش دلاری</th>
                                                    <th>وزن خالص</th>
                                                    <th>وزن ناخالص</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table_body">
                                                @foreach (old('packing') as $key => $old)
                                                    <tr class="" id="trow[{{ $key }}]">
                                                        <td class="align-middle" id="td[{{ $key }}]">
                                                            {{ $key }}</td>
                                                        <td class="align-middle" id="td_size[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.height') . '*' . old('packing.' . $key . '.width') }}
                                                        </td>
                                                        <td class="align-middle td_palet_num"
                                                            id="td_palet_num[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.qtyofpallet') }}</td>
                                                        <td class="align-middle"
                                                            id="td_carton_in_palet[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.qtyofcartons') }}</td>
                                                        <td class="align-middle"
                                                            id="td_kashi_in_carton[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.qtyoftiles') }}</td>
                                                        <td class="align-middle"
                                                            id="td_karton_weight[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.weightofcarton') }}</td>
                                                        <td class="align-middle" id="td_kashi_size[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.sqmeterincarton') }}</td>
                                                        <td class="align-middle tedadcartonha"
                                                            id="td_carton_num[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.cartons') }}</td>
                                                        <td class="align-middle metr"
                                                            id="td_metraj[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.qtysqm') }}</td>
                                                        <td class="align-middle" id="td_unit_price[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.unitprice') }}</td>
                                                        <td class="align-middle totalPrice"
                                                            id="td_total_price[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.totalprice') }}</td>
                                                        <td class="align-middle netweight"
                                                            id="td_weight_khales[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.netweight') }}</td>
                                                        <td class="align-middle vaznnakhales"
                                                            id="td_weight_nakhales[{{ $key }}]">
                                                            {{ old('packing.' . $key . '.grossweight') }}</td>
                                                    </tr>
                                                @endforeach

                                            </tbody>
                                            <tfoot>
                                                <tr class="bg-light">
                                                    <td class="align-middle">مجموع</td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle" id="tf_sum_tedadpallet">0</td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle" id="tf_sum_tedadcartonha">0</td>
                                                    <td class="align-middle" id="tf_sum_metr">0</td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle" id="tf_sum_totalPrice">0</td>
                                                    <td class="align-middle" id="tf_sum_netweight">0</td>
                                                    <td class="align-middle" id="tf_sum_vaznnakhales">0</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                @else
                                    <div class="table-responsive-sm">
                                        <table class="table mt-2 text-center" id="packing_table">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>اندازه</th>
                                                    <th>تعداد پالت</th>
                                                    <th>تعداد کارتن در هر پالت</th>
                                                    <th>تعداد کاشی در هر کارتن</th>
                                                    <th>ورن هر کارتن</th>
                                                    <th>متراژ هر کارتن</th>
                                                    <th>کارتن ها</th>
                                                    <th>متراژ کل</th>
                                                    <th>ارزش دلاری</th>
                                                    <th>مجموع ارزش دلاری</th>
                                                    <th>وزن خالص</th>
                                                    <th>وزن ناخالص</th>
                                                </tr>
                                            </thead>
                                            <tbody id="table_body">
                                                <tr class="" id="trow[1]">
                                                    <td class="align-middle" id="td[1]">1</td>
                                                    <td class="align-middle" id="td_size[1]"></td>
                                                    <td class="align-middle td_palet_num" id="td_palet_num[1]"></td>
                                                    <td class="align-middle" id="td_carton_in_palet[1]"></td>
                                                    <td class="align-middle" id="td_kashi_in_carton[1]"></td>
                                                    <td class="align-middle" id="td_karton_weight[1]"></td>
                                                    <td class="align-middle" id="td_kashi_size[1]"></td>
                                                    <td class="align-middle tedadcartonha" id="td_carton_num[1]"></td>
                                                    <td class="align-middle metr" id="td_metraj[1]"></td>
                                                    <td class="align-middle" id="td_unit_price[1]"></td>
                                                    <td class="align-middle totalPrice" id="td_total_price[1]"></td>
                                                    <td class="align-middle netweight" id="td_weight_khales[1]"></td>
                                                    <td class="align-middle vaznnakhales" id="td_weight_nakhales[1]"></td>
                                                </tr>

                                            </tbody>
                                            <tfoot>
                                                <tr class="bg-light">
                                                    <td class="align-middle">مجموع</td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle" id="tf_sum_tedadpallet">0</td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle" id="tf_sum_tedadcartonha">0</td>
                                                    <td class="align-middle" id="tf_sum_metr">0</td>
                                                    <td class="align-middle"></td>
                                                    <td class="align-middle" id="tf_sum_totalPrice">0</td>
                                                    <td class="align-middle" id="tf_sum_netweight">0</td>
                                                    <td class="align-middle" id="tf_sum_vaznnakhales">0</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                @endif

                                <h3>اطلاعات پکینگ</h3>
                                <input name="is_yazd" id="is_yazd1" class="" type="radio" value="1"
                                    @if (old('is_yazd') && old('is_yazd') == 1) checked @else checked @endif>
                                <label for="is_yazd1">اظهار از یزد</label>
                                <input name="is_yazd" id="is_yazd0" type="radio" value="0"
                                    @if (old('is_yazd') && old('is_yazd') == 0) checked @else @endif>
                                <label for="is_yazd0">دور اظهاری</label>
                                @error('is_yazd')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                                <br />
                                <br />
                                <input name="is_plomp" id="is_plomp0" type="radio" value="0"
                                    @if (old('is_plomp') && old('is_plomp') == 0) checked @else checked @endif>
                                <label for="is_plomp0">حامل فاقد پلمپ</label>
                                <input name="is_plomp" id="is_plomp1" type="radio" value="1"
                                    @if (old('is_plomp') && old('is_plomp') == 1) checked @endif>
                                <label for="is_plomp1">حامل دارای پلمپ</label>
                                @error('is_plomp')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                                <br />
                                <br />
                                <input required name="type" type="radio" id="one" checked value="1">
                                <label for="one">کاشی</label>
                                <!--<input name="type" type="radio" id="two" value="2"  required>-->
                                <!--<label for="two">هبلکس</label>-->
                                <div class="card-body">
                                    @if (old('packing'))
                                        @php
                                            $packingerrors = old('packing');
                                            $packingend = array_key_last($packingerrors);
                                        @endphp
                                        <input type="number" value="{{ $packingend }}" id="packinglenght"
                                            style="display: none;">
                                        <div id="requestForm2">
                                            @foreach (old('packing') as $key => $old)
                                                <div id="inputha[{{ $key }}]" class='isset'>
                                                    <hr>
                                                    <div class='row mb-3 input'>
                                                        <div class='col-12'>
                                                            <h4><strong>ردیف شماره [{{ $key }}]</strong><button
                                                                    class="btn btn-danger mx-4"
                                                                    onclick="deletPacking({{ $key }})">حذف</button>
                                                            </h4>
                                                        </div>
                                                    </div>
                                                    <div class='row'>
                                                        <div class='col-5'>
                                                            <div class='form-group'>
                                                                <label for="editor" class='form-control-label'>شرح کالا
                                                                    <span class='text-danger'>*</span></label>
                                                                <textarea name="packing[{{ $key }}][desc]" id="editor" class='form-control'>{{ old('packing.' . $key . '.desc') }}</textarea>
                                                                @error('packing.' . $key . '.desc')
                                                                    <p class="text-danger">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class='col-3'>
                                                            {!! $errors->first('packing.{{ $key }}.grade', '<p class="text-danger">:message</p>') !!}
                                                            <label class='form-control-label'>درجه کالا <span
                                                                    class='text-danger'>*</span></label>
                                                            <div class="form-group">
                                                                <input class="form-control" type="text" id="test-rang"
                                                                    name="packing[{{ $key }}][grade]"
                                                                    value="{{ old('packing.' . $key . '.grade') }}">
                                                                @error('packing.' . $key . '.grade')
                                                                    <p class="text-danger">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class='col-4'>
                                                            <div class='form-group'>
                                                                <label for="havale"
                                                                    class='form-control-label'>حواله</label>
                                                                <input type="text" class="form-control" id="havale"
                                                                    name="packing[{{ $key }}][havale]"
                                                                    value="{{ old('packing.' . $key . '.havale') }}">
                                                                @error('packing.' . $key . '.havale')
                                                                    <p class="text-danger">{{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class='row mb-3'>
                                                    <div class='col-12 col-md-3 input-group'>
                                                        <label for="requestsize" class='form-control-label'>طول و
                                                            عرض<span class='text-danger'>*</span></label>
                                                        <div class="input-group">
                                                            <input placeholder="طول" type="text" class="form-control"
                                                                name="packing[{{ $key }}][height]"
                                                                id="requestheight[{{ $key }}]"
                                                                onkeyup='metrajharcrton({{ $key }});packingTable({{ $key }})'
                                                                value="{{ old('packing.' . $key . '.height') }}">
                                                            @error('packing.' . $key . '.height')
                                                                <p class="text-danger">{{ $message }}</p>
                                                            @enderror
                                                            <input placeholder="عرض" type="text" class="form-control"
                                                                name="packing[{{ $key }}][width]"
                                                                id="requestwidth[{{ $key }}]"
                                                                onkeyup='metrajharcrton({{ $key }});packingTable({{ $key }})'
                                                                value="{{ old('packing.' . $key . '.width') }}">
                                                            @error('packing.' . $key . '.width')
                                                                <p class="text-danger">{{ $message }}</p>
                                                            @enderror
                                                            <!--<input  placeholder="ارتفاع" type="text" class="form-control" required name="requestlength[0]" id="" onkeyup=''  >-->
                                                        </div>
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <label for="requestqtyofpallets" class='form-control-label'>تعداد
                                                            پالت ها<span class='text-danger'>*</span></label>
                                                        <input type="text"
                                                            name="packing[{{ $key }}][qtyofpallet]"
                                                            class='form-control'
                                                            id="requestqtyofpallets[{{ $key }}]"
                                                            onkeyup='tedadcarton({{ $key }});changeVazn({{ $key }});packingTable({{ $key }})'
                                                            value="{{ old('packing.' . $key . '.qtyofpallet') }}">
                                                        @error('packing.' . $key . '.qtyofpallet')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <label for="requestqtyofcartons" class='form-control-label'>تعداد
                                                            کارتن ها<span></span> در هر پالت<span
                                                                class='text-danger'>*</span></label>
                                                        <input type="text" class='form-control'
                                                            name="packing[{{ $key }}][qtyofcartons]"
                                                            id="requestqtyofcartons[{{ $key }}]"
                                                            onkeyup='tedadcarton({{ $key }});packingTable({{ $key }})'
                                                            value="{{ old('packing.' . $key . '.qtyofcartons') }}">
                                                        @error('packing.' . $key . '.qtyofcartons')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <label for="requestqtyoftile" class='form-control-label'>تعداد
                                                            کاشی
                                                            در هر کارتن<span class='text-danger'>*</span></label>
                                                        <input type="text" class='form-control'
                                                            name="packing[{{ $key }}][qtyoftiles]"
                                                            id="requestqtyoftile[{{ $key }}]"
                                                            onkeyup='metrajharcrton({{ $key }});packingTable({{ $key }})'
                                                            value="{{ old('packing.' . $key . '.qtyoftiles') }}">
                                                        @error('packing.' . $key . '.qtyoftiles')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class='row mb-3'>
                                                    <div class='col-12 col-md-3'>
                                                        <label for="requestweightofcarton" class='form-control-label'>وزن
                                                            هر
                                                            <span>کارتن</span><span></span><span
                                                                class='text-danger'>*</span></label>
                                                        <input type="text" class='form-control'
                                                            name="packing[{{ $key }}][weightofcarton]"
                                                            id="requestweightofcarton[{{ $key }}]"
                                                            onkeyup='packingTable({{ $key }})'
                                                            value="{{ old('packing.' . $key . '.weightofcarton') }}">
                                                        @error('packing.' . $key . '.weightofcarton')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <label for="requestsqmeterincarton"
                                                            class='form-control-label'>متراژ
                                                            هر <span>کارتن</span><span> (متر مربع) </span><span
                                                                class='text-danger'>*</span></label>
                                                        <input type="number" step="0.01" class='form-control'
                                                            readonly name="packing[{{ $key }}][sqmeterincarton]"
                                                            id="requestsqmeterincarton[{{ $key }}]"
                                                            onkeyup='metraj({{ $key }});packingTable({{ $key }})'
                                                            value="{{ old('packing.' . $key . '.sqmeterincarton') }}">
                                                        @error('packing.' . $key . '.sqmeterincarton')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror

                                                    </div>

                                                    <div class='col-12 col-md-3'>
                                                        <label for="requestcartons" class='form-control-label'><span>کارتن
                                                                ها</span><span> تعداد </span><span
                                                                class='text-danger'>*</span></label>
                                                        <input type="number" class='form-control'
                                                            @if (Auth::user()->khas != 1) readonly @endif
                                                            name="packing[{{ $key }}][cartons]"
                                                            id="requestcartons[{{ $key }}]"
                                                            onkeyup='arzesh({{ $key }});packingTable({{ $key }})'
                                                            value="{{ old('packing.' . $key . '.cartons') }}">
                                                        @error('packing.' . $key . '.cartons')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror

                                                    </div>


                                                    <div class='col-12 col-md-3'>
                                                        <label for="requestqtysqm" class='form-control-label'>متراژ
                                                            کل<span>
                                                                (متر مکعب)
                                                            </span><span class='text-danger'>*</span></label>
                                                        <input type="number" step="0.01" class='form-control'
                                                            name="packing[{{ $key }}][qtysqm]"
                                                            id="requestqtysqm[{{ $key }}]"
                                                            @if (Auth::user()->khas != 1) readonly @endif
                                                            onkeyup='arzesh({{ $key }});packingTable({{ $key }})'
                                                            value="{{ old('packing.' . $key . '.qtysqm') }}" />
                                                        @error('packing.' . $key . '.qtysqm')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>

                                                </div>
                                                <div class='row mb-3'>
                                                    <div class='col-12 col-md-3'>
                                                        <label for="requestunitprice" class='form-control-label'>ارزش
                                                            دلاری<span class='text-danger'>*</span></label>
                                                        <input type="text" class='form-control'
                                                            name="packing[{{ $key }}][unitprice]"
                                                            id="requestunitprice[{{ $key }}]"
                                                            value="{{ old('packing.' . $key . '.unitprice') }}"
                                                            onkeyup='arzesh({{ $key }});packingTable({{ $key }})'>
                                                        @error('packing.' . $key . '.unitprice')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <label for="requesttotalprice" class='form-control-label'>مجموع
                                                            ارزش
                                                            دلاری<span class='text-danger'>*</span></label>
                                                        <input type='text' step="0.01" readonly
                                                            class='form-control'
                                                            name="packing[{{ $key }}][totalprice]"
                                                            id="requesttotalprice[{{ $key }}]"
                                                            value="{{ old('packing.' . $key . '.totalprice') }}"
                                                            onkeyup='packingTable({{ $key }})' />
                                                        @error('packing.' . $key . '.totalprice')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <label for="requestnetweight" class='form-control-label'>وزن
                                                            خالص<span class='text-danger'>*</span></label>
                                                        <input type='text' readonly class='form-control'
                                                            name="packing[{{ $key }}][netweight]"
                                                            id="requestnetweight[{{ $key }}]"
                                                            value="{{ old('packing.' . $key . '.netweight') }}"
                                                            onkeyup='packingTable({{ $key }})'>
                                                        @error('packing.' . $key . '.netweight')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div class='col-12 col-md-3'>
                                                        <label for="requestgrossweight" class='form-control-label'>وزن
                                                            ناخالص<span class='text-danger'>*</span></label>
                                                        <input type='text' class='form-control'
                                                            name="packing[{{ $key }}][grossweight]"
                                                            id="requestgrossweight[{{ $key }}]"
                                                            value="{{ old('packing.' . $key . '.grossweight') }}"
                                                            onkeyup='changeVazn({{ $key }});packingTable({{ $key }})'>
                                                        @error('packing.' . $key . '.grossweight')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div id="requestForm2">
                                    <div id="inputha[1]" class='isset'>
                                        <hr>
                                        <div class='row mb-3 input'>
                                            <div class='col-12'>
                                                <h4><strong>ردیف شماره [1] </strong> <button class="btn btn-danger mx-4"
                                                        onclick="deletPacking(1)">حذف</button> </h4>
                                            </div>
                                        </div>
                                        <div class='row'>
                                            <div class='col-5'>
                                                <div class='form-group'>
                                                    <label for="editor" class='form-control-label'>شرح کالا
                                                        <span class='text-danger'>*</span></label>
                                                    <textarea type='text' name="packing[1][desc]" id="editor" class='form-control' rows="4"></textarea>
                                                </div>
                                            </div>
                                            <div class='col-3'>
                                                <label class='form-control-label' for="test-rang">درجه کالا <span
                                                        class='text-danger'>*</span></label>
                                                <div class="form-group">
                                                    <input class="form-control" type="text" id="test-rang"
                                                        name="packing[1][grade]">
                                                </div>
                                            </div>
                                            <div class='col-4'>
                                                <div class='form-group'>
                                                    <label for="havale" class='form-control-label'>حواله</label>
                                                    <input type="text" class="form-control" id="havale"
                                                        name="packing[1][havale]">
                                                </div>
                                            </div>

                                        </div>


                                        <div class='row mb-3'>


                                            <div class='col-12 col-md-3 input-group'>
                                                <label for="requestsize" class='form-control-label'>طول و عرض<span
                                                        class='text-danger'>*</span></label>
                                                <div class="input-group">
                                                    <input placeholder="طول" type="text" class="form-control"
                                                        name="packing[1][height]" id="requestheight[1]"
                                                        onkeyup='metrajharcrton(1);packingTable(1)'>
                                                    <input placeholder="عرض" type="text" class="form-control"
                                                        name="packing[1][width]" id="requestwidth[1]"
                                                        onkeyup='metrajharcrton(1);packingTable(1)'>
                                                    <!--<input  placeholder="ارتفاع" type="text" class="form-control" required name="requestlength[0]" id="" onkeyup=''  >-->
                                                </div>
                                            </div>
                                            <div class='col-12 col-md-3'>
                                                <label for="requestqtyofpallets" class='form-control-label'>تعداد
                                                    پالت ها<span class='text-danger'>*</span></label>
                                                <input type="text" name="packing[1][qtyofpallet]" class='form-control'
                                                    id="requestqtyofpallets[1]"
                                                    onkeyup='tedadcarton(1);changeVazn(1);packingTable(1)'>
                                            </div>
                                            <div class='col-12 col-md-3'>
                                                <label for="requestqtyofcartons" class='form-control-label'>تعداد
                                                    کارتن ها<span></span> در هر پالت<span
                                                        class='text-danger'>*</span></label>
                                                <input type="text" class='form-control'
                                                    name="packing[1][qtyofcartons]" id="requestqtyofcartons[1]"
                                                    value='1' onkeyup='tedadcarton(1);packingTable(1)'>
                                            </div>
                                            <div class='col-12 col-md-3'>
                                                <label for="requestqtyoftile" class='form-control-label'>تعداد
                                                    کاشی
                                                    در هر کارتن<span class='text-danger'>*</span></label>
                                                <input type="text" class='form-control' name="packing[1][qtyoftiles]"
                                                    id="requestqtyoftile[1]" value='1'
                                                    onkeyup='metrajharcrton(1);packingTable(1)'>
                                            </div>
                                        </div>
                                        <div class='row mb-3'>
                                            <div class='col-12 col-md-3'>
                                                <label for="requestweightofcarton" class='form-control-label'>وزن
                                                    هر
                                                    <span>کارتن</span><span></span><span
                                                        class='text-danger'>*</span></label>
                                                <input type="text" class='form-control'
                                                    name="packing[1][weightofcarton]" id="requestweightofcarton[1]"
                                                    value='1' onkeyup='packingTable(1)'>
                                            </div>
                                            <div class='col-12 col-md-3'>
                                                <label for="requestsqmeterincarton" class='form-control-label'>متراژ
                                                    هر <span>کارتن</span><span> (متر مربع) </span><span
                                                        class='text-danger'>*</span></label>
                                                <input type="number" step="0.01" class='form-control' readonly
                                                    name="packing[1][sqmeterincarton]" id="requestsqmeterincarton[1]"
                                                    onkeyup='metraj(1);packingTable(1)'>

                                            </div>

                                            <div class='col-12 col-md-3'>
                                                <label for="requestcartons" class='form-control-label'><span>کارتن
                                                        ها</span><span> تعداد </span><span
                                                        class='text-danger'>*</span></label>
                                                <input type="number" class='form-control'
                                                    @if (Auth::user()->khas != 1) readonly @endif
                                                    name="packing[1][cartons]" id="requestcartons[1]"
                                                    onkeyup='arzesh(1);packingTable(1)'>
                                            </div>


                                            <div class='col-12 col-md-3'>
                                                <label for="requestqtysqm" class='form-control-label'>متراژ
                                                    کل<span>
                                                        (متر مکعب) </span><span class='text-danger'>*</span></label>
                                                <input type="number" step="0.01" class='form-control'
                                                    name="packing[1][qtysqm]" id="requestqtysqm[1]"
                                                    @if (Auth::user()->khas != 1) readonly @endif
                                                    onkeyup='arzesh(1);packingTable(1)' />
                                            </div>

                                        </div>
                                        <div class='row mb-3'>
                                            <div class='col-12 col-md-3'>
                                                <label for="requestunitprice" class='form-control-label'>ارزش
                                                    دلاری<span class='text-danger'>*</span></label>
                                                <input type="text" class='form-control' name="packing[1][unitprice]"
                                                    id="requestunitprice[1]" value='1'
                                                    onkeyup='arzesh(1);packingTable(1)'>
                                            </div>
                                            <div class='col-12 col-md-3'>
                                                <label for="requesttotalprice" class='form-control-label'>مجموع
                                                    ارزش
                                                    دلاری<span class='text-danger'>*</span></label>
                                                <input type='number' step="0.01" readonly class='form-control'
                                                    name="packing[1][totalprice]" id="requesttotalprice[1]"
                                                    onkeyup='packingTable(1)' />
                                            </div>
                                            <div class='col-12 col-md-3'>
                                                <label for="requestnetweight" class='form-control-label'>وزن
                                                    خالص<span class='text-danger'>*</span></label>
                                                <input type='text' readonly class='form-control'
                                                    name="packing[1][netweight]" id="requestnetweight[1]" value='1'
                                                    onkeyup='packingTable(1)'>
                                            </div>
                                            <div class='col-12 col-md-3'>
                                                <label for="requestgrossweight" class='form-control-label'>وزن
                                                    ناخالص<span class='text-danger'>*</span></label>
                                                <input type='text' class='form-control' name="packing[1][grossweight]"
                                                    id="requestgrossweight[1]" value='1'
                                                    onkeyup='changeVazn(1);packingTable(1)'>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                <p style="margin-top:3em"></p>
                                <div class="btn-group" role="group" aria-label="Basic example">
                                    <span class="btn btn-success" id="btn" onclick="plusrow()">
                                        +
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="wizard-from-tab2">
                <div class="card" id="rider">
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="widget-content widget-content-area">
                            <div class="table-responsive-sm">
                                <table class="table mt-2 text-center" id="packing_table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>شماره ماشین</th>
                                            <th>شماره ترانزیت</th>
                                            <th>کد ملی راننده</th>
                                            <th>نام راننده</th>
                                            <th>شماره موبایل</th>
                                            <th>نوع تریلی</th>
                                            <th>تعداد پالت</th>
                                            <th>وزن خالی قبض باسکول</th>
                                            <th>وزن پر قبض باسکول</th>
                                        </tr>
                                    </thead>
                                    <tbody id="rider_table_body">
                                        @if (old('rider'))
                                            @foreach (old('rider') as $key => $oldRider)
                                                <tr class="" id="rider_trow[{{ $key }}]">
                                                    <td class="align-middle" id="td_driver[{{ $key }}]">
                                                        {{ $key }}</td>
                                                    <td class="align-middle" id="td_carnum[{{ $key }}]">
                                                        {{ old('rider.' . $key . '.carnum4') . old('rider.' . $key . '.carnum3') . old('rider.' . $key . '.carnum2') . '-' . old('rider.' . $key . '.carnum1') }}
                                                    </td>
                                                    <td class="align-middle" id="td_teranzit[{{ $key }}]">
                                                        {{ old('rider.' . $key . '.transit') }}</td>
                                                    <td class="align-middle" id="td_meli[{{ $key }}]">
                                                        {{ old('rider.' . $key . '.code') }}</td>
                                                    <td class="align-middle" id="td_name[{{ $key }}]">
                                                        {{ old('rider.' . $key . '.name') }}</td>
                                                    <td class="align-middle" id="td_mobile[{{ $key }}]">
                                                        {{ old('rider.' . $key . '.mobile') }}</td>
                                                    <td class="align-middle" id="td_CarType[{{ $key }}]">
                                                        {{ old('rider.' . $key . '.typecar') }}</td>
                                                    <td class="align-middle" id="td_palletNum[{{ $key }}]">
                                                        {{ old('rider.' . $key . '.qtyofpallet') }}</td>
                                                    <td class="align-middle" id="td_empty_wheight[{{ $key }}]">
                                                        {{ old('rider.' . $key . '.baskolnullweight') }}</td>
                                                    <td class="align-middle" id="td_full_weight[{{ $key }}]">
                                                        {{ old('rider.' . $key . '.baskolfullweight') }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr class="" id="rider_trow[1]">
                                                <td class="align-middle" id="td_driver[1]">1</td>
                                                <td class="align-middle" id="td_carnum[1]"></td>
                                                <td class="align-middle" id="td_teranzit[1]"></td>
                                                <td class="align-middle" id="td_meli[1]"></td>
                                                <td class="align-middle" id="td_name[1]"></td>
                                                <td class="align-middle" id="td_mobile[1]"></td>
                                                <td class="align-middle" id="td_CarType[1]"></td>
                                                <td class="align-middle" id="td_palletNum[1]"></td>
                                                <td class="align-middle" id="td_empty_wheight[1]"></td>
                                                <td class="align-middle" id="td_full_weight[1]"></td>
                                            </tr>
                                        @endif


                                    </tbody>
                                </table>
                            </div>
                            <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                <h4>اطلاعات رانندگان</h4>
                            </div>
                            <div class="card-body">
                                @if (old('rider'))
                                    @php
                                        $ridererrors = old('rider');
                                        $riderend = array_key_last($ridererrors);
                                    @endphp
                                    <input type="number" value="{{ $riderend }}" id="riderlenght"
                                        style="display: none;">
                                    <div id="riderinput" class='riderisset'>
                                        @foreach (old('rider') as $key => $oldRider)
                                            <div id="dri[{{ $key }}]">
                                                <hr>
                                                <div class='row mb-3 riderinput'>
                                                    <div id="driverinputha">
                                                        <div class='col-12'>
                                                            <h3><strong>مشخصات راننده </strong><button
                                                                    class="btn btn-danger mx-4"
                                                                    onclick="deletrider({{ $key }})">حذف</button>
                                                            </h3>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <div class='col-12 col-md-12'>
                                                                <div class='form-group'>
                                                                    <label for='carnumber'
                                                                        class='form-control-label'>شماره
                                                                        ماشین<span class='text-danger'>*</span></label>
                                                                    <div class='justify-content-between'>
                                                                        @if (
                                                                            $errors->has('rider.' . $key . '.carnum4') or
                                                                                $errors->has('rider.' . $key . '.carnum3') or
                                                                                $errors->has('rider.' . $key . '.carnum2') or
                                                                                $errors->has('rider.' . $key . '.carnum1'))
                                                                            <p class="text-danger d-flex">پلاک را به
                                                                                درستی وارد کنید</p>
                                                                        @endif
                                                                        <div class='col-12 pelak'
                                                                            style="background-image:url({{ asset('pelak.jpeg') }});
                                                                                height:100px;text-align:center;
                                                                                background-repeat: no-repeat;
                                                                                background-position: 50%;
                                                                                padding-left: 57px;
                                                                                padding-top: 32px;
                                                                                background-size: contain;">
                                                                            <div class="row"
                                                                                style="width: 370px; margin:auto;">
                                                                                <input style="width: 70px !important;"
                                                                                    type='number'
                                                                                    name="rider[{{ $key }}][carnum4]"
                                                                                    id="carnum4[{{ $key }}]"
                                                                                    onkeyup="DriverTable({{ $key }})"
                                                                                    class='form-control w-20 text-center ml-1 '
                                                                                    value="{{ old('rider.' . $key . '.carnum4') }}">
                                                                                <span style="width: auto !important;"
                                                                                    class='w-5'>&nbsp;&nbsp;</span>
                                                                                <input style="width: 80px !important;"
                                                                                    type='number'
                                                                                    name="rider[{{ $key }}][carnum3]"
                                                                                    id="carnum3[{{ $key }}]"
                                                                                    onkeyup="DriverTable({{ $key }})"
                                                                                    class='form-control w-30 text-center mx-1'
                                                                                    value="{{ old('rider.' . $key . '.carnum3') }}">
                                                                                <select id="carnum2[{{ $key }}]"
                                                                                    name="rider[{{ $key }}][carnum2]"
                                                                                    onchange="DriverTable({{ $key }})"
                                                                                    class="form-control w-15 text-center mx-1"
                                                                                    style='padding:0.375rem;width: 90px !important;'>
                                                                                    {{-- <option value="" disabled>
                                                                                        انتخاب
                                                                                        کنید
                                                                                    </option> --}}
                                                                                    <option value="الف"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'الف' ? 'selected' : '' }}>
                                                                                        الف</option>
                                                                                    <option value="ب"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ب' ? 'selected' : '' }}>
                                                                                        ب</option>
                                                                                    <option value="پ"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'پ' ? 'selected' : '' }}>
                                                                                        پ</option>
                                                                                    <option value="ت"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ت' ? 'selected' : '' }}>
                                                                                        ت</option>
                                                                                    <option value="ث"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ث' ? 'selected' : '' }}>
                                                                                        ث</option>
                                                                                    <option value="ج"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ج' ? 'selected' : '' }}>
                                                                                        ج</option>
                                                                                    <option value="چ"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'چ' ? 'selected' : '' }}>
                                                                                        چ</option>
                                                                                    <option value="ح"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ح' ? 'selected' : '' }}>
                                                                                        ح</option>
                                                                                    <option value="خ"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'خ' ? 'selected' : '' }}>
                                                                                        خ</option>
                                                                                    <option value="د"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'د' ? 'selected' : '' }}>
                                                                                        د</option>
                                                                                    <option value="ذ"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ذ' ? 'selected' : '' }}>
                                                                                        ذ</option>
                                                                                    <option value="ز"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ز' ? 'selected' : '' }}>
                                                                                        ر</option>
                                                                                    <option value="ژ"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ژ' ? 'selected' : '' }}>
                                                                                        ژ</option>
                                                                                    <option value="س"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'س' ? 'selected' : '' }}>
                                                                                        س</option>
                                                                                    <option value="ش"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ش' ? 'selected' : '' }}>
                                                                                        ش</option>
                                                                                    <option value="ص"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ص' ? 'selected' : '' }}>
                                                                                        ص</option>
                                                                                    <option value="ض"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ض' ? 'selected' : '' }}>
                                                                                        ض</option>
                                                                                    <option value="ط"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ط' ? 'selected' : '' }}>
                                                                                        ط</option>
                                                                                    <option value="ظ"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ظ' ? 'selected' : '' }}>
                                                                                        ظ</option>
                                                                                    <option value="ع"
                                                                                        {{ old('rider.' . $key . '.carnum2','ع') == 'ع' ? 'selected' : '' }}>
                                                                                        ع</option>
                                                                                    <option value="غ"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'غ' ? 'selected' : '' }}>
                                                                                        غ</option>
                                                                                    <option value="ف"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ف' ? 'selected' : '' }}>
                                                                                        ف</option>
                                                                                    <option value="ق"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ق' ? 'selected' : '' }}>
                                                                                        ق</option>
                                                                                    <option value="ک"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ک' ? 'selected' : '' }}>
                                                                                        ک</option>
                                                                                    <option value="گ"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'گ' ? 'selected' : '' }}>
                                                                                        گ</option>
                                                                                    <option value="ل"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ل' ? 'selected' : '' }}>
                                                                                        ل</option>
                                                                                    <option value="م"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'م' ? 'selected' : '' }}>
                                                                                        م</option>
                                                                                    <option value="ن"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ن' ? 'selected' : '' }}>
                                                                                        ن</option>
                                                                                    <option value="و"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'و' ? 'selected' : '' }}>
                                                                                        و</option>
                                                                                    <option value="ه"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ه' ? 'selected' : '' }}>
                                                                                        ه</option>
                                                                                    <option value="ی"
                                                                                        {{ old('rider.' . $key . '.carnum2') == 'ی' ? 'selected' : '' }}>
                                                                                        ی</option>
                                                                                </select>
                                                                                <input style="width: 80px !important;"
                                                                                    type='number'
                                                                                    name='rider[{{ $key }}][carnum1]'
                                                                                    id="carnum1[{{ $key }}]"
                                                                                    onkeyup="DriverTable({{ $key }})"
                                                                                    class='form-control w-20 text-center mr-1'
                                                                                    value="{{ old('rider.' . $key . '.carnum1') }}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row" style="text-align: center">
                                                                        <small>مثال : 23 - 533 ع 71</small>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class='row mb-3'>
                                                            <div class='col-12 col-md-3'>
                                                                <label for="ridercode" class='form-control-label'>شماره
                                                                    ترانزیت</label>
                                                                <input type='text' class='form-control'
                                                                    id="tranzit_num[{{ $key }}]"
                                                                    name='rider[{{ $key }}][transit]'
                                                                    onkeyup="DriverTable({{ $key }})"
                                                                    value="{{ old('rider.' . $key . '.transit') }}">
                                                                @error('rider.' . $key . '.transit')
                                                                    <p class="text-danger">
                                                                        {{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class='col-12 col-md-3'>
                                                                <label for="ridercode" class='form-control-label'>کد
                                                                    ملی
                                                                    راننده<span class='text-danger'>*</span></label>
                                                                <input type='text' class='form-control'
                                                                    id="ridercode[{{ $key }}]"
                                                                    onkeyup="DriverTable({{ $key }})"
                                                                    name='rider[{{ $key }}][code]'
                                                                    value="{{ old('rider.' . $key . '.code') }}" pattern="[0-9]{10}" required>
                                                                @error('rider.' . $key . '.code')
                                                                    <p class="text-danger">
                                                                        {{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class="col-12 col-md-3">
                                                                <label for="ridercode" class='form-control-label'></label>
                                                                <button onclick="search({{ $key }})"
                                                                    style="width:100%;margin-top:5px"
                                                                    class="btn btn-danger" type="button"> جستجو
                                                                </button>
                                                            </div>

                                                            <div class='col-12 col-md-3'>
                                                                <label for="ridername" class='form-control-label'>نام
                                                                    راننده<span class='text-danger'>*</span></label>
                                                                <input type='text'
                                                                    name='rider[{{ $key }}][name]'
                                                                    id='ridername[{{ $key }}]'
                                                                    class='form-control'
                                                                    onkeyup="DriverTable({{ $key }})"
                                                                    value="{{ old('rider.' . $key . '.name') }}">
                                                                @error('rider.' . $key . '.name')
                                                                    <p class="text-danger">
                                                                        {{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class='col-12 col-md-3'>
                                                                <label for="ridermobile" class='form-control-label'>شماره
                                                                    موبایل<span class='text-danger'>*</span></label>
                                                                <input type='text' class='form-control'
                                                                    name='rider[{{ $key }}][mobile]'
                                                                    id="ridermobile[{{ $key }}]"
                                                                    onkeyup="DriverTable({{ $key }})"
                                                                    value="{{ old('rider.' . $key . '.mobile') }}">
                                                                @error('rider.' . $key . '.mobile')
                                                                    <p class="text-danger">
                                                                        {{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class='row mb-3'>
                                                            <div class='col-12 col-md-3'>
                                                                <label for="ridertypecar" class='form-control-label'>نوع
                                                                    تریلی<span class='text-danger'>*</span></label>
                                                                <select class='form-control'
                                                                    onchange="DriverTable({{ $key }})"
                                                                    name='rider[{{ $key }}][typecar]'
                                                                    id="ridertypecar[{{ $key }}]">
                                                                    <option value='' disabled selected>نوع تریلی
                                                                        را مشخص
                                                                        کنید
                                                                    </option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'کفی' ? 'selected' : '' }}>کفی</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'لبه' ? 'selected' : '' }}>لبه</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'چادری' ? 'selected' : '' }}>چادری</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'ترانزیت' ? 'selected' : '' }}>ترانزیت</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'کانتینر 20 فوت' ? 'selected' : '' }}>کانتینر 20 فوت</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'کانتینر 40 فوت' ? 'selected' : '' }}>کانتینر 40 فوت</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'تریلیر تک' ? 'selected' : '' }}>تریلیر تک</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'خاور' ? 'selected' : '' }}>خاور</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == '10چرخ' ? 'selected' : '' }}>10چرخ</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'وانت' ? 'selected' : '' }}>وانت</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'نیسان' ? 'selected' : '' }}>نیسان</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'یخچالدر و کمپرسی' ? 'selected' : '' }}>یخچالدر و کمپرسی</option>
                                                                    <option {{ old('rider.' . $key . '.typecar') == 'کشنده تیغه' ? 'selected' : '' }}>کشنده تیغه</option>
                                                                </select>
                                                                @error('rider.' . $key . '.typecar')
                                                                    <p class="text-danger">
                                                                        {{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class='col-12 col-md-3'>
                                                                <label for="riderqtyofpallet"
                                                                    class='form-control-label'>تعداد
                                                                    پالت<span class='text-danger'>*</span></label>
                                                                <input type='number' class='form-control'
                                                                    name='rider[{{ $key }}][qtyofpallet]'
                                                                    id="riderqtyofpallet[{{ $key }}]"
                                                                    onkeyup="DriverTable({{ $key }})"
                                                                    value="{{ old('rider.' . $key . '.qtyofpallet') }}">
                                                                @error('rider.' . $key . '.qtyofpallet')
                                                                    <p class="text-danger">
                                                                        {{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class='col-12 col-md-3'>
                                                                <label for="riderbaskolnullweight"
                                                                    class='form-control-label'>وزن
                                                                    خالی قبض باسکول<span
                                                                        class='text-danger'>*</span></label>
                                                                <input type='number' class='form-control'
                                                                    onkeyup="DriverTable({{ $key }})"
                                                                    name='rider[{{ $key }}][baskolnullweight]'
                                                                    id="empty_weight[1]"
                                                                    value="{{ old('rider.' . $key . '.baskolnullweight') }}">
                                                                @error('rider.' . $key . '.baskolnullweight')
                                                                    <p class="text-danger">
                                                                        {{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                            <div class='col-12 col-md-3'>
                                                                <label for="riderbaskolfullweight"
                                                                    class='form-control-label'>وزن
                                                                    پر قبض باسکول<span class='text-danger'>*</span></label>
                                                                <input type='number' class='form-control'
                                                                    name='rider[{{ $key }}][baskolfullweight]'
                                                                    id="riderbaskolfullweight[{{ $key }}]"
                                                                    onkeyup="DriverTable({{ $key }})"
                                                                    value="{{ old('rider.' . $key . '.baskolfullweight') }}">
                                                                @error('rider.' . $key . '.baskolfullweight')
                                                                    <p class="text-danger">
                                                                        {{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-3">
                                                            <div class="form-group">
                                                                <label for="baskol_upload"
                                                                    class="form-control-label ml-1">آپلود
                                                                    قبض باسکول<span class='text-danger'>*</span></label>
                                                                <input id="baskol_upload[{{ $key }}]"
                                                                    type="file" class="form-control"
                                                                    name='rider[{{ $key }}][baskol_upload]'
                                                                    value="{{ old('rider.' . $key . '.baskol_upload') }}">
                                                                @error('rider.' . $key . '.baskol_upload')
                                                                    <p class="text-danger">
                                                                        {{ $message }}</p>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class='row mb-3'>
                                                        <div class='col-12'>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
                                @else
                                    <div id="riderinput" class='riderisset'>
                                        <div id="dri[1]">
                                            <hr>
                                            <div class='row mb-3 riderinput'>
                                                <div id="driverinputha">
                                                    <div class='col-12'>
                                                        <h3><strong>مشخصات راننده </strong><button
                                                                class="btn btn-danger mx-4"
                                                                onclick="deletrider(1)">حذف</button></h3>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class='col-12 col-md-12'>
                                                            <div class='form-group'>
                                                                <label for='carnumber' class='form-control-label'>شماره
                                                                    ماشین<span class='text-danger'>*</span></label>
                                                                <div class='justify-content-between'>

                                                                    <div class='col-12 pelak'
                                                                        style="background-image:url({{ asset('pelak.jpeg') }});
                                                                            height:100px;text-align:center;
                                                                            background-repeat: no-repeat;
                                                                            background-position: 50%;
                                                                            padding-left: 57px;
                                                                            padding-top: 32px;
                                                                            background-size: contain;">
                                                                        <div class="row"
                                                                            style="width: 370px; margin:auto;">
                                                                            <input style="width: 70px !important;"
                                                                                type='number' name="rider[1][carnum4]"
                                                                                id="carnum4[1]"
                                                                                class='form-control w-20 text-center ml-1'
                                                                                onkeyup="DriverTable(1)">
                                                                            <span style="width: auto !important;"
                                                                                class='w-5'>&nbsp;&nbsp;</span>
                                                                            <input style="width: 80px !important;"
                                                                                type='number' name="rider[1][carnum3]"
                                                                                id="carnum3[1]"
                                                                                class='form-control w-30 text-center mx-1'
                                                                                onkeyup="DriverTable(1)">
                                                                            <select name="rider[1][carnum2]"
                                                                                id="carnum2[1]"
                                                                                class="form-control w-15 text-center mx-1"
                                                                                style='padding:0.375rem;width: 90px !important;'
                                                                                onchange="DriverTable(1)">
                                                                                {{-- <option value="" disabled selected>
                                                                                    انتخاب
                                                                                    کنید
                                                                                </option> --}}
                                                                                <option value="الف">الف</option>
                                                                                <option value="ب">ب</option>
                                                                                <option value="پ">پ</option>
                                                                                <option value="ت">ت</option>
                                                                                <option value="ث">ث</option>
                                                                                <option value="ج">ج</option>
                                                                                <option value="چ">چ</option>
                                                                                <option value="ح">ح</option>
                                                                                <option value="خ">خ</option>
                                                                                <option value="د">د</option>
                                                                                <option value="ذ">ذ</option>
                                                                                <option value="ز">ر</option>
                                                                                <option value="ژ">ژ</option>
                                                                                <option value="س">س</option>
                                                                                <option value="ش">ش</option>
                                                                                <option value="ص">ص</option>
                                                                                <option value="ض">ض</option>
                                                                                <option value="ط">ط</option>
                                                                                <option value="ظ">ظ</option>
                                                                                <option value="ع" selected>ع</option>
                                                                                <option value="غ">غ</option>
                                                                                <option value="ف">ف</option>
                                                                                <option value="ق">ق</option>
                                                                                <option value="ک">ک</option>
                                                                                <option value="گ">گ</option>
                                                                                <option value="ل">ل</option>
                                                                                <option value="م">م</option>
                                                                                <option value="ن">ن</option>
                                                                                <option value="و">و</option>
                                                                                <option value="ه">ه</option>
                                                                                <option value="ی">ی</option>
                                                                            </select>
                                                                            <input style="width: 80px !important;"
                                                                                type='number' name='rider[1][carnum1]'
                                                                                id="carnum1[1]"
                                                                                class='form-control w-20 text-center mr-1'
                                                                                onkeyup="DriverTable(1)">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row" style="text-align: center">
                                                                    <small>مثال : 23 - 533 ع 71</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class='row mb-3'>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="ridercode" class='form-control-label'>شماره
                                                                ترانزیت</label>
                                                            <input type='text' class='form-control'
                                                                id="tranzit_num[1]" name='rider[1][transit]'
                                                                onkeyup="DriverTable(1)">
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="ridercode" class='form-control-label'>کد ملی
                                                                راننده<span class='text-danger'>*</span></label>
                                                            <input length='10' type='text' class='form-control'
                                                                id="ridercode[1]" name='rider[1][code]'
                                                                onkeyup="DriverTable(1)" pattern="[0-9]{10}" required>
                                                        </div>
                                                        <div class="col-12 col-md-3">
                                                            <label for="ridercode" class='form-control-label'></label>
                                                            <button onclick="search(1)" style="width:100%;margin-top:5px"
                                                                class="btn btn-danger" type="button"> جستجو
                                                            </button>
                                                        </div>

                                                        <div class='col-12 col-md-3'>
                                                            <label for="ridername" class='form-control-label'>نام
                                                                راننده<span class='text-danger'>*</span></label>
                                                            <input type='text' name='rider[1][name]' id='ridername[1]'
                                                                class='form-control' onkeyup="DriverTable(1)">
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="ridermobile" class='form-control-label'>شماره
                                                                موبایل<span class='text-danger'>*</span></label>
                                                            <input type='text' class='form-control'
                                                                name='rider[1][mobile]' id="ridermobile[1]"
                                                                onkeyup="DriverTable(1)">
                                                        </div>
                                                    </div>

                                                    <div class='row mb-3'>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="ridertypecar" class='form-control-label'>نوع
                                                                تریلی<span class='text-danger'>*</span></label>
                                                            <select class='form-control' name='rider[1][typecar]'
                                                                id="ridertypecar[1]" onchange="DriverTable(1)">
                                                                <option value='' disabled selected>نوع تریلی را
                                                                    مشخص
                                                                    کنید
                                                                </option>
                                                                <option>کفی</option>
                                                                <option>لبه</option>
                                                                <option>چادری</option>
                                                                <option>ترانزیت</option>
                                                                <option>کانتینر 20 فوت</option>
                                                                <option>کانتینر 40 فوت</option>
                                                                <option>تریلیر تک</option>
                                                                <option>خاور</option>
                                                                <option>10چرخ</option>
                                                                <option>وانت</option>
                                                                <option>نیسان</option>
                                                                <option>یخچالدر و کمپرسی</option>
                                                                <option>کشنده تیغه</option>
                                                            </select>
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="riderqtyofpallet"
                                                                class='form-control-label'>تعداد
                                                                پالت<span class='text-danger'>*</span></label>
                                                            <input type='number' class='form-control'
                                                                name='rider[1][qtyofpallet]' id="riderqtyofpallet[1]"
                                                                onkeyup="DriverTable(1)">
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="riderbaskolnullweight"
                                                                class='form-control-label'>وزن
                                                                خالی قبض باسکول<span class='text-danger'>*</span></label>
                                                            <input type='number' class='form-control'
                                                                id="empty_weight[1]" name='rider[1][baskolnullweight]'
                                                                onkeyup="DriverTable(1)">
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="riderbaskolfullweight"
                                                                class='form-control-label'>وزن
                                                                پر قبض باسکول<span class='text-danger'>*</span></label>
                                                            <input type='number' class='form-control'
                                                                name='rider[1][baskolfullweight]'
                                                                id="riderbaskolfullweight[1]" onkeyup="DriverTable(1)">
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-3">
                                                        <div class="form-group">
                                                            <label for="baskol_upload"
                                                                class="form-control-label ml-1">آپلود
                                                                قبض باسکول<span class='text-danger'>*</span></label>
                                                            <input id="baskol_upload[1]" type="file"
                                                                class="form-control" name='rider[1][baskol_upload]'>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class='row mb-3'>
                                                    <div class='col-12'>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <p style="margin-top:3em"></p>
                                <div class="btn-group" role="group" aria-label="Basic example">
                                    <button type="button" class="btn btn-success" id="btn"
                                        onclick="addRowDriver()">
                                        +
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>


            </div>
            <div id="wizard-from-tab3">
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
                                            <input type="checkbox" name="driver_call" class="new-check-input"
                                                id="defaultCheck1" checked>
                                            <label class="form-check-label" for="defaultCheck1">به راننده پیامک
                                                شود؟</label>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4" style="padding-bottom: 30px;">
                                        <div class="form-check">
                                            <input type="checkbox" name="tarkhis_bijak" class="new-control-input"
                                                value="" id="defaultCheck2">
                                            <label class="form-check-label" for="defaultCheck2"
                                                style="    font-size: 14px;">
                                                نام ترخیص کار در پکینگ بیاید؟
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4" style="padding-bottom: 30px;">
                                        <div class="form-check" style="margin-top: 10px;">
                                            <input type="checkbox" name="rec_call" id="defaultCheck3"
                                                class="new-control-input">
                                            <label class="form-check-label" for="defaultCheck3"
                                                style="    font-size: 14px;">
                                                به ترخیص کار پیامک شود؟
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-3">
                                        <div class="form-group ">
                                            <label class="form-control-label ml-1">کشور<span
                                                    class='text-danger'>*</span></label>
                                            <select onchange="countrySelect()" name="country" id="country"
                                                class="form-control nested">
                                                <option selected value="">کشور را مشخص کنید</option>
                                                @foreach ($countries as $country)
                                                    <option value="{{ $country->id }}">{{ $country->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('country')
                                                <p class="text-danger">
                                                    {{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    <script>
                                        function countrySelect() {
                                            country = document.getElementById('country')
                                            var xhttp = new XMLHttpRequest();
                                            xhttp.onreadystatechange = function() {
                                                if (this.readyState == 4 && this.status == 200) {
                                                    text = ' <option value="" selected >مرز را مشخص کنید</option>'
                                                    for (border of JSON.parse(this.responseText)) {

                                                        text += '<option value="' + border.id + '" >' + border.name + '</option>'
                                                    }
                                                    document.getElementById('border').innerHTML = text
                                                }
                                            };
                                            xhttp.open("GET", "/request/borders?id=" + country.value, true);
                                            xhttp.send();
                                        }
                                    </script>


                                    <script>
                                        function borderselect() {
                                            border = document.getElementById('border')
                                            var xhttp = new XMLHttpRequest();
                                            xhttp.onreadystatechange = function() {
                                                if (this.readyState == 4 && this.status == 200) {
                                                    text =
                                                        ' <option value="" selected >مرز را مشخص کنید</option><option value="addMore">...افزودن بیشتر</option>'
                                                    for (border of JSON.parse(this.responseText)) {
                                                        text += '<option value="' + border.id + '" >' + border.name + ' ' + border.family + '</option>'
                                                    }
                                                    document.getElementById('tarkhis_id').innerHTML = text
                                                }
                                            };
                                            xhttp.open("GET", "/request/tarkhiskarha/" + border.value, true);
                                            xhttp.send();
                                        }
                                    </script>


                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label class="form-control-label ml-1">مرز<span
                                                    class='text-danger'>*</span></label>
                                            <select onchange="borderselect()" name="border" id="border"
                                                class="form-control nested">
                                                <option value="" selected>مرز را مشخص کنید</option>
                                                <option value="1">مرز 2را مشخص کنید</option>
                                            </select>
                                            @error('border')
                                                <p class="text-danger">
                                                    {{ $message }}</p>
                                            @enderror

                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label class="form-control-label ml-1">نام ترخیص کار<span
                                                    class='text-danger'>*</span></label>
                                            <select ref="tarkhis" class="form-control" data-live-search="true"
                                                name="tarkhis_id" id="tarkhis_id">
                                                <option value="" selected>ترخیص کار را مشخص کنید</option>
                                                <option value="addMore">...افزودن بیشتر</option>
                                            </select>
                                            @error('tarkhis_id')
                                                <p class="text-danger">
                                                    {{ $message }}</p>
                                            @enderror
                                        </div>

                                    </div>

                                    <script>
                                        $('#searchButton').click(function() {
                                            let mobile = $('#tarkhis_mobile').val();
                                            if (!mobile) {
                                                alert("لطفاً شماره موبایل را وارد کنید");
                                                return;
                                            } else {
                                                $('#modal_information').css("display", "block");
                                            }
                                            // alert(mobile);
                                            $.ajax({
                                                url: '/request/searchFortarkhis', // مسیر API جستجو
                                                type: 'get',
                                                // headers: {
                                                //     'X-CSRF-TOKEN': csrfToken,
                                                // },
                                                data: {
                                                    mobile: mobile
                                                },
                                                success: function(response) {
                                                    if (response && response.status === 'success') {
                                                        // alert('موفقیت');
                                                        // alert(response.name);
                                                        // alert(response.family);
                                                        $('#tarkhis_name').val(response.name);
                                                        $('#tarkhis_family').val(response.family);
                                                    } else {
                                                        // alert('خطا در دریافت اطلاعات');
                                                        alert(response.message);
                                                        $('#tarkhis_name').val('');
                                                        $('#tarkhis_family').val('');
                                                    }
                                                },
                                                error: function() {
                                                    alert('خطا در ارتباط با سرور');
                                                }
                                            });
                                        });
                                        $(document).ready(function() {
                                            let csrfToken = $('meta[name="csrf-token"]').attr('content');
                                            $('#tarkhis_id').change(function() {
                                                if ($(this).val() === 'addMore') {
                                                    $('#addMoreModal').modal('show');
                                                    $(this).val(''); // جلوگیری از انتخاب گزینه "افزودن بیشتر"
                                                }
                                            });
                                            $('#ajaxForm').submit(function(e) {
                                                e.preventDefault();
                                                let mobile = $('#tarkhis_mobile').val();
                                                let name = $('#tarkhis_name').val();
                                                let family = $('#tarkhis_family').val();
                                                let country = $('#modal_country').val();
                                                let border = $('#modal_border').val();
                                                $.ajax({
                                                    url: '/request/searchFortarkhis', // اینجا آدرس سرور را وارد کنید
                                                    type: 'POST',
                                                    headers: {
                                                        'X-CSRF-TOKEN': csrfToken
                                                    },
                                                    data: {
                                                        mobile: mobile,
                                                        name: name,
                                                        family: family,
                                                        country: country,
                                                        border: border
                                                    },
                                                    success: function(response) {
                                                        if (response && response.status === 'success') {
                                                            // $('#tarkhis_id').append(new Option(newValue, newValue));
                                                            $('#addMoreModal').modal('hide');
                                                            // $('#tarkhis_mobile').val('');
                                                            alert('ترخیص کار با موفقیت افزوده شد');
                                                            // alert(response.name);
                                                            // alert(response.family);
                                                        } else {
                                                            alert(response.message);
                                                        }
                                                    },
                                                    error: function() {
                                                        alert('خطا در ارتباط با سرور');
                                                    }
                                                });
                                            });
                                        });
                                    </script>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label class="form-control-label">آپلود فاکتور</label>
                                            <input type="file" class="form-control" name="factor_upload">
                                            @error('factor_upload')
                                                <p class="text-danger">
                                                    {{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="requester_name" class="form-control-label ml-1">نام نام
                                                خانوادگی صاحب کالا</label>
                                            <input type="text" class="form-control" name="requester_receiver_name"
                                                id="requester_name">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="requester_name" class="form-control-label ml-1">موبایل صاحب
                                                کالا</label>
                                            <input type="text" class="form-control"
                                                name="requester_receiver_mobile">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="requester_name" class="form-control-label ml-1">نام نام
                                                خانوادگی گیرنده بیجک
                                                <span class='text-danger'>*</span></label>
                                            <input type="text" class="form-control" name="requester_rec_name"
                                                value="{{ old('requester_rec_name') }}">
                                            @error('requester_rec_name')
                                                <p class="text-danger">
                                                    {{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="requester_name" class="form-control-label ml-1">تلفن گیرنده
                                                بیجک <span class='text-danger'>*</span></label>
                                            <input type="text" class="form-control" name="requester_rec_mobile"
                                                value="{{ old('requester_rec_mobile') }}">
                                            @error('requester_rec_mobile')
                                                <p class="text-danger">
                                                    {{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>


                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="actions clearfix">
                <ul role="menu" aria-label="صفحه بندی" class="mt-3">
                    <li class="disabled" style="display:inline;" id="wizard-form-action-prev"><a class="btn"
                            style="color: #fff" href="#previous" onclick="prevTab()" role="menuitem">قبلی</a>
                    </li>
                    <li style="display:inline;" id="wizard-form-action-next"><a class="btn" style="color: #fff"
                            href="#next" onclick="nextTab()" role="menuitem">بعدی</a>
                    </li>
                </ul>
            </div>
        </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-6">
                <button class="btn btn-info" onclick="saveform2()" type="submit">ذخیره</button>
                <script>
                    function saveform2() {

                        //                                 $('#requestForm').submit(function(evt) {
                        //   if (! $('#myForm').validate()) {
                        //     evt.preventDefault();
                        //   }
                        // });
                        //                                  document.getElementById("requestForm").submit();

                    }
                </script>
            </div>
        </div>
    </form>


@endsection

@section('js')
    <!-- Form wizard -->
    <script src="{{ asset('vendors/form-wizard/jquery.steps.min.js') }}"></script>
    <script src="{{ asset('assets/js/examples/form-wizard.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>

    <script src="{{ asset('vendors/bundle.js') }}"></script>
    <!-- Range slider -->
    <script src="{{ asset('vendors/range-slider/js/ion.rangeSlider.min.js') }}"></script>
    <script src="{{ asset('assets/js/examples/range-slider.js') }}"></script>


    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script>
        function search(item) {
            melli = document.getElementById('ridercode[' + item + ']')
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById('ridername[' + item + ']').value = JSON.parse(this.responseText).name
                    document.getElementById('ridermobile[' + item + ']').value = JSON.parse(this.responseText)
                        .phone_number
                }
            };
            xhttp.open("GET", "/request/driver/search?meli_code=" + melli.value, true);
            xhttp.send();
        }
    </script>

    <script>
        var tabNum = 0;
        loadTabs()

        function nextTab() {
            if (tabNum <= 1) {
                tabNum += 1;
            }
            loadTabs();
            window.scrollTo(0, 0);
        }

        function setTab(tabNumber) {
            tabNum = tabNumber;
            loadTabs();
        }

        function prevTab() {
            if (tabNum >= 1) {
                tabNum -= 1;
            }
            loadTabs();
            window.scrollTo(0, 0);
        }

        function loadTabs() {
            var content1 = document.getElementById("wizard-from-tab1");
            var content2 = document.getElementById("wizard-from-tab2");
            var content3 = document.getElementById("wizard-from-tab3");

            var tab1 = document.getElementById("wizard1-t-0");
            var tab2 = document.getElementById("wizard1-t-1");
            var tab3 = document.getElementById("wizard1-t-2");

            content1.style.display = 'none';
            content2.style.display = 'none';
            content3.style.display = 'none';

            tab1.classList.remove("current");
            tab2.classList.remove("current");
            tab3.classList.remove("current");

            switch (tabNum) {
                case 0:
                    content1.style.display = 'block';
                    tab1.classList.add("current");
                    break;
                case 1:
                    content2.style.display = 'block';
                    tab2.classList.add("current");
                    break;
                case 2:
                    content3.style.display = 'block';
                    tab3.classList.add("current");
                    break;
            }

            document.getElementById("wizard-form-action-prev").classList.remove("disabled")
            document.getElementById("wizard-form-action-next").classList.remove("disabled")

            if (tabNum === 0) {
                document.getElementById("wizard-form-action-prev").classList.add("disabled")
            }
            if (tabNum === 2) {
                document.getElementById("wizard-form-action-next").classList.add("disabled")
            }
        }
    </script>

    <script>
        const packinglenght = document.getElementById('packinglenght');
        if (packinglenght) {
            oldProductNumber = Number(packinglenght.value);
            newProductNumber = Number(packinglenght.value) + 1;
        } else {
            oldProductNumber = 1
            newProductNumber = 2
        }

        function deletPacking(id) {
            const element = document.getElementById('inputha[' + id + ']');
            const element2 = document.getElementById('trow[' + id + ']');
            const next = document.getElementById('trow[' + id - 1 + ']');

            // اگر المنت وجود داشت، آن را حذف کن
            if (element) {
                element.remove();
                element2.remove();
                for (let i = 1; i <= newProductNumber; i++) {
                    const next = document.getElementById('trow[' + i + ']');
                    if (next) {
                        packingTable(i);
                        break
                    }
                }
            }
        }

        function deletrider(id) {
            const element = document.getElementById('dri[' + id + ']');
            const element2 = document.getElementById('rider_trow[' + id + ']');

            // اگر المنت وجود داشت، آن را حذف کن
            if (element) {
                element.remove();
                element2.remove();
            }
        }

        function plusrow() {
            old = `
            <div id="inputha" class='isset'>
                <hr>
                <div class='row mb-3 input'>
                    <div class='col-12'>
                        <h4><strong>ردیف شماره [1] </strong></h4>
                    </div>
                </div>
                <div class='row'>
                    <div class='col-5'>
                        <div class='form-group'>
                            <label for="editor" class='form-control-label'>شرح کالا
                                <span class='text-danger'>*</span></label>
                            <textarea type='text' name="packing[1][desc]" id="editor" class='form-control' rows="4"></textarea>
                        </div>
                    </div>
                    <div class='col-3'>
                        <label class='form-control-label'>درجه کالا <span
                                class='text-danger'>*</span></label>
                        <div class="form-group" style="margin-top: 10px;">
                            <input class="form-control" type="text" id="test-rang"
                                name="packing[1][grade]">
                        </div>
                    </div>
                    <div class='col-4'>
                        <div class='form-group'>
                            <label for="editor" class='form-control-label'>حواله</label>
                            <textarea type='text' name="packing[1][havale]" id="" class='form-control' rows="4"></textarea>
                        </div>
                    </div>
                </div>
                <div class='row mb-3'>
                    <div class='col-12 col-md-3 input-group'>
                        <label for="requestsize" class='form-control-label'>طول و عرض<span
                                class='text-danger'>*</span></label>
                        <div class="input-group">
                            <input placeholder="طول" type="text" class="form-control"
                                name="packing[1][height]" id="requestheight[1]"
                                onkeyup='metrajharcrton(1)'>
                            <input placeholder="عرض" type="text" class="form-control"
                                name="packing[1][width]" id="requestwidth[1]"
                                onkeyup='metrajharcrton(1)'>
                            <!--<input  placeholder="ارتفاع" type="text" class="form-control" required name="requestlength[0]" id="" onkeyup=''  >-->
                        </div>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestqtyofpallets" class='form-control-label'>تعداد
                            پالت ها<span class='text-danger'>*</span></label>
                        <input type="text" name="packing[1][qtyofpallet]"
                            class='form-control' id="requestqtyofpallets[1]"
                            onkeyup='tedadcarton(1);changeVazn(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestqtyofcartons" class='form-control-label'>تعداد
                            کارتن ها<span></span> در هر پالت<span
                                class='text-danger'>*</span></label>
                        <input type="text" class='form-control'
                            name="packing[1][qtyofcartons]" id="requestqtyofcartons[1]"
                            value='1' onkeyup='tedadcarton(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestqtyoftile" class='form-control-label'>تعداد
                            کاشی
                            در هر کارتن<span class='text-danger'>*</span></label>
                        <input type="text" class='form-control'
                            name="packing[1][qtyoftiles]" id="requestqtyoftile[1]"
                            value='1' onkeyup='metrajharcrton(1)'>
                    </div>
                </div>
                <div class='row mb-3'>
                    <div class='col-12 col-md-3'>
                        <label for="requestweightofcarton" class='form-control-label'>وزن
                            هر
                            <span>کارتن</span><span></span><span
                                class='text-danger'>*</span></label>
                        <input type="text" class='form-control'
                            name="packing[1][weightofcarton]"
                            id="requestweightofcarton[1]" value='1'
                            onkeyup=''>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestsqmeterincarton"
                            class='form-control-label'>متراژ
                            هر <span>کارتن</span><span> (متر مربع) </span><span
                                class='text-danger'>*</span></label>
                        <input type="text" step="0.01" class='form-control'
                            readonly name="packing[1][sqmeterincarton]"
                            id="requestsqmeterincarton[1]" onkeyup='metraj(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestcartons" class='form-control-label'><span>کارتن
                                ها</span><span> تعداد </span><span
                                class='text-danger'>*</span></label>
                        <input type="text" class='form-control' readonly
                            name="packing[1][cartons]" id="requestcartons[1]"
                            onkeyup='arzesh(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestqtysqm" class='form-control-label'>متراژ
                            کل<span>
                                (متر مکعب) </span><span
                                class='text-danger'>*</span></label>
                        <input type="number" step="0.01" class='form-control'
                            name="packing[1][qtysqm]" id="requestqtysqm[1]" readonly
                            onkeyup='arzesh(1)' />
                    </div>
                </div>
                <div class='row mb-3'>
                    <div class='col-12 col-md-3'>
                        <label for="requestunitprice" class='form-control-label'>ارزش
                            دلاری<span class='text-danger'>*</span></label>
                        <input type="text" class='form-control'
                            name="packing[1][unitprice]" id="requestunitprice[1]"
                            value='1' onkeyup='arzesh(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requesttotalprice" class='form-control-label'>مجموع
                            ارزش
                            دلاری<span class='text-danger'>*</span></label>
                        <input type='text' step="0.01" readonly
                            class='form-control' name="packing[1][totalprice]"
                            id="requesttotalprice[1]" onkeyup='' />
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestnetweight" class='form-control-label'>وزن
                            خالص<span class='text-danger'>*</span></label>
                        <input type='text' readonly class='form-control'
                            name="packing[1][netweight]" id="requestnetweight[1]"
                            value='1' onkeyup=''>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestgrossweight" class='form-control-label'>وزن
                            ناخالص<span class='text-danger'>*</span></label>
                        <input type='text' class='form-control'
                            name="packing[1][grossweight]" id="requestgrossweight[1]"
                            value='1' onkeyup='changeVazn(1)'>
                    </div>
                </div>
            </div>
            `;
            item = `
            <hr>
                <div class='row mb-3 input'>
                    <div class='col-12'>
                        <h4><strong>ردیف شماره [1] </strong><button class="btn btn-danger mx-4" onclick="deletPacking(1)">حذف</button>
                        </h4>
                    </div>
                </div>
                <div class='row'>
                    <div class='col-5'>
                        <div class='form-group'>
                            <label for="editor" class='form-control-label'>شرح کالا
                                <span class='text-danger'>*</span></label>
                            <textarea type='text' name="packing[1][desc]" id="editor" class='form-control' rows="4"></textarea>
                        </div>
                    </div>
                    <div class='col-3'>
                        <label class='form-control-label'>درجه کالا <span
                                class='text-danger'>*</span></label>
                        <div class="form-group">
                            <input class="form-control" type="text" id="test-rang"
                                name="packing[1][grade]">
                        </div>
                    </div>
                    <div class='col-4'>
                        <div class='form-group'>
                            <label for="editor" class='form-control-label'>حواله</label>
                            <textarea type='text' name="packing[1][havale]" id="" class='form-control' rows="4"></textarea>
                        </div>
                    </div>
                </div>
                <div class='row mb-3'>
                    <div class='col-12 col-md-3 input-group'>
                        <label for="requestsize" class='form-control-label'>طول و عرض<span
                                class='text-danger'>*</span></label>
                        <div class="input-group">
                            <input placeholder="طول" type="text" class="form-control"
                                name="packing[1][height]" id="requestheight[1]"
                                onkeyup='metrajharcrton(1);packingTable(1)'>
                            <input placeholder="عرض" type="text" class="form-control"
                                name="packing[1][width]" id="requestwidth[1]"
                                onkeyup='metrajharcrton(1);packingTable(1)'>
                            <!--<input  placeholder="ارتفاع" type="text" class="form-control" required name="requestlength[0]" id="" onkeyup=''  >-->
                        </div>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestqtyofpallets" class='form-control-label'>تعداد
                            پالت ها<span class='text-danger'>*</span></label>
                        <input type="text" name="packing[1][qtyofpallet]"
                            class='form-control' id="requestqtyofpallets[1]"
                            onkeyup='tedadcarton(1);changeVazn(1);packingTable(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestqtyofcartons" class='form-control-label'>تعداد
                            کارتن ها<span></span> در هر پالت<span
                                class='text-danger'>*</span></label>
                        <input type="text" class='form-control'
                            name="packing[1][qtyofcartons]" id="requestqtyofcartons[1]"
                            value='' onkeyup='tedadcarton(1);packingTable(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestqtyoftile" class='form-control-label'>تعداد
                            کاشی
                            در هر کارتن<span class='text-danger'>*</span></label>
                        <input type="text" class='form-control'
                            name="packing[1][qtyoftiles]" id="requestqtyoftile[1]"
                            value='' onkeyup='metrajharcrton(1);packingTable(1)'>
                    </div>
                </div>
                <div class='row mb-3'>
                    <div class='col-12 col-md-3'>
                        <label for="requestweightofcarton" class='form-control-label'>وزن
                            هر
                            <span>کارتن</span><span></span><span
                                class='text-danger'>*</span></label>
                        <input type="text" class='form-control'
                            name="packing[1][weightofcarton]"
                            id="requestweightofcarton[1]" value=''
                            onkeyup='packingTable(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestsqmeterincarton"
                            class='form-control-label'>متراژ
                            هر <span>کارتن</span><span> (متر مربع) </span><span
                                class='text-danger'>*</span></label>
                        <input type="number" step="0.01" class='form-control'
                            readonly name="packing[1][sqmeterincarton]"
                            id="requestsqmeterincarton[1]" onkeyup='metraj(1);packingTable(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestcartons" class='form-control-label'><span>کارتن
                                ها</span><span> تعداد </span><span
                                class='text-danger'>*</span></label>
                        <input type="number" class='form-control' @if (Auth::user()->khas != 1) readonly @endif
                            name="packing[1][cartons]" id="requestcartons[1]"
                            onkeyup='arzesh(1);packingTable(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestqtysqm" class='form-control-label'>متراژ
                            کل<span>
                                (متر مکعب) </span><span
                                class='text-danger'>*</span></label>
                        <input type="number" step="0.01" class='form-control'
                            name="packing[1][qtysqm]" id="requestqtysqm[1]" @if (Auth::user()->khas != 1) readonly @endif
                            onkeyup='arzesh(1);packingTable(1)' />
                    </div>
                </div>
                <div class='row mb-3'>
                    <div class='col-12 col-md-3'>
                        <label for="requestunitprice" class='form-control-label'>ارزش
                            دلاری<span class='text-danger'>*</span></label>
                        <input type="text" class='form-control'
                            name="packing[1][unitprice]" id="requestunitprice[1]"
                            value='' onkeyup='arzesh(1);packingTable(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requesttotalprice" class='form-control-label'>مجموع
                            ارزش
                            دلاری<span class='text-danger'>*</span></label>
                        <input type='text' step="0.01" readonly
                            class='form-control' name="packing[1][totalprice]"
                            id="requesttotalprice[1]" onkeyup='packingTable(1)' />
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestnetweight" class='form-control-label'>وزن
                            خالص<span class='text-danger'>*</span></label>
                        <input type='text' readonly class='form-control'
                            name="packing[1][netweight]" id="requestnetweight[1]"
                            value='' onkeyup='packingTable(1)'>
                    </div>
                    <div class='col-12 col-md-3'>
                        <label for="requestgrossweight" class='form-control-label'>وزن
                            ناخالص<span class='text-danger'>*</span></label>
                        <input type='text' class='form-control'
                            name="packing[1][grossweight]" id="requestgrossweight[1]"
                            value='' onkeyup='changeVazn(1);packingTable(1)'>
                    </div>
                </div>
            `;
            var table = `
                <tr class="" id="trow[1]">
                    <td class="align-middle" id="td[1]">1</td>
                    <td class="align-middle" id="td_size[1]"></td>
                    <td class="align-middle td_palet_num" id="td_palet_num[1]"></td>
                    <td class="align-middle" id="td_carton_in_palet[1]"></td>
                    <td class="align-middle" id="td_kashi_in_carton[1]"></td>
                    <td class="align-middle" id="td_karton_weight[1]"></td>
                    <td class="align-middle" id="td_kashi_size[1]"></td>
                    <td class="align-middle tedadcartonha" id="td_carton_num[1]"></td>
                    <td class="align-middle metr" id="td_metraj[1]"></td>
                    <td class="align-middle" id="td_unit_price[1]"></td>
                    <td class="align-middle totalPrice" id="td_total_price[1]"></td>
                    <td class="align-middle netweight" id="td_weight_khales[1]"></td>
                    <td class="align-middle vaznnakhales" id="td_weight_nakhales[1]"></td>
                </tr>
            `;

            item = item.replaceAll('1', newProductNumber);
            table = table.replaceAll('1', newProductNumber);

            item = item.replaceAll('(1)', '(' + newProductNumber + ')');

            newProductNumber += 1;
            oldProductNumber += 1;

            document.getElementById('packcount').value = newProductNumber;

            $("#requestForm2").append(' <div id="inputha[' + oldProductNumber + ']" class="isset">' + item + '</div>');
            $("#table_body").append(table);
        }

        // if ({{ $errors->has('packing.*') }}) {
        //     alert(document.getElementById('packinglenght').value);
        // } else {
        //     alert('hi');
        // }

        const riderlenght = document.getElementById('riderlenght');
        if (riderlenght) {
            oldDriverNumber = Number(riderlenght.value);
            newDriverNumber = Number(riderlenght.value) + 1;
        } else {
            oldDriverNumber = 1
            newDriverNumber = 2
        }


        function addRowDriver() {

            old = document.getElementById('requestForm').innerHTML

            // item = document.getElementById('dri').innerHTML
            item = `
                <hr>
                <div class='row mb-3 riderinput'>
                    <div id="driverinputha">
                        <div class='col-12'>
                            <h3><strong>مشخصات راننده </strong><button
                                    class="btn btn-danger mx-4"
                                    onclick="deletrider(1)">حذف</button></h3>
                        </div>
                        <div class="row mb-3">
                            <div class='col-12 col-md-12'>
                                <div class='form-group'>
                                    <label for='carnumber'
                                        class='form-control-label'>شماره
                                        ماشین<span class='text-danger'>*</span></label>
                                    <div class='justify-content-between'>
                                        <div class='col-12 pelak'
                                            style="background-image:url({{ asset('pelak.jpeg') }});
                                            height:100px;text-align:center;
                                            background-repeat: no-repeat;
                                            background-position: 50%;
                                            padding-left: 57px;
                                            padding-top: 32px;
                                            background-size: contain;">
                                            <div class="row"
                                                style="width: 370px; margin:auto;">
                                                <input style="width: 70px !important;"
                                                    type='number'
                                                    name="rider[1][carnum4]"
                                                    id="carnum4[1]"
                                                    class='form-control w-20 text-center ml-1' onkeyup="DriverTable(1)">
                                                <span style="width: auto !important;"
                                                    class='w-5'>&nbsp;&nbsp;</span>
                                                <input style="width: 80px !important;"
                                                    type='number'
                                                    name="rider[1][carnum3]"
                                                    id="carnum3[1]"
                                                    class='form-control w-30 text-center mx-1' onkeyup="DriverTable(1)">
                                                <select name="rider[1][carnum2]" id="carnum2[1]"
                                                    class="form-control w-15 text-center mx-1"
                                                    style='padding:0.375rem;width: 90px !important;' onchange="DriverTable(1)">
                                                    <option value="" disabled
                                                        selected>
                                                        انتخاب
                                                        کنید
                                                    </option>
                                                    <option value="الف">الف</option>
                                                    <option value="ب">ب</option>
                                                    <option value="پ">پ</option>
                                                    <option value="ت">ت</option>
                                                    <option value="ث">ث</option>
                                                    <option value="ج">ج</option>
                                                    <option value="چ">چ</option>
                                                    <option value="ح">ح</option>
                                                    <option value="خ">خ</option>
                                                    <option value="د">د</option>
                                                    <option value="ذ">ذ</option>
                                                    <option value="ز">ر</option>
                                                    <option value="ژ">ژ</option>
                                                    <option value="س">س</option>
                                                    <option value="ش">ش</option>
                                                    <option value="ص">ص</option>
                                                    <option value="ض">ض</option>
                                                    <option value="ط">ط</option>
                                                    <option value="ظ">ظ</option>
                                                    <option value="ع">ع</option>
                                                    <option value="غ">غ</option>
                                                    <option value="ف">ف</option>
                                                    <option value="ق">ق</option>
                                                    <option value="ک">ک</option>
                                                    <option value="گ">گ</option>
                                                    <option value="ل">ل</option>
                                                    <option value="م">م</option>
                                                    <option value="ن">ن</option>
                                                    <option value="و">و</option>
                                                    <option value="ه">ه</option>
                                                    <option value="ی">ی</option>
                                                </select>
                                                <input style="width: 80px !important;"
                                                    type='number'
                                                    name='rider[1][carnum1]'
                                                    id="carnum1[1]"
                                                    class='form-control w-20 text-center mr-1' onkeyup="DriverTable(1)">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" style="text-align: center">
                                        <small>مثال : 23 - 533 ع 71</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class='row mb-3'>
                            <div class='col-12 col-md-3'>
                                <label for="ridercode" class='form-control-label'>شماره
                                    ترانزیت</label>
                                <input type='text' class='form-control' id="tranzit_num[1]"
                                    name='rider[1][transit]' onkeyup="DriverTable(1)">
                            </div>
                            <div class='col-12 col-md-3'>
                                <label for="ridercode" class='form-control-label'>کد ملی
                                    راننده<span class='text-danger'>*</span></label>
                                <input length='10' type='number' class='form-control'
                                    id="ridercode[1]" name='rider[1][code]' onkeyup="DriverTable(1)">
                            </div>
                            <div class="col-12 col-md-3">
                                <label for="ridercode" class='form-control-label'></label>
                                <button onclick="search(1)"
                                    style="width:100%;margin-top:5px"
                                    class="btn btn-danger" type="button"> جستجو
                                </button>
                            </div>
                            <div class='col-12 col-md-3'>
                                <label for="ridername" class='form-control-label'>نام
                                    راننده<span class='text-danger'>*</span></label>
                                <input type='text' name='rider[1][name]'
                                    id='ridername[1]' class='form-control' onkeyup="DriverTable(1)">
                            </div>
                            <div class='col-12 col-md-3'>
                                <label for="ridermobile" class='form-control-label'>شماره
                                    موبایل<span class='text-danger'>*</span></label>
                                <input type='text' class='form-control'
                                    name='rider[1][mobile]' id="ridermobile[1]" onkeyup="DriverTable(1)">
                            </div>
                        </div>
                        <div class='row mb-3'>
                            <div class='col-12 col-md-3'>
                                <label for="ridertypecar" class='form-control-label'>نوع
                                    تریلی<span class='text-danger'>*</span></label>
                                <select class='form-control' name='rider[1][typecar]'
                                    id="ridertypecar[1]" onchange="DriverTable(1)">
                                    <option value='' disabled selected>نوع تریلی را
                                        مشخص
                                        کنید
                                    </option>
                                    <option>کفی</option>
                                    <option>لبه</option>
                                    <option>چادری</option>
                                    <option>ترانزیت</option>
                                    <option>کانتینر 20 فوت</option>
                                    <option>کانتینر 40 فوت</option>
                                    <option>تریلیر تک</option>
                                    <option>خاور</option>
                                    <option>10چرخ</option>
                                    <option>وانت</option>
                                    <option>نیسان</option>
                                    <option>یخچالدر و کمپرسی</option>
                                    <option>کشنده تیغه</option>
                                </select>
                            </div>
                            <div class='col-12 col-md-3'>
                                <label for="riderqtyofpallet"
                                    class='form-control-label'>تعداد
                                    پالت<span class='text-danger'>*</span></label>
                                <input type='number' class='form-control'
                                    name='rider[1][qtyofpallet]' id="riderqtyofpallet[1]" onkeyup="DriverTable(1)">
                            </div>
                            <div class='col-12 col-md-3'>
                                <label for="riderbaskolnullweight"
                                    class='form-control-label'>وزن
                                    خالی قبض باسکول<span
                                        class='text-danger'>*</span></label>
                                <input type='number' class='form-control' id="empty_weight[1]"
                                    name='rider[1][baskolnullweight]' onkeyup="DriverTable(1)">
                            </div>
                            <div class='col-12 col-md-3'>
                                <label for="riderbaskolfullweight"
                                    class='form-control-label'>وزن
                                    پر قبض باسکول<span class='text-danger'>*</span></label>
                                <input type='number' class='form-control'
                                    name='rider[1][baskolfullweight]'
                                    id="riderbaskolfullweight[1]" onkeyup="DriverTable(1)">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="form-group">
                                <label for="baskol_upload"
                                    class="form-control-label ml-1">آپلود
                                    قبض باسکول<span class='text-danger'>*</span></label>
                                <input id="baskol_upload[1]" type="file"
                                    class="form-control" name='rider[1][baskol_upload]'>
                            </div>
                        </div>
                    </div>
                    <div class='row mb-3'>
                        <div class='col-12'>
                        </div>
                    </div>
                </div>
            `;
            var table = `
                <tr class="" id="rider_trow[1]">
                    <td class="align-middle" id="td_driver[1]">1</td>
                    <td class="align-middle" id="td_carnum[1]"></td>
                    <td class="align-middle" id="td_teranzit[1]"></td>
                    <td class="align-middle" id="td_meli[1]"></td>
                    <td class="align-middle" id="td_name[1]"></td>
                    <td class="align-middle" id="td_mobile[1]"></td>
                    <td class="align-middle" id="td_CarType[1]"></td>
                    <td class="align-middle" id="td_palletNum[1]"></td>
                    <td class="align-middle" id="td_empty_wheight[1]"></td>
                    <td class="align-middle" id="td_full_weight[1]"></td>
                </tr>
            `;

            table = table.replaceAll('1', newDriverNumber);

            item = item.replaceAll('[1]', '[' + newDriverNumber + ']')
            item = item.replaceAll('(1)', '(' + newDriverNumber + ')')
            newDriverNumber += 1
            oldDriverNumber += 1
            document.getElementById('ridercount').value = newDriverNumber
            $("#riderinput").append(' <div id="dri[' + oldDriverNumber + ']" >' + item + '</div>');
            $("#rider_table_body").append(table);

        }
    </script>
    <script>
        function metrajharcrton(item) {
            tol = document.getElementById('requestheight[' + item + ']').value
            arz = document.getElementById('requestwidth[' + item + ']').value
            teddkashidarcrton = document.getElementById('requestqtyoftile[' + item + ']').value
            metrharcarton = document.getElementById('requestsqmeterincarton[' + item + ']')
            metrharcarton.value = ((tol * arz * teddkashidarcrton) / 10000).toFixed(2)
            metraj(item)
        }

        function tedadcarton(item) {
            tedadpallet = document.getElementById('requestqtyofpallets[' + item + ']').value
            cartondarpalet = document.getElementById('requestqtyofcartons[' + item + ']').value
            document.getElementById('requestcartons[' + item + ']').value = tedadpallet * cartondarpalet
            metraj(item)
            // vazn(item)
        }

        function metraj(item) {
            tedadcartonha = document.getElementById('requestcartons[' + item + ']').value
            metrharcarton = document.getElementById('requestsqmeterincarton[' + item + ']').value

            document.getElementById('requestqtysqm[' + item + ']').value = (tedadcartonha * metrharcarton).toFixed(2)
            arzesh(item)
        }
        // function vazn(item) {
        //     alert('ji')
        //     vaznnakhales = document.getElementById('requestgrossweight[' + id + ']').value
        //     alert('ji')
        //     tedadpalet = document.getElementById('requestqtyofpallets[' + id + ']').value
        //     alert('ji')
        //      document.getElementById('requestnetweight[' + id + ']').value = vaznnakhales -(tedadpalet*10);
        //     alert('ji')
        // }
        function changeVazn(id) {
            vaznnakhales = document.getElementById('requestgrossweight[' + id + ']').value
            tedadpalet = document.getElementById('requestqtyofpallets[' + id + ']').value
            document.getElementById('requestnetweight[' + id + ']').value = vaznnakhales - (tedadpalet * 10);
        }

        function arzesh(item) {
            dolari = document.getElementById('requestunitprice[' + item + ']').value
            metr = document.getElementById('requestqtysqm[' + item + ']').value
            document.getElementById('requesttotalprice[' + item + ']').value = Math.round((dolari * metr) * 1000) / 1000;
        }

        function packingTable(id) {
            // alert(id);
            tol = document.getElementById('requestheight[' + id + ']').value;
            arz = document.getElementById('requestwidth[' + id + ']').value;
            tedadpallet = document.getElementById('requestqtyofpallets[' + id + ']').value;
            cartondarpalet = document.getElementById('requestqtyofcartons[' + id + ']').value;
            teddkashidarcrton = document.getElementById('requestqtyoftile[' + id + ']').value;
            cartonwheight = document.getElementById('requestweightofcarton[' + id + ']').value;
            metrharcarton = document.getElementById('requestsqmeterincarton[' + id + ']').value;
            tedadcartonha = document.getElementById('requestcartons[' + id + ']').value;
            metr = document.getElementById('requestqtysqm[' + id + ']').value;
            dolari = document.getElementById('requestunitprice[' + id + ']').value;
            totalPrice = document.getElementById('requesttotalprice[' + id + ']').value;
            netweight = document.getElementById('requestnetweight[' + id + ']').value;
            vaznnakhales = document.getElementById('requestgrossweight[' + id + ']').value;

            // placing valus
            document.getElementById('td[' + id + ']').innerHTML = id;
            document.getElementById('td_size[' + id + ']').innerHTML = arz + '*' + tol;
            document.getElementById('td_palet_num[' + id + ']').innerHTML = tedadpallet;
            document.getElementById('td_carton_in_palet[' + id + ']').innerHTML = cartondarpalet;
            document.getElementById('td_kashi_in_carton[' + id + ']').innerHTML = teddkashidarcrton;
            document.getElementById('td_karton_weight[' + id + ']').innerHTML = cartonwheight;
            document.getElementById('td_kashi_size[' + id + ']').innerHTML = metrharcarton;
            document.getElementById('td_carton_num[' + id + ']').innerHTML = tedadcartonha;
            document.getElementById('td_metraj[' + id + ']').innerHTML = metr;
            document.getElementById('td_unit_price[' + id + ']').innerHTML = dolari;
            document.getElementById('td_total_price[' + id + ']').innerHTML = totalPrice;
            document.getElementById('td_weight_khales[' + id + ']').innerHTML = netweight;
            document.getElementById('td_weight_nakhales[' + id + ']').innerHTML = vaznnakhales;


            let tbody = document.querySelector("#packing_table tbody");
            let rowCount = tbody ? tbody.rows.length : 0; // تعداد سطرهای tbody

            // sum_tedadpallet = 0;
            // sum_tedadcartonha = 0;
            // sum_metr = 0;
            // sum_totalPrice = 0;
            // sum_netweight = 0;
            // sum_vaznnakhales = 0;
            // last_id = parseInt(document.getElementById('td[' + oldProductNumber + ']').innerHTML);
            // alert(last_id);
            // for (let i = 1; i <= rowCount; i++) {
            //     sum_tedadpallet += parseInt(document.getElementById('td_palet_num[' + i + ']').innerHTML);
            //     sum_tedadcartonha += parseInt(document.getElementById('td_carton_num[' + i + ']').innerHTML);
            //     sum_metr += parseInt(document.getElementById('td_metraj[' + i + ']').innerHTML);
            //     sum_totalPrice += parseInt(document.getElementById('td_total_price[' + i + ']').innerHTML);
            //     sum_netweight += parseInt(document.getElementById('td_weight_khales[' + i + ']').innerHTML);
            //     sum_vaznnakhales += parseInt(document.getElementById('td_weight_nakhales[' + i + ']').innerHTML);
            // }

            let palet = document.querySelectorAll("#packing_table tbody tr td.td_palet_num"); // پیدا کردن همه سلول‌های قیمت
            let tedadcartonha_sum = document.querySelectorAll(
                "#packing_table tbody tr td.tedadcartonha"); // پیدا کردن همه سلول‌های قیمت
            let metr_sum = document.querySelectorAll("#packing_table tbody tr td.metr"); // پیدا کردن همه سلول‌های قیمت
            let totalPrice_sum = document.querySelectorAll(
                "#packing_table tbody tr td.totalPrice"); // پیدا کردن همه سلول‌های قیمت
            let netweight_sum = document.querySelectorAll(
                "#packing_table tbody tr td.netweight"); // پیدا کردن همه سلول‌های قیمت
            let vaznnakhales_sum = document.querySelectorAll(
                "#packing_table tbody tr td.vaznnakhales"); // پیدا کردن همه سلول‌های قیمت

            let total = 0;
            sum_tedadpallet = 0;
            sum_tedadcartonha = 0;
            sum_metr = 0;
            sum_totalPrice = 0;
            sum_netweight = 0;
            sum_vaznnakhales = 0;
            palet.forEach(cell => {
                sum_tedadpallet += parseInt(cell.innerText) || 0; // تبدیل مقدار به عدد و جمع کردن
            });
            tedadcartonha_sum.forEach(cell => {
                sum_tedadcartonha += parseInt(cell.innerText) || 0; // تبدیل مقدار به عدد و جمع کردن
            });
            metr_sum.forEach(cell => {
                sum_metr += parseInt(cell.innerText) || 0; // تبدیل مقدار به عدد و جمع کردن
            });
            totalPrice_sum.forEach(cell => {
                sum_totalPrice += parseInt(cell.innerText) || 0; // تبدیل مقدار به عدد و جمع کردن
            });
            netweight_sum.forEach(cell => {
                sum_netweight += parseInt(cell.innerText) || 0; // تبدیل مقدار به عدد و جمع کردن
            });
            vaznnakhales_sum.forEach(cell => {
                sum_vaznnakhales += parseInt(cell.innerText) || 0; // تبدیل مقدار به عدد و جمع کردن
            });

            // alert("مجموع قیمت‌ها: " + total + " تومان");

            document.getElementById('tf_sum_tedadpallet').innerHTML = sum_tedadpallet;
            document.getElementById('tf_sum_tedadcartonha').innerHTML = sum_tedadcartonha;
            document.getElementById('tf_sum_metr').innerHTML = sum_metr;
            document.getElementById('tf_sum_totalPrice').innerHTML = sum_totalPrice;
            document.getElementById('tf_sum_netweight').innerHTML = sum_netweight;
            document.getElementById('tf_sum_vaznnakhales').innerHTML = sum_vaznnakhales;
            // alert(sum_tedadpallet);
        }

        function DriverTable(id) {
            // alert(id);
            shomare_car4 = document.getElementById('carnum4[' + id + ']').value;
            shomare_car3 = document.getElementById('carnum3[' + id + ']').value;
            shomare_car2 = document.getElementById('carnum2[' + id + ']').value;
            shomare_car1 = document.getElementById('carnum1[' + id + ']').value;
            teranzit = document.getElementById('tranzit_num[' + id + ']').value;
            meliCode = document.getElementById('ridercode[' + id + ']').value;
            name_rider = document.getElementById('ridername[' + id + ']').value;
            mobile_rider = document.getElementById('ridermobile[' + id + ']').value;
            car_type = document.getElementById('ridertypecar[' + id + ']').value;
            pallet_car = document.getElementById('riderqtyofpallet[' + id + ']').value;
            empty_wheight = document.getElementById('empty_weight[' + id + ']').value;
            full_weight = document.getElementById('riderbaskolfullweight[' + id + ']').value;
            // placing valus
            document.getElementById('td_driver[' + id + ']').innerHTML = id;
            document.getElementById('td_carnum[' + id + ']').innerHTML = shomare_car4 + ' - ' + shomare_car3 + ' ' +
                shomare_car2 + ' ' + shomare_car1;
            document.getElementById('td_teranzit[' + id + ']').innerHTML = teranzit;
            document.getElementById('td_meli[' + id + ']').innerHTML = meliCode;
            document.getElementById('td_name[' + id + ']').innerHTML = name_rider;
            document.getElementById('td_mobile[' + id + ']').innerHTML = mobile_rider;
            document.getElementById('td_CarType[' + id + ']').innerHTML = car_type;
            document.getElementById('td_palletNum[' + id + ']').innerHTML = pallet_car;
            document.getElementById('td_empty_wheight[' + id + ']').innerHTML = empty_wheight;
            document.getElementById('td_full_weight[' + id + ']').innerHTML = full_weight;
        }
    </script>

    @if (old('packing'))
        <script>
            for (let i = 1; i <= newProductNumber; i++) {
                const next = document.getElementById('trow[' + i + ']');
                if (next) {
                    packingTable(i);
                    break
                }
            }
        </script>
    @endif
@endsection

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('vendors/form-wizard/jquery.steps.css') }}" type="text/css">

    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection
@include('layout.master')
