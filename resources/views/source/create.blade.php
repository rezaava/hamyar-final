@section('header')
    <h3 class="page-title"> گواهی مبدا جدید</h3>

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">گواهی مبدا</a></li>
            <li class="breadcrumb-item active" aria-current="page">ایجاد</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="page-titles">
        <h3>گواهی مبدا جدید</h3>
    </div>

    <form action="/source/create" method="post" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    @if (!$factory)
                        <label for="jane">کارخانه:</label>
                        <select id="type" name="factory_id" class="form-control rtl">
                            @foreach ($factories as $ff)
                                <option value="{{ $ff->id }}">{{ $ff->name }}</option>
                            @endforeach
                        </select>
                    @else
                        <input placeholder=" " type="text" class="form-control rtl" id="kotaj" name="factory_id"
                            value="{{ $factory->id }}" style="display:none" required>
                    @endif
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="jane">اتاق بازرگانی:</label>
                    <select id="room" name="room" class="form-control rtl">
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="startDate">شماره کوتاژ:</label>
                    <input placeholder=" " type="text" class="form-control rtl" id="kotaj" name="kotaj" required>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="startDate">بارگذاری پکینگ لیست:</label>
                    <input placeholder=" " type="file" class="form-control rtl" id="packing" name="packing" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="invoice">بارگذاری invoice:</label>
                    <input placeholder=" " type="file" class="form-control rtl" id="invoice" name="invoice" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="introd">بارگذاری معرفی نامه:</label>
                    <input placeholder=" " type="file" class="form-control rtl" id="introd" name="introd">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="ezhar">بارگذاری اظهار نامه:</label>
                    <input placeholder=" " type="file" class="form-control rtl" id="ezhar" name="ezhar" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="barname">بارگذاری بار نامه:</label>
                    <input placeholder=" " type="file" class="form-control rtl" id="barname" name="barname">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="tozih">توضیحات:</label>
            <textarea class="form-control rtl" id="tozih" name="tozih"></textarea>
        </div>
        <button type="submit" class="btn btn-success mt-3" style="width: 100%">ذخیره</button>
    </form>


@endsection

@section('js')
@endsection

@section('css')
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection

@include('layout.master')
