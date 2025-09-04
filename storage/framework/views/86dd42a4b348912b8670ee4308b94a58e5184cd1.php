<nav class="navbar header-navbar pcoded-header">
    <div class="navbar-wrapper">
        <div class="navbar-logo">
            <a class="mobile-menu" id="mobile-collapse" href="#!">
                <i class="feather icon-menu"></i>
            </a>
            <a href="<?php echo e(url('/')); ?>">
                <img style="width: 50px" class="img-fluid" src="<?php echo e(asset("admin/assets/images/logo.png")); ?>" alt="<?php echo e(config('settings.APP_NAME')); ?>" />
            </a>
            <a class="mobile-options">
                <i class="feather icon-more-horizontal"></i>
            </a>
        </div>
        <div class="navbar-container container-fluid">
            <ul class="nav-left">
                <li class="header-search">
                    <div class="main-search morphsearch-search">
                        <div class="input-group">
                            <span class="input-group-addon search-close"><i class="feather icon-x"></i></span>
                            <input type="text" class="form-control">
                            <span class="input-group-addon search-btn"><i class="feather icon-search"></i></span>
                        </div>
                    </div>
                </li>
                <li>
                    <a href="#!" onclick="if (!window.__cfRLUnblockHandlers)
                                return false;
                            javascript:toggleFullScreen()" data-cf-modified-a48f90a22baa47ef1b3fa91d-="">
                        <i class="feather icon-maximize full-screen"></i>
                    </a>
                </li>
            </ul>
            <ul class="nav-right">
                <li class="user-profile header-notification">
                    <div class="dropdown-primary dropdown">
                        <div class="dropdown-toggle" data-toggle="dropdown">
                        <img src="<?php echo e(asset("admin/assets/images/avatar-4.jpg")); ?>" class="img-radius" alt="User-Profile-Image">
                            <span><?php echo e(auth('admin')->user()->name); ?></span>
                            <i class="feather icon-chevron-down"></i>
                        </div>
                        <ul class="show-notification profile-notification dropdown-menu" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
                            <li>
                                <a href="<?php echo e(url('logout')); ?>"
                                   onclick="event.preventDefault();
                                           document.getElementById('logout-form').submit();">
                                    <i class="feather icon-log-out"></i>  <?php echo e(__('Logout')); ?>

                                </a>
                                <form id="logout-form" action="<?php echo e(url('admin/logout')); ?>" method="POST" style="display: none;">
                                    <?php echo csrf_field(); ?>
                                </form>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/layouts/header.blade.php ENDPATH**/ ?>