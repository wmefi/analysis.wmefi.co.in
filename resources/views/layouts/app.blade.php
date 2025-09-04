<!DOCTYPE HTML>
<html>

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>{{ config('settings.APP_NAME') }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Free HTML5 Website Template by freshdesignweb.com" />
        <meta name="keywords" content="free website templates, free html5, free template, free bootstrap, free website template, html5, css3, mobile first, responsive"
              />
        <meta name="author" content="freshdesignweb.com" />
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- <link href="https://fonts.googleapis.com/css?family=Droid+Sans" rel="stylesheet"> -->
        <!-- Animate.css -->
        <!--<link rel="icon" href="{{asset('frontend/images/favicon.ico')}}" type="image/x-icon">-->

        <!-- Animate.css -->
        <link rel="stylesheet" href="{{asset('frontend/css/animate.css')}}">
        <!-- Icomoon Icon Fonts-->
        <link rel="stylesheet" href="{{asset('frontend/css/icomoon.css')}}">
        <!-- Themify Icons-->
        <link rel="stylesheet" href="{{asset('frontend/css/themify-icons.css')}}">
        <!-- Bootstrap  -->
        <link rel="stylesheet" href="{{asset('frontend/css/bootstrap.css')}}">
        <!-- Magnific Popup -->
        <link rel="stylesheet" href="{{asset('frontend/css/magnific-popup.css')}}">
        <!-- Owl Carousel  -->
        <link rel="stylesheet" href="{{asset('frontend/css/owl.carousel.min.css')}}">
        <link rel="stylesheet" href="{{asset('frontend/css/owl.theme.default.min.css')}}">
        <!-- Flexslider -->
        <link rel="stylesheet" href="{{asset('frontend/css/flexslider.css')}}">
        <!-- Theme style  -->
        <link rel="stylesheet" href="{{asset('frontend/css/style.css')}}">
        <link rel="stylesheet" href="{{asset('frontend/css/materialize.min.css')}}">
        <link rel="stylesheet" href="{{asset('frontend/css/font-awesome.min.css')}}">

        <!-- Modernizr JS -->
        <script src="{{asset('frontend/js/modernizr-2.6.2.min.js')}}"></script>
        @yield('custom_css')
    </head>

    <body>

        <div class="hansa-loader"></div>

        <div id="page">
            @include('layouts/header')      

            @yield('content')

            @include('layouts/footer')
        </div>
        <div class="gototop js-top">
            <a href="#" class="js-gotop"><i class="icon-arrow-up"></i></a>
        </div>
        <!-- jQuery -->
        <script src="{{asset('frontend/js/jquery.min.js')}}"></script>
        <!-- jQuery Easing -->
        <script src="{{asset('frontend/js/jquery.easing.1.3.js')}}"></script>
        <!-- Bootstrap -->
        <script src="{{asset('frontend/js/bootstrap.min.js')}}"></script>
        <!-- Waypoints -->
        <script src="{{asset('frontend/js/jquery.waypoints.min.js')}}"></script>
        <!-- Carousel -->
        <script src="{{asset('frontend/js/owl.carousel.min.js')}}"></script>
        <!-- countTo -->
        <script src="{{asset('frontend/js/jquery.countTo.js')}}"></script>
        <!-- Flexslider -->
        <script src="{{asset('frontend/js/jquery.flexslider-min.js')}}"></script>
        <!-- Magnific Popup -->
        <script src="{{asset('frontend/js/jquery.magnific-popup.min.js')}}"></script>
        <script src="{{asset('frontend/js/magnific-popup-options.js')}}"></script>
        <!-- Main -->
        <script src="{{asset('frontend/js/main.js')}}"></script>

        <script src="{{asset('frontend/js/hansapeginate.js')}}"></script>

        @yield('custom_js')
        <script>
    // $(".carousel").swipe({

    // 	swipe: function (event, direction, distance, duration, fingerCount, fingerData) {

    // 		if (direction == 'left') $(this).carousel('next');
    // 		if (direction == 'right') $(this).carousel('prev');

    // 	},
    // 	allowPageScroll: "vertical"

    // });
    $(document).ready(function () {
        $('#post').click(function () {

            $('#medical').removeClass("active");
            $(this).addClass("active");
        });
        $('#medical').click(function () {

            $('#post').removeClass("active");
            $(this).addClass("active");
        });
    });
        </script>
    </body>
</html>