@extends('layout.master')
@section('css')
    <!-- Bootstrap 5 CSS -->
    <link href="https://lib.arvancloud.ir/bootstrap/5.3.0-alpha1/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"> --}}
    <link rel="stylesheet" href="https://lib.arvancloud.ir/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css">
<script src="https://lib.arvancloud.ir/jquery/3.6.3/jquery.js"></script>
    <!-- SweetAlert2 -->
        <script src="https://lib.arvancloud.ir/sweetalert2/9.17.4/sweetalert2.all.js"></script>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-weight: bold;
            color: #6c757d;
        }

        .step.active {
            background-color: #0d6efd;
            color: white;
        }

        .step.completed {
            background-color: #198754;
            color: white;
        }

        .step-line {
            flex: 1;
            height: 2px;
            background-color: #e9ecef;
            margin-top: 19px;
        }

        .step-line.active {
            background-color: #0d6efd;
        }

        .form-section {
            display: none;
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .form-section.active {
            display: block;
        }

        .section-title {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #0d6efd;
        }

        .table-container {
            max-height: 300px;
            overflow-y: auto;
        }

        .summary-row {
            background-color: #e9ecef;
            font-weight: bold;
        }

        .btn-add {
            margin-bottom: 15px;
        }

        .required:after {
            content: " *";
            color: red;
        }

        .form-control.error {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
        }

        .form-control {
            direction: rtl;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
        }

        .plate-inputs {
            display: flex;
            gap: 5px;
        }

        .plate-inputs input {
            text-align: center;
        }

        .form-check .form-check-input {
            float: none;
            margin-left: 0.5em;
        }

        .form-check-input {
            width: 15px !important;
            height: 15px !important;
        }

        /* اضافه کردن به استایل‌های موجود */
        .btn:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }

        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }

        #submit-loading {
            margin-right: 5px;
        }
    </style>
@endsection
@section('content')
    @php
        $isEdit = isset($exportRequest) && $exportRequest->id;
        $requestId = $isEdit ? $exportRequest->id : null;
    @endphp
    <input type="hidden" id="is-edit-mode" value="{{ $isEdit ? '1' : '0' }}">
    @if (request()->routeIs('request.verified_req'))
        <input type="hidden" id="request-id" name="export_request_id" value="{{ $requestId }}">
    @else
        <input type="hidden" id="request-id" name="export_request_id" value="{{ $requestid }}">
    @endif
    <div class="container pt-4">
        <!-- Step Indicator -->
        <div class="step-indicator w-100">
            <div class="step active" id="step1">1</div>
            <div class="step-line"></div>
            <div class="step" id="step2">2</div>
            <div class="step-line"></div>
            <div class="step" id="step3">3</div>
        </div>

        <!-- Step 1: Basic Information -->
        <div class="form-section active" id="basic-info-section">
            @if ($isEdit)
                @if ($exportRequest->dec_description)
                    <div class="alert alert-danger" style="top: 0;left: 0;position: relative !important;">
                        <strong>دلیل رد !</strong> {{ $exportRequest->dec_description }}
                    </div>
                @endif
            @endif
            <h3 class="section-title">اطلاعات کلی درخواست</h3>
            <form id="basic-info-form">
                @if ($isEdit)
                    <input type="hidden" name="request_id" value="{{ $exportRequest->id }}">
                @endif
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="packing_declaration" id="yazd"
                                value="1" required checked>
                            <label class="form-check-label" for="yazd">اظهار از یزد</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="packing_declaration" id="no_yazd"
                                value="0">
                            <label class="form-check-label" for="no_yazd">دور اظهاری</label>
                        </div>
                        <div class="error-message" id="packing_declaration-error"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">دور اظهاری</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="declaration_round" id="no_seal"
                                    value="0" required {{ $isEdit && $exportRequest->is_plomp== 0 ? 'checked' : 'checked' }}>
                                <label class="form-check-label" for="no_seal">حامل فاقد پلمپ</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="declaration_round" id="with_seal"
                                    value="1" {{ $isEdit && $exportRequest->is_plomp== 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="with_seal">حامل دارای پلمپ</label>
                            </div>
                        </div>
                        <div class="error-message" id="declaration_round-error"></div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked id="sms_driver" name="sms_driver"
                                {{ $isEdit && $exportRequest->driver_call ? 'checked' : '' }}>
                            <label class="form-check-label" for="sms_driver">به راننده پیامک شود؟</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="show_clearance_name"
                                name="show_clearance_name" {{ $isEdit && $exportRequest->tarkhis_bijak ? 'checked' : '' }}>
                            <label class="form-check-label" for="show_clearance_name">نام ترخیص کار در پکینگ
                                بیاید؟</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sms_clearance" name="sms_clearance"
                                {{ $isEdit && $exportRequest->rec_call ? 'checked' : '' }}>
                            <label class="form-check-label" for="sms_clearance">به ترخیص کار پیامک شود؟</label>
                        </div>
                    </div>
                </div>
                <div class="row mb-3">

                    <div class="col-md-6">
                        <label for="country" class="form-label required">کشور</label>
                        <select class="form-select" id="country" name="country" onchange="countrySelect()" required>
                            <option value="" selected disabled>کشور را مشخص کنید</option>
                            @foreach ($countries as $country)
                                <option
                                    value="{{ $country->id }}"{{ $isEdit && $exportRequest->country == $country->id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="error-message" id="country-error"></div>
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
                                    document.getElementById('clearance_agent').innerHTML = text
                                }
                            };
                            xhttp.open("GET", "/request/tarkhiskarha/" + border.value, true);
                            xhttp.send();
                        }
                    </script>
                    <div class="col-md-6">
                        <label for="border" class="form-label required">مرز</label>
                        <select class="form-select" id="border" name="border" onchange="borderselect()" required>
                            @if ($isEdit && $marz)
                                <option value="{{ $marz->id }}" selected>{{ $marz->name }}</option>
                            @else
                                <option value="" selected disabled>مرز را مشخص کنید</option>
                            @endif
                        </select>
                        <div class="error-message" id="border-error"></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="clearance_agent" class="form-label required">نام ترخیص کار</label>
                        <select class="form-select" id="clearance_agent" name="clearance_agent" required>
                            @if ($isEdit && $tarkhis)
                                <option value="{{ $tarkhis->id }}" selected>{{ $tarkhis->name }} {{ $tarkhis->family }}
                                </option>
                            @else
                                <option value="" selected disabled>ترخیص کار را مشخص کنید</option>
                            @endif
                        </select>
                        <div class="error-message" id="clearance_agent-error"></div>


                    </div>
                    <div class="col-md-6">
                        <label for="invoice_file" class="form-label">آپلود فاکتور</label>
                        <input type="file" class="form-control" id="invoice_file" name="invoice_file">
                        @if ($isEdit && $exportRequest->factor_upload)
                            <div class="mt-2">
                                <small class="text-muted">فایل فعلی: </small>
                                <a href="{{ asset($exportRequest->factor_upload) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary">
                                    مشاهده فایل
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="owner_name" class="form-label">نام نام خانوادگی صاحب کالا</label>
                        <input type="text" class="form-control" id="owner_name" name="owner_name"
                            value="{{ $isEdit ? $exportRequest->owner_name ?? '' : '' }}">
                    </div>
                    <div class="col-md-6">
                        <label for="owner_phone" class="form-label">موبایل صاحب کالا</label>
                        <input type="tel" class="form-control" id="owner_phone" name="owner_phone"
                            value="{{ $isEdit ? $exportRequest->owner_mobile ?? '' : '' }}">
                        <div class="error-message" id="owner_phone-error"></div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="receiver_name" class="form-label required">نام نام خانوادگی گیرنده بیجک</label>
                        <input type="text" class="form-control" id="receiver_name" name="receiver_name"
                            value="{{ $isEdit ? $exportRequest->receiver_name ?? '' : '' }}" required>
                        <div class="error-message" id="receiver_name-error"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="receiver_phone" class="form-label required">تلفن گیرنده بیجک</label>
                        <input type="tel" class="form-control" id="receiver_phone" name="receiver_phone"
                            value="{{ $isEdit ? $exportRequest->receiver_tel ?? '' : '' }}" required>
                        <div class="error-message" id="receiver_phone-error"></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-success" id="next-to-packing">
                        <span id="next-to-packing-submit-text">مرحله بعد</span>
                        <div id="next-to-packing-submit-loading" class="spinner-border spinner-border-sm d-none"
                            role="status">
                            <span class="visually-hidden">در حال ذخیره سازی...</span>
                        </div>
                    </button>
                </div>
            </form>
        </div>

        <!-- Step 2: Packing Information -->
        <div class="form-section" id="packing-section">
            <h3 class="section-title">اطلاعات پکینگ</h3>

            @if($factory_type->type == 2)
                 <button type="button" class="btn btn-primary btn-add" id="add-packing-foolad" data-bs-toggle="modal" data-bs-target="#packingModalFoolad">
                    <i class="bi bi-plus-circle"></i>
                     افزودن پکینگ
                </button>
            @else
            <button type="button" class="btn btn-success btn-add" id="add-packing-btn">
                <i class="bi bi-plus-circle"></i> افزودن پکینگ
            </button>
            @endif
            <div class="table-container">
                <table class="table table-striped" id="packing-table">
                    <thead>
                        <tr>
                            <th>شرح کالا</th>
                            @if($factory_type->type == 2)
                            <th>قطر</th>
                            <th>سایز</th>
                            <th>وزن</th>
                            <th>ارزش دلاری</th>
                            @else
                            <th>درجه کالا</th>
                            <th>تعداد پالت</th>
                            <th>متراژ کل</th>
                            <th>مجموع ارزش دلاری</th>
                            <th>وزن ناخالص</th>
                            @endif
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody id="packing-table-body">
                        <!-- Packing items will be added here dynamically -->
                    </tbody>
                    <tfoot>
                        @if($factory_type->type == 2)

                        <tr class="summary-row">
                            <td colspan="3">جمع کل</td>
                            <td id="total-vazen">0</td>
                            <td id="total-added">0</td>
                            <td></td>
                        </tr>

                        @else
                        <tr class="summary-row">
                            <td colspan="2">جمع کل</td>
                            <td id="total-pallets">0</td>
                            <td id="total-area">0</td>
                            <td id="total-value">0</td>
                            <td id="total-weight">0</td>
                            <td></td>
                        </tr>
                        @endif
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-secondary" id="back-to-basic">مرحله قبل</button>
                <button type="button" class="btn btn-primary" id="next-to-drivers">مرحله بعد</button>
            </div>
        </div>

        <!-- Step 3: Driver Information -->
        <div class="form-section" id="driver-section">
            <h3 class="section-title">اطلاعات رانندگان</h3>

            <button type="button" class="btn btn-success btn-add" id="add-driver-btn">
                <i class="bi bi-plus-circle"></i> افزودن راننده
            </button>

            <div class="table-container">
                <table class="table table-striped" id="driver-table">
                    <thead>
                        <tr>
                            <th>شماره ماشین</th>
                            <th>نام راننده</th>
                            <th>کد ملی</th>
                            <th>نوع تریلی</th>
                            <th>تعداد پالت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody id="driver-table-body">
                        <!-- Driver items will be added here dynamically -->
                    </tbody>
                    <tfoot>
                        <tr class="summary-row">
                            <td colspan="4">جمع کل</td>
                            <td id="total-driver-pallets">0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-secondary" id="back-to-packing">مرحله قبل</button>
                <a href="/request/list/NotVerified" class="btn btn-success" id="submit-request">ثبت درخواست</a>
            </div>
        </div>
        @if ($isEdit && ($exportRequest->status == -1 || $exportRequest->status == 3))
            <div class="d-flex justify-content-start gap-3 w-100">
                <div class="">
                    <form action="{{ route('export-requests.send') }}" method="post">
                        @csrf
                        <input name='old' value='{{ $exportRequest->id }}' hidden>
                        <button type="submit" class="btn btn-primary">ارسال درخواست</button>
                    </form>
                </div>
                <div class="">
                    <a href="/request/{{ $exportRequest->id }}/excel"><button class="btn btn-success"
                            type="button">دانلود پکینگ
                            لیست</button></a>
                </div>
            </div>
        @elseif($isEdit)
            <div class="col-12 col-md-6">
                <a href="/request/{{ $exportRequest->id }}/excel"><button class="btn btn-success w-50"
                        type="button">دانلود
                        پکینگ
                        لیست</button></a>
            </div>
        @endif
    </div>
<div class="modal fade" id="packingModalFoolad" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">افزودن پکینگ</h5>
            </div>

            <div class="modal-body">

                <form id="packingForm">

                    @csrf

                    <div class="mb-3">
                        <label>شرح کالا</label>
                        <input type="text" name="sharh" class="form-control">

                        <small class="text-danger error-sharh"></small>
                    </div>

                    <div class="mb-3">
                        <label>سایز کالا</label>
                        <input type="number" name="size" class="form-control">

                        <small class="text-danger error-size"></small>
                    </div>

                    <div class="mb-3">
                        <label>قطر کالا</label>
                        <input type="number" name="gotr" class="form-control">

                        <small class="text-danger error-gotr"></small>
                    </div>

                    <div class="mb-3">
                        <label>وزن کالا (کیلوگرم) </label>
                        <input type="number" name="vazen" id="foolad_vazen" class="form-control">

                        <small class="text-danger error-vazen"></small>
                    </div>

                    <div class="mb-3">
                        <label> ارزش دلاری </label>
                        <input type="text" readonly  name="added" id="added" class="form-control">

                        <small class="text-danger error-added"></small>
                    </div>

                    <button type="submit" class="btn btn-success">
                        ثبت
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>
    <!-- Packing Modal -->
    <div class="modal fade" id="packingModal" tabindex="-1" aria-labelledby="packingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="packingModalLabel">افزودن پکینگ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="packing-form">
                        <input type="hidden" id="packing_id" name="id">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="product_description" class="form-label required">شرح کالا</label>
                                <input type="text" class="form-control" id="product_description"
                                    name="product_description" required>
                                <div class="error-message" id="product_description-error"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="product_grade" class="form-label required">درجه کالا</label>
                                <input type="text" class="form-control" id="product_grade" name="product_grade"
                                    required>
                                <div class="error-message" id="product_grade-error"></div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="voucher" class="form-label">حواله</label>
                                <input type="text" class="form-control" id="voucher" name="voucher">
                            </div>
                            <div class="col-md-3">
                                <label for="length" class="form-label required">طول (سانتی‌متر)</label>
                                <input type="number" class="form-control" id="length" name="length" required
                                    step="0.01">
                                <div class="error-message" id="length-error"></div>
                            </div>
                            <div class="col-md-3">
                                <label for="width" class="form-label required">عرض (سانتی‌متر)</label>
                                <input type="number" class="form-control" id="width" name="width" required
                                    step="0.01">
                                <div class="error-message" id="width-error"></div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="pallets_count" class="form-label required">تعداد پالت ها</label>
                                <input type="number" class="form-control" id="pallets_count" name="pallets_count"
                                    required>
                                <div class="error-message" id="pallets_count-error"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="cartons_per_pallet" class="form-label required">تعداد کارتن ها در هر
                                    پالت</label>
                                <input type="number" class="form-control" id="cartons_per_pallet"
                                    name="cartons_per_pallet" required>
                                <div class="error-message" id="cartons_per_pallet-error"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="tiles_per_carton" class="form-label required">تعداد کاشی در هر
                                    کارتن</label>
                                <input type="number" class="form-control" id="tiles_per_carton" name="tiles_per_carton"
                                    required>
                                <div class="error-message" id="tiles_per_carton-error"></div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="carton_weight" class="form-label required">وزن هر کارتن (کیلوگرم)</label>
                                <input type="number" step="0.01" class="form-control" id="carton_weight"
                                    name="carton_weight" required>
                                <div class="error-message" id="carton_weight-error"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="carton_area" class="form-label required">متراژ هر کارتن (متر مربع)</label>
                                <input type="number" step="0.01" class="form-control" id="carton_area"
                                    name="carton_area" required @if (Auth::user()->khas != 1 or Auth::user()->Factory()->first()->id != 82) readonly @endif>
                                <div class="error-message" id="carton_area-error"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="cartons_count" class="form-label required">کارتن ها تعداد</label>
                                <input type="number" class="form-control" id="cartons_count" name="cartons_count"
                                    required @if (Auth::user()->khas != 1 or Auth::user()->Factory()->first()->id != 82) readonly @endif>
                                <div class="error-message" id="cartons_count-error"></div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="total_area" class="form-label required">متراژ کل (متر مربع)</label>
                                <input type="number" step="0.01" class="form-control" id="total_area"
                                    name="total_area" required @if (Auth::user()->khas != 1 or Auth::user()->Factory()->first()->id != 82) readonly @endif>
                                <div class="error-message" id="total_area-error"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="dollar_value" class="form-label required">ارزش دلاری هر متر مربع</label>
                                <input type="number" step="0.01" class="form-control" id="dollar_value"
                                    name="dollar_value" required>
                                <div class="error-message" id="dollar_value-error"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="total_dollar_value" class="form-label required">مجموع ارزش دلاری</label>
                                <input type="number" step="0.01" class="form-control" id="total_dollar_value"
                                    name="total_dollar_value" required @if (Auth::user()->khas != 1 or Auth::user()->Factory()->first()->id != 82) readonly @endif>
                                <div class="error-message" id="total_dollar_value-error"></div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="net_weight" class="form-label required">وزن خالص (کیلوگرم)</label>
                                <input type="number" step="0.01" class="form-control" id="net_weight"
                                    name="net_weight" required @if (Auth::user()->khas != 1 or Auth::user()->Factory()->first()->id != 82) readonly @endif>
                                <div class="error-message" id="net_weight-error"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="gross_weight" class="form-label required">وزن ناخالص (کیلوگرم)</label>
                                <input type="number" step="0.01" class="form-control" id="gross_weight"
                                    name="gross_weight" required>
                                <div class="error-message" id="gross_weight-error"></div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="button" class="btn btn-primary" id="save-packing">ذخیره</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Driver Modal -->
    <div class="modal fade" id="driverModal" tabindex="-1" aria-labelledby="driverModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="driverModalLabel">افزودن راننده</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="driver-form">
                        <input type="hidden" id="driver_id" name="id">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="plate_number" class="form-label required">شماره ماشین</label>
                                <div class="plate-inputs">
                                    <input type="text" class="form-control" id="plate_1" name="plate_1"
                                        maxlength="2" placeholder="23" required>
                                    <span class="align-self-center">-</span>
                                    <input type="text" class="form-control" id="plate_2" name="plate_2"
                                        maxlength="3" placeholder="533" required>
                                    <select name="plate_3" id="plate_3" class="form-control w-15 text-center mx-1">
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
                                    <input type="text" class="form-control" id="plate_4" name="plate_4"
                                        maxlength="2" placeholder="71" required>
                                </div>
                                <div class="error-message" id="plate_number-error"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="transit_number" class="form-label">شماره ترانزیت</label>
                                <input type="text" class="form-control" id="transit_number" name="transit_number">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="national_code" class="form-label required">کد ملی راننده</label>
                                <input type="text" class="form-control" id="national_code" name="national_code"
                                    maxlength="10" required>
                                <div class="error-message" id="national_code-error"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="driver_name" class="form-label required">نام راننده</label>
                                <input type="text" class="form-control" id="driver_name" name="driver_name" required>
                                <div class="error-message" id="driver_name-error"></div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="driver_phone" class="form-label required">شماره موبایل</label>
                                <input type="tel" class="form-control" id="driver_phone" name="driver_phone"
                                    required>
                                <div class="error-message" id="driver_phone-error"></div>
                            </div>
                            <div class="col-md-6">
                                <label for="trailer_type" class="form-label required">نوع تریلی</label>
                                <select class="form-select" id="trailer_type" name="trailer_type" required>
                                    <option value="" selected disabled>انتخاب کنید</option>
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
                                <div class="error-message" id="trailer_type-error"></div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="driver_pallets_count" class="form-label required">تعداد پالت</label>
                                <input type="number" class="form-control" id="driver_pallets_count"
                                    name="driver_pallets_count" required>
                                <div class="error-message" id="driver_pallets_count-error"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="empty_weight" class="form-label required">وزن خالی قبض باسکول
                                    (کیلوگرم)</label>
                                <input type="number" step="0.01" class="form-control" id="empty_weight"
                                    name="empty_weight" required>
                                <div class="error-message" id="empty_weight-error"></div>
                            </div>
                            <div class="col-md-4">
                                <label for="full_weight" class="form-label required">وزن پر قبض باسکول
                                    (کیلوگرم)</label>
                                <input type="number" step="0.01" class="form-control" id="full_weight"
                                    name="full_weight" required>
                                <div class="error-message" id="full_weight-error"></div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="weight_bill" class="form-label required">آپلود قبض باسکول</label>
                                <input type="file" class="form-control" id="weight_bill" name="weight_bill" required>
                                <div class="error-message" id="weight_bill-error"></div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="button" class="btn btn-primary" id="save-driver">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <!-- Bootstrap JS -->
    <script src="https://lib.arvancloud.ir/bootstrap/5.3.0-alpha1/js/bootstrap.js"></script>

    <script>
        $(document).ready(function() {
            // Variables to store data
            let requestId = $('#request-id').val() || null;
            window.packingItems = [];
            window.driverItems = [];
            let editingPackingIndex = null;
            let editingDriverIndex = null;
            const isEditMode = $('#is-edit-mode').val() === '1';

            // تابع برای بارگذاری داده‌های موجود
            function loadExistingData() {
                if (!isEditMode || !requestId) return;
                console.log('packing before');

                // بارگذاری اطلاعات پکینگ‌ها
                $.ajax({
                    url: `/export-requests/${requestId}/packings`,
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            packingItems = response.data.map(packing => {
                                // تجزیه size به length و width
                                const sizeParts = packing.size ? packing.size.split('*') : ['',
                                    ''
                                ];
                                return {
                                    id: packing.id,
                                    product_description: packing.description || '',
                                   
                                    length: sizeParts[0] || '',
                                    width: sizeParts[1] || '',
                                    pallets_count: packing.pallet_count || '',
                                    cartons_per_pallet: packing.carton_in_pallet_count || '',
                                    tiles_per_carton: packing.tile_in_carton_count || '',
                                    carton_weight: packing.carton_weight || '',
                                    carton_area: packing.carton_sqmeter || '',
                                    cartons_count: packing.carton_count || '',
                                    
                                    dollar_value: packing.unit_price || '',
                                    total_dollar_value: packing.total_price || '',
                                    net_weight: packing.net_weight || '',
                                    
                                    voucher: packing.havale || '',
                                    @if($factory_type->type == 2)
                                    product_grade: packing.gotre || '',
                                    gross_weight: packing.vazen || '',
                                    total_area: packing.size || '',
                                    value_added: packing.value_added || '',
                                    @else
                                     product_grade: packing.grade || '',
                                     gross_weight: packing.gross_weight || '',
                                     total_area: packing.sqm_count || '',
                                     @endif

                                };
                            });
                            updatePackingTable();
                        }
                    },
                    error: function(xhr) {
                        console.error('Error loading packings:', xhr);
                    }
                });
                console.log('packing ok');
                // بارگذاری اطلاعات راننده‌ها
                $.ajax({
                    url: `/export-requests/${requestId}/drivers`,
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log('driver responsed');
                        if (response.success) {
                            driverItems = response.data.map(driver => {
                                console.log(driver);
                                return {
                                    id: driver.id,
                                    plate_number: driver.car_number || '',
                                    transit_number: driver.transit || '',
                                    national_code: driver.meli_code || '',
                                    driver_name: driver.name || '',
                                    driver_phone: driver.phone_number || '',
                                    trailer_type: driver.trailer_type || '',
                                    driver_pallets_count: driver.pallet_count || '',
                                    empty_weight: driver.null_weight || '',
                                    full_weight: driver.full_weight || ''
                                };
                            });
                            updateDriverTable();
                            // console.log(response.data);
                        }
                    },
                    error: function(xhr) {
                        console.log('driver responsed error');
                        // console.error('Error loading drivers:', xhr);
                    }
                });
            }

            // اگر در حالت ادیت هستیم، داده‌ها را بارگذاری کن
            if (isEditMode) {
                loadExistingData();
            }
            // Validation functions
            function validatePhone(phone) {
                const phoneRegex = /^09\d{9}$/;
                return phoneRegex.test(phone);
            }

            function validateNationalCode(code) {
                const codeRegex = /^\d{10}$/;
                return codeRegex.test(code);
            }

            function validateRequired(value) {
                return value && value.trim() !== '';
            }

            function validateNumber(value) {
                return !isNaN(value) && value > 0;
            }

            function showError(inputId, message) {
                $(`#${inputId}`).addClass('error');
                $(`#${inputId}-error`).text(message);
            }

            function clearError(inputId) {
                $(`#${inputId}`).removeClass('error');
                $(`#${inputId}-error`).text('');
            }

            // Packing calculation functions
            function calculateCartonArea() {
                const length = parseFloat($('#length').val()) || 0;
                const width = parseFloat($('#width').val()) || 0;
                const tilesPerCarton = parseFloat($('#tiles_per_carton').val()) || 0;

                if (length && width && tilesPerCarton) {
                    const cartonArea = (length * width * tilesPerCarton) / 10000;
                    $('#carton_area').val(cartonArea.toFixed(2));
                    calculateTotalArea();
                }
            }

            function calculateCartonsCount() {
                const palletsCount = parseFloat($('#pallets_count').val()) || 0;
                const cartonsPerPallet = parseFloat($('#cartons_per_pallet').val()) || 0;

                if (palletsCount && cartonsPerPallet) {
                    const cartonsCount = palletsCount * cartonsPerPallet;
                    $('#cartons_count').val(cartonsCount);
                    calculateTotalArea();
                    calculateNetWeight();
                }
            }

            function calculateTotalArea() {
                const cartonsCount = parseFloat($('#cartons_count').val()) || 0;
                const cartonArea = parseFloat($('#carton_area').val()) || 0;

                if (cartonsCount && cartonArea) {
                    const totalArea = cartonsCount * cartonArea;
                    $('#total_area').val(totalArea.toFixed(2));
                    calculateTotalValue();
                }
            }

            function calculateTotalValue() {
                const totalArea = parseFloat($('#total_area').val()) || 0;
                const dollarValue = parseFloat($('#dollar_value').val()) || 0;

                if (totalArea && dollarValue) {
                    const totalDollarValue = totalArea * dollarValue;
                    $('#total_dollar_value').val(totalDollarValue.toFixed(2));
                }
            }

            function calculateNetWeight() {
                const grossWeight = parseFloat($('#gross_weight').val()) || 0;
                const palletsCount = parseFloat($('#pallets_count').val()) || 0;

                if (grossWeight && palletsCount) {
                    const netWeight = grossWeight - (palletsCount * 10);
                    $('#net_weight').val(netWeight.toFixed(2));
                }
            }

            // Event listeners for packing calculations
            $('#length, #width, #tiles_per_carton').on('input', calculateCartonArea);
            $('#pallets_count, #cartons_per_pallet').on('input', calculateCartonsCount);
            $('#dollar_value').on('input', calculateTotalValue);
            $('#gross_weight, #pallets_count').on('input', calculateNetWeight);

            // Step navigation
            $('#next-to-packing').click(function() {
                let isValid = true;

                // Validate required fields
                if (!validateRequired($('#country').val())) {
                    showError('country', 'لطفا کشور را انتخاب کنید');
                    isValid = false;
                } else {
                    clearError('country');
                }

                if (!validateRequired($('#border').val())) {
                    showError('border', 'لطفا مرز را انتخاب کنید');
                    isValid = false;
                } else {
                    clearError('border');
                }

                if (!validateRequired($('#clearance_agent').val())) {
                    showError('clearance_agent', 'لطفا ترخیص کار را انتخاب کنید');
                    isValid = false;
                } else {
                    clearError('clearance_agent');
                }

                if (!validateRequired($('#receiver_name').val())) {
                    showError('receiver_name', 'لطفا نام گیرنده بیجک را وارد کنید');
                    isValid = false;
                } else {
                    clearError('receiver_name');
                }

                if (!validateRequired($('#receiver_phone').val())) {
                    showError('receiver_phone', 'لطفا تلفن گیرنده بیجک را وارد کنید');
                    isValid = false;
                } else {
                    clearError('receiver_phone');
                }

                // Validate optional phone if provided
                // if ($('#owner_phone').val() && !validatePhone($('#owner_phone').val())) {
                //     showError('owner_phone', 'شماره موبایل باید 11 رقمی و با 09 شروع شود');
                //     isValid = false;
                // } else {
                //     clearError('owner_phone');
                // }

                if (isValid) {
                    $('#next-to-packing').prop('disabled', true);
                    $('#next-to-packing-submit-text').addClass('d-none');
                    $('#next-to-packing-submit-loading').removeClass('d-none');
                    // Submit basic info via AJAX
                    const csrfToken = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        url: '/export-requests/store',
                        method: 'POST',
                        data: new FormData($('#basic-info-form')[0]),
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        success: function(response) {
                            requestId = response.data.id;
                            // Update steps
                            $('#step1').removeClass('active').addClass('completed');
                            $('#step2').addClass('active');
                            $('.step-line').first().addClass('active');

                            // Show packing section
                            $('#basic-info-section').removeClass('active');
                            $('#packing-section').addClass('active');

                            $('#next-to-packing').prop('disabled', false);
                            $('#next-to-packing-submit-text').removeClass('d-none');
                            $('#next-to-packing-submit-loading').addClass('d-none');
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطا',
                                text: 'خطا در ذخیره اطلاعات پایه'
                            });
                        }
                    });
                }
            });

            $('#back-to-basic').click(function() {
                $('#step2').removeClass('active');
                $('#step1').addClass('active');
                $('.step-line').first().removeClass('active');

                $('#packing-section').removeClass('active');
                $('#basic-info-section').addClass('active');
            });

            $('#next-to-drivers').click(function() {
                // Update steps
                $('#step2').removeClass('active').addClass('completed');
                $('#step3').addClass('active');
                $('.step-line').last().addClass('active');

                // Show driver section
                $('#packing-section').removeClass('active');
                $('#driver-section').addClass('active');
            });

            $('#back-to-packing').click(function() {
                $('#step3').removeClass('active');
                $('#step2').addClass('active');
                $('.step-line').last().removeClass('active');

                $('#driver-section').removeClass('active');
                $('#packing-section').addClass('active');
            });

            // Packing modal
            $('#add-packing-btn').click(function() {
                $('#packing-form')[0].reset();
                clearAllPackingErrors();
                editingPackingIndex = null;
                $('#packingModalLabel').text('افزودن پکینگ');
                $('#packingModal').modal('show');
            });

            $('#save-packing').click(function() {
                if (validatePackingForm()) {
                    // ایجاد FormData به صورت دستی
                    const formData = new FormData();
                    const packingId = $('#packing_id').val();

                    // اضافه کردن تمام فیلدها به صورت دستی
                    formData.append('declaration_round', $('input[name="declaration_round"]:checked')
                        .val());
                    formData.append('product_description', $('#product_description').val());
                    formData.append('product_grade', $('#product_grade').val());
                    formData.append('voucher', $('#voucher').val());
                    formData.append('length', $('#length').val());
                    formData.append('width', $('#width').val());
                    formData.append('pallets_count', $('#pallets_count').val());
                    formData.append('cartons_per_pallet', $('#cartons_per_pallet').val());
                    formData.append('tiles_per_carton', $('#tiles_per_carton').val());
                    formData.append('carton_weight', $('#carton_weight').val());
                    formData.append('carton_area', $('#carton_area').val());
                    formData.append('cartons_count', $('#cartons_count').val());
                    formData.append('total_area', $('#total_area').val());
                    formData.append('dollar_value', $('#dollar_value').val());
                    formData.append('total_dollar_value', $('#total_dollar_value').val());
                    formData.append('net_weight', $('#net_weight').val());
                    formData.append('gross_weight', $('#gross_weight').val());

                    // اضافه کردن ID اگر وجود دارد
                    if (packingId) {
                        formData.append('id', packingId);
                    }
                    // اگر requestId وجود دارد (درخواست اصلی ذخیره شده) اضافه کن
                    if (requestId) {
                        formData.append('export_request_id', requestId);
                    }

                    // نمایش لودینگ
                    $(this).prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> در حال ذخیره...'
                    );

                    if (packingId) {
                        formData.append('_method', 'PUT'); // 👈 اضافه کن
                    }
                    const method = 'POST';
                    const url = packingId ?
                        `/export-requests/packings/${packingId}` :
                        `/export-requests/packings/${requestId}`;

                    $.ajax({
                        url: url,
                        method: method,
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            // فعال کردن دکمه مجدد
                            $('#save-packing').prop('disabled', false).html('ذخیره');

                            if (response.success) {
                                const packingData = {
                                    declaration_round: $(
                                            'input[name="declaration_round"]:checked')
                                        .val(),
                                    product_description: $('#product_description').val(),
                                    product_grade: $('#product_grade').val(),
                                    voucher: $('#voucher').val(),
                                    length: $('#length').val(),
                                    width: $('#width').val(),
                                    pallets_count: $('#pallets_count').val(),
                                    cartons_per_pallet: $('#cartons_per_pallet').val(),
                                    tiles_per_carton: $('#tiles_per_carton').val(),
                                    carton_weight: $('#carton_weight').val(),
                                    carton_area: $('#carton_area').val(),
                                    cartons_count: $('#cartons_count').val(),
                                    total_area: $('#total_area').val(),
                                    dollar_value: $('#dollar_value').val(),
                                    total_dollar_value: $('#total_dollar_value').val(),
                                    net_weight: $('#net_weight').val(),
                                    gross_weight: $('#gross_weight').val(),
                                    value_added: $('#value_added').val(),
                                    id: response.data.id
                                };

                                if (packingId) {
                                    // حالت ویرایش - پیدا کردن و به‌روزرسانی آیتم موجود
                                    const index = packingItems.findIndex(item => item.id ==
                                        packingId);
                                    if (index !== -1) {
                                        packingItems[index] = {
                                            ...packingItems[index],
                                            ...packingData
                                        };
                                    }
                                } else {
                                    // حالت افزودن - اضافه کردن آیتم جدید
                                    packingItems.push(packingData);
                                }

                                // Update packing table
                                updatePackingTable();

                                // Close modal
                                $('#packingModal').modal('hide');

                                // Reset form and ID
                                $('#packing-form')[0].reset();
                                $('#packing_id').val('');

                                Swal.fire({
                                    icon: 'success',
                                    title: 'موفق',
                                    text: packingId ? 'پکینگ با موفقیت ویرایش شد' :
                                        'پکینگ با موفقیت اضافه شد',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطا',
                                    text: response.message || 'خطا در ذخیره پکینگ'
                                });
                            }
                        },
                        error: function(xhr) {
                            // فعال کردن دکمه مجدد
                            $('#save-packing').prop('disabled', false).html('ذخیره');

                            let errorMessage = 'خطا در ارتباط با سرور';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'خطا',
                                text: errorMessage
                            });
                        }
                    });
                }
            });

            // Driver modal
            $('#add-driver-btn').click(function() {
                $('#driver-form')[0].reset();
                clearAllDriverErrors();
                editingDriverIndex = null;
                $('#driverModalLabel').text('افزودن راننده');
                $('#driverModal').modal('show');
            });

            $('#save-driver').click(function() {
                if (validateDriverForm()) {
                    // ایجاد FormData به صورت دستی
                    const formData = new FormData();
                    const driverId = $('#driver_id').val();

                    // ترکیب شماره پلاک
                    const plateNumber =
                        `${$('#plate_1').val()} - ${$('#plate_2').val()} ${$('#plate_3').val()} ${$('#plate_4').val()}`;

                    // اضافه کردن تمام فیلدها به صورت دستی
                    formData.append('plate_number', plateNumber);
                    formData.append('transit_number', $('#transit_number').val());
                    formData.append('national_code', $('#national_code').val());
                    formData.append('driver_name', $('#driver_name').val());
                    formData.append('driver_phone', $('#driver_phone').val());
                    formData.append('trailer_type', $('#trailer_type').val());
                    formData.append('driver_pallets_count', $('#driver_pallets_count').val());
                    formData.append('empty_weight', $('#empty_weight').val());
                    formData.append('full_weight', $('#full_weight').val());

                    // اضافه کردن ID اگر وجود دارد
                    if (driverId) {
                        formData.append('_method', 'PUT'); // 👈 اضافه کن
                        formData.append('id', driverId);
                    }

                    // اگر requestId وجود دارد (درخواست اصلی ذخیره شده) اضافه کن
                    if (requestId) {
                        formData.append('export_request_id', requestId);
                    }

                    // اضافه کردن فایل اگر انتخاب شده
                    const weightBillFile = $('#weight_bill')[0].files[0];
                    if (weightBillFile) {
                        formData.append('weight_bill', weightBillFile);
                    }

                    // نمایش لودینگ
                    $(this).prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> در حال ذخیره...'
                    );

                    const method = 'POST';
                    const url = driverId ?
                        `/export-requests/drivers/${driverId}` :
                        `/export-requests/drivers/${requestId}`;

                    $.ajax({
                        url: url,
                        method: method,
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            // فعال کردن دکمه مجدد
                            $('#save-driver').prop('disabled', false).html('ذخیره');

                            if (response.success) {
                                const driverData = {
                                    plate_number: plateNumber,
                                    transit_number: $('#transit_number').val(),
                                    national_code: $('#national_code').val(),
                                    driver_name: $('#driver_name').val(),
                                    driver_phone: $('#driver_phone').val(),
                                    trailer_type: $('#trailer_type').val(),
                                    driver_pallets_count: $('#driver_pallets_count').val(),
                                    empty_weight: $('#empty_weight').val(),
                                    full_weight: $('#full_weight').val(),
                                    id: response.data.id
                                };

                                if (driverId) {
                                    // حالت ویرایش - پیدا کردن و به‌روزرسانی آیتم موجود
                                    const index = driverItems.findIndex(item => item.id ==
                                        driverId);
                                    if (index !== -1) {
                                        driverItems[index] = {
                                            ...driverItems[index],
                                            ...driverData
                                        };
                                    }
                                } else {
                                    // حالت افزودن - اضافه کردن آیتم جدید
                                    driverItems.push(driverData);
                                }

                                // Update driver table
                                updateDriverTable();

                                // Close modal
                                $('#driverModal').modal('hide');

                                // Reset form and ID
                                $('#driver-form')[0].reset();
                                $('#driver_id').val('');

                                Swal.fire({
                                    icon: 'success',
                                    title: 'موفق',
                                    text: driverId ? 'راننده با موفقیت ویرایش شد' :
                                        'راننده با موفقیت اضافه شد',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'خطا',
                                    text: response.message || 'خطا در ذخیره راننده'
                                });
                            }
                        },
                        error: function(xhr) {
                            // فعال کردن دکمه مجدد
                            $('#save-driver').prop('disabled', false).html('ذخیره');

                            let errorMessage = 'خطا در ارتباط با سرور';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'خطا',
                                text: errorMessage
                            });
                        }
                    });
                }
            });

            $(document).on('click', '.edit-packing', function() {
                const index = $(this).data('index');
                const packingItem = packingItems[index];

                console.log('Editing packing item:', packingItem); // برای دیباگ

                // پر کردن فرم با اطلاعات موجود
                $('#packing_id').val(packingItem.id || '');
                // تنظیم دور اظهاری

                $('#product_description').val(packingItem.product_description || '');
                $('#product_grade').val(packingItem.product_grade || '');
                $('#voucher').val(packingItem.voucher || '');
                $('#length').val(packingItem.length || '');
                $('#width').val(packingItem.width || '');
                $('#pallets_count').val(packingItem.pallets_count || '');
                $('#cartons_per_pallet').val(packingItem.cartons_per_pallet || '');
                $('#tiles_per_carton').val(packingItem.tiles_per_carton || '');
                $('#carton_weight').val(packingItem.carton_weight || '');
                $('#carton_area').val(packingItem.carton_area || '');
                $('#cartons_count').val(packingItem.cartons_count || '');
                $('#total_area').val(packingItem.total_area || '');
                $('#dollar_value').val(packingItem.dollar_value || '');
                $('#total_dollar_value').val(packingItem.total_dollar_value || '');
                $('#net_weight').val(packingItem.net_weight || '');
                $('#gross_weight').val(packingItem.gross_weight || '');

                // تغییر عنوان مودال
                $('#packingModalLabel').text(packingItem.id ? 'ویرایش پکینگ' : 'افزودن پکینگ');

                // نمایش مودال
                $('#packingModal').modal('show');
            });

            // Edit driver item
            $(document).on('click', '.edit-driver', function() {
                const index = $(this).data('index');
                const driverItem = driverItems[index];

                console.log('Editing driver item:', driverItem); // برای دیباگ

                // تنظیم ID
                $('#driver_id').val(driverItem.id || '');

                // تجزیه شماره پلاک
                if (driverItem.plate_number) {
                    const plateParts = driverItem.plate_number.split(/[\s\-]+/);
                    if (plateParts.length >= 4) {
                        $('#plate_1').val(plateParts[0] || '');
                        $('#plate_2').val(plateParts[1] || '');
                        $('#plate_3').val(plateParts[2] || '');
                        $('#plate_4').val(plateParts[3] || '');
                    }
                }

                $('#transit_number').val(driverItem.transit_number || '');
                $('#national_code').val(driverItem.national_code || '');
                $('#driver_name').val(driverItem.driver_name || '');
                $('#driver_phone').val(driverItem.driver_phone || '');
                $('#trailer_type').val(driverItem.trailer_type || '');
                $('#driver_pallets_count').val(driverItem.driver_pallets_count || '');
                $('#empty_weight').val(driverItem.empty_weight || '');
                $('#full_weight').val(driverItem.full_weight || '');

                // تغییر عنوان مودال
                $('#driverModalLabel').text(driverItem.id ? 'ویرایش راننده' : 'افزودن راننده');

                // نمایش مودال
                $('#driverModal').modal('show');
            });
            // تابع برای فعال/غیرفعال کردن دکمه‌ها
            function setLoadingState(loading) {
                if (loading) {
                    // حالت لودینگ
                    $('#submit-request').prop('disabled', true);
                    $('#submit-text').addClass('d-none');
                    $('#submit-loading').removeClass('d-none');

                    // غیرفعال کردن سایر دکمه‌های مهم
                    $('#next-to-packing, #back-to-basic, #next-to-drivers, #back-to-packing').prop('disabled',
                        true);
                } else {
                    // حالت عادی
                    $('#submit-request').prop('disabled', false);
                    $('#submit-text').removeClass('d-none');
                    $('#submit-loading').addClass('d-none');

                    // فعال کردن سایر دکمه‌ها
                    $('#next-to-packing, #back-to-basic, #next-to-drivers, #back-to-packing').prop('disabled',
                        false);
                }
            }
            // Reset forms when modal is closed
            $('#packingModal').on('hidden.bs.modal', function() {
                $('#packing-form')[0].reset();
                $('#packing_id').val('');
                $('#packingModalLabel').text('افزودن پکینگ');
            });

            $('#driverModal').on('hidden.bs.modal', function() {
                $('#driver-form')[0].reset();
                $('#driver_id').val('');
                $('#driverModalLabel').text('افزودن راننده');
            });

            // Validate packing form
            function validatePackingForm() {
                let isValid = true;

                // Validate required fields


                if (!$('input[name="declaration_round"]:checked').val()) {
                    showError('declaration_round', 'لطفا دور اظهاری را انتخاب کنید');
                    isValid = false;
                } else {
                    clearError('declaration_round');
                }

                if (!validateRequired($('#product_description').val())) {
                    showError('product_description', 'لطفا شرح کالا را وارد کنید');
                    isValid = false;
                } else {
                    clearError('product_description');
                }

                if (!validateRequired($('#product_grade').val())) {
                    showError('product_grade', 'لطفا درجه کالا را وارد کنید');
                    isValid = false;
                } else {
                    clearError('product_grade');
                }

                if (!validateRequired($('#length').val()) || !validateNumber($('#length').val())) {
                    showError('length', 'لطفا طول را به درستی وارد کنید');
                    isValid = false;
                } else {
                    clearError('length');
                }

                if (!validateRequired($('#width').val()) || !validateNumber($('#width').val())) {
                    showError('width', 'لطفا عرض را به درستی وارد کنید');
                    isValid = false;
                } else {
                    clearError('width');
                }

                if (!validateRequired($('#pallets_count').val()) || !validateNumber($('#pallets_count').val())) {
                    showError('pallets_count', 'لطفا تعداد پالت ها را به درستی وارد کنید');
                    isValid = false;
                } else {
                    clearError('pallets_count');
                }

                if (!validateRequired($('#cartons_per_pallet').val()) || !validateNumber($('#cartons_per_pallet')
                        .val())) {
                    showError('cartons_per_pallet', 'لطفا تعداد کارتن ها در هر پالت را به درستی وارد کنید');
                    isValid = false;
                } else {
                    clearError('cartons_per_pallet');
                }

                if (!validateRequired($('#tiles_per_carton').val()) || !validateNumber($('#tiles_per_carton')
                        .val())) {
                    showError('tiles_per_carton', 'لطفا تعداد کاشی در هر کارتن را به درستی وارد کنید');
                    isValid = false;
                } else {
                    clearError('tiles_per_carton');
                }

                if (!validateRequired($('#carton_weight').val()) || !validateNumber($('#carton_weight').val())) {
                    showError('carton_weight', 'لطفا وزن هر کارتن را به درستی وارد کنید');
                    isValid = false;
                } else {
                    clearError('carton_weight');
                }

                if (!validateRequired($('#dollar_value').val()) || !validateNumber($('#dollar_value').val())) {
                    showError('dollar_value', 'لطفا ارزش دلاری را به درستی وارد کنید');
                    isValid = false;
                } else {
                    clearError('dollar_value');
                }

                if (!validateRequired($('#gross_weight').val()) || !validateNumber($('#gross_weight').val())) {
                    showError('gross_weight', 'لطفا وزن ناخالص را به درستی وارد کنید');
                    isValid = false;
                } else {
                    clearError('gross_weight');
                }

                return isValid;
            }

            // Validate driver form
            function validateDriverForm() {
                let isValid = true;

                // Validate plate number parts
                if (!validateRequired($('#plate_1').val()) || $('#plate_1').val().length !== 2) {
                    showError('plate_number', 'لطفا بخش اول پلاک را به درستی وارد کنید (2 رقم)');
                    isValid = false;
                } else if (!validateRequired($('#plate_2').val()) || $('#plate_2').val().length !== 3) {
                    showError('plate_number', 'لطفا بخش دوم پلاک را به درستی وارد کنید (3 رقم)');
                    isValid = false;
                } else if (!validateRequired($('#plate_3').val()) || $('#plate_3').val().length !== 1) {
                    showError('plate_number', 'لطفا بخش سوم پلاک را به درستی وارد کنید (1 حرف)');
                    isValid = false;
                } else if (!validateRequired($('#plate_4').val()) || $('#plate_4').val().length !== 2) {
                    showError('plate_number', 'لطفا بخش چهارم پلاک را به درستی وارد کنید (2 رقم)');
                    isValid = false;
                } else {
                    clearError('plate_number');
                }

                if (!validateRequired($('#national_code').val()) || !validateNationalCode($('#national_code')
                        .val())) {
                    showError('national_code', 'کد ملی باید 10 رقمی باشد');
                    isValid = false;
                } else {
                    clearError('national_code');
                }

                if (!validateRequired($('#driver_name').val())) {
                    showError('driver_name', 'لطفا نام راننده را وارد کنید');
                    isValid = false;
                } else {
                    clearError('driver_name');
                }

                if (!validateRequired($('#driver_phone').val()) || !validatePhone($('#driver_phone').val())) {
                    showError('driver_phone', 'شماره موبایل باید 11 رقمی و با 09 شروع شود');
                    isValid = false;
                } else {
                    clearError('driver_phone');
                }

                if (!validateRequired($('#trailer_type').val())) {
                    showError('trailer_type', 'لطفا نوع تریلی را انتخاب کنید');
                    isValid = false;
                } else {
                    clearError('trailer_type');
                }

                if (!validateRequired($('#driver_pallets_count').val()) || !validateNumber($(
                        '#driver_pallets_count').val())) {
                    showError('driver_pallets_count', 'لطفا تعداد پالت را به درستی وارد کنید');
                    isValid = false;
                } else {
                    clearError('driver_pallets_count');
                }

                if (!validateRequired($('#empty_weight').val()) || !validateNumber($('#empty_weight').val())) {
                    showError('empty_weight', 'لطفا وزن خالی را به درستی وارد کنید');
                    isValid = false;
                } else {
                    clearError('empty_weight');
                }

                if (!validateRequired($('#full_weight').val()) || !validateNumber($('#full_weight').val())) {
                    showError('full_weight', 'لطفا وزن پر را به درستی وارد کنید');
                    isValid = false;
                } else {
                    clearError('full_weight');
                }

                if (!$('#weight_bill')[0].files.length) {
                    showError('weight_bill', 'لطفا قبض باسکول را آپلود کنید');
                    isValid = false;
                } else {
                    clearError('weight_bill');
                }

                return isValid;
            }

            // Clear all packing form errors
            function clearAllPackingErrors() {
                const fields = [
                    'product_description',
                    'product_grade', 'length', 'width', 'pallets_count',
                    'cartons_per_pallet', 'tiles_per_carton', 'carton_weight',
                    'dollar_value', 'gross_weight'
                ];

                fields.forEach(field => clearError(field));
            }

            // Clear all driver form errors
            function clearAllDriverErrors() {
                const fields = [
                    'plate_number', 'national_code', 'driver_name', 'driver_phone',
                    'trailer_type', 'driver_pallets_count', 'empty_weight',
                    'full_weight', 'weight_bill'
                ];

                fields.forEach(field => clearError(field));
            }

            // Update packing table
            function updatePackingTable() {

                const tableBody = $('#packing-table-body');
                tableBody.empty();

                let totalGotre = 0;
                let totalSize = 0;
                let totalVazen = 0;
                let totalPallets = 0;
                let totalValue = 0;
                let totalAdded = 0;

                const factoryType = Number(@json($factory_type->type ?? 1));

                packingItems.forEach((item, index) => {
                
                    const pallets = parseInt(item.pallets_count) || 0;
                    const size = parseFloat(item.total_area) || 0;
                    const vazen = parseFloat(item.gross_weight) || 0;
                    const gotre = parseFloat(item.product_grade) || 0;
                    const value = parseFloat(item.total_dollar_value) || 0;
                    const valueAdded = parseFloat(item.value_added) || 0;
                
                    // ===== جمع‌ها (همیشه یکی) =====
                    totalPallets += pallets;
                    totalSize += size;
                    totalVazen += vazen;
                    totalGotre += gotre;
                    totalValue += value;
                    totalAdded += valueAdded;
                
                    // ===== ردیف جدول =====
                    let row = '';
                
                    if (factoryType == 2) {
                    
                        row = `
                            <tr>
                                <td>${item.product_description || '-'}</td>
                                <td>${gotre}</td>
                                <td>${size}</td>
                                <td>${vazen}</td>
                                <td>${item.value_added || '-'}</td>
                                <td>
                                    <button class="btn btn-sm btn-danger delete-packing" data-index="${index}">
                                        حذف
                                    </button>
                                </td>
                            </tr>
                        `;
                        
                    } else {
                    
                        row = `
                            <tr>
                                <td>${item.product_description || '-'}</td>
                                <td>${gotre}</td>
                                <td>${pallets}</td>
                                <td>${size}</td>
                                <td>${value}</td>
                                <td>${vazen}</td>
                                <td>
                                    <button class="btn btn-warning edit-packing" data-index="${index}">
                                        ویرایش
                                    </button>
                                
                                    <button class="btn btn-danger delete-packing" data-index="${index}" data-packing-id="${item.id}">
                                        حذف
                                    </button>
                                </td>
                            </tr>
                        `;
                    }
                
                    tableBody.append(row);
                });

                // ===== نمایش جمع‌ها (فقط یکی از دو حالت) =====
                if (factoryType == 2) {
                    $('#total-vazen').text(totalVazen.toFixed(2));
                    $('#total-added').text(totalAdded.toFixed(2));
                    console.log(totalAdded)
                
                } else {
                
                    $('#total-pallets').text(totalPallets);
                    $('#total-area').text(totalSize.toFixed(2));
                    $('#total-value').text(totalValue.toFixed(2));
                    $('#total-weight').text(totalVazen.toFixed(2));
                }
            }

            // Update driver table
            function updateDriverTable() {
                const tableBody = $('#driver-table-body');
                tableBody.empty();

                let totalPallets = 0;

                driverItems.forEach((item, index) => {
                    totalPallets += parseInt(item.driver_pallets_count) || 0;

                    const row = `
                        <tr>
                            <td>${item.plate_number}</td>
                            <td>${item.driver_name}</td>
                            <td>${item.national_code}</td>
                            <td>${item.trailer_type}</td>
                            <td>${item.driver_pallets_count}</td>
                            <td>
                                <button class="btn btn-warning edit-driver" data-index="${index}" title="ویرایش">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-danger delete-driver" data-index="${index}" data-driver-id="${item.id || 'new-' + index}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                    tableBody.append(row);
                });

                // Update totals
                $('#total-driver-pallets').text(totalPallets);
            }

            // Delete packing item
            $(document).on('click', '.delete-packing', function() {
                const index = $(this).data('index');
                const packingId = $(this).data('packing-id');
                const packingItem = packingItems[index];

                Swal.fire({
                    title: 'آیا مطمئن هستید؟',
                    text: "این عمل قابل بازگشت نیست!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'بله، حذف کن!',
                    cancelButtonText: 'لغو'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // اگر پکینگ در دیتابیس ذخیره شده (دارای ID است)
                        if (packingId) {
                            $.ajax({
                                url: `/export-requests/packings/delete/${packingId}`,
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                success: function(response) {
                                    if (response.success) {
                                        // حذف از آرایه محلی
                                        packingItems.splice(index, 1);
                                        updatePackingTable();

                                        Swal.fire(
                                            'حذف شد!',
                                            response.message,
                                            'success'
                                        );
                                    } else {
                                        Swal.fire(
                                            'خطا!',
                                            response.message,
                                            'error'
                                        );
                                    }
                                },
                                error: function(xhr) {
                                    Swal.fire(
                                        'خطا!',
                                        'خطا در حذف پکینگ',
                                        'error'
                                    );
                                }
                            });
                        } else {
                            // اگر پکینگ هنوز در دیتابیس ذخیره نشده (جدید است)
                            packingItems.splice(index, 1);
                            updatePackingTable();

                            Swal.fire(
                                'حذف شد!',
                                'پکینگ با موفقیت حذف شد.',
                                'success'
                            );
                        }
                    }
                });
            });

            // Delete driver item
            $(document).on('click', '.delete-driver', function() {
                const index = $(this).data('index');
                const driverId = $(this).data('driver-id');
                const driverItem = driverItems[index];

                Swal.fire({
                    title: 'آیا مطمئن هستید؟',
                    text: "این عمل قابل بازگشت نیست!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'بله، حذف کن!',
                    cancelButtonText: 'لغو'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // اگر راننده در دیتابیس ذخیره شده (دارای ID است)
                        if (driverId) {
                            $.ajax({
                                url: `/export-requests/drivers/delete/${driverId}`,
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                success: function(response) {
                                    if (response.success) {
                                        // حذف از آرایه محلی
                                        driverItems.splice(index, 1);
                                        updateDriverTable();

                                        Swal.fire(
                                            'حذف شد!',
                                            response.message,
                                            'success'
                                        );
                                    } else {
                                        Swal.fire(
                                            'خطا!',
                                            response.message,
                                            'error'
                                        );
                                    }
                                },
                                error: function(xhr) {
                                    Swal.fire(
                                        'خطا!',
                                        'خطا در حذف راننده',
                                        'error'
                                    );
                                }
                            });
                        } else {
                            // اگر راننده هنوز در دیتابیس ذخیره نشده (جدید است)
                            driverItems.splice(index, 1);
                            updateDriverTable();

                            Swal.fire(
                                'حذف شد!',
                                'راننده با موفقیت حذف شد.',
                                'success'
                            );
                        }
                    }
                });
            });

            // Submit request
            $('#submit-request').click(function() {
                if (packingItems.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'هشدار',
                        text: 'لطفا حداقل یک پکینگ اضافه کنید'
                    });
                    return;
                }

                if (driverItems.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'هشدار',
                        text: 'لطفا حداقل یک راننده اضافه کنید'
                    });
                    return;
                }
                // setLoadingState(true);

                // جمع‌آوری تمام داده‌ها
                // ایجاد FormData
                const formData = new FormData();

                // اضافه کردن اطلاعات پایه
                formData.append('country', $('#country').val());
                formData.append('border', $('#border').val());
                formData.append('clearance_agent', $('#clearance_agent').val());
                formData.append('receiver_name', $('#receiver_name').val());
                formData.append('receiver_phone', $('#receiver_phone').val());
                formData.append('owner_name', $('#owner_name').val() || '');
                formData.append('owner_phone', $('#owner_phone').val() || '');

                // اضافه کردن فایل فاکتور
                const invoiceFile = $('#invoice_file')[0].files[0];
                if (invoiceFile) {
                    formData.append('factor_upload', invoiceFile);
                }

                // اضافه کردن مقادیر بولین

                formData.append('show_clearance_name', $('#show_clearance_name').is(':checked') ? 1 : 0);
                formData.append('sms_clearance', $('#sms_clearance').is(':checked') ? 1 : 0);
                formData.append('sms_driver', $('#sms_driver').is(':checked') ? 1 : 0);

                // اضافه کردن پکینگ‌ها به صورت JSON
                formData.append('packingItems', JSON.stringify(packingItems));

                // اضافه کردن رانندگان به صورت JSON (بدون فایل)
                const driverItemsWithoutFiles = driverItems.map(driver => {
                    const {
                        weight_bill,
                        ...driverWithoutFile
                    } = driver;
                    return driverWithoutFile;
                });
                formData.append('driverItems', JSON.stringify(driverItemsWithoutFiles));

                // اضافه کردن فایل‌های قبض باسکول به صورت جداگانه
                driverItems.forEach((driver, index) => {
                    if (driver.weight_bill) { // فرض می‌کنیم فایل در این فیلد ذخیره شده
                        formData.append(`weight_bill_${index}`, driver.weight_bill);
                        formData.append(`weight_bill_driver_index_${index}`, index);
                    }
                });

                // اضافه کردن CSRF token
                // const csrfToken = $('meta[name="csrf-token"]').attr('content');

                // // ارسال درخواست
                // $.ajax({
                //     url: '/export-requests',
                //     method: 'POST',
                //     data: formData,
                //     processData: false,
                //     contentType: false,
                //     headers: {
                //         'X-CSRF-TOKEN': csrfToken
                //     },
                //     success: function(response) {
                //         if (response.success) {
                //             Swal.fire({
                //                 icon: 'success',
                //                 title: 'موفق',
                //                 text: response.message
                //             }).then(() => {
                //                 window.location.href = '/request/list/NotVerified';
                //             });
                //         } else {
                //             Swal.fire({
                //                 icon: 'error',
                //                 title: 'خطا',
                //                 text: response.message
                //             });
                //         }
                //     },
                //     error: function(xhr) {
                //         // setLoadingState(false);
                //         let errorMessage = 'خطا در ارسال درخواست';
                //         if (xhr.responseJSON && xhr.responseJSON.message) {
                //             errorMessage = xhr.responseJSON.message;
                //         }
                //         Swal.fire({
                //             icon: 'error',
                //             title: 'خطا',
                //             text: errorMessage
                //         });
                //     }
                // });
            });

            // Auto-tab for plate number inputs
            $('.plate-inputs input').on('input', function() {
                const maxLength = parseInt($(this).attr('maxlength'));
                const currentLength = $(this).val().length;

                if (currentLength >= maxLength) {
                    const $next = $(this).nextAll('input').first();
                    if ($next.length) {
                        $next.focus();
                    }
                }
            });
        });
    </script>

  <script>

$('#packingForm').submit(function (e) {

    e.preventDefault();

    $('.text-danger').text('');

    let requestId = $('#request-id').val();

    $.ajax({
        url: "{{ route('packing.store') }}",
        type: "POST",
        data: {
            ...$(this).serializeArray().reduce(function (obj, item) {
                obj[item.name] = item.value;
                return obj;
            }, {}),

            export_request_id: requestId
        },

        success: function (response) {

            let item = response.data;

            packingItems.push({
                id: item.id,
                product_description: item.description,
                product_grade: item.gotre,
                total_area: item.size,
                gross_weight: item.vazen,
                value_added: item.value_added
            });

            $('#packing-table-body').append(`
                <tr>
                    <td>${item.description}</td>
                    <td class="gotr-item">${item.gotre}</td>
                    <td class="size-item">${item.size}</td>
                    <td class="vazen-item">${item.vazen}</td>
                    <td class="added-item">${item.value_added}</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-row">
                            حذف
                        </button>
                    </td>
                </tr>
            `);

            calculateTotals();

            $('#packingForm')[0].reset();

            $('#packingModalFoolad').modal('hide');

            // ✅ SweetAlert2
            Swal.fire({
                icon: 'success',
                title: 'موفق',
                text: 'پکینگ با موفقیت اضافه شد',
                timer: 2000,
                showConfirmButton: false
            });

        },

        error: function (xhr) {

            console.log(xhr.responseJSON);

            $('.text-danger').text('');

            if (xhr.status === 422) {

                let errors = xhr.responseJSON.errors;

                if (errors.sharh) $('.error-sharh').text(errors.sharh[0]);
                if (errors.size) $('.error-size').text(errors.size[0]);
                if (errors.gotr) $('.error-gotr').text(errors.gotr[0]);
                if (errors.vazen) $('.error-vazen').text(errors.vazen[0]);
                if (errors.value_added) $('.error-added').text(errors.value_added[0]);

            } else {

                Swal.fire({
                    icon: 'error',
                    title: 'خطا',
                    text: 'خطایی در ثبت اطلاعات رخ داده'
                });

            }

        }

    });

});

function calculateTotals() {

    // let totalGotr = 0;
    // let totalSize = 0;
    let totalVazen = 0;
    let totalAdded = 0;

    // $('.gotr-item').each(function () {
    //     totalGotr += parseFloat($(this).text()) || 0;
    // });

    // $('.size-item').each(function () {
    //     totalSize += parseFloat($(this).text()) || 0;
    // });

    $('.vazen-item').each(function () {
        totalVazen += parseFloat($(this).text()) || 0;
    });

    $('.added-item').each(function () {
        totalAdded += parseFloat($(this).text()) || 0;
    });

    // $('#total-gotre').text(totalGotr);
    // $('#total-size').text(totalSize);
    $('#total-vazen').text(totalVazen);
    $('#total-added').text(totalAdded);
}

$(document).on('click', '.remove-row', function () {

    $(this).closest('tr').remove();

    calculateTotals();

});

</script>

<script>
    let inputVazen = document.querySelector('#foolad_vazen');
    let inputAdded = document.querySelector('#added');

    inputVazen.addEventListener('change' , function(e){
        price = ((e.target.value) / 1000) * 419;
       inputAdded.value = `${price.toFixed(2)} `
       console.log(inputAdded.value)
    })
</script>
@endsection
