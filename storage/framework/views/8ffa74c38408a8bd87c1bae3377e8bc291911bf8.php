<nav class="hansa-nav" role="navigation">
    <div class="hansa-container">
        <div class="row">
            <div class="col-sm-2 col-xs-12">
                <div id="hansa-logo">
                    <img src="<?php echo e(asset('frontend/images/logo.jpg')); ?>"></a></div>
            </div>

            <div class="col-xs-10">
                <ul>
                    <li>
                        <a href="<?php echo e(url('/update_profile/'. auth()->user()->token )); ?>">
                            <span class="pcoded-mtext"> Profile </span>
                        </a>     
                    </li>
                    <li>
                        <a href="<?php echo e(url('/landingPage/open')); ?>">
                            <span class="pcoded-mtext"> My Surveys </span>
                        </a>     
                    </li>
                    <li>
                        <a href="<?php echo e(route('logout')); ?>"
                           onclick="event.preventDefault();
                                           document.getElementById('logout-form').submit();">
                            <?php echo e(__('Logout')); ?>

                        </a>
                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                            <?php echo csrf_field(); ?>
                        </form> 

                    </li>

                    <li>

                        <span class="pcoded-mtext" style="color:#4978bc"><?php echo e(strtoupper(auth()->user()->name)); ?> |</span>

                    </li>
                    <li>

                        <span class="pcoded-mtext" style="color:#4978bc"><?php echo e(auth()->user()->email); ?>  |</span>

                    </li>
                    <li>

                        <span class="pcoded-mtext" style="color:#4978bc"><?php echo e(auth()->user()->mobile); ?>  |</span>

                    </li>
                    <li>

                        <span class="pcoded-mtext" style="color:#4978bc"><?php echo e(App\City::where('city_id',auth()->user()->city)->value('city_name')); ?></span>

                    </li>
                </ul>
            </div>
        </div>

    </div>
</nav><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/layouts/header.blade.php ENDPATH**/ ?>