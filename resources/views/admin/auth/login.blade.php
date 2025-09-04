<html lang="en">
    <head>
        <title>Admin {{ config('settings.APP_NAME') }} Surveys</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="description" content="#">
        <meta name="keywords" content="{{ config('settings.APP_NAME') }}">
        <meta name="author" content="#">
        <link rel="icon" href="{{asset('admin/assets/images/favicon.ico')}}" type="image/x-icon">
        <link href="{{asset('https://fonts.googleapis.com/css?family=Open+Sans:400,600,800')}}" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="{{asset('admin/bower_components/bootstrap/css/bootstrap.min.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/icon/themify-icons/themify-icons.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/icon/icofont/css/icofont.css')}}">
        <link rel="stylesheet" type="text/css" href="{{asset('admin/assets/css/style.css')}}">
    </head>
    <body class="fix-menu">

        <div class="theme-loader">
            <div class="ball-scale">
                <div class='contain'>
                    <div class="ring"><div class="frame"></div></div>
                    <div class="ring"><div class="frame"></div></div>
                    <div class="ring"><div class="frame"></div></div>
                    <div class="ring"><div class="frame"></div></div>
                    <div class="ring"><div class="frame"></div></div>
                    <div class="ring"><div class="frame"></div></div>
                    <div class="ring"><div class="frame"></div></div>
                    <div class="ring"><div class="frame"></div></div>
                    <div class="ring"><div class="frame"></div></div>
                    <div class="ring"><div class="frame"></div></div>
                </div>
            </div>
        </div>

        <section class="login-block">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <form  class="md-float-material form-material" method="POST" action="{{ url('admin/login') }}">
                            @csrf
                            <div class="auth-box card">
                                <div class="card-block">
                                    <div class="row m-b-20">
                                        <div class="col-md-12">
                                            <h3 class="text-center">Sign In</h3>
                                        </div>
                                    </div>
                                    @if (Session::has('error_msg'))
                                    <div class="alert alert-danger background-danger">
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="margin-top: 2px;">
                                            <i class="icofont icofont-close-line-circled text-white"></i>
                                        </button>
                                        <strong>Sorry!</strong> {{ Session::get('error_msg') }}
                                    </div>
                                    @endif
                                    <div class="form-group form-primary">
                                        <input id="email" type="text" placeholder="Email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" autocomplete="email" autofocus />
                                       @error('email')
                                        <span class="form-bar" role="alert" style="color: red;">
                                            {{ $message }}
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="form-group form-primary">
                                        <input id="password" type="password" placeholder="Password" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="current-password" />
                                       @error('password')
                                        <span class="form-bar" role="alert" style="color: red;">
                                            {{ $message }}
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="row m-t-30">
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-b-20"> {{ __('Login') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <script src="{{asset('admin/bower_components/jquery/js/jquery.min.js')}}"></script>
        <script src="{{asset('admin/bower_components/jquery-ui/js/jquery-ui.min.js')}}"></script>
        <script src="{{asset('admin/bower_components/popper.js/js/popper.min.js')}}"></script>
        <script src="{{asset('admin/bower_components/bootstrap/js/bootstrap.min.js')}}"></script>
        <script src="{{asset('admin/rocket-loader.min.js')}}" data-cf-settings="faa5c40cb67518dc6dd343ac-|49" defer=""></script>
        <script type="text/javascript">
$(document).ready(function () {
    $(function () {
        $('[data-toggle="tooltip"]').tooltip()
    }), $(".theme-loader").fadeOut("slow", function () {
        $(this).remove()
    });
});
        </script>
    </body>
</html>