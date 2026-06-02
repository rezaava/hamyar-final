@section('header')
    <h3 class="page-title">لیست مرز ها</h3>

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">مرز ها</a></li>
            <li class="breadcrumb-item active" aria-current="page">لیست مرز ها</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">

        <div class="col-3"></div>

        <div class="card col-6">
            <div class="card-header">
                <h3 class="card-title">افزودن کشور</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="/border/country" method="post">
                    @csrf

                    <div class="form-group">

                        <div class="input-group">

                            <input placeholder="کشور" type="text" class="form-control rtl" name="name"
                                value="{{ old('title') }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-success" style="width: 100%">ذخیره</button>
                </form>
            </div>
        </div>

    </div>

    <div class="card">
        <div class="card-body">
            <div id="accordion">
                @foreach ($countries as $country)
                    <div class="card">
                        <div class="card-header">
                            <a class="btn" data-bs-toggle="collapse" href="#collapse{{$country->id}}">
                                {{ $country->name }}
                            </a>
                        </div>
                        <div id="collapse{{$country->id}}" class="collapse" data-bs-parent="#accordion">
                            <div class="card-body">
                                <div class="row" style="margin-right: 20px; margin-left: 20px; margin-bottom: 50px;">
                                    <div class="col-12 row">
                                        <p style="margin: 0 auto; font-size: 25px;">{{ $country->name }}
                                            :</p>
                                    </div>
                                    @foreach ($country->borders as $border)
                                        <div class="card bg-white text-center p-3 col-lg-3">
                                            <p style="font-size: 20px;">{{ $border->name }}</p>
                                            <small class="text-black" style="font-size: 15px;">
                                                @if ($border->price == 0)
                                                    رایگان
                                                @else
                                                    {{ $border->price }} تومان
                                                @endif
                                            </small>
                                            <div class="row">
                                                <form style="margin-right: auto; margin-left: 20px"
                                                    action="/border/edit/{{ $border->id }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-outline-warning btn-floating">
                                                        ویرایش
                                                    </button>
                                                </form>

                                            </div>
                                        </div>
                                    @endforeach

                                    <div class="card bg-white text-center p-3 col-lg-3">
                                        <p style="font-size: 15px; color: #0ba360;">افزودن مرز جدید
                                            به {{ $country->name }}</p>
                                        <form action="/border/add/{{ $country->id }}" method="post">
                                            @csrf

                                            <div class="form-group">

                                                <div class="input-group">

                                                    <input placeholder="نام مرز" type="text" class="form-control rtl"
                                                        name="name" value="{{ old('title') }}">

                                                    <input placeholder="قیمت مرز (تومان)" type="text"
                                                        class="form-control rtl" name="price" value="{{ old('price') }}">
                                                </div>
                                            </div>
                                            <button style="margin: 0 auto;" type="submit"
                                                class="btn btn-success btn-uppercase">افزودن مرز
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
@endsection

@section('js')
@endsection

@section('css')
    <title>لیست مرز ها - یزد ترخیص</title>

    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
@endsection

@include('layout.master')
