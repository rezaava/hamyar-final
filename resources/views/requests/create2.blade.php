@section('header')
    <h3 class="page-title">ثبت درخواست جدید</h3>


    <!-- Range slider -->
    <link rel="stylesheet" href="{{ asset('vendors/range-slider/css/ion.rangeSlider.min.css') }}" type="text/css">

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">درخواست ها</a></li>
            <li class="breadcrumb-item active" aria-current="page">ایجاد درخواست جدید</li>
        </ol>
    </nav>
    <style>
        .alert {
            top: 20px;
            left: 50px;
            position: absolute !important;
        }
    </style>
@endsection

@section('content')

    @if ($eRequest->dec_description)
        <h1>دلیل رد</h1>
        <h3>{{ $eRequest->dec_description }}</h3>
    @endif
    <form action="{{ Route('request.store') }}" id="requestForm" method="post" enctype="multipart/form-data">
        @CSRF
        <input name='old' value='{{ $eRequest->id }}' hidden>

        <input name='status' value='{{ $status }}' hidden>
        <input name='rider_count' id='ridercount' hidden value='{{ count($drivers) }}'>
        <input name='pack_count' id='packcount' hidden value='{{ count($packs) }}'>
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
                        <li role="tab" class="last disabled" id="wizard1-t-2" aria-disabled="true" onclick="setTab(2)">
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
                                            <tr class="" id="trow[{{$key}}]">
                                                <td class="align-middle" id="td[{{$key}}]">{{$key}}</td>
                                                <td class="align-middle" id="td_size[{{$key}}]">{{ old('packing.' . $key . '.height').'*'.old('packing.' . $key . '.width') }}</td>
                                                <td class="align-middle td_palet_num" id="td_palet_num[{{$key}}]">{{ old('packing.' . $key . '.qtyofpallet') }}</td>
                                                <td class="align-middle" id="td_carton_in_palet[{{$key}}]">{{ old('packing.' . $key . '.qtyofcartons') }}</td>
                                                <td class="align-middle" id="td_kashi_in_carton[{{$key}}]">{{ old('packing.' . $key . '.qtyoftiles') }}</td>
                                                <td class="align-middle" id="td_karton_weight[{{$key}}]">{{ old('packing.' . $key . '.weightofcarton') }}</td>
                                                <td class="align-middle" id="td_kashi_size[{{$key}}]">{{ old('packing.' . $key . '.sqmeterincarton') }}</td>
                                                <td class="align-middle tedadcartonha" id="td_carton_num[{{$key}}]">{{ old('packing.' . $key . '.cartons') }}</td>
                                                <td class="align-middle metr" id="td_metraj[{{$key}}]">{{ old('packing.' . $key . '.qtysqm') }}</td>
                                                <td class="align-middle" id="td_unit_price[{{$key}}]">{{ old('packing.' . $key . '.unitprice') }}</td>
                                                <td class="align-middle totalPrice" id="td_total_price[{{$key}}]">{{ old('packing.' . $key . '.totalprice') }}</td>
                                                <td class="align-middle netweight" id="td_weight_khales[{{$key}}]">{{ old('packing.' . $key . '.netweight') }}</td>
                                                <td class="align-middle vaznnakhales" id="td_weight_nakhales[{{$key}}]">{{ old('packing.' . $key . '.grossweight') }}</td>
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
                                            @foreach ($packs as $key => $pack)
                                            <tr class="" id="trow[{{$key+1}}]">
                                                <td class="align-middle" id="td[{{$key+1}}]">{{$key+1}}</td>
                                                <td class="align-middle" id="td_size[{{$key+1}}]">{{ $pack->size }}</td>
                                                <td class="align-middle td_palet_num" id="td_palet_num[{{$key+1}}]">{{ $pack->pallet_count }}</td>
                                                <td class="align-middle" id="td_carton_in_palet[{{$key+1}}]">{{ $pack->carton_in_pallet_count }}</td>
                                                <td class="align-middle" id="td_kashi_in_carton[{{$key+1}}]">{{ $pack->tile_in_carton_count }}</td>
                                                <td class="align-middle" id="td_karton_weight[{{$key+1}}]">{{ $pack->carton_weight }}</td>
                                                <td class="align-middle" id="td_kashi_size[{{$key+1}}]">{{ $pack->carton_sqmeter }}</td>
                                                <td class="align-middle tedadcartonha" id="td_carton_num[{{$key+1}}]">{{ $pack->carton_count }}</td>
                                                <td class="align-middle metr" id="td_metraj[{{$key+1}}]">{{ $pack->sqm_count }}</td>
                                                <td class="align-middle" id="td_unit_price[{{$key+1}}]">{{ $pack->unit_price }}</td>
                                                <td class="align-middle totalPrice" id="td_total_price[{{$key+1}}]">{{ $pack->total_price }}</td>
                                                <td class="align-middle netweight" id="td_weight_khales[{{$key+1}}]">{{ $pack->net_weight }}</td>
                                                <td class="align-middle vaznnakhales" id="td_weight_nakhales[{{$key+1}}]">{{ $pack->gross_weight }}</td>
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
                                @endif

                                <h3>اطلاعات پکینگ</h3>
                                <input name="is_yazd" id="is_yazd1" type="radio" value="1"
                                    @if ($eRequest->is_yazd == 1) checked @endif>
                                <label for="is_yazd1">اظهار از یزد</label>
                                <input name="is_yazd" id="is_yazd0" type="radio" value="0"
                                    @if ($eRequest->is_yazd == 0) checked @endif>
                                <label for="is_yazd0">دور اظهاری</label>


                                <br />
                                <br />
                                <input name="is_plomp" id="is_plomp0" type="radio" value="0"
                                    @if ($eRequest->is_plomp == 0) checked @endif>
                                <label for="is_plomp0">حامل فاقد پلمپ</label>
                                <input name="is_plomp" id="is_plomp1" type="radio" value="1"
                                    @if ($eRequest->is_plomp == 1) checked @endif>
                                <label for="is_plomp1">حامل دارای پلمپ</label>
                                @error('is_plomp')
                                    <p class="text-danger">{{ $message }}</p>
                                @enderror
                                <br />
                                <br />

                                <input required name="type" type="radio" id="one" checked value="1">
                                <label for="one">کاشی</label>
                                <!--<input name="type" type="radio" id="two" value="2"  required>-->
                                <!--<label for="two"></label>-->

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
                                            <input type="number" value="{{ old('packing.' . $key . '.id')??0 }}"
                                                    name="packing[{{ $key }}][id]" id=""
                                                    style="display: none;">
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
                                                <div class='row mb-3'>
                                                    <div class='col-12 col-md-3 input-group'>
                                                        <label for="requestsize" class='form-control-label'>طول و
                                                            عرض<span class='text-danger'>*</span></label>
                                                        <div class="input-group">
                                                            <input placeholder="طول" type="text"
                                                                class="form-control"
                                                                name="packing[{{ $key }}][height]"
                                                                id="requestheight[{{ $key }}]"
                                                                onkeyup='metrajharcrton({{ $key }});packingTable({{ $key }})'
                                                                value="{{ old('packing.' . $key . '.height') }}">
                                                            @error('packing.' . $key . '.height')
                                                                <p class="text-danger">{{ $message }}</p>
                                                            @enderror
                                                            <input placeholder="عرض" type="text"
                                                                class="form-control"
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
                                                        <label for="requestqtyofpallets"
                                                            class='form-control-label'>تعداد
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
                                                        <label for="requestqtyofcartons"
                                                            class='form-control-label'>تعداد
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
                                                        <label for="requestweightofcarton"
                                                            class='form-control-label'>وزن هر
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
                                                            readonly
                                                            name="packing[{{ $key }}][sqmeterincarton]"
                                                            id="requestsqmeterincarton[{{ $key }}]"
                                                            onkeyup='metraj({{ $key }});packingTable({{ $key }})'
                                                            value="{{ old('packing.' . $key . '.sqmeterincarton') }}">
                                                        @error('packing.' . $key . '.sqmeterincarton')
                                                            <p class="text-danger">{{ $message }}</p>
                                                        @enderror

                                                    </div>

                                                    <div class='col-12 col-md-3'>
                                                        <label for="requestcartons"
                                                            class='form-control-label'><span>کارتن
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
                                                        <label for="requesttotalprice"
                                                            class='form-control-label'>مجموع ارزش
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
                                            @php
                                                $packingerrors = $packs;
                                                $packingend = count($packingerrors);
                                            @endphp
                                            <input type="number" value="{{ $packingend }}" id="packinglenght"
                                                style="display: none;">
                                            @foreach ($packs as $key => $pack)
                                                <input type="number" value="{{ $pack->id }}"
                                                    name="packing[{{ $key + 1 }}][id]" id=""
                                                    style="display: none;">
                                                <div id="inputha[{{ $key + 1 }}]" class='isset'>
                                                    <hr>
                                                    <div class='row mb-3 input'>
                                                        <div class='col-12'>
                                                            <h4><strong>ردیف شماره[{{ $key + 1 }}]</strong>
                                                                @if ($eRequest->status == -1 || $eRequest->status == 3)
                                                                    <a href="/request/pack/delete/{{ $pack->id }}"
                                                                        class="btn btn-danger">
                                                                        حذف
                                                                    </a>
                                                                @endif
                                                            </h4>
                                                        </div>
                                                    </div>
                                                    <div class='row'>
                                                        <div class='col-5'>
                                                            <div class='form-group'>
                                                                <label for="editor" class='form-control-label'>شرح کالا
                                                                    <span class='text-danger'>*</span></label>
                                                                <textarea type='text' id="editor" class='form-control' rows="4"
                                                                    name="packing[{{ $key + 1 }}][desc]">{{ $pack->description }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class='col-3'>
                                                            <label class='form-control-label'>درجه کالا <span
                                                                    class='text-danger'>*</span></label>
                                                            <div class="form-group">
                                                                <input type="text" id="test-rang"
                                                                    value="{{ $pack->grade }}"
                                                                    name="packing[{{ $key + 1 }}][grade]">
                                                            </div>
                                                        </div>
                                                        <div class='col-4'>
                                                            <div class='form-group'>
                                                                <label for="editor"
                                                                    class='form-control-label'>حواله</label>
                                                                <textarea type='text' name="packing[{{ $key + 1 }}][havale]" id="" class='form-control'
                                                                    rows="4">{{ $pack->havale }}</textarea>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    </div>
                                                    <div class='row mb-3'>
                                                        <div class='col-12 col-md-3 input-group'>
                                                            <label for="requestsize" class='form-control-label'>طول و
                                                                عرض<span class='text-danger'>*</span></label>
                                                            <div class="input-group">
                                                                <input value="{{ explode('*', $pack->size)[0] }}"
                                                                    placeholder="طول" type="text" class="form-control"
                                                                    name="packing[{{ $key + 1 }}][height]"
                                                                    id="requestheight[{{ $key + 1 }}]"
                                                                    onkeyup='metrajharcrton({{ $key + 1 }});packingTable({{ $key + 1 }})'>
                                                                <input value="{{ explode('*', $pack->size)[1] }}"
                                                                    placeholder="عرض" type="text" class="form-control"
                                                                    name="packing[{{ $key + 1 }}][width]"
                                                                    id="requestwidth[{{ $key + 1 }}]"
                                                                    onkeyup='metrajharcrton({{ $key + 1 }});packingTable({{ $key + 1 }})'>
                                                            </div>
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="requestqtyofpallets"
                                                                class='form-control-label'>تعداد
                                                                پالت ها<span class='text-danger'>*</span></label>
                                                            <input value="{{ $pack->pallet_count }}" type='text'
                                                                id="requestqtyofpallets[{{ $key + 1 }}]"
                                                                name="packing[{{ $key + 1 }}][qtyofpallet]"
                                                                class='form-control'
                                                                onkeyup='tedadcarton({{ $key + 1 }});changeVazn({{ $key + 1 }});packingTable({{ $key + 1 }})'>
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="requestqtyofcartons"
                                                                class='form-control-label'>تعداد
                                                                کارتن ها<span></span> در هر پالت<span
                                                                    class='text-danger'>*</span></label>
                                                            <input value="{{ $pack->carton_in_pallet_count }}"
                                                                type='text' class='form-control'
                                                                id="requestqtyofcartons[{{ $key + 1 }}]"
                                                                name="packing[{{ $key + 1 }}][qtyofcartons]"
                                                                onkeyup='tedadcarton({{ $key + 1 }});packingTable({{ $key + 1 }})'>
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="requestqtyoftile" class='form-control-label'>تعداد
                                                                کاشی در هر کارتن<span class='text-danger'>*</span></label>
                                                            <input value="{{ $pack->tile_in_carton_count }}"
                                                                type='text' class='form-control'
                                                                id="requestqtyoftile[{{ $key + 1 }}]"
                                                                name="packing[{{ $key + 1 }}][qtyoftiles]"
                                                                onkeyup='metrajharcrton({{ $key + 1 }});packingTable({{ $key + 1 }})'>
                                                        </div>
                                                    </div>
                                                    <div class='row mb-3'>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="requestweightofcarton"
                                                                class='form-control-label'>وزن
                                                                هر <span>کارتن</span><span></span><span
                                                                    class='text-danger'>*</span></label>
                                                            <input value="{{ $pack->carton_weight }}" type='text'
                                                                class='form-control'
                                                                name="packing[{{ $key + 1 }}][weightofcarton]"
                                                                id="requestweightofcarton[{{ $key + 1 }}]"
                                                                onkeyup='vazn({{ $key + 1 }});packingTable({{ $key + 1 }})'>
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="requestsqmeterincarton"
                                                                class='form-control-label'>متراژ هر
                                                                <span>کارتن</span><span>
                                                                    (متر مکعب)
                                                                </span><span class='text-danger'>*</span></label>
                                                            <input type='text' class='form-control' readonly
                                                                id="requestsqmeterincarton[{{ $key + 1 }}]"
                                                                name="packing[{{ $key + 1 }}][sqmeterincarton]"
                                                                value="{{ $pack->carton_sqmeter }}"
                                                                onkeyup='metraj({{ $key + 1 }});packingTable({{ $key + 1 }})'>

                                                        </div>

                                                        <div class='col-12 col-md-3'>
                                                            <label for="requestcartons"
                                                                class='form-control-label'><span>کارتن
                                                                    ها</span><span>تعداد </span><span
                                                                    class='text-danger'>*</span></label>
                                                            <input type='text' class='form-control'
                                                                @if (Auth::user()->khas != 1) readonly @endif
                                                                value="{{ $pack->carton_count }}"
                                                                id="requestcartons[{{ $key + 1 }}]"
                                                                name="packing[{{ $key + 1 }}][cartons]"
                                                                onkeyup='arzesh({{ $key + 1 }});packingTable({{ $key + 1 }})'>
                                                        </div>


                                                        <div class='col-12 col-md-3'>
                                                            <label for="requestqtysqm" class='form-control-label'>متراژ
                                                                کل<span> (متر مکعب) </span><span
                                                                    class='text-danger'>*</span></label>
                                                            <input type='text' class='form-control'
                                                                id="requestqtysqm[{{ $key + 1 }}]"
                                                                name="packing[{{ $key + 1 }}][qtysqm]"
                                                                value="{{ $pack->sqm_count }}"
                                                                @if (Auth::user()->khas != 1) readonly @endif
                                                                onkeyup='arzesh({{$key+1}});packingTable({{ $key + 1 }})' />
                                                        </div>

                                                    </div>
                                                    <div class='row mb-3'>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="requestunitprice" class='form-control-label'>ارزش
                                                                دلاری<span class='text-danger'>*</span></label>
                                                            <input type='text' class='form-control'
                                                                value="{{ $pack->unit_price }}"
                                                                name="packing[{{ $key + 1 }}][unitprice]"
                                                                id="requestunitprice[{{ $key + 1 }}]"
                                                                onkeyup='arzesh({{ $key + 1 }});packingTable({{ $key + 1 }})'>
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="requesttotalprice"
                                                                class='form-control-label'>مجموع
                                                                ارزش دلاری<span class='text-danger'>*</span></label>
                                                            <input type='text' readonly class='form-control'
                                                                name="packing[{{ $key + 1 }}][totalprice]"
                                                                id="requesttotalprice[{{ $key + 1 }}]"
                                                                value="{{ $pack->total_price }}" onkeyup='packingTable({{ $key + 1 }})' />
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="requestnetweight" class='form-control-label'>وزن
                                                                خالص<span class='text-danger'>*</span></label>
                                                            <input type='text' readonly class='form-control'
                                                                name="packing[{{ $key + 1 }}][netweight]"
                                                                id="requestnetweight[{{ $key + 1 }}]"
                                                                onkeyup='packingTable({{ $key + 1 }})' value="{{ $pack->net_weight }}">
                                                        </div>
                                                        <div class='col-12 col-md-3'>
                                                            <label for="requestgrossweight" class='form-control-label'>وزن
                                                                ناخالص<span class='text-danger'>*</span></label>
                                                            <input type='text' class='form-control'
                                                                name="packing[{{ $key + 1 }}][grossweight]"
                                                                id="requestgrossweight[{{ $key + 1 }}]"
                                                                onkeyup='changeVazn({{ $key + 1 }});packingTable({{ $key + 1 }})'
                                                                value="{{ $pack->gross_weight }}">
                                                        </div>

                                                    </div>

                                                </div>
                                            @endforeach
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
                                                <td class="align-middle" id="td_driver[{{ $key }}]">{{ $key }}</td>
                                                @if (old('rider.' . $key . '.carnumber'))
                                                    <td class="align-middle" id="td_carnum[{{ $key }}]">{{ old('rider.' . $key . '.carnumber') }}</td>
                                                @else
                                                    <td class="align-middle" id="td_carnum[{{ $key }}]">{{ old('rider.' . $key . '.carnum4').old('rider.' . $key . '.carnum3').old('rider.' . $key . '.carnum2').'-'.old('rider.' . $key . '.carnum1') }}</td>
                                                @endif
                                                <td class="align-middle" id="td_teranzit[{{ $key }}]">{{ old('rider.' . $key . '.transit') }}</td>
                                                <td class="align-middle" id="td_meli[{{ $key }}]">{{ old('rider.' . $key . '.code') }}</td>
                                                <td class="align-middle" id="td_name[{{ $key }}]">{{ old('rider.' . $key . '.name') }}</td>
                                                <td class="align-middle" id="td_mobile[{{ $key }}]">{{ old('rider.' . $key . '.mobile') }}</td>
                                                <td class="align-middle" id="td_CarType[{{ $key }}]">{{ old('rider.' . $key . '.typecar') }}</td>
                                                <td class="align-middle" id="td_palletNum[{{ $key }}]">{{ old('rider.' . $key . '.qtyofpallet') }}</td>
                                                <td class="align-middle" id="td_empty_wheight[{{ $key }}]">{{ old('rider.' . $key . '.baskolnullweight') }}</td>
                                                <td class="align-middle" id="td_full_weight[{{ $key }}]">{{ old('rider.' . $key . '.baskolfullweight') }}</td>
                                            </tr>
                                            @endforeach
                                            @else
                                            @foreach ($drivers as $key => $driver)
                                                <tr class="" id="rider_trow[{{ $key + 1 }}]">
                                                    <td class="align-middle" id="td_driver[{{ $key + 1 }}]">{{ $key + 1 }}</td>
                                                    <td class="align-middle" id="td_carnum[{{ $key + 1 }}]">{{ $driver->car_number }}</td>
                                                    <td class="align-middle" id="td_teranzit[{{ $key + 1 }}]">{{ $driver->transit }}</td>
                                                    <td class="align-middle" id="td_meli[{{ $key + 1 }}]">{{ $driver->meli_code }}</td>
                                                    <td class="align-middle" id="td_name[{{ $key + 1 }}]">{{ $driver->name }}</td>
                                                    <td class="align-middle" id="td_mobile[{{ $key + 1 }}]">{{ $driver->phone_number }}</td>
                                                    <td class="align-middle" id="td_CarType[{{ $key + 1 }}]">{{ $driver->trailer_type }}</td>
                                                    <td class="align-middle" id="td_palletNum[{{ $key + 1 }}]">{{ $driver->pallet_count }}</td>
                                                    <td class="align-middle" id="td_empty_wheight[{{ $key + 1 }}]">{{ $driver->null_weight }}</td>
                                                    <td class="align-middle" id="td_full_weight[{{ $key + 1 }}]">{{ $driver->full_weight }}</td>
                                                </tr>
                                            @endforeach
                                            @endif


                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                    <h4>اطلاعات رانندگان</h4>
                                </div>
                                <div class="card-body">
                                    @if (old('rider.*'))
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
                                                                        @if (old('rider.' . $key . '.carnumber'))
                                                                            <div class='justify-content-between'>
                                                                                <div class='col-12' id="pelak"
                                                                                    style="background-image:url({{ asset('pelak.jpeg') }});
                                                                                height:100px;text-align:center;
                                                                                background-repeat: no-repeat;
                                                                                background-position: 50%;
                                                                                padding-right: 157px;
                                                                                padding-top: 32px;
                                                                                background-size: contain;">
                                                                                    <div class="row"
                                                                                        style="width: 370px; margin:auto;">
                                                                                        <input
                                                                                            value="{{ old('rider.' . $key . '.carnumber') }}"
                                                                                            style="width: 190px !important;"
                                                                                            required type='text'
                                                                                            name="rider[{{ $key + 1 }}][carnumber]"
                                                                                            class='form-control w-20 text-center ml-1 '>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @else
                                                                            <div class='justify-content-between'>
                                                                                @if (
                                                                                    $errors->has('rider.' . $key . '.carnum4') or
                                                                                        $errors->has('rider.' . $key . '.carnum3') or
                                                                                        $errors->has('rider.' . $key . '.carnum2') or
                                                                                        $errors->has('rider.' . $key . '.carnum1'))
                                                                                    <p class="text-danger d-flex">پلاک را
                                                                                        به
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
                                                                                        <input
                                                                                            style="width: 70px !important;"
                                                                                            type='number'
                                                                                            name="rider[{{ $key }}][carnum4]"
                                                                                            id="carnum4[{{ $key }}]"
                                                                                            class='form-control w-20 text-center ml-1 '
                                                                                            value="{{ old('rider.' . $key . '.carnum4') }}">
                                                                                        <span
                                                                                            style="width: auto !important;"
                                                                                            class='w-5'>&nbsp;&nbsp;</span>
                                                                                        <input
                                                                                            style="width: 80px !important;"
                                                                                            type='number'
                                                                                            name="rider[{{ $key }}][carnum3]"
                                                                                            id="carnum3[{{ $key }}]"
                                                                                            class='form-control w-30 text-center mx-1'
                                                                                            value="{{ old('rider.' . $key . '.carnum3') }}">
                                                                                        <select
                                                                                            name="rider[{{ $key }}][carnum2]"
                                                                                            class="form-control w-15 text-center mx-1"
                                                                                            style='padding:0.375rem;width: 90px !important;'>
                                                                                            {{-- <option value="" disabled
                                                                                                selected>
                                                                                                انتخاب
                                                                                                کنید
                                                                                            </option> --}}
                                                                                            <option value="الف">الف
                                                                                            </option>
                                                                                            <option value="ب">ب
                                                                                            </option>
                                                                                            <option value="پ">پ
                                                                                            </option>
                                                                                            <option value="ت">ت
                                                                                            </option>
                                                                                            <option value="ث">ث
                                                                                            </option>
                                                                                            <option value="ج">ج
                                                                                            </option>
                                                                                            <option value="چ">چ
                                                                                            </option>
                                                                                            <option value="ح">ح
                                                                                            </option>
                                                                                            <option value="خ">خ
                                                                                            </option>
                                                                                            <option value="د">د
                                                                                            </option>
                                                                                            <option value="ذ">ذ
                                                                                            </option>
                                                                                            <option value="ز">ر
                                                                                            </option>
                                                                                            <option value="ژ">ژ
                                                                                            </option>
                                                                                            <option value="س">س
                                                                                            </option>
                                                                                            <option value="ش">ش
                                                                                            </option>
                                                                                            <option value="ص">ص
                                                                                            </option>
                                                                                            <option value="ض">ض
                                                                                            </option>
                                                                                            <option value="ط">ط
                                                                                            </option>
                                                                                            <option value="ظ">ظ
                                                                                            </option>
                                                                                            <option value="ع" selected>ع
                                                                                            </option>
                                                                                            <option value="غ">غ
                                                                                            </option>
                                                                                            <option value="ف">ف
                                                                                            </option>
                                                                                            <option value="ق">ق
                                                                                            </option>
                                                                                            <option value="ک">ک
                                                                                            </option>
                                                                                            <option value="گ">گ
                                                                                            </option>
                                                                                            <option value="ل">ل
                                                                                            </option>
                                                                                            <option value="م">م
                                                                                            </option>
                                                                                            <option value="ن">ن
                                                                                            </option>
                                                                                            <option value="و">و
                                                                                            </option>
                                                                                            <option value="ه">ه
                                                                                            </option>
                                                                                            <option value="ی">ی
                                                                                            </option>
                                                                                        </select>
                                                                                        <input
                                                                                            style="width: 80px !important;"
                                                                                            type='number'
                                                                                            name='rider[{{ $key }}][carnum1]'
                                                                                            id="carnum1[{{ $key }}]"
                                                                                            class='form-control w-20 text-center mr-1'
                                                                                            value="{{ old('rider.' . $key . '.carnum1') }}">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endif

                                                                        <div class="row" style="text-align: center">
                                                                            <small>مثال : 23 - 533 ع 71</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class='row mb-3'>
                                                                <div class='col-12 col-md-3'>
                                                                    <label for="ridercode"
                                                                        class='form-control-label'>شماره
                                                                        ترانزیت</label>
                                                                    <input type='text' class='form-control'
                                                                        name='rider[{{ $key }}][transit]'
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
                                                                        name='rider[{{ $key }}][code]'
                                                                        value="{{ old('rider.' . $key . '.code') }}" pattern="[0-9]{10}" required>
                                                                    @error('rider.' . $key . '.code')
                                                                        <p class="text-danger">
                                                                            {{ $message }}</p>
                                                                    @enderror
                                                                </div>
                                                                <div class="col-12 col-md-3">
                                                                    <label for="ridercode"
                                                                        class='form-control-label'></label>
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
                                                                        value="{{ old('rider.' . $key . '.name') }}">
                                                                    @error('rider.' . $key . '.name')
                                                                        <p class="text-danger">
                                                                            {{ $message }}</p>
                                                                    @enderror
                                                                </div>
                                                                <div class='col-12 col-md-3'>
                                                                    <label for="ridermobile"
                                                                        class='form-control-label'>شماره
                                                                        موبایل<span class='text-danger'>*</span></label>
                                                                    <input type='text' class='form-control'
                                                                        name='rider[{{ $key }}][mobile]'
                                                                        id="ridermobile[{{ $key }}]"
                                                                        value="{{ old('rider.' . $key . '.mobile') }}">
                                                                    @error('rider.' . $key . '.mobile')
                                                                        <p class="text-danger">
                                                                            {{ $message }}</p>
                                                                    @enderror
                                                                </div>
                                                            </div>

                                                            <div class='row mb-3'>
                                                                <div class='col-12 col-md-3'>
                                                                    <label for="ridertypecar"
                                                                        class='form-control-label'>نوع
                                                                        تریلی<span class='text-danger'>*</span></label>
                                                                    <select class='form-control'
                                                                        name='rider[{{ $key }}][typecar]'
                                                                        id="ridertypecar[{{ $key }}]">
                                                                        <option value='' disabled selected>نوع تریلی
                                                                            را مشخص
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
                                                                        name='rider[{{ $key }}][baskolnullweight]'
                                                                        value="{{ old('rider.' . $key . '.baskolnullweight') }}">
                                                                    @error('rider.' . $key . '.baskolnullweight')
                                                                        <p class="text-danger">
                                                                            {{ $message }}</p>
                                                                    @enderror
                                                                </div>
                                                                <div class='col-12 col-md-3'>
                                                                    <label for="riderbaskolfullweight"
                                                                        class='form-control-label'>وزن
                                                                        پر قبض باسکول<span
                                                                            class='text-danger'>*</span></label>
                                                                    <input type='number' class='form-control'
                                                                        name='rider[{{ $key }}][baskolfullweight]'
                                                                        id="riderbaskolfullweight[{{ $key }}]"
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
                                                                        قبض باسکول<span
                                                                            class='text-danger'>*</span></label>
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
                                        @php
                                            $ridererrors = $drivers;
                                            $riderend = count($ridererrors);
                                        @endphp
                                        <input type="number" value="{{ $riderend }}" id="riderlenght"
                                            style="display: none;">
                                        <div id="riderinput" class='riderisset'>
                                            @foreach ($drivers as $key => $driver)
                                                <div id="dri[{{ $key + 1 }}]">
                                                    <input type="number" value="{{ $driver->id }}"
                                                        name="rider[{{ $key + 1 }}][id]" id=""
                                                        style="display: none;">
                                                    <hr>
                                                    <div class='row mb-3 riderinput'>
                                                        <div id="">
                                                            <div class='col-12'>
                                                                <h3><strong>مشخصات راننده </strong>
                                                                    @if ($eRequest->status == -1 || $eRequest->status == 3)
                                                                        <a href="/request/rider/delete/{{ $driver->id }}"
                                                                            class="btn btn-danger">
                                                                            حذف
                                                                        </a>
                                                                    @endif
                                                                </h3>
                                                            </div>
                                                            <div class="row mb-3">
                                                                <div class='col-12 col-md-12'>
                                                                    <div class='form-group'>
                                                                        <label for='carnumber'
                                                                            class='form-control-label'>شماره
                                                                            ماشین<span class='text-danger'>*</span></label>
                                                                        <div class='justify-content-between'>
                                                                            <div class='col-12' id="pelak"
                                                                                style="background-image:url({{ asset('pelak.jpeg') }});
                                                                            height:100px;text-align:center;
                                                                            background-repeat: no-repeat;
                                                                            background-position: 50%;
                                                                            padding-right: 157px;
                                                                            padding-top: 32px;
                                                                            background-size: contain;">
                                                                                <div class="row"
                                                                                    style="width: 370px; margin:auto;">
                                                                                    <input onkeyup="DriverTable({{ $key + 1 }})"
                                                                                        value="{{ $driver->car_number }}" id="carnumber[{{$key+1}}]"
                                                                                        style="width: 190px !important;"
                                                                                        required type='text'
                                                                                        name="rider[{{ $key + 1 }}][carnumber]"
                                                                                        class='form-control w-20 text-center ml-1 '>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <small>مثال : 23 - 533 ع 71</small>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class='row mb-3'>
                                                                <div class='col-12 col-md-3'>
                                                                    <label for="ridercode"
                                                                        class='form-control-label'>شماره
                                                                        ترانزیت</label>
                                                                    <input value="{{ $driver->transit }}" type='text' id="tranzit_num[{{ $key + 1 }}]"
                                                                        class='form-control' onkeyup="DriverTable({{ $key + 1 }})"
                                                                        name='rider[{{ $key + 1 }}][transit]'>
                                                                </div>
                                                                <div class='col-12 col-md-3'>
                                                                    <label for="ridercode" class='form-control-label'>کد
                                                                        ملی
                                                                        راننده<span class='text-danger'>*</span></label>
                                                                    <input value="{{ $driver->meli_code }}"
                                                                        type='text' class='form-control'
                                                                        id="ridercode[{{ $key + 1 }}]" onkeyup="DriverTable({{ $key + 1 }})"
                                                                        name='rider[{{ $key + 1 }}][code]' pattern="[0-9]{10}" required>
                                                                </div>
                                                                <div class="col-12 col-md-3">
                                                                    <label for="ridercode"
                                                                        class='form-control-label'></label>
                                                                    <button onclick="search({{ $key + 1 }})"
                                                                        style="width:100%;margin-top:5px"
                                                                        class="btn btn-danger" type="button"> جستجو
                                                                    </button>
                                                                </div>

                                                                <div class='col-12 col-md-3'>
                                                                    <label for="ridername" class='form-control-label'>نام
                                                                        راننده<span class='text-danger'>*</span></label>
                                                                    <input value="{{ $driver->name }}" required
                                                                        type='text' onkeyup="DriverTable({{ $key + 1 }})"
                                                                        id="ridername[{{ $key + 1 }}]"
                                                                        name='rider[{{ $key + 1 }}][name]'
                                                                        class='form-control'>
                                                                </div>
                                                                <div class='col-12 col-md-3'>
                                                                    <label for="ridermobile"
                                                                        class='form-control-label'>شماره
                                                                        موبایل<span class='text-danger'>*</span></label>
                                                                    <input value="{{ $driver->phone_number }}" required
                                                                        type='text' class='form-control' onkeyup="DriverTable({{ $key + 1 }})"
                                                                        id="ridermobile[{{ $key + 1 }}]"
                                                                        name='rider[{{ $key + 1 }}][mobile]'>
                                                                </div>
                                                            </div>

                                                            <div class='row mb-3'>
                                                                <div class='col-12 col-md-3'>
                                                                    <label for="ridertypecar"
                                                                        class='form-control-label'>نوع
                                                                        تریلی<span class='text-danger'>*</span></label>
                                                                    <select required class='form-control' onchange="DriverTable({{ $key + 1 }})" id="ridertypecar[{{ $key + 1 }}]"
                                                                        name='rider[{{ $key + 1 }}][typecar]'>
                                                                        <option value='' disabled selected>نوع تریلی
                                                                            را
                                                                            مشخص
                                                                            کنید</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'کفی') selected @endif>
                                                                            کفی</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'لبه') selected @endif>
                                                                            لبه</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'چادری') selected @endif>
                                                                            چادری</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'ترانزیت') selected @endif>
                                                                            ترانزیت</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'کانتینر 20 فوت') selected @endif>
                                                                            کانتینر 20 فوت</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'کانتینر 40 فوت') selected @endif>
                                                                            کانتینر 40 فوت</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'تریلیر تک') selected @endif>
                                                                            تریلیر تک</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'خاور') selected @endif>
                                                                            خاور</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == '10چرخ') selected @endif>
                                                                            10چرخ</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'وانت') selected @endif>
                                                                            وانت</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'نیسان') selected @endif>
                                                                            نیسان</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'یخچالدر و کمپرسی') selected @endif>
                                                                            یخچالدر و کمپرسی</option>
                                                                        <option
                                                                            @if ($driver->trailer_type == 'کشنده تیغه') selected @endif>
                                                                            کشنده تیغه</option>
                                                                    </select>
                                                                </div>
                                                                <div class='col-12 col-md-3'>
                                                                    <label for="riderqtyofpallet"
                                                                        class='form-control-label'>تعداد
                                                                        پالت<span class='text-danger'>*</span></label>
                                                                    <input value="{{ $driver->pallet_count }}" required id="riderqtyofpallet[{{ $key + 1 }}]"
                                                                        type='text' class='form-control' onkeyup="DriverTable({{ $key + 1 }})"
                                                                        name='rider[{{ $key + 1 }}][qtyofpallet]'>
                                                                </div>
                                                                <div class='col-12 col-md-3'>
                                                                    <label for="riderbaskolnullweight"
                                                                        class='form-control-label'>وزن خالی قبض باسکول<span
                                                                            class='text-danger'>*</span></label>
                                                                    <input value="{{ $driver->null_weight }}" required id="empty_weight[{{ $key + 1 }}]"
                                                                        type='text' class='form-control' onkeyup="DriverTable({{ $key + 1 }})"
                                                                        name='rider[{{ $key + 1 }}][baskolnullweight]'>
                                                                </div>
                                                                <div class='col-12 col-md-3'>
                                                                    <label for="riderbaskolfullweight"
                                                                        class='form-control-label'>وزن پر قبض باسکول<span
                                                                            class='text-danger'>*</span></label>
                                                                    <input value="{{ $driver->full_weight }}" required id="riderbaskolfullweight[{{ $key + 1 }}]"
                                                                        type='text' class='form-control' onkeyup="DriverTable({{ $key + 1 }})"
                                                                        name='rider[{{ $key + 1 }}][baskolfullweight]'>
                                                                </div>
                                                            </div>
                                                            <div class="col-12 col-md-3">
                                                                <div class="form-group">
                                                                    <label for="baskol_upload"
                                                                        class="form-control-label ml-1">آپلود قبض
                                                                        باسکول<span class='text-danger'>*</span></label>
                                                                    <input type="file" class="form-control" id="baskol_upload[{{ $key + 1 }}]"
                                                                        name='rider[{{ $key + 1 }}][baskol_upload]'>
                                                                    <p class="text-danger">تنها برای تغییر قبض باسکول فایل
                                                                        جدید را اپلود کنید در غیر این صورت نیازی به اپلود
                                                                        فایل نیست</p>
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
                    <tarkhiskar-form v-if="tarkhiskar_form" :countries="{{ $countries }}"
                        :borders="{{ $borders }}"></tarkhiskar-form>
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
                                                <select onchange="countrySelect()" required name="country" id="country"
                                                    class="form-control nested">
                                                    <option selected value="">کشور را مشخص کنید</option>

                                                    @foreach ($countries as $country)
                                                        @if (isset($keshvar))
                                                            <option @if ($country->id == $keshvar->id) selected @endif
                                                                value="{{ $country->id }}">{{ $country->name }}
                                                            </option>
                                                        @else
                                                            <option value="{{ $country->id }}">{{ $country->name }}
                                                            </option>
                                                        @endif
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
                                                        text = ' <option value="" selected >مرز را مشخص کنید</option>'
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
                                                <select onchange="borderselect()" required name="border" id="border"
                                                    class="form-control nested">
                                                    @if (isset($marz))
                                                        <option value="{{ $marz->id }}" selected>

                                                            {{ $marz->name }}
                                                        </option>
                                                    @else
                                                        <option value="">مرز را انتخاب کنید</option>
                                                    @endif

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
                                                <select ref="tarkhis" required class="form-control"
                                                    data-live-search="true" name="tarkhis_id" id="tarkhis_id">
                                                    <option value="{{ $tarkhis->id }}" selected>
                                                        {{ $tarkhis->name }} {{ $tarkhis->family }}
                                                    </option>
                                                    <option>

                                                    </option>
                                                    <option>سایر</option>
                                                </select>
                                                @error('tarkhis_id')
                                                    <p class="text-danger">
                                                        {{ $message }}</p>
                                                @enderror
                                            </div>

                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label class="form-control-label">آپلود فاکتور</label>
                                                <input type="file" class="form-control" name="factor_upload">
                                            </div>
                                            @error('factor_upload')
                                                <p class="text-danger">
                                                    {{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <!---->
                                                <label for="packing_id" class="form-control-label ml-1">شماره
                                                    درخواست</label>
                                                <input id="packing_id" type="text" class="form-control"
                                                    disabled="disabled" name="request_id">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <!---->
                                                <label for="border_price" class="form-control-label ml-1">هزینه باسکول
                                                    (کیف پول)</label>
                                                <input id="border_price" type="text" class="form-control"
                                                    value="" disabled="disabled" name="request_id">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="requestdate" class="form-control-label ml-1">تاریخ</label>
                                                <input id="requestdate" type="text" class="form-control"
                                                    disabled="disabled" name="requestdate">
                                                <!---->
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="requester_name" class="form-control-label ml-1">نام درخواست
                                                    دهنده</label>
                                                <!---->
                                                <input type="text" class="form-control" disabled="disabled"
                                                    name="requester_name">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="requester_name" class="form-control-label ml-1">نام نام
                                                    خانوادگی صاحب کالا </label>
                                                <input type="text" class="form-control"
                                                    name="requester_receiver_name" id="requester_name">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="requester_name" class="form-control-label ml-1">موبایل صاحب
                                                    کالا </label>
                                                <input type="text" class="form-control"
                                                    name="requester_receiver_mobile">
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <label for="requester_name" class="form-control-label ml-1">نام نام
                                                    خانوادگی گیرنده بیجک
                                                    <span class='text-danger'>*</span></label>
                                                <input value={{ $eRequest->receiver_name }} type="text"
                                                    class="form-control" name="requester_rec_name">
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
                                                <input value={{ $eRequest->receiver_tel }} type="text"
                                                    class="form-control" name="requester_rec_mobile">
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
                    <ul role="menu" aria-label="صفحه بندی">
                        <li class="disabled" style="display:inline;" id="wizard-form-action-prev"><a class="btn"
                                style="color: #fff" href="#previous" onclick="prevTab()" role="menuitem">قبلی</a>
                        </li>

                        <li style="display:inline;" id="wizard-form-action-next"><a class="btn"
                                style="color: #fff" href="#next" onclick="nextTab()" role="menuitem">بعدی</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>




        @if ($eRequest->status == -1 || $eRequest->status == 3)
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
                    <input class="btn btn-success" name="action" value="send" type="submit">
                    <a href="/request/{{ $eRequest->id }}/excel"><button class="btn btn-success"
                            type="button">دانلود پکینگ لیست</button></a>
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-12 col-md-6">
                    <a href="/request/{{ $eRequest->id }}/excel"><button class="btn btn-success"
                            type="button">دانلود پکینگ لیست</button></a>
                </div>
            </div>
        @endif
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
    <div hidden>
        <div id="inputha" class='isset'>
            <hr>
            <div class='row mb-3 input'>
                <div class='col-12'>
                    <h4><strong>ردیف شماره[0]</strong></h4>
                </div>
            </div>
            <div class='row'>


                <div class='col-5'>
                    <div class='form-group'>
                        <label for="editor" class='form-control-label'>شرح کالا <span
                                class='text-danger'>*</span></label>
                        <textarea type='text' name="requestdesc[0]" id="editor" class='form-control' rows="4" required></textarea>
                    </div>
                </div>
                <div class='col-3'>
                    <label class='form-control-label'>درجه کالا <span class='text-danger'>*</span></label>
                    <div class="form-group" style="margin-top: 10px;">
                        <input type="text" id="test-rang" name="requestgrade[0]" required>
                    </div>
                </div>
                <div class='col-4'>
                    <div class='form-group'>
                        <label for="editor" class='form-control-label'>حواله</label>
                        <textarea type='text' name="requesthavale[0]" id="" class='form-control' rows="4"></textarea>
                    </div>
                </div>

            </div>


            <div class='row mb-3'>



                <div class='col-12 col-md-3 input-group'>
                    <label for="requestsize" class='form-control-label'>طول و عرض<span
                            class='text-danger'>*</span></label>
                    <div class="input-group">
                        <input placeholder="طول" type="number" class="form-control" name="requestheight[0]"
                            id="requestheight[0]" onkeyup='metrajharcrton(0)' required>
                        <input placeholder="عرض" type="number" class="form-control" required name="requestwidth[0]"
                            id="requestwidth[0]" onkeyup='metrajharcrton(0)'>
                        <!--<input  placeholder="ارتفاع" type="text" class="form-control" required name="requestlength[0]" id="" onkeyup=''  >-->
                    </div>
                </div>
                <div class='col-12 col-md-3'>
                    <label for="requestqtyofpallets" class='form-control-label'>تعداد پالت ها<span
                            class='text-danger'>*</span></label>
                    <input type="number" required name="requestqtyofpallets[0]" class='form-control'
                        id="requestqtyofpallets[0]" onkeyup='tedadcarton(0)'>
                </div>
                <div class='col-12 col-md-3'>
                    <label for="requestqtyofcartons" class='form-control-label'>تعداد کارتن ها<span></span> در هر
                        پالت<span class='text-danger'>*</span></label>
                    <input type="number" required class='form-control' name="requestqtyofcartons[0]"
                        id="requestqtyofcartons[0]" value='1' onkeyup='tedadcarton(0)'>
                </div>
                <div class='col-12 col-md-3'>
                    <label for="requestqtyoftile" class='form-control-label'>تعداد کاشی در هر کارتن<span
                            class='text-danger'>*</span></label>
                    <input type="number" class='form-control' name="requestqtyoftile[0]" id="requestqtyoftile[0]"
                        value='1' onkeyup='metrajharcrton(0)'>
                </div>
            </div>
            <div class='row mb-3'>
                <div class='col-12 col-md-3'>
                    <label for="requestweightofcarton" class='form-control-label'>وزن هر
                        <span>کارتن</span><span></span><span class='text-danger'>*</span></label>
                    <input type="number" required class='form-control' name="requestweightofcarton[0]"
                        id="requestweightofcarton[0]" value='1' onkeyup='vazn(0)'>
                </div>
                <div class='col-12 col-md-3'>
                    <label for="requestsqmeterincarton" class='form-control-label'>متراژ هر <span>کارتن</span><span>
                            (متر
                            مربع) </span><span class='text-danger'>*</span></label>
                    <input type="number" step="0.01" required class='form-control' readonly
                        name="requestsqmeterincarton[0]" id="requestsqmeterincarton[0]" onkeyup='metraj(0)'>

                </div>

                <div class='col-12 col-md-3'>
                    <label for="requestcartons" class='form-control-label'><span>کارتن ها</span><span>تعداد </span><span
                            class='text-danger'>*</span></label>
                    <input type="number" required class='form-control' readonly name="requestcartons[0]"
                        id="requestcartons[0]" onkeyup='tedadcarton(0)'>
                </div>


                <div class='col-12 col-md-3'>
                    <label for="requestqtysqm" class='form-control-label'>متراژ کل<span> (متر مکعب) </span><span
                            class='text-danger'>*</span></label>
                    <input type="number" step="0.01" required class='form-control' name="requestqtysqm[0]"
                        id="requestqtysqm[0]" readonly onkeyup='' />
                </div>

            </div>
            <div class='row mb-3'>
                <div class='col-12 col-md-3'>
                    <label for="requestunitprice" class='form-control-label'>ارزش دلاری<span
                            class='text-danger'>*</span></label>
                    <input type="number" required class='form-control' name="requestunitprice[0]"
                        id="requestunitprice[0]" value='1' onkeyup='arzesh(0)'>
                </div>
                <div class='col-12 col-md-3'>
                    <label for="requesttotalprice" class='form-control-label'>مجموع ارزش دلاری<span
                            class='text-danger'>*</span></label>
                    <input type='number' step="0.01" readonly class='form-control' name="requesttotalprice[0]"
                        id="requesttotalprice[0]" onkeyup='' />
                </div>
                <div class='col-12 col-md-3'>
                    <label for="requestnetweight" class='form-control-label'>وزن خالص<span
                            class='text-danger'>*</span></label>
                    <input type='text' required readonly class='form-control' name="requestnetweight[0]"
                        id="requestnetweight[0]" value='1' onkeyup=''>
                </div>
                <div class='col-12 col-md-3'>
                    <label for="requestgrossweight" class='form-control-label'>وزن ناخالص<span
                            class='text-danger'>*</span></label>
                    <input type='text' required class='form-control' name="requestgrossweight[0]"
                        id="requestgrossweight[0]" value='1' onkeyup='changeVazn(0)'>
                </div>

            </div>

        </div>

    </div>

    <div hidden>
        <div id="dri">
            <hr>
            <div class='row mb-3 riderinput'>
                <div id="driverinputha">

                    <div class='col-12'>
                        <h3><strong>مشخصات راننده </strong></h3>
                    </div>


                    <div class="row mb-3">
                        <div class='col-12 col-md-12'>
                            <div class='form-group'>
                                <label for='carnumber' class='form-control-label'>شماره
                                    ماشین<span class='text-danger'>*</span></label>
                                <div class='justify-content-between'>
                                    {{-- <style>
                                        .pelak {
                                            text-align: center;
                                            background-image: url({{ asset('pelak.jpeg') }});
                                            height: 100px;
                                            background-repeat: no-repeat;
                                            background-position: 50%;
                                            padding-left: 57px;
                                            padding-top: 32px;
                                            background-size: contain;
                                        }
                                    </style> --}}
                                    <div class='col-12 pelak'>
                                        <div class="row" style="width: 370px; margin:auto;">
                                            <input style="width: 70px !important;" required type='number'
                                                name="carnum4[0]" id="carnum4[0]"
                                                class='form-control w-20 text-center ml-1 '>
                                            <span style="width: auto !important;" class='w-5'>&nbsp;&nbsp;</span>
                                            <input style="width: 80px !important;" required type='number'
                                                name="carnum3[0]" id="carnum3[0]"
                                                class='form-control w-30 text-center mx-1'>
                                            <select required name="carnum2[0]"
                                                class="form-control w-15 text-center mx-1"
                                                style='padding:0.375rem;width: 90px !important;'>
                                                <option value="" disabled selected>انتخاب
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
                                            <input style="width: 80px !important;" required type='number'
                                                name='carnum1[0]' id="carnum1[0]"
                                                class='form-control w-20 text-center mr-1'>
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
                            <input type='text' class='form-control' name='ridertransit[0]'>
                        </div>
                        <div class='col-12 col-md-3'>
                            <label for="ridercode" class='form-control-label'>کد ملی
                                راننده<span class='text-danger'>*</span></label>
                            <input required length='10' type='number' class='form-control' id="ridercode[0]"
                                name='ridercode[0]'>
                        </div>
                        {{-- <div class="col-12 col-md-3">
                            <label for="ridercode" class='form-control-label'></label>
                            <button onclick="search(0)" style="width:100%;margin-top:5px" class="btn btn-danger"
                                type="button"> جستجو
                            </button>
                        </div>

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
                        </script> --}}


                        <div class='col-12 col-md-3'>
                            <label for="ridername" class='form-control-label'>نام
                                راننده<span class='text-danger'>*</span></label>
                            <input required type='text' name='ridername[0]' id='ridername[0]'
                                class='form-control'>
                        </div>
                        <div class='col-12 col-md-3'>
                            <label for="ridermobile" class='form-control-label'>شماره موبایل<span
                                    class='text-danger'>*</span></label>
                            <input required type='text' class='form-control' name='ridermobile[0]'
                                id="ridermobile[0]">
                        </div>
                    </div>

                    <div class='row mb-3'>
                        <div class='col-12 col-md-3'>
                            <label for="ridertypecar" class='form-control-label'>نوع
                                تریلی<span class='text-danger'>*</span></label>
                            <select required class='form-control' name='ridertypecar[0]' id="ridertypecar[0]">
                                <option value='' disabled selected>نوع تریلی را مشخص کنید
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
                            <label for="riderqtyofpallet" class='form-control-label'>تعداد
                                پالت<span class='text-danger'>*</span></label>
                            <input required type='number' class='form-control' name='riderqtyofpallet[0]'
                                id="riderqtyofpallet[0]">
                        </div>
                        <div class='col-12 col-md-3'>
                            <label for="riderbaskolnullweight" class='form-control-label'>وزن
                                خالی قبض باسکول<span class='text-danger'>*</span></label>
                            <input required type='number' class='form-control' name='riderbaskolnullweight[0]'>
                        </div>
                        <div class='col-12 col-md-3'>
                            <label for="riderbaskolfullweight" class='form-control-label'>وزن
                                پر قبض باسکول<span class='text-danger'>*</span></label>
                            <input required type='number' class='form-control' name='riderbaskolfullweight[0]'
                                id="riderbaskolfullweight[0]">
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="baskol_upload" class="form-control-label ml-1">آپلود
                                قبض باسکول<span class='text-danger'>*</span></label>
                            <input id="baskol_upload[0]" required type="file" class="form-control"
                                name='baskol_upload[0]'>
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
            const next = document.getElementById('trow[' + id-1 + ']');

            // اگر المنت وجود داشت، آن را حذف کن
            if (element) {
                element.remove();
                element2.remove();
                for (let i = 1; i <= newProductNumber; i++) {
                    const next = document.getElementById('trow[' + i + ']');
                    if (next) {
                        alert(i);
                        packingTable(i+1);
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
            old = document.getElementById('requestForm').innerHTML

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
                            onkeyup='vazn(1);packingTable(1)'>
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

            table = table.replaceAll('1', newProductNumber);
            item = item.replaceAll('1', newProductNumber)
            item = item.replaceAll('(1)', '(' + newProductNumber + ')')
            newProductNumber += 1
            oldProductNumber += 1
            document.getElementById('packcount').value = newProductNumber

            $("#table_body").append(table);
            $("#requestForm2").append(' <div id="inputha[' + oldProductNumber + ']" class="isset">' + item + '</div>');
        }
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
            $("#rider_table_body").append(table);

            item = item.replaceAll('[1]', '[' + newDriverNumber + ']')
            item = item.replaceAll('(1)', '(' + newDriverNumber + ')')
            newDriverNumber += 1
            oldDriverNumber += 1
            document.getElementById('ridercount').value = newDriverNumber

            $("#riderinput").append(' <div id="dri[' + oldDriverNumber + ']" >' + item + '</div>');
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
            vazn(item)
        }

        function metraj(item) {

            tedadcartonha = document.getElementById('requestcartons[' + item + ']').value
            metrharcarton = document.getElementById('requestsqmeterincarton[' + item + ']').value

            document.getElementById('requestqtysqm[' + item + ']').value = (tedadcartonha * metrharcarton).toFixed(2)
            arzesh(item)

        }

        function vazn(item) {
            vaznnakhales = document.getElementById('requestgrossweight[' + item + ']').value
            vaznharcarton = document.getElementById('requestweightofcarton[' + item + ']').value
            tedadcartonha = document.getElementById('requestcartons[' + item + ']').value


            tedadpalet = document.getElementById('requestqtyofpallets[' + item + ']').value
            tedadcartonha = document.getElementById('requestcartons[' + item + ']').value
            document.getElementById('requestnetweight[' + item + ']').value = vaznnakhales - (tedadpalet * 10);
        }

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

        function packingTable(id){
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
            document.getElementById('td_size[' + id + ']').innerHTML = arz+'*'+tol;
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
            let tedadcartonha_sum = document.querySelectorAll("#packing_table tbody tr td.tedadcartonha"); // پیدا کردن همه سلول‌های قیمت
            let metr_sum = document.querySelectorAll("#packing_table tbody tr td.metr"); // پیدا کردن همه سلول‌های قیمت
            let totalPrice_sum = document.querySelectorAll("#packing_table tbody tr td.totalPrice"); // پیدا کردن همه سلول‌های قیمت
            let netweight_sum = document.querySelectorAll("#packing_table tbody tr td.netweight"); // پیدا کردن همه سلول‌های قیمت
            let vaznnakhales_sum = document.querySelectorAll("#packing_table tbody tr td.vaznnakhales"); // پیدا کردن همه سلول‌های قیمت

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
        function DriverTable(id){
            const carnumber = document.getElementById('carnumber[' + id + ']');
            if (carnumber) {
                carnumber1 = carnumber.value;
            }else{
                shomare_car4 = document.getElementById('carnum4[' + id + ']').value;
                shomare_car3 = document.getElementById('carnum3[' + id + ']').value;
                shomare_car2 = document.getElementById('carnum2[' + id + ']').value;
                shomare_car1 = document.getElementById('carnum1[' + id + ']').value;
                carnumber1 = shomare_car4+' - '+shomare_car3+' '+shomare_car2+' '+shomare_car1
            }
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
            document.getElementById('td_carnum[' + id + ']').innerHTML = carnumber1;
            document.getElementById('td_teranzit[' + id + ']').innerHTML = teranzit;
            document.getElementById('td_meli[' + id + ']').innerHTML = meliCode;
            document.getElementById('td_name[' + id + ']').innerHTML = name_rider;
            document.getElementById('td_mobile[' + id + ']').innerHTML = mobile_rider;
            document.getElementById('td_CarType[' + id + ']').innerHTML = car_type;
            document.getElementById('td_palletNum[' + id + ']').innerHTML = pallet_car;
            document.getElementById('td_empty_wheight[' + id + ']').innerHTML = empty_wheight;
            document.getElementById('td_full_weight[' + id + ']').innerHTML = full_weight;
        }

        for (let i = 1; i <= newProductNumber; i++) {
            const next = document.getElementById('trow[' + i + ']');
            if (next) {
                packingTable(i);
                break
            }
        }
    </script>
    @if (Session::has('success'))
        {{-- @php
        $massage = Session::get('success');
    @endphp
    <script>
        massage = {{$massage}};
        alert(massage);
    </script> --}}
        <div class="alert alert-success alert-dismissible fade show mt-3 w-25">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <ul>
                {{ Session::get('success') }}
            </ul>
        </div>
    @endif
    @if (Session::has('danger'))
        <div class="alert alert-danger alert-dismissible fade show mt-3 w-25">
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <ul>
                {{ Session::get('success') }}
            </ul>
        </div>
    @endif
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('vendors/form-wizard/jquery.steps.css') }}" type="text/css">

    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection
@include('layout.master')
