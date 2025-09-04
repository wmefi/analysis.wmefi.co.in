<!DOCTYPE html>
<html lang="en">
    <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <head>
        <title>Admin <?php echo e(config('settings.APP_NAME')); ?> Surveys </title>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="#">
        <meta name="keywords" content="Admin , Responsive, Landing, Bootstrap, App, Template, Mobile, iOS, Android, apple, creative app">
        <meta name="author" content="#">
        <!-- Favicon icon -->
        <!-- <link rel="icon" href="<?php echo e(asset("admin\assets\images\favicon.ico")); ?>" type="image/x-icon"> -->
        
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/bootstrap/css/bootstrap.min.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/icon/feather/css/feather.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/icon/icofont/css/icofont.css")); ?>">

        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/pnotify/css/pnotify.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/pnotify/css/pnotify.brighttheme.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/pnotify/css/pnotify.buttons.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/pnotify/css/pnotify.history.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/pnotify/css/pnotify.mobile.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/pages/pnotify/notify.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/icon/themify-icons/themify-icons.css")); ?>">

        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/pages/j-pro/css/demo.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/pages/j-pro/css/font-awesome.min.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/pages/j-pro/css/j-pro-modern.css")); ?>">

        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/fullcalendar/css/fullcalendar.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/fullcalendar/css/fullcalendar.print.css")); ?>" media='print'>

        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/css/style.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/css/jquery.mCustomScrollbar.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/tagsinput/css/bootstrap-tagsinput.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/bootstrap-multiselect/css/bootstrap-multiselect.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/multiselect/css/multi-select.css")); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/sweetalert/css/sweetalert.css")); ?>">
        <?php echo $__env->yieldContent('custom_css'); ?>
    </head>
    
    <body>
        <!-- Pre-loader start -->
        <div class="theme-loader">
            <div class="ball-scale">
                <div class='contain'>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                    <div class="ring">
                        <div class="frame"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Pre-loader end -->


        <div id="pcoded" class="pcoded">
            <div class="pcoded-overlay-box"></div>
            <div class="pcoded-container navbar-wrapper">
                <?php echo $__env->make('admin.layouts.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="pcoded-main-container">
                    <div class="pcoded-wrapper">
                        <?php echo $__env->make('admin.layouts.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        <div class="pcoded-content">
                            <div class="pcoded-inner-content">
                                <div class="main-body">
                                    <?php echo $__env->yieldContent('content'); ?>
                                </div>                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <script src="<?php echo e(asset("admin/js/jquery-3.3.1.min.js")); ?>"></script>      
        <!-- <script src="<?php echo e(asset("admin/bower_components/jquery-ui/js/jquery-ui.min.js")); ?>"></script> -->
        <script src="<?php echo e(asset("admin/bower_components/popper.js/js/popper.min.js")); ?>"></script>
        <script  src="<?php echo e(asset("admin/bower_components/bootstrap/js/bootstrap.min.js")); ?>"></script>

        <script  src="<?php echo e(asset("admin/bower_components/jquery-slimscroll/js/jquery.slimscroll.js")); ?>"></script>

        <script  src="<?php echo e(asset("admin/bower_components/modernizr/js/modernizr.js")); ?>"></script>

        <script src="<?php echo e(asset("admin/assets/js/jquery.mCustomScrollbar.concat.min.js")); ?>" ></script>
        <!--<script  src="<?php echo e(asset("admin/assets/js/SmoothScroll.js")); ?>"></script>-->
        <script src="<?php echo e(asset("admin/assets/js/pcoded.min.js")); ?>" type="text/javascript"></script>

        <script src="<?php echo e(asset("admin/assets/js/vartical-layout.min.js")); ?>" type="text/javascript"></script>

        <script src="<?php echo e(asset("admin/assets/js/script.min.js")); ?>"></script>


        <script src="<?php echo e(asset("admin/rocket-loader.min.js")); ?>" data-cf-settings="a48f90a22baa47ef1b3fa91d-|49" defer=""></script>
        <script src="<?php echo e(asset("admin/bower_components/pnotify/js/pnotify.js")); ?>"></script>
        <script src="<?php echo e(asset("admin/assets/pages/pnotify/notify.js")); ?>"></script>
        <script  src="<?php echo e(asset("admin/bower_components/pnotify/js/pnotify.desktop.js")); ?>"></script>
        <script src="<?php echo e(asset("admin/bower_components/pnotify/js/pnotify.buttons.js")); ?>"></script>
        <script  src="<?php echo e(asset("admin/bower_components/pnotify/js/pnotify.confirm.js")); ?>"></script>
        <script src="<?php echo e(asset("admin/bower_components/pnotify/js/pnotify.callbacks.js")); ?>"></script>
        <script  src="<?php echo e(asset("admin/bower_components/pnotify/js/pnotify.animate.js")); ?>"></script>



        <script type="text/javascript" src="<?php echo e(asset("admin/assets/pages/j-pro/js/jquery.ui.min.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/assets/pages/j-pro/js/jquery.maskedinput.min.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/assets/pages/j-pro/js/jquery.j-pro.js")); ?>"></script>

        <script type="text/javascript" src="<?php echo e(asset("admin/assets/js/classie.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/moment/js/moment.min.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/fullcalendar/js/fullcalendar.min.js")); ?>"></script>       

        <!--<script type="text/javascript" src="<?php echo e(asset("admin/bower_components/jquery-slimscroll/js/jquery.slimscroll.js")); ?>"></script>-->

        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/modernizr/js/modernizr.js")); ?>"></script>                      
        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/modernizr/js/css-scrollbars.js")); ?>"></script>            
        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/i18next/js/i18next.min.js")); ?>"></script>             
        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/i18next-xhr-backend/js/i18nextXHRBackend.min.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/i18next-browser-languagedetector/js/i18nextBrowserLanguageDetector.min.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/jquery-i18next/js/jquery-i18next.min.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/assets/pages/full-calender/calendar.js")); ?>"></script> 
        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/bootstrap-multiselect/js/bootstrap-multiselect.js")); ?>"></script>         
        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/multiselect/js/jquery.multi-select.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/assets/js/jquery.quicksearch.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/select2/js/select2.full.min.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/bower_components/sweetalert/js/sweetalert.min.js")); ?>"></script>

        <script type="text/javascript" src="<?php echo e(asset("admin/assets/pages/form-masking/inputmask.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/assets/pages/form-masking/jquery.inputmask.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/assets/pages/form-masking/autoNumeric.js")); ?>"></script>
        <script type="text/javascript" src="<?php echo e(asset("admin/assets/pages/form-masking/form-mask.js")); ?>"></script>
        <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>

        
        <?php echo $__env->yieldContent('custom_js'); ?>
        <script>
        <?php if(Session::has('notifications')): ?>
var msg_title, msg, type;
var icon = 'icofont icofont-checked';
msg_title = "<?php echo e(session('notifications.title')); ?>";
msg = "<?php echo e(session('notifications.message')); ?>";
type = "<?php echo e(session('notifications.type')); ?>";
if (type == 'error')
    icon = 'brighttheme-icon-notice'

setTimeout(() => {
    new PNotify({
        title: msg_title,
        text: msg,
        icon: icon,
        type: type
    });
}, 100);

<?php endif; ?>
        </script>
    </body>
</html>
<?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/layouts/app.blade.php ENDPATH**/ ?>