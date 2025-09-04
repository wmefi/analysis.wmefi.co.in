<!DOCTYPE HTML>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Login | <?php echo e(config('settings.APP_NAME')); ?></title>
	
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
    <link rel="icon" href="<?php echo e(asset('frontend/images/favicon.ico')); ?>" type="image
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
                            <h2><center style="color: white;"> <?php echo e(config('settings.APP_NAME')); ?> Survey's</center></h2>
                        </div>
                    </div>
                    <br/><br/>
                    <div class="row">
                        <div class="col-1 col-lg-2"></div>
                        <div class="col-10 col-lg-8" style=" border-radius: 5px; background-color: white;">
                            
                            <h5 style="margin-top:15px;font-weight:600"><center>Login</center></h5>
                            <?php if(session('surveyclose_msg')): ?>
                                <div class="alert alert-danger">
                                    <?php echo e(session('surveyclose_msg')); ?>

                                </div>
                            <?php endif; ?>
                            <div class=row>
                                <div class="col-12 col-lg-12">
                                    <form method="POST" action="<?php echo e(route('verifyCaptcha')); ?>">
                                    <?php echo csrf_field(); ?>
                                        <label>Mobile</label>
                                        <input value="<?php echo e(old('mobile')); ?>" name="mobile" class="form-control" type="text" placeholder="Enter Mobile" />
                                        <?php $__errorArgs = ['mobile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="" role="alert">
                                                <strong style="color: red;"><?php echo e($message); ?></strong>
                                            </span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        <br/>
                                        <label>Captcha</label>
                                        <input type="text" name="captchavalue" class="form-control" placeholder="Enter Captcha" />
                                        <?php $__errorArgs = ['captchavalue'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="" role="alert">
                                                <strong style="color: red;"><?php echo e($message); ?></strong>
                                            </span>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                        <input type="hidden" name="flag" value="1"/>
                                        <div style="width: 100%;margin:5px">
                                            <center>
                                                <label>Your Captcha : </label>
                                                <img src="<?php echo e(url('/getCaptcha')); ?>">
                                            </center>
                                        </div>

                                        <?php if(session('captcha_msg')): ?>
                                        <div class="alert alert-danger">
                                            <?php echo e(session('captcha_msg')); ?>

                                        </div>
                                        <?php endif; ?>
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
    <script src="<?php echo e(asset('frontend/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/js/jquery.min.js')); ?>"></script>
</body>
</html><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/auth/login.blade.php ENDPATH**/ ?>