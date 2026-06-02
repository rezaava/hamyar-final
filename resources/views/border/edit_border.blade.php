@section('header')
    <h3 class="page-title">ویرایش مرز</h3>

    <!-- begin::breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">مرز ها</a></li>
            <li class="breadcrumb-item active" aria-current="page">ویرایش مرز</li>
        </ol>
    </nav>
@endsection

@section('content')

    <div class="row">

        <div class="col-4"></div>

        <div class="card bg-white text-center p-3 col-lg-3">
            <p style="font-size: 15px; color: #0ba360;">ویرایش مرز</p>
            <form action="/border/edit/{{$border->id}}" method="post">
                @csrf

                <div class="form-group">

                    <div class="input-group">

                        <input placeholder="نام مرز" type="text" class="form-control rtl"
                               name="name" value="{{$border->name}}">

                        <input placeholder="قیمت مرز (تومان)" type="text" class="form-control rtl"
                               name="price" value="{{$border->price}}">
                    </div>
                </div>
                <button style="margin: 0 auto;" type="submit" class="btn btn-success btn-uppercase">ویرایش مرز</button>
            </form>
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
