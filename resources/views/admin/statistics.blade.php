@extends('layout.master')
@section('css')
    <link rel="stylesheet" href="{{ url('vendors/dataTable/responsive.bootstrap.min.css') }}" type="text/css">

    <link rel="stylesheet" href="{{ url('vendors/datepicker-jalali/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ url('vendors/datepicker/daterangepicker.css') }}">
    <link href="https://unpkg.com/persian-datepicker@latest/dist/css/persian-datepicker.min.css" rel="stylesheet">

    <!--<script src="js/jquery.js"></script>-->
    <!--<script src="js/persian.date.js"></script>-->
    <!--<script src="js/persian.datepicker.js"></script>-->


    <script src="https://cdn.ckeditor.com/ckeditor5/12.3.1/classic/ckeditor.js"></script>
@endsection


@section('js')
    <script type="text/javascript">
        $(document).ready(function() {
            $(".datapicker").pDatepicker({
                format: 'YYYY/MM/DD',
            });
        });
    </script>
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">آمار</h3>
        </div>


    </div>
    <div class="row">

    </div>
    <form action="/statistics" method="post">
        <div class="row">
            @csrf
            @if ($role == 'admin' || $role == 'clearance' || $role == 'hamyar_admin')
                <div class="col-sm-12 col-md-2">
                    <label for="exampleFormControlInput1">شرکت</label>
                    <select name="factory" class="form-control">
                        <option selected value="">شرکت را انتخاب کنید</option>
                        @foreach ($factories as $factory)
                            <option @if (isset($old) && $old['factory'] == $factory->id) selected @endif value="{{ $factory->id }}">
                                {{ $factory->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="col-sm-12 @if ($role == 'admin' || $role == 'clearance') col-md-2 @else col-md-3 @endif">
                <label for="exampleFormControlInput1">کشور</label>
                <select onchange="countrySelect" name="country" class="country-statis form-control">
                    <option selected value="">کشور را مشخص کنید</option>

                    @foreach ($countries as $country)
                        <option @if (isset($old) && $old['country'] == $country->name) selected @endif value="{{ $country->id }}">
                            {{ $country->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-12 @if ($role == 'admin' || $role == 'clearance') col-md-2 @else col-md-3 @endif">
                <label for="exampleFormControlInput1">مرز</label>
                <select name="border" class="form-control">
                    <option selected value="">مرز را مشخص کنید</option>
                    {{-- <option @if (isset($old) && $old['border'] == border) selected @endif v-for="border in mainBorders">@{{ border.name }}</option> --}}
                    @foreach ($borders as $border)
                        <option @if (isset($old) && $old['border'] == $border->name) selected @endif value="{{ $border->id }}">
                            {{ $border->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-12 col-md-3">
                <div class="form-group">
                    <label for="exampleFormControlInput1">تاریخ شروع</label>
                    <input name="start" type="text" class="usage form-control datapicker" id="exampleFormControlInput1"
                        placeholder="">
                </div>
            </div>
            <div class="col-sm-12 col-md-3">
                <div class="form-group">
                    <label for="exampleFormControlInput1"> تاریخ پایان</label>
                    <input name="end" type="text" class="usage form-control datapicker" id="exampleFormControlInput1"
                        placeholder="">
                </div>
            </div>
            <div class="col-sm-12 col-md-3">
                <div class="form-group">
                    <label for="exampleFormControlInput1">نوع</label>
                    <select name="type" type="text" class="form-control">
                        <option selected value="">نوع را انتخاب کنید</option>
                        <option @if (isset($old) && $old['type'] == '1') selected @endif value="1">وصول</option>
                        <option @if (isset($old) && $old['type'] == '2') selected @endif value="2">عدم وصول</option>
                        <option @if (isset($old) && $old['type'] == '3') selected @endif value="3">جریمه</option>
                        <option @if (isset($old) && $old['type'] == '4') selected @endif value="4">ابطال شده</option>
                        <option @if (isset($old) && $old['type'] == '5') selected @endif value="5">استرداد</option>
                        <option @if (isset($old) && $old['type'] == '6') selected @endif value="6">ورود از محل موقت</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-12 col-md-9" style="padding: 28px;">
                <button name="subject[]" value="get" type="submit" class="btn btn-info">دریافت آمار</button>
                <button name="subject[]" value="excel" type="submit" class="btn btn-success">دریافت اکسل</button>
            </div>
        </div>
    </form>
    @if (isset($result))
        <div class="row">
            <div class="col-sm-12 col-md-4"></div>
            <div class="col-sm-12 col-md-4">
                <div class="card">
                    <div class="card-header" style="background-color: lightgrey">
                        نتیجه
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">{{ $title }}</li>
                        <li class="list-group-item">ماشین : {{ $result['cars_count'] }}</li>
                        <li class="list-group-item">متر : {{ $result['area'] }}</li>
                        <li class="list-group-item">ارزش دلاری :‌ {{ $result['price'] }}</li>
                    </ul>
                </div>
            </div>
            <div class="col-sm-12 col-md-4"></div>
        </div>
    @endif
    @if (isset($rows))
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-bordered mt-2 text-center table-light" id="datatable">
                        <thead class="table-dark">
                            <tr>
                                @if ($typee == '1' || $typee == '2')
                                    <th scope="col" class="text-center">#</th>
                                    <th scope="col" class="text-center">شماره کوتاژ</th>
                                    <th scope="col" class="text-center">ترخیص کار</th>
                                    <th scope="col" class="text-center">تاریخ درخواست</th>
                                    <th scope="col" class="text-center">مرز</th>
                                    <th scope="col" class="text-center">کشور</th>
                                @elseif($typee == '3')
                                    <th scope="col" class="text-center">#</th>
                                    <th scope="col" class="text-center">شماره کوتاژ</th>
                                    <th scope="col" class="text-center">تاریخ درخواست</th>
                                    <th scope="col" class="text-center">مبلغ</th>
                                    <th scope="col" class="text-center">بابت</th>
                                @elseif($typee == '4')
                                    <th scope="col" class="text-center">#</th>
                                    <th scope="col" class="text-center">شماره کوتاژ</th>
                                    <th scope="col" class="text-center">تاریخ درخواست</th>
                                    <th scope="col" class="text-center">مرز</th>
                                    <th scope="col" class="text-center">کشور</th>
                                @elseif($typee == '5' || $typee == '6')
                                    <th scope="col" class="text-center">#</th>
                                    <th scope="col" class="text-center">شماره کوتاژ</th>
                                    <th scope="col" class="text-center">شماره کوتاژ واردات</th>
                                    <th scope="col" class="text-center">تاریخ درخواست</th>
                                @elseif($typee == '7')
                                    <td class="text-center">شماره درخواست</td>
                                    <td class="text-center">تاریخ</td>
                                    <td class="text-center">شماره کوتاژ صادرات</td>
                                    <td class="text-center">شماره کوتاژ واردات</td>
                                    <td class="text-center">مرز</td>
                                    <td class="text-center">تعداد ماشین</td>
                                    <td class="text-center">متراژ صادراتی</td>
                                    <td class="text-center">ارزش صادراتی</td>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @if ($typee == '1' || $typee == '1')
                                @foreach ($rows as $row)
                                    <tr>
                                        <td>{{ $row->id }}</td>
                                        <td>{{ $row->kotaj_number }}</td>
                                        @php
                                            $tarkhiskar = App\User::find($row->tarkhiskar_id);
                                        @endphp
                                        <td>{{ $tarkhiskar->name . ' ' . $tarkhiskar->family }}</td>
                                        <td>{{ $row->jalalicreatedat }}</td>
                                        <td>{{ $row->boder_name }}</td>
                                        <td>{{ $row->country_name }}</td>
                                    </tr>
                                @endforeach
                            @elseif($typee == '3')
                                @foreach ($rows as $row)
                                    <tr>
                                        <td class="text-center">{{ $row->id }}</td>
                                        <td class="text-center">{{ $row->kotaj_number }}</td>
                                        <td class="text-center">{{ $row->jalalicreatedat }}</td>
                                        <td class="text-center">{{ $row->penalty->price . ' ریال' }}</td>
                                        <td class="text-center">{{ $row->penalty_reason }}</td>
                                    </tr>
                                @endforeach
                            @elseif($typee == '4')
                                @foreach ($rows as $row)
                                    <tr>
                                        <td class="text-center">{{ $row->id }}</td>
                                        <td class="text-center">{{ $row->kotaj_number }}</td>
                                        <td class="text-center">{{ $row->jalalicreatedat }}</td>
                                        <td class="text-center">{{ $row->boder_name }}</td>
                                        <td class="text-center">{{ $row->country_name }}</td>
                                    </tr>
                                @endforeach
                            @elseif($typee == '5')
                                @foreach ($rows as $row)
                                    <tr>
                                        <td class="text-center">{{ $row->id }}</td>
                                        <td class="text-center">{{ $row->kotaj_number }}</td>
                                        <td class="text-center">{{ $row->esterdad_kotaj_number }}</td>
                                        <td class="text-center">{{ $row->jalalicreatedat }}</td>
                                    </tr>
                                @endforeach
                            @elseif($typee == '6')
                                @foreach ($rows as $row)
                                    <tr>
                                        <td class="text-center">{{ $row->id }}</td>
                                        <td class="text-center">{{ $row->kotaj_number }}</td>
                                        <td class="text-center">{{ $row->temp_kotaj_number }}</td>
                                        <td class="text-center">{{ $row->jalalicreatedat }}</td>
                                    </tr>
                                @endforeach
                            @elseif($typee == '7')
                                @foreach ($rows as $row)
                                    <tr>
                                        <td>{{ $row->id }}</td>
                                        <td>{{ $row->jalalicreatedat }}</td>
                                        <td>{{ $row->kotaj_number }}</td>
                                        <td>{{ $row->temp_kotaj_number }}</td>
                                        <td>{{ $row->boder_name }}</td>
                                        @php
                                            $count_cars = 0;
                                            $price = 0;
                                            $area = 0;
                                            $cars = App\Models\Driver::where('export_request_id', $row->id)->count();
                                            $count_cars += $cars;
                                            $packing = App\Models\Packing::where('export_request_id', $row->id)->pluck(
                                                'total_price',
                                            );
                                            $id_price = 0;
                                            foreach ($packing as $pack) {
                                                $pr = str_replace(',', '', $pack);
                                                $pr = (int) $pr;
                                                $id_price += $pr;
                                            }
                                            $areaa = App\Models\Packing::where('export_request_id', $row->id)->sum(
                                                'sqm_count',
                                            );
                                            $area += $areaa;
                                            $price += $id_price;
                                            $result = [
                                                'cars_count' => $count_cars,
                                                'price' => $price,
                                                'area' => $area,
                                            ];
                                        @endphp
                                        <td>{{ $result['cars_count'] }}</td>
                                        <td>{{ $result['area'] }}</td>
                                        <td>{{ $result['price'] }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

@endsection
