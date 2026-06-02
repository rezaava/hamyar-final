<table class="table table-bordered" id="datatable">


    <tr>

        <th colspan="6"></th>
        <th colspan="2">مانده بر خط</th>


    </tr>
    <tr>
        <th>شناسه</th>
        <th>تاریخ</th>
        <th>ساعت</th>
        <th>توضیحات</th>

        <th>بدهکار</th>
        <th>بستانکار</th>
        <th>بدهکار </th>
        <th>بستانکار </th>


    </tr>

    @foreach($transactions as $tran)
        <tr>
            <td>{{$tran->id}}</td>
            <td>{{$tran->jalali_date}}</td>
            <td>{{$tran->jalali_time}}</td>

            <td>{{$tran->description}}</td>
            {{--            <td>@if($tran->user_id)--}}
            {{--                    {{$tran->user->name." ".$tran->user->family}}--}}
            {{--                @endif</td>--}}

            {{--            <td>{{$tran->factory}}</td>--}}

            @if($tran->price>0)
                <td>{{number_format($tran->price)}}</td>
                <td>0</td>
            @else
                <td>0</td>
                <td>{{number_format($tran->price)}}</td>
            @endif
                        <td>{{number_format($tran->remain)}}</td>
                        <td></td>
            {{--            <td>--}}

            {{--                {{$tran->code}}--}}

            {{--            </td>--}}
        </tr>
    @endforeach
</table>
