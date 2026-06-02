@section('header')
    <h3 class="page-title">لیست گواهی از مبدا</h3>

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">گواهی از مبدا</a></li>
            <li class="breadcrumb-item active" aria-current="page">لیست </li>
        </ol>
    </nav>
@endsection

@section('content')


    <div class="card">
        <div class="card-body">

            <div class="table-responsive mb-4 mt-4 col-md-12">

                <table id="my-table" class="table table-striped table-bordered" width="100%">
                    <thead>
                    <tr>
                        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                            aria-label="Position: activate to sort column ascending">#
                        </th>

                        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                            aria-label="Position: activate to sort column ascending"> درخواست دهنده
                        </th>
                        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                            aria-label="Position: activate to sort column ascending"> کارخانه
                        </th>
                        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                            aria-label="Position: activate to sort column ascending"> وضعیت
                        </th>
                        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                            aria-label="Position: activate to sort column ascending"> کوتاژ
                        </th>
                        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                            aria-label="Position: activate to sort column ascending"> تاریخ درخواست
                        </th>
                        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                            aria-label="Position: activate to sort column ascending"> بررسی کننده
                        </th>

                        <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1" colspan="1"
                            aria-label="Position: activate to sort column ascending">عملیات
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($sources as $request)
                        <tr>
                            <th scope="row" class="text-center">{{$request->id}}</th>
                            <td class="text-center">{{$request['user']}}</td>

                            <td class="text-center">{{$request['factory']}}</td>
                            <td class="text-center">
                                {{$request['st']}}
                            </td>
                            <td class="text-center">{{$request->kotaj}}</td>
                            <td class="text-center">{{$request['jalalicreatedat']}}</td>
                            <td class="text-center">{{$request['seener']}}</td>

                            <td>

                                    <a href="/source/show/{{$request->id}}" class="btn btn-success">
                                        مشاهده
                                    </a>

                             </td>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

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
