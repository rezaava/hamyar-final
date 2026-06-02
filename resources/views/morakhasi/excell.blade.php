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
<table id="my-table" class="table table-striped table-bordered" width="100%">
    <thead>
    <tr>
        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
            colspan="1"
            aria-label="Position: activate to sort column ascending">#
        </th>

        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
            colspan="1"
            aria-label="Position: activate to sort column ascending"> درخواست دهنده
        </th>
        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
            colspan="1"
            aria-label="Position: activate to sort column ascending"> سوابق
        </th>
        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
            colspan="1"
            aria-label="Position: activate to sort column ascending"> جانشین
        </th>
        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
            colspan="1"
            aria-label="Position: activate to sort column ascending"> نوع
        </th>
        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
            colspan="1"
            aria-label="Position: activate to sort column ascending">تاریخ شروع
        </th>
        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
            colspan="1"
            aria-label="Position: activate to sort column ascending">ساعت
        </th>
        <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
            aria-label="Position: activate to sort column ascending">تاریخ پایان
        </th>
        <th class="sorting" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
            aria-label="Position: activate to sort column ascending">ساعت پایان
        </th>
        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
            colspan="1"
            aria-label="Position: activate to sort column ascending">وضعیت
        </th>
        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
            colspan="1"
            aria-label="Position: activate to sort column ascending">عملیات
        </th>
    </tr>
    </thead>
    <tbody>
    @foreach($morakhasiha as $request)
        <tr

            @if($request->status==4)
                style="background-color:forestgreen"
            @elseif($request->status==3 ||$request->status==5)
                style="background-color:red;"
            @endif


        >
            <th scope="row" class="text-center">{{$request->id}}</th>
            <td class="text-center">{{$request['user']}}</td>
            <td class="text-center " style="font-size: 10px">
                @if($request->status!=3 && $request->status!=5 )
                    @if(!$request->days_remain)
                        @if($request->type==1)

                            {{$request['estehghaghi']}} روز
                            و {{intval($request['estehghaghi_h']/60) .':'.intval($request['estehghaghi_h']%60)}}
                            ساعت
                            <hr>
                            {{21- $request['estehghaghi']-intval($request['estehghaghi_h']/480)}} روز
                            مانده
                        @elseif($request->type==2)

                            {{$request['estelaji']}} روز
                            و {{intval($request['estelaji_h']/60) .':'.intval($request['estelaji_h']%60)}}
                            ساعت
                        @elseif($request->type==3)
                            {{$request['bedon']}} روز
                            و {{intval($request['bedon_h']/60) .':'.intval($request['bedon_h']%60)}}
                            ساعت
                            <hr>
                            {{30- $request['bedon']-intval($request['bedon_h']/480)}} روز مانده
                        @endif
                    @else
                        {{$request->days_remain}} روز
                        و {{intval($request->minutes_remain/60) .':'.intval($request->minutes_remain%60)}}
                        ساعت
                        <hr>
                        {{21- $request->days_remain-intval($request->minutes_remain/480)}} روز مانده

                    @endif
                @endif

            </td>
            <td class="text-center">{{$request['janeshin']}}

            </td>
            <td class="text-center">
                @if($request->type==1)
                    استحقاقی
                @elseif($request->type==2)
                    استعلاجی
                @elseif($request->type==3)
                    بدون حقوق
                @endif
                <br>
                (@if($request->time_type==1)
                    روزانه
                @else
                    ساعتی
                @endif)
            </td>
            <td class="text-center">{{$request->start_date}}</td>
            <td class="text-center">
                {{$request->start_time}}


            </td>
            <td class="text-center">{{$request->end_date}}</td>
            <td class="text-center">{{$request->end_time}}</td>
            <td class="text-center">{{$request['vaziat']}}</td>

            <td>

                 
                <p style="font-size: 13px">
                    {{$request->days}} روز
                    <br>
                    {{$request->hours}} ساعت
                </p>

            </td>
    @endforeach
    </tbody>
</table>
</body>
</html>
