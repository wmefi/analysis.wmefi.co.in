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
    </style>
    <!-- Browswer Tab Logo -->
    <link rel="icon" href="{{asset('frontend/images/favicon.ico')}}" type="image
          /x-icon">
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
                            <h2><center style="color: white;"> {{ config('settings.APP_NAME') }} Survey's</center></h2>
                        </div>
                    </div>
                    <br/><br/>
                    <div class="row">
                        <div class="col-1 col-lg-2"></div>
                        <div class="col-10 col-lg-8" style=" border-radius: 5px; background-color: white;">
                            <h5 style="margin-top:15px;font-weight:600"><center>Login</center></h5>
                            <div class=row>
                                <div class="col-12 col-lg-12">
                                    <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                        <label>Email</label>
                                        <input value="{{old('mobile')}}" name="mobile" class="form-control" type="text">
                                        @error('mobile')
                                            <span class="" role="alert">
                                                <strong style="color: red;">{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <br/>
                                        <label class="form-label text-left">Password</label>
                                        <input name="password" class="form-control" type="password">
                                        @error('password')
                                        <span class="" role="alert">
                                            <strong style="color: red;">{{ $message }}</strong>
                                        </span>
                                        @enderror
                                        <br/>
                                        @if (session('success_msg'))
                                        <div class="alert alert-success">
                                            {{ session('success_msg') }}
                                        </div>
                                        @endif

                                        <!--<div style="width: 100%;">
                                            <div style="float:left">
                                                <a href="{{url('/forgotpasswordform')}}">Forgot/Change Password</a>
                                            </div>
                                            <div style="float:right">
                                                <a href="{{url('/signupform')}}">Sign Up</a>
                                            </div>
                                        </div>-->
                                        <div style="width: 100%;">
                                            <center>
                                                <input type="submit" class="btn loginBtn" name="login" value="Login">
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
    <script src="{{asset('frontend/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('frontend/js/jquery.min.js')}}"></script>
</body>
</html>