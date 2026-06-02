@section('header')
    <h3 class="page-title">جریمه</h3>

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">جریمه</a></li>
            <li class="breadcrumb-item active" aria-current="page">لیست </li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">جریمه جدید</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <form action="/jarime/create" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row p-2">
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="request_id">شماره درخواست:</label>
                                <input placeholder=" " type="text" class="form-control rtl" id="request_id"
                                    name="request_id" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="kotaj">کوتاژ:</label>
                                <input placeholder=" " type="text" class="form-control rtl" id="kotaj" name="kotaj"
                                    required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="date">تاریخ را بصورت 1402/12/13 وارد کنید:</label>
                                <input placeholder="" type="text" class="form-control rtl" required id="date"
                                    name="date" pattern="1402/[0-9]{2}/[0-9]{2}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row p-2">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="jarime_id">شناسه جریمه:</label>
                                <textarea class="form-control rtl" id="jarime_id" name="jarime_id"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="letter">شناسه نامه:</label>
                                <input placeholder="" type="text" class="form-control rtl" required id="letter"
                                    name="letter">
                            </div>
                        </div>
                    </div>
                </div>


                <div class="form-group">
                    <div class="input-group">
                        <label for="desc">علت:</label>
                        <textarea class="form-control rtl" id="desc" name="desc"></textarea>
                    </div>
                </div>

                <div class="row p-2">
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="input-group">

                                <label for="pardakht">پرداخت کننده:</label>
                                <select id="pardakht" name="pardakht" class="form-control rtl">
                                    <option value="1">کارخانه</option>
                                    <option value="2">شرکت</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="price">مبلغ:</label>
                                <input placeholder="" type="text" class="form-control rtl" required id="price"
                                    name="price">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <div class="input-group">

                                <label for="pay">شیوه پرداخت:</label>
                                <select id="pay" name="pay" class="form-control rtl">
                                    <option value="1">تنخواه</option>
                                    <option value="2">شرکت</option>
                                    <option value="3">خودم</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>


                <button type="submit" class="btn btn-outline-success" style="width: 100%">ذخیره</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive mb-4 mt-4 col-md-12">
                <table id="my-table" class="table table-striped table-bordered" width="100%">
                    <thead>
                        <tr>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">#
                            </th>

                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending"> درخواست دهنده
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending"> کارخانه
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending"> شماره درخواست
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending"> کوتاژ
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending"> تاریخ درخواست
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending"> مبلغ
                            </th>

                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">شناسه جریمه
                            </th>
                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">شناسه نامه
                            </th>

                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">علت
                            </th>

                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">پرداخت کننده
                            </th>

                            <th class="sorting text-center" tabindex="0" aria-controls="range-search" rowspan="1"
                                colspan="1" aria-label="Position: activate to sort column ascending">شیوه پرداخت
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jarimes as $request)
                            <tr>
                                <th scope="row" class="text-center">{{ $request->id }}</th>
                                <td class="text-center">{{ $request['user'] }}</td>

                                <td class="text-center">{{ $request['factory'] }}</td>
                                <td class="text-center">
                                    {{ $request->request_id }}
                                </td>
                                <td class="text-center">{{ $request->kotaj }}</td>
                                <td class="text-center">{{ $request->date }}</td>
                                <td class="text-center">{{ $request->price }}</td>
                                <td class="text-center" onclick="alert('{{ $request['shenasee'] }}')">
                                    {{ $request['shenas'] }}</td>
                                <td class="text-center">{{ $request->letter }}</td>
                                <td class="text-center">{{ $request->desc }}</td>
                                <td class="text-center">{{ $request['pard'] }}</td>
                                <td class="text-center">{{ $request['shive'] }}</td>

                                {{--                            <td> --}}

                                {{--                                <a href="/source/show/{{$request->id}}" class="btn btn-success"> --}}
                                {{--                                    مشاهده --}}
                                {{--                                </a> --}}

                                {{--                            </td> --}}
                        @endforeach
                    </tbody>
                </table>

            </div>
            {{$jarimes->links('pagination::bootstrap-5')}}
        </div>
    </div>
@endsection

@section('js')
    <script>
        function chap(id) {
            ALERT('S')
            alert(id)
        }
    </script>
@endsection

@section('css')
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection

@include('layout.master')
