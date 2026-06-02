<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سامانه اتوماسیون همیار ترخیص</title>

    <link href="{{asset('boot/bootstrap.rtl.min.css')}}" rel="stylesheet">
    <script src="{{ asset('boot/bootstrap.bundle.min.js') }}"></script>


    <!-- link -->
    <link rel="stylesheet" href="{{ asset('login/assets/main.css') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon.png">

</head>

<body>

    <div class="footer text-center float-bg lazy-bg appear-animate"
        data-animation-options="{
        'name': 'fadeIn', 'delay': '.4s'
    }" id="section-support"
        style="height:100vh;background-repeat:no-repeat;background-image: url({{ asset('login/assets/image/background.jpg') }}); background-size: 110%;
            background-color: #222427; background-position: 0 0;">

        <div class="footer-middle" id="footer-middle">
            <div class="container">

                <!-- <a href="#" class="btn btn-rounded btn-gradient btn-dark btn-purchase grad-reverse mb-10 appear-animate"
                data-animation-options="{
                    'name': 'fadeIn', 'delay': '.5s'
                    }">اکنون وارد شوید!</a> -->
                <div class="card" style="align-items: center;">
                    <div class=" col-md-12">
                        <img src="{{ asset('login/assets/image/hhh.png') }}" alt="logo"
                            style="width: 200px;margin-top: 25px;" />
                    </div>
                    <form class="card-form" action="/login-post" method="post">
                        @CSRF
                        <div class="input">
                            <input type="text" name="mobile" class="input-field" value="" required />
                            <label class="input-label">شماره تماس </label>
                        </div>

                        <div class="action mb-4">
                            <button style="width:100%" class="action-button">دریافت کد یکبار مصرف
                            </button>
                        </div>
                        <!--<div class="input mt-4">-->
                        <!--    <input type="text" class="input-field" value="" required />-->
                        <!--    <label class="input-label"> کد ارسالی </label>-->
                        <!--</div>-->

                        <!--<div class="action">-->
                        <!--    <a href="#" class="action-button-2">ورود</a href="#">-->
                        <!--    </a>-->
                        <!--</div>-->
                    </form>
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mt-3 w-25">
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if (Session::has('failed'))
                        <p class="text-danger">
                            {{ Session::get('fail') }}

                        </p>
                    @endif

                </div>

            </div>
        </div>ّ
    </div>


    <!-- Landing CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('login/assets/landing/css/landing.min.css') }}">

    <!-- Javascript -->
    <script src="{{ asset('login/assets/landing/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('login/assets/landing/vendor/jquery.count-to/jquery.count-to.min.js') }}" async="async"></script>
    <script src="{{ asset('login/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('login/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('login/assets/landing/js/main.min.js') }}"></script>
    <script src="{{ asset('login/assets/landing/js/landing.min.js') }}" async="async"></script>
</body>

</html>
