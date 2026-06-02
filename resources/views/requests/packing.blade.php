<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <table border="1">
        <thead>
            <tr>
                <th colspan="14">PACKING LIST </th>
            </tr>
            <tr>
                <th rowspan="3" colspan="8">
                    {{ $export->Factory->name }}
                </th>
                <th colspan="3">
                    @if ($export->is_yazd == 0)
                        دور اظهاری
                    @endif
                </th>
                <th colspan="3">ORDER NAME :@if ($export->tarkhis_bijak)
                        {{ $tarkhiskar->name }} {{ $tarkhiskar->family }}
                    @endif
                </th>
                {{-- <th colspan="3">
                    owner_name :
                    @if ($export->is_yazd == 0) {{ $export->owner_name." ".$export->owner_family}} @endif
                </th>
                <th colspan="3">
                    شماره محموله : @if ($export->mahmole != null) {{ $export->mahmole}} @endif
                </th> --}}
            </tr>
            <tr>
                <th colspan="3">
                    @if ($export->is_plomp == 1)
                        حامل دارای پلمپ
                    @endif
                </th>
                <th colspan="3">NO: {{ $export->id }}</th>
            </tr>
            <tr>
                <th colspan="3">
                    owner_name :
                    {{ $export->owner_name." ".$export->owner_family}}
                </th>
                <th colspan="3">
                    شماره محموله {{ $export->mahmole}}
                </th>
            </tr>

            <tr>
                <th colspan="2">SHIP TO :</th>
                <th colspan="3">ADD : {{ $bordername }}</th>
                <th colspan="3">COUNTRY : {{ $countryname }}</th>
                <th>PAGE :</th>
                <th></th>
                <th colspan="4">DATE : {{ $date }}</th>
            </tr>
            <tr>
                <td colspan="14">DETAILS</td>
            </tr>
            <tr>
                <td>N0</td>
                <td>DESCRIPTION</td>
                <td>SIZE</td>
                <td>Qty. Of Pallets</td>
                @if ($export->type == 1)
                <td>Qty. of Cartons on the Pallets</td>@else<td>Qty. of heblex on the Pallets</td>
                @endif
                @if ($export->type == 1)
                    <td>Qty. of Tile In a Carton</td>
                @endif
                @if ($export->type == 1)
                <td>Weight of each Carton</td>@else<td>Weight of each heblex</td>
                @endif
                @if ($export->type == 1)
                <td>Sq. meter In a Carton</td>@else<td>Sq. meter In a pallet </td>
                @endif
                @if ($export->type == 1)
                <td>Cartons</td>@else<td>heblex</td>
                @endif
                <td>QTY.(Sqm.)</td>
                <td>Unit Price</td>
                <td>Total price</td>
                <td>Net/Kg Weight</td>
                <td>Gross/kg weight</td>
            </tr>
        </thead>
        <tbody>
            @php
                $number = 1;
            @endphp
            @foreach ($packing_list as $packing)
                <tr>
                    <td>{{ $number }}</td>
                    <td>{{ $packing->description }}-درجه {{ $packing->grade }}</td>
                    <td>{{ $packing->size }}</td>
                    <td>{{ $packing->pallet_count }}</td>
                    <td>{{ $packing->carton_in_pallet_count }}</td>
                    @if ($export->type == 1)
                        <td>{{ $packing->tile_in_carton_count }}</td>
                    @endif
                    <td>{{ $packing->carton_weight }}</td>
                    <td>{{ $packing->carton_sqmeter }}</td>
                    <td>{{ $packing->carton_count }}</td>
                    <td>{{ $packing->sqm_count }}</td>
                    <td>{{ $packing->unit_price }}</td>
                    <td>{{ $packing->total_price }}</td>
                    <td>{{ $packing->net_weight }}</td>
                    <td>{{ $packing->gross_weight }}</td>
                </tr>
                @php
                    ++$number;
                @endphp
            @endforeach
            <tr>
                <td colspan="3">GRAND TOTAL</td>
                <td>{{ $sum['sumQTY'] }}</td>
                <td>{{ $sum['sumCOP'] }}</td>
                @if ($export->type == 1)
                    <td>{{ $sum['sumTIP'] }}</td>
                @endif
                <td>{{ $sum['sumWEC'] }}</td>
                <td>{{ $sum['sumSQ'] }}</td>
                <td>{{ $sum['sumCartons'] }}</td>
                <td>{{ $sum['sumSQM'] }}</td>
                <td></td>
                <td>{{ $sum['totalPrice'] }}</td>
                <td>{{ $sum['net'] }}</td>
                <td>{{ $sum['gross'] }}</td>
            </tr>
        </tbody>
    </table>
    <table>
        <thead>
            <tr>
                <th>ردیف</th>
                <th colspan="2">شماره ماشین</th>
                <th colspan="2">کد ملی راننده</th>
                <th colspan="2">نام راننده</th>
                <th colspan="2">شماره موبایل</th>
                <th>نوع تریلی</th>
                <th>تعداد پالت</th>
                <th>وزن خالی قبض باسکول</th>
                <th>وزن پر قبض باسکول</th>
                <th>شماره ترانزیت</th>
            </tr>
        </thead>
        <tbody>
            @php
                $count = 1;
            @endphp
            @foreach ($drivers as $driver)
                <tr>
                    <td>{{ $count }}</td>
                    <td colspan="2">ایران{{ $driver->car_number }}</td>
                    <td colspan="2">{{ $driver->meli_code }}</td>
                    <td colspan="2">{{ $driver->name }}</td>
                    <td colspan="2">{{ $driver->phone_number }}</td>
                    <td>{{ $driver->trailer_type }}</td>
                    <td>{{ $driver->pallet_count }}</td>
                    <td>{{ $driver->null_weight }}</td>
                    <td>{{ $driver->full_weight }}</td>
                    <td>{{ $driver->transit }}</td>
                </tr>
                @php
                    ++$count;
                @endphp
            @endforeach
        </tbody>
    </table>
</body>

</html>
