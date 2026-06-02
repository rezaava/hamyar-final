 @section('css')
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/css/samples.css')}}">
    <link rel="stylesheet" href="{{asset('panel/ckeditor/samples/toolbarconfigurator/lib/codemirror/neo.css')}}">
    <link rel="stylesheet" href="{{asset('panel/assets/plugins/bootstrap-select/bootstrap-select.min.css')}}">
@endsection
@section('content')
<div>
    <h1>
        q
    </h1>
</div>
    <section class="content">
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">لیست اطلاعیه ها</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        @if(count($notifications)>0)
                            <div class="table-responsive">
                            <table style="text-align: center" id="example1" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th style="text-align: center">شناسه</th>
                                    <th style="text-align: center">عنوان</th>
                                    <th style="text-align: center">شرح</th>
                                    <td style="text-align: center">از</td>
                                    <td style="text-align: center">تا</td>
                                    <td style="text-align: center"></td>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($notifications as $notification)
                                    <tr>
                                        <td style="text-align: center">{{$notification->id}}</td>
                                        <td style="text-align: center">{{$notification->title}}</td>
                                        <td style="text-align: center">{{$notification->message}}</td>
                                        <td style="text-align: center">{{$notification->jalali['start']}}</td>
                                        <td style="text-align: center">{{$notification->jalali['end']}}</td>
                                        <td style="text-align: center"><a href="/message/delete/{{$notification->id}}" style="color: red">  حذف </a></td>
                                        {{--<form action="/message/delete/{{$notification->id}}" method="post">--}}
                                            {{--@csrf--}}
                                            {{--<td>--}}
                                                {{--<button type="submit" class="btn btn-outline-danger"><i--}}
                                                            {{--class="fa fa-trash-o"></i></button>--}}
                                            {{--</td>--}}
                                        {{--</form>--}}
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                            </div>
                    </div>
                    <!-- /.card-body -->
                    @else
                        <div class="alert alert-danger" role="alert">
                            اطلاعیه ای جهت نمایش وجود ندارد

                        </div>

                    @endif
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
@endsection
@section("js")
    <script src="{{asset("styles/dashboard/plugins/datatables/jquery.dataTables.js")}}"></script>
    <script src="{{asset("styles/dashboard/plugins/datatables/dataTables.bootstrap4.js")}}"></script>
    <script>
        $(function () {
            $("#example1").DataTable({
                "language": {
                    "paginate": {
                        "next": "بعدی",
                        "previous": "قبلی"
                    }
                },
                "info": false,
                "paging": true,
                "lengthChange": false,
                "searching": false,
                "ordering": true,
                "autoWidth": false
            });
        });
    </script>
@endsection
@extends('layout.master')
