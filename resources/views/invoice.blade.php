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
    {{--<thead>--}}
    <tr>
        <th colspan="8">INVOICE</th>
    </tr>
    <tr>
        <td colspan="8">invoice number : </td>
    </tr>
    <tr>
        <td colspan="8">Date : {{$date}}</td>
    </tr>
    <tr>
        <td colspan="4">Seller : </td>
        <td colspan="4">Buyer : </td>
    </tr>
    <tr>
        <td colspan="4">اسم شرکت فروشنده</td>
        <td colspan="4">اسم شرکت خریدار</td>
    </tr>
    <tr>
        <td colspan="4">آدرس</td>
        <td colspan="4">آدرس</td>
    </tr>
    <tr>
        <td colspan="4">تلفن</td>
        <td colspan="4">تلفن</td>
    </tr>
    <tr>
        <td colspan="4">فکس</td>
        <td colspan="4">فکس</td>
    </tr>
    <tr>
        <th>ROW</th>
        <th>description</th>
        <th>code</th>
        <th>size(cm)</th>
        <th>Carton</th>
        <th>Quantity(sq.meter)</th>
        <th>Unit Price(USD)</th>
        <th>Total Price</th>
    </tr>
    @php
        $number = 1;
    @endphp
    @foreach($packing_list as $packing)
    <tr>
        <td>{{$number}}</td>
        <td>{{$packing->description}}</td>
        <td>{{$packing->id}}</td>
        <td>{{$packing->size}}</td>
        <td>{{$packing->carton_count}}</td>
        <td>{{$packing->sqm_count}}</td>
        <td>{{$packing->unit_price}}</td>
        <td>{{$packing->total_price}}</td>
    </tr>
    @endforeach
    <tr>
        <td colspan="4">total</td>
        <td>{{$sum['sumCartons']}}</td>
        <td>{{$sum['sumSQM']}}</td>
        <td>******</td>
        <td>{{$sum['totalPrice']}}</td>
    </tr>
    <tr>
        <td colspan="8">pallets : </td>
    </tr>
    <tr>
        <td colspan="8">term of payment : </td>
    </tr>
    <tr>
        <td colspan="8">term of Delivery : </td>
    </tr>
    <tr>
        <td colspan="8">Count of origins : </td>
    </tr>
    {{--</thead>--}}
</table>
</body>
</html>
