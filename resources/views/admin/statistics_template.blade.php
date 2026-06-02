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
        <td>ردیف</td>
        <td>شمازه درخواست</td>
        <td>تاریخ</td>
        <td>شماره کوتاژ صادرات</td>
        <td>شماره کوتاژ واردات</td>
        <td>کد گمرک خروجی</td>
        <td>مرز</td>
        <td>تعداد ماشین</td>
        <td>متراژ صادراتی</td>
        <td>ارزش صادراتی</td>
        <td>حواله ها</td>
        <td> نرخ ارز</td>
        <td>ارزش گمرکی قلم کالا </td>
        <td>کشور مقصد </td>
        <td>نام مشتری </td>
    </tr>
    </thead>
    <tbody>
    @php
        $number = 1;
    @endphp
    @foreach($rows as $row)
        <tr>
            <td>{{$number}}</td>
            <td>{{$row->id}}</td>
            <td>{{$row->jalalicreatedat}}</td>
            <td>{{$row->kotaj_number}}</td>
            <td>{{$row->temp_kotaj_number}}</td>
            <td>{{$row->gomrok_khoroji}}</td>
            <td>{{$row->boder_name}}</td>
            @php
                $count_cars = 0;
            $price = 0;
            $area = 0;
                $cars = App\Models\Driver::where('export_request_id', $row->id)->count();
                $count_cars += $cars;
                $packing = App\Models\Packing::where('export_request_id', $row->id)->pluck('total_price');
                $id_price = 0;
                foreach ($packing as $pack) {
                    $pr = str_replace(",", "", $pack);
                    $pr = (int)$pr;
                    $id_price += $pr;
                }
                $areaa = App\Models\Packing::where('export_request_id', $row->id)->sum('sqm_count');
                $area += $areaa;
                $price += $id_price;
            $result = [
                'cars_count' => $count_cars,
                'price' => $price,
                'area' => $area,
            ];
            @endphp
            <td>{{$result['cars_count']}}</td>
            <td>{{$result['area']}}</td>
            <td>{{$result['price']}}</td>
            <td>{{$row['havale']}}</td>
                        <td>{{$row->arz}}</td>
            <td>{{$row->arzesh_gomroki}}</td>
            <td>{{$row->country_name}}</td>
            <td>{{$row->receiver_name}}</td>

        </tr>
        @php
            ++$number;
        @endphp
    @endforeach
    </tbody>
</table>
</body>
</html>
