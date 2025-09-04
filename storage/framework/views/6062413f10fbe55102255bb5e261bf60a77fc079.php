<!DOCTYPE HTML>
<html>

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title><?php echo e(config('settings.APP_NAME')); ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Free HTML5 Website Template by freshdesignweb.com" />
        <meta name="keywords" content="free website templates, free html5, free template, free bootstrap, free website template, html5, css3, mobile first, responsive"
              />
        <meta name="author" content="freshdesignweb.com" />
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <!-- <link href="https://fonts.googleapis.com/css?family=Droid+Sans" rel="stylesheet"> -->
        <!-- Animate.css -->
        <!--<link rel="icon" href="<?php echo e(asset('frontend/images/favicon.ico')); ?>" type="image/x-icon">-->

        <!-- Animate.css -->
        <link rel="stylesheet" href="<?php echo e(asset('frontend/css/animate.css')); ?>">
        <!-- Icomoon Icon Fonts-->
        <link rel="stylesheet" href="<?php echo e(asset('frontend/css/icomoon.css')); ?>">
        <!-- Themify Icons-->
        <link rel="stylesheet" href="<?php echo e(asset('frontend/css/themify-icons.css')); ?>">
        <!-- Bootstrap  -->
        <link rel="stylesheet" href="<?php echo e(asset('frontend/css/bootstrap.css')); ?>">
        <!-- Magnific Popup -->
        <link rel="stylesheet" href="<?php echo e(asset('frontend/css/magnific-popup.css')); ?>">
        <!-- Owl Carousel  -->
        <link rel="stylesheet" href="<?php echo e(asset('frontend/css/owl.carousel.min.css')); ?>">
        <link rel="stylesheet" href="<?php echo e(asset('frontend/css/owl.theme.default.min.css')); ?>">
        <!-- Flexslider -->
        <link rel="stylesheet" href="<?php echo e(asset('frontend/css/flexslider.css')); ?>">
        <!-- Theme style  -->
        <link rel="stylesheet" href="<?php echo e(asset('frontend/css/style.css')); ?>">
        <link rel="stylesheet" href="<?php echo e(asset('frontend/css/materialize.min.css')); ?>">
        <link rel="stylesheet" href="<?php echo e(asset('frontend/css/font-awesome.min.css')); ?>">

        <!-- Modernizr JS -->
        <script src="<?php echo e(asset('frontend/js/modernizr-2.6.2.min.js')); ?>"></script>
        <?php echo $__env->yieldContent('custom_css'); ?>
    </head>

    <body>

        <div class="hansa-loader"></div>

        <div id="page">
            <?php echo $__env->make('layouts/header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>      

            <?php echo $__env->yieldContent('content'); ?>

            <?php echo $__env->make('layouts/footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="gototop js-top">
            <a href="#" class="js-gotop"><i class="icon-arrow-up"></i></a>
        </div>
        <!-- jQuery -->
        <script src="<?php echo e(asset('frontend/js/jquery.min.js')); ?>"></script>
        <!-- jQuery Easing -->
        <script src="<?php echo e(asset('frontend/js/jquery.easing.1.3.js')); ?>"></script>
        <!-- Bootstrap -->
        <script src="<?php echo e(asset('frontend/js/bootstrap.min.js')); ?>"></script>
        <!-- Waypoints -->
        <script src="<?php echo e(asset('frontend/js/jquery.waypoints.min.js')); ?>"></script>
        <!-- Carousel -->
        <script src="<?php echo e(asset('frontend/js/owl.carousel.min.js')); ?>"></script>
        <!-- countTo -->
        <script src="<?php echo e(asset('frontend/js/jquery.countTo.js')); ?>"></script>
        <!-- Flexslider -->
        <script src="<?php echo e(asset('frontend/js/jquery.flexslider-min.js')); ?>"></script>
        <!-- Magnific Popup -->
        <script src="<?php echo e(asset('frontend/js/jquery.magnific-popup.min.js')); ?>"></script>
        <script src="<?php echo e(asset('frontend/js/magnific-popup-options.js')); ?>"></script>
        <!-- Main -->
        <script src="<?php echo e(asset('frontend/js/main.js')); ?>"></script>

        <script src="<?php echo e(asset('frontend/js/hansapeginate.js')); ?>"></script>

        <?php echo $__env->yieldContent('custom_js'); ?>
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
</html><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/layouts/app.blade.php ENDPATH**/ ?>