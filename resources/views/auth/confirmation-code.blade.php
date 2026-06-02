<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سامانه اتوماسیون همیار ترخیص</title>

    <link href="{{asset('boot/bootstrap.rtl.min.css')}}" rel="stylesheet">
    <script src="{{ asset('boot/bootstrap.bundle.min.js') }}"></script>


    <!-- link -->
    <link rel="stylesheet" href="{{asset('login/assets/main.css')}}">

</head>

<body>

    <div class="footer text-center float-bg lazy-bg appear-animate" data-animation-options="{
        'name': 'fadeIn', 'delay': '.4s'
    }" id="section-support" style="height:100vh;background-repeat:no-repeat;background-image: url({{asset('login/assets/image/background.jpg')}}); background-size: 110%; 
            background-color: #222427; background-position: 0 0;">

        <div class="footer-middle" id="footer-middle">
            <div class="container">

                <!-- <a href="#" class="btn btn-rounded btn-gradient btn-dark btn-purchase grad-reverse mb-10 appear-animate"
                data-animation-options="{
                    'name': 'fadeIn', 'delay': '.5s'
                    }">اکنون وارد شوید!</a> -->
                <div class="card" style="align-items: center;">
                    <div class=" col-md-12">
                        <img src="{{asset('login/assets/image/hhh.png')}}" alt="logo" style="width: 200px;margin-top: 25px;" />
                    </div>
                    <form class="card-form" action="/check-code/{{$id}}" method="post">
                        @CSRF
                            <h1>{{session('check-code')}}</h1>

                        <div class="input">
                            <input type="text" name="code" class="input-field" value="" required />
                            <label class="input-label">کد </label>
                        </div>

                        <div class="action mb-4">
                            <button style="width:100%"  class="action-button">ورود 
                            </button>
                        </div>
                        <!--<div class="input mt-4">-->
                        <!--    <input type="text" class="input-field" value="" required />-->
                        <!--    <label class="input-label"> کد ارسالی </label>-->
                        <!--</div>-->

                        <div class="action">
                            <a href="/" class="action-button-2">
                                تعویض شماره
                                </a href="#">
                            </a>
                        </div>
                    </form>

                </div>

            </div>
        </div>ّ
    </div>


    <!-- Landing CSS -->
    <link rel="stylesheet" type="text/css" href="{{asset('login/assets/landing/css/landing.min.css')}}">

    <!-- Javascript -->
    <script src="{{asset('login/assets/landing/vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('login/assets/landing/vendor/jquery.count-to/jquery.count-to.min.js')}}" async="async"></script>
    <script src="{{asset('login/assets/vendor/swiper/swiper-bundle.min.js')}}"></script>
    <script src="{{asset('login/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js')}}"></script>
    <script src="{{asset('login/assets/landing/js/main.min.js')}}"></script>
    <script src="{{asset('login/assets/landing/js/landing.min.js')}}" async="async"></script>
    
    
    {{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}
    @if (Session::has('success'))
        <script>
            Swal.fire({
                position: "top-end",
                icon: "success",
                text: "{{ Session::get('success') }}",
                showConfirmButton: false,
                width: 400,
                timer: 2000,
            });
        </script>
    @endif
    @if (Session::has('fail'))
        <script>
            Swal.fire({
                position: "top-end",
                icon: "error",
                text: "{{ Session::get('fail') }}",
                showConfirmButton: false,
                width: 400,
                timer: 2000,
            });
        </script>
    @endif
    @if (Session::has('code'))
        <script>
            Swal.fire({
                position: "top-end",
                icon: "error",
                text: "{{ Session::get('code') }}",
                showConfirmButton: false,
                width: 400,
                timer: 5000,
            });
        </script>
    @endif
</body>

</html>