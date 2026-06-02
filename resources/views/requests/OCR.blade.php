<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت درخواست جدید</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .step {
            display: none;
        }

        .step.active {
            display: block;
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-outline-primary {
            color: #0d6efd;
            border-color: #0d6efd;
        }

        .btn-outline-primary:hover {
            background-color: #0d6efd;
            color: white;
        }

        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }

        .step-indicator::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #dee2e6;
            z-index: 1;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .step-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #dee2e6;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 5px;
            color: #6c757d;
            font-weight: bold;
        }

        .step-item.active .step-circle {
            background-color: #0d6efd;
            color: white;
        }

        .step-label {
            font-size: 0.875rem;
            color: #6c757d;
        }

        .step-item.active .step-label {
            color: #0d6efd;
            font-weight: bold;
        }

        .dynamic-section {
            border: 1px dashed #dee2e6;
            border-radius: 0.375rem;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f8f9fa;
        }

        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 0.375rem;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background-color: #f8f9fa;
        }

        .upload-area:hover,
        .upload-area.dragover {
            border-color: #0d6efd;
            background-color: #e9ecef;
        }

        .upload-area i {
            font-size: 48px;
            color: #6c757d;
            margin-bottom: 10px;
        }

        .hidden {
            display: none;
        }

        .form-section-title {
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-weight: 600;
            color: #495057;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.25rem;
            font-size: 0.875em;
            color: #dc3545;
        }

        .was-validated .form-control:invalid~.invalid-feedback,
        .form-control.is-invalid~.invalid-feedback {
            display: block;
        }

        .calculation-field {
            background-color: #e9ecef;
        }

        .plate-number-container {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .plate-number-separator {
            font-weight: bold;
            color: #6c757d;
        }

        .plate-number-input {
            text-align: center;
        }

        .plate-letter-select {
            min-width: 70px;
        }
    </style>
</head>

<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <h1>{{ $error }}</h1>
                @endforeach
            @endif
            <div class="col-lg-10">
                <form id="requestForm" method="POST" enctype="multipart/form-data"
                    action="{{ route('request.store') }}">
                    @csrf
                    <input type="hidden" name="status" value="-1">
                    <input type="hidden" name="is_yazd" value="1">
                    <input type="hidden" name="is_plomp" value="0">
                    <input type="hidden" name="type" value="1">
                    <input type="hidden" name="pack_count" value="1">
                    <input type="hidden" name="rider_count" value="1">

                    <div class="card">
                        <div class="card-header text-center">
                            <h4 class="mb-0">ثبت درخواست جدید</h4>
                        </div>
                        <div class="card-body">
                            <!-- Step Indicator -->
                            <div class="step-indicator">
                                <div class="step-item active" data-step="1">
                                    <div class="step-circle">1</div>
                                    <div class="step-label">اطلاعات پکینگ‌ها</div>
                                </div>
                                <div class="step-item" data-step="2">
                                    <div class="step-circle">2</div>
                                    <div class="step-label">رانندگان</div>
                                </div>
                                <div class="step-item" data-step="3">
                                    <div class="step-circle">3</div>
                                    <div class="step-label">اطلاعات تکمیلی</div>
                                </div>
                            </div>

                            <!-- Upload Section for Packing -->
                            <div class="card mb-4" id="packingUploadSection">
                                <div class="card-header">
                                    <h5 class="mb-0">آپلود تصویر نامه (برای اطلاعات پکینگ)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="upload-area" id="uploadAreaPacking">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                        <p>برای آپلود تصویر نامه اینجا کلیک کنید یا فایل را اینجا رها کنید</p>
                                        <input type="file" id="fileInputPacking" class="hidden" accept="image/*">
                                    </div>
                                    <div id="uploadResultPacking" class="mt-3"></div>
                                </div>
                            </div>

                            <!-- Step 1: Packing Information -->
                            <div class="step active" id="step1">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">اطلاعات پکینگ‌ها</h5>
                                        <button type="button" class="btn btn-sm btn-outline-primary" id="addPacking">
                                            <i class="bi bi-plus-circle"></i> افزودن پکینگ
                                        </button>
                                    </div>
                                    <div class="card-body" id="packingContainer">
                                        <!-- Packing items will be added here dynamically -->
                                    </div>
                                </div>
                                <div class="text-end mt-3">
                                    <button type="button" class="btn btn-primary" id="nextToStep2">مرحله بعد</button>
                                </div>
                            </div>

                            <!-- Upload Section for Drivers -->
                            <div class="card mb-4" id="driverUploadSection" style="display: none;">
                                <div class="card-header">
                                    <h5 class="mb-0">آپلود تصویر مدارک راننده</h5>
                                </div>
                                <div class="card-body">
                                    <div class="upload-area" id="uploadAreaDriver">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                        <p>برای آپلود تصویر مدارک راننده اینجا کلیک کنید یا فایل را اینجا رها کنید</p>
                                        <input type="file" id="fileInputDriver" class="hidden" accept="image/*">
                                    </div>
                                    <div id="uploadResultDriver" class="mt-3"></div>
                                </div>
                            </div>

                            <!-- Step 2: Drivers Information -->
                            <div class="step" id="step2">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">اطلاعات رانندگان</h5>
                                        <button type="button" class="btn btn-sm btn-outline-primary" id="addDriver">
                                            <i class="bi bi-plus-circle"></i> افزودن راننده
                                        </button>
                                    </div>
                                    <div class="card-body" id="driverContainer">
                                        <!-- Driver items will be added here dynamically -->
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mt-3">
                                    <button type="button" class="btn btn-outline-secondary" id="backToStep1">مرحله
                                        قبل</button>
                                    <button type="button" class="btn btn-primary" id="nextToStep3">مرحله
                                        بعد</button>
                                </div>
                            </div>

                            <!-- Step 3: Additional Information -->
                            <div class="step" id="step3">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">اطلاعات تکمیلی</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox"
                                                        name="driver_call" id="sms_to_driver" value="on">
                                                    <label class="form-check-label" for="sms_to_driver">به راننده
                                                        پیامک شود؟</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="show_clearing_agent" name="show_clearing_agent">
                                                    <label class="form-check-label" for="show_clearing_agent">نام
                                                        ترخیص کار در پکینگ بیاید؟</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="sms_to_clearing_agent" name="sms_to_clearing_agent">
                                                    <label class="form-check-label" for="sms_to_clearing_agent">به
                                                        ترخیص کار پیامک شود؟</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- کشور، مرز و ترخیص کار -->
                                        <div class="row mb-3">
                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <label class="form-control-label">کشور<span
                                                            class='text-danger'>*</span></label>
                                                    <select onchange="countrySelect()" name="country" id="country"
                                                        class="form-control" required>
                                                        <option selected value="">کشور را مشخص کنید</option>
                                                        @foreach ($countries as $country)
                                                            <option value="{{ $country->id }}">{{ $country->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('country')
                                                        <p class="text-danger">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <label class="form-control-label">مرز<span
                                                            class='text-danger'>*</span></label>
                                                    <select onchange="borderselect()" name="border" id="border"
                                                        class="form-control" required>
                                                        <option value="" selected>مرز را مشخص کنید</option>
                                                    </select>
                                                    @error('border')
                                                        <p class="text-danger">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-4">
                                                <div class="form-group">
                                                    <label class="form-control-label">نام ترخیص کار<span
                                                            class='text-danger'>*</span></label>
                                                    <select class="form-control" name="tarkhis_id" id="tarkhis_id"
                                                        required>
                                                        <option value="" selected>ترخیص کار را مشخص کنید</option>
                                                        <option value="addMore">...افزودن بیشتر</option>
                                                    </select>
                                                    @error('tarkhis_id')
                                                        <p class="text-danger">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="invoice" class="form-label">آپلود فاکتور</label>
                                                <input type="file" class="form-control" id="invoice"
                                                    name="factor_upload">
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="owner_name" class="form-label">نام و نام خانوادگی صاحب
                                                    کالا</label>
                                                <input type="text" class="form-control" id="owner_name"
                                                    name="requester_name">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="owner_phone" class="form-label">موبایل صاحب کالا</label>
                                                <input type="text" class="form-control" id="owner_phone"
                                                    name="requester_mobile">
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="receiver_name" class="form-label">نام و نام خانوادگی
                                                    گیرنده بیجک *</label>
                                                <input type="text" class="form-control" id="receiver_name"
                                                    name="requester_rec_name" required>
                                                <div class="invalid-feedback">لطفاً نام گیرنده را وارد کنید</div>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="receiver_phone" class="form-label">تلفن گیرنده بیجک
                                                    *</label>
                                                <input type="text" class="form-control" id="receiver_phone"
                                                    name="requester_rec_mobile" required>
                                                <div class="invalid-feedback">لطفاً تلفن گیرنده را وارد کنید</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mt-3">
                                    <button type="button" class="btn btn-outline-secondary" id="backToStep2">مرحله
                                        قبل</button>
                                    <button type="submit" class="btn btn-success" id="submitRequest">ثبت
                                        درخواست</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Packing Template (Hidden) -->
    <template id="packingTemplate">
        <div class="dynamic-section packing-item">
            <input type="hidden" class="packing-index">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">شرح کالا *</label>
                    <input type="text" class="form-control packing-desc" name="packing[][desc]" required>
                    <div class="invalid-feedback">لطفاً شرح کالا را وارد کنید</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">درجه کالا *</label>
                    <input type="text" class="form-control packing-grade" name="packing[][grade]" required>
                    <div class="invalid-feedback">لطفاً درجه کالا را وارد کنید</div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">حواله</label>
                    <input type="text" class="form-control packing-havale" name="packing[][havale]">
                </div>
                <div class="col-md-3">
                    <label class="form-label">طول (سانتی‌متر) *</label>
                    <input type="number" class="form-control packing-height" name="packing[][height]" required
                        oninput="metrajharcrton(this)">
                    <div class="invalid-feedback">لطفاً طول را وارد کنید</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">عرض (سانتی‌متر) *</label>
                    <input type="number" class="form-control packing-width" name="packing[][width]" required
                        oninput="metrajharcrton(this)">
                    <div class="invalid-feedback">لطفاً عرض را وارد کنید</div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">تعداد پالت‌ها *</label>
                    <input type="number" class="form-control packing-qtyofpallet" name="packing[][qtyofpallet]"
                        required oninput="tedadcarton(this); changeVazn(this)">
                    <div class="invalid-feedback">لطفاً تعداد پالت‌ها را وارد کنید</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">تعداد کارتن در هر پالت *</label>
                    <input type="number" class="form-control packing-qtyofcartons" name="packing[][qtyofcartons]"
                        required oninput="tedadcarton(this)">
                    <div class="invalid-feedback">لطفاً تعداد کارتن در هر پالت را وارد کنید</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">تعداد کاشی در هر کارتن *</label>
                    <input type="number" class="form-control packing-qtyoftiles" name="packing[][qtyoftiles]"
                        required oninput="metrajharcrton(this)">
                    <div class="invalid-feedback">لطفاً تعداد کاشی در هر کارتن را وارد کنید</div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">وزن هر کارتن (کیلوگرم) *</label>
                    <input type="number" class="form-control packing-weightofcarton"
                        name="packing[][weightofcarton]" step="0.01" required>
                    <div class="invalid-feedback">لطفاً وزن هر کارتن را وارد کنید</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">متراژ هر کارتن (متر مربع) *</label>
                    <input type="number" class="form-control packing-sqmeterincarton calculation-field"
                        name="packing[][sqmeterincarton]" step="0.01" required readonly>
                    <div class="invalid-feedback">لطفاً متراژ هر کارتن را وارد کنید</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">کارتن‌ها تعداد *</label>
                    <input type="number" class="form-control packing-cartons calculation-field"
                        name="packing[][cartons]" required readonly>
                    <div class="invalid-feedback">لطفاً تعداد کارتن‌ها را وارد کنید</div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">متراژ کل (متر مربع) *</label>
                    <input type="number" class="form-control packing-qtysqm calculation-field"
                        name="packing[][qtysqm]" step="0.01" required readonly>
                    <div class="invalid-feedback">لطفاً متراژ کل را وارد کنید</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">ارزش دلاری *</label>
                    <input type="number" class="form-control packing-unitprice" name="packing[][unitprice]"
                        step="0.01" required oninput="arzesh(this)">
                    <div class="invalid-feedback">لطفاً ارزش دلاری را وارد کنید</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">مجموع ارزش دلاری *</label>
                    <input type="number" class="form-control packing-totalprice calculation-field"
                        name="packing[][totalprice]" step="0.01" required readonly>
                    <div class="invalid-feedback">لطفاً مجموع ارزش دلاری را وارد کنید</div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">وزن خالص (کیلوگرم) *</label>
                    <input type="number" class="form-control packing-netweight calculation-field"
                        name="packing[][netweight]" step="0.01" required readonly>
                    <div class="invalid-feedback">لطفاً وزن خالص را وارد کنید</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">وزن ناخالص (کیلوگرم) *</label>
                    <input type="number" class="form-control packing-grossweight" name="packing[][grossweight]"
                        step="0.01" required oninput="changeVazn(this)">
                    <div class="invalid-feedback">لطفاً وزن ناخالص را وارد کنید</div>
                </div>
            </div>
            <div class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger remove-packing">
                    <i class="bi bi-trash"></i> حذف این پکینگ
                </button>
            </div>
        </div>
    </template>

    <!-- Driver Template (Hidden) -->
    <template id="driverTemplate">
        <div class="dynamic-section driver-item">
            <div class="row mb-3">
                <div class="col-md-12">
                    <label class="form-label">شماره ماشین *</label>
                    <div class="plate-number-container">
                        <input type="text" class="form-control plate-number-input plate-part4"
                            name="rider[][carnum4]" maxlength="2" placeholder="XX" required style="width: 60px;">
                        <span class="plate-number-separator">-</span>
                        <input type="text" class="form-control plate-number-input plate-part3"
                            name="rider[][carnum3]" maxlength="3" placeholder="XXX" required style="width: 80px;">
                        <span class="plate-number-separator"></span>
                        <select class="form-select plate-letter-select plate-part2" name="rider[][carnum2]" required
                            style="width: 80px;">
                            <option value="">حرف</option>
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
                            <option value="ر">ر</option>
                            <option value="ز">ز</option>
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
                        <span class="plate-number-separator"></span>
                        <input type="text" class="form-control plate-number-input plate-part1"
                            name="rider[][carnum1]" maxlength="2" placeholder="XX" required style="width: 60px;">
                    </div>
                    <div class="invalid-feedback">لطفاً شماره ماشین را کامل وارد کنید</div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">شماره ترانزیت</label>
                    <input type="text" class="form-control driver-transit" name="rider[][transit]">
                </div>
                <div class="col-md-6">
                    <label class="form-label">کد ملی راننده *</label>
                    <input type="text" class="form-control driver-code" name="rider[][code]" required>
                    <div class="invalid-feedback">لطفاً کد ملی راننده را وارد کنید</div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">نام راننده *</label>
                    <input type="text" class="form-control driver-name" name="rider[][name]" required>
                    <div class="invalid-feedback">لطفاً نام راننده را وارد کنید</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">شماره موبایل *</label>
                    <input type="text" class="form-control driver-mobile" name="rider[][mobile]" required>
                    <div class="invalid-feedback">لطفاً شماره موبایل را وارد کنید</div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">نوع تریلی *</label>
                    <select class="form-select driver-typecar" name="rider[][typecar]" required>
                        <option value="" disabled selected>نوع تریلی را مشخص کنید</option>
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
                    <div class="invalid-feedback">لطفاً نوع تریلی را انتخاب کنید</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">تعداد پالت *</label>
                    <input type="number" class="form-control driver-qtyofpallet" name="rider[][qtyofpallet]"
                        required>
                    <div class="invalid-feedback">لطفاً تعداد پالت را وارد کنید</div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">وزن خالی قبض باسکول *</label>
                    <input type="number" class="form-control driver-baskolnullweight"
                        name="rider[][baskolnullweight]" step="0.01" required>
                    <div class="invalid-feedback">لطفاً وزن خالی را وارد کنید</div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">وزن پر قبض باسکول *</label>
                    <input type="number" class="form-control driver-baskolfullweight"
                        name="rider[][baskolfullweight]" step="0.01" required>
                    <div class="invalid-feedback">لطفاً وزن پر را وارد کنید</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">آپلود قبض باسکول</label>
                    <input type="file" class="form-control driver-baskol_upload" name="rider[][baskol_upload]">
                </div>
            </div>
            <div class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger remove-driver">
                    <i class="bi bi-trash"></i> حذف این راننده
                </button>
            </div>
        </div>
    </template>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sample OCR data for packing
        const ocrDataPacking = {
            "success": true,
            "data": {
                "delivery_date": "1404/06/31",
                "country": "افغانستان",
                "border": "ماهیرود بازارچه",
                "buyer_name": "نبی بارکزهی",
                "address": "افغانستان - ماهیرود بازارچه 60603 09156269538 یاری",
                "receiver_phone": "09156269538",
                "products": [{
                        "row": 1,
                        "product_code": "23661121842822",
                        "description": "بدنه سفید (282) 61*121 درجه 2 A کاشی کف طرح هومان",
                        "degree": "2",
                        "size": "121*61",
                        "sqm_count": "252.8",
                        "carton_count": "44",
                        "havale": "06094"
                    },
                    {
                        "row": 2,
                        "product_code": "23661121842922",
                        "description": "بدنه سفید (292) 61*121 درجه 2 B کاشی کف طرح هومان",
                        "degree": "2",
                        "size": "121*61",
                        "sqm_count": "252.8",
                        "carton_count": "44",
                        "havale": "06094"
                    }
                ]
            }
        };

        // Sample OCR data for drivers
        const ocrDataDriver = {
            "success": true,
            "data": {
                "driver_name": "جمشید نارویی",
                "driver_phone": "09156631102",
                "plate_number": "28 ع 871 52",
                "driver_national_code": "1234567890",
                "transport_company": "شرکت حمل و نقل توسن بار"
            }
        };

        // DOM elements
        const uploadAreaPacking = document.getElementById('uploadAreaPacking');
        const fileInputPacking = document.getElementById('fileInputPacking');
        const uploadResultPacking = document.getElementById('uploadResultPacking');
        const uploadAreaDriver = document.getElementById('uploadAreaDriver');
        const fileInputDriver = document.getElementById('fileInputDriver');
        const uploadResultDriver = document.getElementById('uploadResultDriver');
        const driverUploadSection = document.getElementById('driverUploadSection');
        const requestForm = document.getElementById('requestForm');

        const steps = document.querySelectorAll('.step');
        const stepIndicators = document.querySelectorAll('.step-item');
        const packingContainer = document.getElementById('packingContainer');
        const driverContainer = document.getElementById('driverContainer');
        const packingTemplate = document.getElementById('packingTemplate');
        const driverTemplate = document.getElementById('driverTemplate');

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Add first packing and driver sections
            addPackingSection();
            addDriverSection();

            // Initialize drag and drop
            initDragAndDrop();

            // Update counts
            updateCounts();
        });

        // Country and Border Selection Functions
        function countrySelect() {
            const country = document.getElementById('country');
            if (!country.value) return;

            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    let text = '<option value="" selected>مرز را مشخص کنید</option>';
                    const borders = JSON.parse(this.responseText);

                    for (border of borders) {
                        text += '<option value="' + border.id + '">' + border.name + '</option>';
                    }
                    document.getElementById('border').innerHTML = text;
                }
            };
            xhttp.open("GET", "/request/borders?id=" + country.value, true);
            xhttp.send();
        }

        function borderselect() {
            const border = document.getElementById('border');
            if (!border.value) return;

            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    let text =
                        '<option value="" selected>ترخیص کار را مشخص کنید</option><option value="addMore">...افزودن بیشتر</option>';
                    const tarkhiskars = JSON.parse(this.responseText);

                    for (tarkhis of tarkhiskars) {
                        text += '<option value="' + tarkhis.id + '">' + tarkhis.name + ' ' + (tarkhis.family || '') +
                            '</option>';
                    }
                    document.getElementById('tarkhis_id').innerHTML = text;
                }
            };
            xhttp.open("GET", "/request/tarkhiskarha/" + border.value, true);
            xhttp.send();
        }

        // Initialize drag and drop functionality
        function initDragAndDrop() {
            const uploadAreas = [uploadAreaPacking, uploadAreaDriver];

            uploadAreas.forEach(uploadArea => {
                if (!uploadArea) return;

                // Prevent default drag behaviors
                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                    uploadArea.addEventListener(eventName, preventDefaults, false);
                });

                // Highlight drop area when item is dragged over it
                ['dragenter', 'dragover'].forEach(eventName => {
                    uploadArea.addEventListener(eventName, highlight, false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    uploadArea.addEventListener(eventName, unhighlight, false);
                });

                // Handle dropped files
                uploadArea.addEventListener('drop', handleDrop, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            function highlight() {
                this.classList.add('dragover');
            }

            function unhighlight() {
                this.classList.remove('dragover');
            }

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;

                if (files.length > 0) {
                    const fileInput = this.querySelector('input[type="file"]');
                    fileInput.files = files;

                    // Trigger change event
                    const event = new Event('change', {
                        bubbles: true
                    });
                    fileInput.dispatchEvent(event);
                }
            }
        }

        // Upload area click events
        uploadAreaPacking.addEventListener('click', function() {
            fileInputPacking.click();
        });

        uploadAreaDriver.addEventListener('click', function() {
            fileInputDriver.click();
        });

        // File input change events - AJAX Upload
        fileInputPacking.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                uploadImageOCR(this.files[0], 'packing');
            }
        });

        fileInputDriver.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                uploadImageOCR(this.files[0], 'driver');
            }
        });

        // AJAX function for image upload and OCR processing
        function uploadImageOCR(file, type) {
            const formData = new FormData();
            formData.append('image', file);
            formData.append('type', type);
            formData.append('_token', document.querySelector('input[name="_token"]').value);

            const uploadArea = type === 'packing' ? uploadAreaPacking : uploadAreaDriver;
            const uploadResult = type === 'packing' ? uploadResultPacking : uploadResultDriver;

            uploadArea.innerHTML =
                '<div class="spinner-border text-primary" role="status"></div><p class="mt-2">در حال آپلود و پردازش تصویر...</p>';

            fetch("{{ route('request.OCR.output') }}", {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('خطا در پردازش تصویر');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        uploadArea.style.display = 'none';
                        uploadResult.innerHTML = `
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill"></i> اطلاعات با موفقیت از تصویر استخراج شد.
                            <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="fill${type === 'packing' ? 'Packing' : 'Driver'}Data">
                                پر کردن اطلاعات ${type === 'packing' ? 'پکینگ' : 'راننده'}
                            </button>
                        </div>
                    `;

                        document.getElementById(`fill${type === 'packing' ? 'Packing' : 'Driver'}Data`)
                            .addEventListener('click', function() {
                                if (type === 'packing') {
                                    fillPackingWithOCRData(data);
                                } else {
                                    console.log('Filling driver data with OCR:', data);
                                    fillDriverWithOCRData(data);
                                }
                            });
                    } else {
                        throw new Error(data.message || 'خطا در پردازش تصویر');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    uploadResult.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i> خطا در پردازش تصویر: ${error.message}
                    </div>
                `;
                    // Reset upload area
                    uploadArea.innerHTML = `
                    <i class="bi bi-cloud-arrow-up"></i>
                    <p>برای آپلود تصویر ${type === 'packing' ? 'نامه' : 'مدارک راننده'} اینجا کلیک کنید یا فایل را اینجا رها کنید</p>
                    <input type="file" class="hidden" accept="image/*">
                `;
                    initDragAndDrop();
                });
        }

        // Fill packing with OCR data
        function fillPackingWithOCRData(data) {
            const ocrData = data.data || data;

            // Fill step 3 fields
            document.getElementById('receiver_name').value = ocrData.buyer_name || '';
            document.getElementById('receiver_phone').value = ocrData.receiver_phone || '';
            // Clear existing packing sections
            packingContainer.innerHTML = '';

            // Add packing sections based on products in OCR data
            if (ocrData.products && ocrData.products.length > 0) {
                ocrData.products.forEach((product, index) => {
                    const newPacking = addPackingSection();

                    newPacking.querySelector('.packing-desc').value = product.description || '';
                    newPacking.querySelector('.packing-grade').value = product.degree || '';
                    newPacking.querySelector('.packing-havale').value = product.havale || '';

                    // Split size into length and width
                    if (product.size && product.size.includes('*')) {
                        const sizeParts = product.size.split('*');
                        newPacking.querySelector('.packing-height').value = sizeParts[0] || '';
                        newPacking.querySelector('.packing-width').value = sizeParts[1] || '';
                    }

                    newPacking.querySelector('.packing-cartons').value = product.carton_count || '';

                    // Set some default values for required fields that aren't in OCR data
                    newPacking.querySelector('.packing-qtyofpallet').value = '0';
                    newPacking.querySelector('.packing-qtyofcartons').value = product.carton_count || '0';
                    newPacking.querySelector('.packing-qtyoftiles').value = '0';
                    newPacking.querySelector('.packing-weightofcarton').value = '0';
                    newPacking.querySelector('.packing-unitprice').value = '0';
                    newPacking.querySelector('.packing-grossweight').value = '0';

                    // Trigger calculations
                    metrajharcrton(newPacking.querySelector('.packing-height'));
                    tedadcarton(newPacking.querySelector('.packing-qtyofpallet'));
                    changeVazn(newPacking.querySelector('.packing-grossweight'));
                    arzesh(newPacking.querySelector('.packing-unitprice'));
                });
            } else {
                // If no products in OCR data, add at least one packing section
                addPackingSection();
            }

            updateCounts();
            uploadResultPacking.innerHTML =
                '<div class="alert alert-info"><i class="bi bi-info-circle-fill"></i> اطلاعات پکینگ با داده‌های استخراج شده پر شد. لطفاً اطلاعات را بررسی و تکمیل کنید.</div>';
        }

        // Fill driver with OCR data
        // Fill driver with OCR data
        function fillDriverWithOCRData(data) {
            console.log('Raw OCR Data:', data); // برای دیباگ

            // دسترسی صحیح به داده‌ها - بررسی وجود data.data
            const ocrData = data.data.data || data.data || data;

            console.log('Processed OCR Data:', ocrData); // برای دیباگ

            // Fill driver section
            const driverSections = document.querySelectorAll('.driver-item');
            if (driverSections.length > 0) {
                const firstDriver = driverSections[0];

                // پر کردن فیلدها با بررسی وجود مقدار
                if (ocrData.empty_weight) {
                    firstDriver.querySelector('.driver-baskolnullweight').value = ocrData.empty_weight;
                }
                if (ocrData.full_weight) {
                    firstDriver.querySelector('.driver-baskolfullweight').value = ocrData.full_weight;
                }
                if (ocrData.driver_name) {
                    firstDriver.querySelector('.driver-name').value = ocrData.driver_name;
                }

                if (ocrData.driver_phone) {
                    firstDriver.querySelector('.driver-mobile').value = ocrData.driver_phone;
                }

                // Parse plate number and fill separate fields
                if (ocrData.plate_number) {
                    const plateParts = ocrData.plate_number.split(' ');
                    console.log('Plate Parts:', plateParts); // برای دیباگ

                    if (plateParts.length >= 4) {
                        firstDriver.querySelector('.plate-part1').value = plateParts[3] || '';
                        firstDriver.querySelector('.plate-part2').value = plateParts[1] || '';
                        firstDriver.querySelector('.plate-part3').value = plateParts[2] || '';
                        firstDriver.querySelector('.plate-part4').value = plateParts[0] || '';
                    } else if (plateParts.length === 3) {
                        // اگر فرمت پلاک متفاوت باشد
                        firstDriver.querySelector('.plate-part1').value = plateParts[0] || '';
                        firstDriver.querySelector('.plate-part2').value = plateParts[1] || '';
                        firstDriver.querySelector('.plate-part3').value = plateParts[2] || '';
                    }
                }

                if (ocrData.driver_national_code) {
                    firstDriver.querySelector('.driver-code').value = ocrData.driver_national_code;
                }

                // پر کردن نوع وسیله نقلیه اگر وجود دارد
                if (ocrData.vehicle_type) {
                    const vehicleTypeSelect = firstDriver.querySelector('.driver-typecar');
                    const options = Array.from(vehicleTypeSelect.options);
                    const matchingOption = options.find(option =>
                        option.text.includes(ocrData.vehicle_type) ||
                        ocrData.vehicle_type.includes(option.text)
                    );
                    if (matchingOption) {
                        vehicleTypeSelect.value = matchingOption.value;
                    }
                }

                // Set default values for required fields that aren't in OCR data
                // فقط اگر مقدار ندارند پر شود
                if (!firstDriver.querySelector('.driver-typecar').value) {
                    firstDriver.querySelector('.driver-typecar').value = '';
                }
                if (!firstDriver.querySelector('.driver-qtyofpallet').value) {
                    firstDriver.querySelector('.driver-qtyofpallet').value = '';
                }
                if (!firstDriver.querySelector('.driver-baskolnullweight').value) {
                    firstDriver.querySelector('.driver-baskolnullweight').value = '';
                }
                if (!firstDriver.querySelector('.driver-baskolfullweight').value) {
                    firstDriver.querySelector('.driver-baskolfullweight').value = '';
                }

                updateCounts();
                uploadResultDriver.innerHTML =
                    '<div class="alert alert-info"><i class="bi bi-info-circle-fill"></i> اطلاعات راننده با داده‌های استخراج شده پر شد. لطفاً اطلاعات را بررسی و تکمیل کنید.</div>';

                // لاگ نهایی برای بررسی - حالا firstDriver در scope است
                console.log('Final driver data filled:', {
                    name: firstDriver.querySelector('.driver-name').value,
                    phone: firstDriver.querySelector('.driver-mobile').value,
                    plate: firstDriver.querySelector('.plate-part1').value + ' ' +
                        firstDriver.querySelector('.plate-part2').value + ' ' +
                        firstDriver.querySelector('.plate-part3').value + ' ' +
                        firstDriver.querySelector('.plate-part4').value,
                    nationalCode: firstDriver.querySelector('.driver-code').value
                });
            } else {
                console.error('No driver sections found');
                uploadResultDriver.innerHTML =
                    '<div class="alert alert-warning"><i class="bi bi-exclamation-triangle-fill"></i> بخش راننده‌ای برای پر کردن یافت نشد.</div>';
            }
        }

        // Update counts for pack_count and rider_count
        function updateCounts() {
            const packCount = document.querySelectorAll('.packing-item').length;
            const riderCount = document.querySelectorAll('.driver-item').length;

            // Update hidden fields
            document.querySelector('input[name="pack_count"]').value = packCount;
            document.querySelector('input[name="rider_count"]').value = riderCount;
        }

        // Step navigation
        document.getElementById('nextToStep2').addEventListener('click', function() {
            if (validateStep1()) {
                // Show driver upload section when moving to step 2
                driverUploadSection.style.display = 'block';
                switchStep(1, 2);
            }
        });

        document.getElementById('backToStep1').addEventListener('click', function() {
            switchStep(2, 1);
        });

        document.getElementById('nextToStep3').addEventListener('click', function() {
            if (validateStep2()) {
                switchStep(2, 3);
            }
        });

        document.getElementById('backToStep2').addEventListener('click', function() {
            switchStep(3, 2);
        });

        // Form submission
        requestForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (validateAllSteps()) {
                // Update counts before submission
                updateCounts();

                // Submit the form
                this.submit();
            }
        });

        function switchStep(from, to) {
            // Hide current step
            document.getElementById(`step${from}`).classList.remove('active');
            document.querySelector(`.step-item[data-step="${from}"]`).classList.remove('active');

            // Show next step
            document.getElementById(`step${to}`).classList.add('active');
            document.querySelector(`.step-item[data-step="${to}"]`).classList.add('active');
        }

        // Validation functions
        function validateStep1() {
            let isValid = true;
            const packingSections = document.querySelectorAll('.packing-item');

            packingSections.forEach(section => {
                const requiredFields = section.querySelectorAll('input[required], select[required]');
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('is-invalid');
                        isValid = false;
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });
            });

            if (!isValid) {
                alert('لطفاً تمام فیلدهای ضروری در بخش پکینگ‌ها را پر کنید.');
            }

            return isValid;
        }

        function validateStep2() {
            let isValid = true;
            const driverSections = document.querySelectorAll('.driver-item');

            driverSections.forEach(section => {
                const requiredFields = section.querySelectorAll('input[required], select[required]');
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('is-invalid');
                        isValid = false;
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });

                // Validate plate number parts
                const platePart1 = section.querySelector('.plate-part1');
                const platePart2 = section.querySelector('.plate-part2');
                const platePart3 = section.querySelector('.plate-part3');
                const platePart4 = section.querySelector('.plate-part4');

                if (!platePart1.value || !platePart2.value || !platePart3.value || !platePart4.value) {
                    section.querySelector('.invalid-feedback').style.display = 'block';
                    isValid = false;
                } else {
                    section.querySelector('.invalid-feedback').style.display = 'none';
                }
            });

            if (!isValid) {
                alert('لطفاً تمام فیلدهای ضروری در بخش رانندگان را پر کنید.');
            }

            return isValid;
        }

        function validateStep3() {
            let isValid = true;
            const requiredFields = document.querySelectorAll('#step3 input[required], #step3 select[required]');

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            return isValid;
        }

        function validateAllSteps() {
            return validateStep1() && validateStep2() && validateStep3();
        }

        // Add packing section
        document.getElementById('addPacking').addEventListener('click', function() {
            addPackingSection();
            updateCounts();
        });

        function addPackingSection() {
            const newPacking = packingTemplate.content.cloneNode(true);
            packingContainer.appendChild(newPacking);

            // Set index for this packing item and update names
            const packingItems = document.querySelectorAll('.packing-item');
            const newIndex = packingItems.length - 1;
            const newPackingElement = packingItems[newIndex];

            newPackingElement.querySelector('.packing-index').value = newIndex;

            // Update all input names with correct index
            const inputs = newPackingElement.querySelectorAll('input, select');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name && name.includes('[]')) {
                    input.setAttribute('name', name.replace('[]', `[${newIndex}]`));
                }
            });

            // Add event listener to remove button
            const removeButton = newPackingElement.querySelector('.remove-packing');
            removeButton.addEventListener('click', function() {
                if (document.querySelectorAll('.packing-item').length > 1) {
                    this.closest('.packing-item').remove();
                    // Reindex remaining items
                    reindexPackingItems();
                    updateCounts();
                } else {
                    alert('حداقل یک پکینگ باید وجود داشته باشد.');
                }
            });

            return newPackingElement;
        }

        // Reindex packing items after removal
        function reindexPackingItems() {
            const packingItems = document.querySelectorAll('.packing-item');
            packingItems.forEach((item, index) => {
                item.querySelector('.packing-index').value = index;

                // Update all input names with new index
                const inputs = item.querySelectorAll('input, select');
                inputs.forEach(input => {
                    const name = input.getAttribute('name');
                    if (name && name.includes('[') && name.includes(']')) {
                        const newName = name.replace(/\[\d+\]/, `[${index}]`);
                        input.setAttribute('name', newName);
                    }
                });
            });
        }

        // Add driver section
        document.getElementById('addDriver').addEventListener('click', function() {
            addDriverSection();
            updateCounts();
        });

        function addDriverSection() {
            const newDriver = driverTemplate.content.cloneNode(true);
            driverContainer.appendChild(newDriver);

            // Set index for this driver item and update names
            const driverItems = document.querySelectorAll('.driver-item');
            const newIndex = driverItems.length - 1;
            const newDriverElement = driverItems[newIndex];

            // Update all input names with correct index
            const inputs = newDriverElement.querySelectorAll('input, select');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name && name.includes('[]')) {
                    input.setAttribute('name', name.replace('[]', `[${newIndex}]`));
                }
            });

            // Add event listeners for plate number parts
            const plateInputs = newDriverElement.querySelectorAll('.plate-part1, .plate-part2, .plate-part3, .plate-part4');
            plateInputs.forEach(input => {
                input.addEventListener('input', function() {
                    // Validation can be added here if needed
                });
            });

            // Add event listener to remove button
            const removeButton = newDriverElement.querySelector('.remove-driver');
            removeButton.addEventListener('click', function() {
                if (document.querySelectorAll('.driver-item').length > 1) {
                    this.closest('.driver-item').remove();
                    // Reindex remaining items
                    reindexDriverItems();
                    updateCounts();
                } else {
                    alert('حداقل یک راننده باید وجود داشته باشد.');
                }
            });

            return newDriverElement;
        }

        // Reindex driver items after removal
        function reindexDriverItems() {
            const driverItems = document.querySelectorAll('.driver-item');
            driverItems.forEach((item, index) => {
                // Update all input names with new index
                const inputs = item.querySelectorAll('input, select');
                inputs.forEach(input => {
                    const name = input.getAttribute('name');
                    if (name && name.includes('[') && name.includes(']')) {
                        const newName = name.replace(/\[\d+\]/, `[${index}]`);
                        input.setAttribute('name', newName);
                    }
                });
            });
        }

        // Calculation functions
        function metrajharcrton(input) {
            const item = input.closest('.packing-item');
            const tol = item.querySelector('.packing-height').value;
            const arz = item.querySelector('.packing-width').value;
            const teddkashidarcrton = item.querySelector('.packing-qtyoftiles').value;
            const metrharcarton = item.querySelector('.packing-sqmeterincarton');

            if (tol && arz && teddkashidarcrton) {
                metrharcarton.value = ((tol * arz * teddkashidarcrton) / 10000).toFixed(2);
                metraj(item);
            }
        }

        function tedadcarton(input) {
            const item = input.closest('.packing-item');
            const tedadpallet = item.querySelector('.packing-qtyofpallet').value;
            const cartondarpalet = item.querySelector('.packing-qtyofcartons').value;
            const cartonCount = item.querySelector('.packing-cartons');

            if (tedadpallet && cartondarpalet) {
                cartonCount.value = tedadpallet * cartondarpalet;
                metraj(item);
            }
        }

        function metraj(item) {
            const tedadcartonha = item.querySelector('.packing-cartons').value;
            const metrharcarton = item.querySelector('.packing-sqmeterincarton').value;
            const totalArea = item.querySelector('.packing-qtysqm');

            if (tedadcartonha && metrharcarton) {
                totalArea.value = (tedadcartonha * metrharcarton).toFixed(2);
                arzesh(item);
            }
        }

        function changeVazn(input) {
            const item = input.closest('.packing-item');
            const vaznnakhales = item.querySelector('.packing-grossweight').value;
            const tedadpalet = item.querySelector('.packing-qtyofpallet').value;
            const netWeight = item.querySelector('.packing-netweight');

            if (vaznnakhales && tedadpalet) {
                netWeight.value = vaznnakhales - (tedadpalet * 10);
            }
        }

        function arzesh(input) {
            const item = input.closest('.packing-item');
            const dolari = item.querySelector('.packing-unitprice').value;
            const metr = item.querySelector('.packing-qtysqm').value;
            const totalDollar = item.querySelector('.packing-totalprice');

            if (dolari && metr) {
                totalDollar.value = Math.round((dolari * metr) * 1000) / 1000;
            }
        }
    </script>
</body>

</html>
