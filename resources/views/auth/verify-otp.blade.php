<!DOCTYPE HTML>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Login | {{ config('settings.APP_NAME') }}</title>
	
        <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300" rel="stylesheet"> 
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
    <style>
	body{
		background-color: #9f4990;
		font-family: 'Roboto Condensed', sans-serif;
	}
	.loginBtn{
		width: 120px;
		background-color: black;
		border-radius: 8px;
		color: white;
	}
	.form-control{
		background-color: #fff;
		border-radius: 8.25px;
		border: 1px solid #c2c2c2;
	}
    .alert-box {
	padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;     
    }

    .success {
    color: #3c763d;
    background-color: #dff0d8;
    border-color: #d6e9c6;
    display: none;
    }
    </style>
    <!-- Browswer Tab Logo -->
    <link rel="icon" href="{{asset('frontend/images/favicon.ico')}}" type="image/x-icon">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-lg-3"></div>
            <div class="col-12 col-lg-6">
                <div class="row" style="margin-top: 10vh;letter-spacing: 8px; color: white">
                        <div class="col-12 col-lg-12">
                            <h3><center style="color: white;">WELCOME TO THE</center></h3>
                        </div>

                    </div>  
                    <div class="row" style="letter-spacing: 5px; color: white">
                        <div class="col-12 col-lg-12">
                            <h2><center style="color: white;">{{ config('settings.APP_NAME') }} Survey's</center></h2>
                        </div>
                    </div>
                    <br/><br/>
                    <div class="row">
                        <div class="col-1 col-lg-2"></div>
                        <div class="col-10 col-lg-8" style=" border-radius: 5px; background-color: white;">
                            <h5 style="margin-top:15px;font-weight:600"><center>Enter OTP</center></h5>
                            <div class=row>
                                <div class="col-12 col-lg-12">
                                    <form method="POST" action="{{ url('verifyOTP') }}">
                                    @csrf
                                        <label>OTP</label>
                                        <input name="otp" class="form-control" type="text">
                                        <br/>
                                        @error('otp')
                                            <span class="" role="alert">
                                                <strong style="color: red;">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        @if (session('incorrect_otp'))
                                        <div id="incorrect_otp" class="alert alert-success">
                                            {{ session('incorrect_otp') }}
                                        </div>
                                        @endif
                                        <div class="alert-box success">We sent you a code. It may take a few minutes to arrive.</div>
                                        <br/>
                                        <div style="width: 100%;">
                                            <center>
                                                <a href="{{url('login')}}" style="float: left;">Back to Login</a>
                                                <input type="hidden" name="token" value="{{$token}}" />
                                                <input type="submit" class="btn loginBtn">
                                            </center><br/>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-1 col-lg-2"></div>

                    </div>
            </div>
            <div class="col-lg-3"></div>
        </div>
    </div>
    <script>
        $("#resend").click(function() {
            jQuery.ajax({url: '/resendOTP'});
            $( "div.success" ).fadeIn( 300 ).delay( 2000 ).fadeOut( 400 );
            $('#incorrect_otp').remove();
        });
    </script>
    <script src="{{asset('frontend/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('frontend/js/jquery.min.js')}}"></script>
</body>
</html>