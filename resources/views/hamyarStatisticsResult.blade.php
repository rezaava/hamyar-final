@extends('panel.layout.layout')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('panel/datatable/datatables.min.css')}}"/>
@endsection
@section('main')
    <div class="page-titles"><h3>لیست فعالیت های {{$admin->name." ".$admin->family}}</h3></div>
    <div class="row">
        <div class="col-12">
            @include('panel.layout.alert')
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <br>
                        <p>سند های تایید شده</p>
                        <table class="table table-bordered">
                            <thead class="thead-dark" style="background-color: #000000">
                            <tr>
                                    <th scope="col" class="text-center">#</th>
                                    <th scope="col" class="text-center">نام شرکت</th>
                                    <th scope="col" class="text-center">نام درخواست دهنده</th>
                                    <th scope="col" class="text-center">کشور</th>
                                    <th scope="col" class="text-center">مرز</th>
                                    <th scope="col" class="text-center">ترخیص کار</th>
                                    <th scope="col" class="text-center">شماره کوتاژ</th>
                                    <th scope="col" class="text-center">تاریخ درخواست</th>
                                    <th scope="col" class="text-center">تاریخ آخرین ویرایش</th>
                                    <th scope="col" class="text-center">عملیات</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php use App\User;$i = 1; ?>
                                @foreach($confirms as $confirm)
                                    <tr>
                                        <th scope="row" class="text-center">{{$i++}}</th>
                                        <td class="text-center">{{$confirm->Factory->name}}</td>
                                        <td class="text-center">{{$confirm->User->FullName}}</td>
                                        <td class="text-center">{{$confirm->country}}</td>
                                        <td class="text-center">{{$confirm->border}}</td>
                                        @php
                                            $tarkhiskar = User::find($confirm->tarkhiskar_id);
                                        @endphp
                                        <td class="text-center">{{$confirm->name." ".$confirm->family}}</td>
                                        <td class="text-center">{{$confirm->kotaj_number}}</td>
                                        <td class="text-center">{{$confirm->jalalicreatedat}}</td>
                                        <td class="text-center">{{$confirm->jalaliupdatedat}}</td>
                                        <td>
                                            <a class="btn btn-success" href="{{Route('request.show',$confirm->id)}}"><i
                                                        class="fas fa- ml-1"></i>مشاهده</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <br>
                        <p>سند های مشاهده شده</p>
                        <table class="table table-bordered">
                            <thead class="thead-dark" style="background-color: #000000">
                            <tr>
                                <th scope="col" class="text-center">#</th>
                                <th scope="col" class="text-center">نام شرکت</th>
                                <th scope="col" class="text-center">نام درخواست دهنده</th>
                                <th scope="col" class="text-center">کشور</th>
                                <th scope="col" class="text-center">مرز</th>
                                <th scope="col" class="text-center">ترخیص کار</th>
                                <th scope="col" class="text-center">شماره کوتاژ</th>
                                <th scope="col" class="text-center">تاریخ درخواست</th>
                                <th scope="col" class="text-center">تاریخ آخرین ویرایش</th>
                                <th scope="col" class="text-center">عملیات</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $i = 1; ?>
                            @foreach($seens as $seen)
                                <tr>
                                    <th scope="row" class="text-center">{{$i++}}</th>
                                    <td class="text-center">{{$seen->Factory->name}}</td>
                                    <td class="text-center">{{$seen->User->FullName}}</td>
                                    <td class="text-center">{{$seen->country}}</td>
                                    <td class="text-center">{{$seen->border}}</td>
                                    @php
                                        $tarkhiskar = User::find($seen->tarkhiskar_id);
                                    @endphp
                                    <td class="text-center">{{$seen->name." ".$seen->family}}</td>
                                    <td class="text-center">{{$seen->kotaj_number}}</td>
                                    <td class="text-center">{{$seen->jalalicreatedat}}</td>
                                    <td class="text-center">{{$seen->jalaliupdatedat}}</td>
                                    <td>
                                        <a class="btn btn-success" href="{{Route('request.show',$seen->id)}}"><i
                                                    class="fas fa- ml-1"></i>مشاهده</a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script type="text/javascript" src="{{asset('panel/datatable/datatables.min.js')}}"></script>
    <script>
        $(document).ready(function () {
            $('#datatable').DataTable();
        });
    </script>
@endsection
