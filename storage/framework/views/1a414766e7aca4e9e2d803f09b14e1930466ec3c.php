
<nav class="pcoded-navbar">
    <div class="pcoded-inner-navbar main-menu">
        <div class="pcoded-navigatio-lavel">Navigation</div>
        <ul class="pcoded-item pcoded-left-item">
            <li class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <a href="<?php echo e(url(auth('admin')->user()->user_prefix.'/dashboard')); ?>">
                    <span class="pcoded-micon">
                    <i class="icofont icofont-home"></i>
                    <!-- <i class="feather icon-home"></i> -->
                    </span>
                    <span class="pcoded-mtext">Dashboard</span>
                </a>
            </li>
            <?php if(auth('admin')->user()->user_prefix == "admin"): ?>
                <li class="<?php echo e(request()->routeIs('manageAdminUsers')  ? 'active' : ''); ?>">
                    <a href="<?php echo e(url('/admin/manageAdminUsers')); ?>">
                        <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                            <!-- <i class="feather icon-home"></i> -->
                        </span>
                        <span class="pcoded-mtext">Manage Admin Users</span>
                    </a>
                </li>
                <li class="<?php echo e(request()->routeIs('manageSurveyDetails')  ? 'active' : ''); ?>">
                    <a href="<?php echo e(url('/admin/manageSurveyDetails')); ?>">
                        <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                            <!-- <i class="feather icon-home"></i> -->
                        </span>
                        <span class="pcoded-mtext">Manage Survey Details</span>
                    </a>
                </li>
                <li class="<?php echo e(request()->routeIs('survey-doctors-list')  ? 'active' : ''); ?>">
                    <a href="<?php echo e(url('/admin/survey-doctors-list')); ?>">
                        <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                            <!-- <i class="feather icon-home"></i> -->
                        </span>
                        <span class="pcoded-mtext">Export Doctors Survey</span>
                    </a>
                </li>
                <li class="<?php echo e(request()->routeIs('manageDoctors')  ? 'active' : ''); ?>">
                    <a href="<?php echo e(url('/admin/manageDoctors')); ?>">
                        <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                            <!-- <i class="feather icon-home"></i> -->
                        </span>
                        <span class="pcoded-mtext">Manage Doctors</span>
                    </a>
                </li>
                <li class="<?php echo e(request()->routeIs('manageSpecialDoctors')  ? 'active' : ''); ?>">
                    <a href="<?php echo e(url('/admin/manageSpecialDoctors')); ?>">
                        <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                            <!-- <i class="feather icon-home"></i> -->
                        </span>
                        <span class="pcoded-mtext">Manage Special Doctors</span>
                    </a>
                </li>
                <li class="<?php echo e(request()->routeIs('paymentUtr')  ? 'active' : ''); ?>">
                    <a href="<?php echo e(url('/admin/paymentUtr')); ?>">
                        <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                            <!-- <i class="feather icon-home"></i> -->
                        </span>
                        <span class="pcoded-mtext">Manage Payment UTR</span>
                    </a>
                </li>
                <li class="<?php echo e(request()->routeIs('sendEmail')  ? 'active' : ''); ?>">
                    <a href="<?php echo e(url('/admin/sendEmail')); ?>" style="pointer-events:none;opacity:0.6;">
                        <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                            <!-- <i class="feather icon-home"></i> -->
                        </span>
                        <span class="pcoded-mtext">Send Email</span>
                    </a>
                </li>
                <li class="<?php echo e(request()->routeIs('mapsurveytodoctors')  ? 'active' : ''); ?>">
                    <a href="<?php echo e(url('/admin/mapsurveytodoctors')); ?>">
                        <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                            <!-- <i class="feather icon-home"></i> -->
                        </span>
                        <span class="pcoded-mtext">Map Surveys to Doctor</span>
                    </a>
                </li>
                <li class="pcoded-hasmenu <?php echo e(request()->routeIs('import*') ? 'pcoded-trigger' : ''); ?>">
                    <a href="javascript:void(0)">
                        <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                        </span>
                        <span class="pcoded-mtext"><b>Import</b></span>
                    </a>
                    <ul class="pcoded-submenu">
                        <li class="<?php echo e(request()->routeIs('import.bulkImport') ? 'active' : ''); ?>">
                            <a href="<?php echo e(url('/admin/bulkImport')); ?>">
                                <span class="pcoded-mtext">Bulk Import & Map (New)</span>
                            </a>
                        </li>
                        <li class="<?php echo e(request()->routeIs('import.importAndMap') ? 'active' : ''); ?>">
                            <a href="<?php echo e(url('/admin/importAndMap')); ?>">
                                <span class="pcoded-mtext">Import Users</span>
                            </a>
                        </li>
                        <li class="<?php echo e(request()->routeIs('import.importSpecialDoctors') ? 'active' : ''); ?>">
                            <a href="<?php echo e(url('/admin/importSpecialDoctors')); ?>">
                                <span class="pcoded-mtext">Import Special Doctors</span>
                            </a>
                        </li>
                        <li class="<?php echo e(request()->routeIs('import.importPaymentDoctors') ? 'active' : ''); ?>">
                            <a href="<?php echo e(url('/admin/importPaymentDoctors')); ?>">
                                <span class="pcoded-mtext">Import Payment Doctors</span>
                            </a>
                        </li>
                        <li class="<?php echo e(request()->routeIs('import.sendPaymentEmail') ? 'active' : ''); ?>">
                            <a href="<?php echo e(url('/admin/sendPaymentEmail')); ?>">
                                <span class="pcoded-mtext">Send Payment Email</span>
                            </a>
                        </li>
                        <li class="<?php echo e(request()->routeIs('import.setPassword') ? 'active' : ''); ?>">
                            <a href="<?php echo e(url('/admin/setPassword')); ?>">
                                <span class="pcoded-mtext">Set Password</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="<?php echo e(request()->routeIs('mapsurveytocoordinators') ? 'active' : ''); ?>" style="margin-bottom:5px;">
                    <a href="<?php echo e(url('/admin/mapsurveytocoordinators')); ?>">
                        <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                            <!-- <i class="feather icon-home"></i> -->
                        </span>
                        <span class="pcoded-mtext">Map Surveys to Coordinators</span>
                    </a>
                </li>
                <li class="<?php echo e(request()->routeIs('maplistcoordinators') ? 'active' : ''); ?>">
                    <a href="<?php echo e(url('/admin/maplistcoordinators')); ?>">
                        <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                            <!-- <i class="feather icon-home"></i> -->
                        </span>
                        <span class="pcoded-mtext">Coordinators Maplist</span>
                    </a>
                </li>
<!--            <li class="pcoded-hasmenu" style="margin-bottom:10px;">
                <a href="javascript:void(0)">
                    <span class="pcoded-micon">
                        <i class="icofont icofont-home"></i>
                         <i class="feather icon-home"></i> 
                    </span>
                    <span class="pcoded-mtext">Manage Coordinators</span>
                </a>
                    <ul class="pcoded-submenu">
                        <li class="">
                            <a href="<?php echo e(url('/admin/newdoctors')); ?>">
                                <span class="pcoded-mtext"><b>New Doctors</b></span>
                            </a>
                        </li>
                    </ul>
                </li>-->
            <?php else: ?>
            <li class="<?php echo e(request()->routeIs('coordinator.doctor-profile-list') ? 'active' : ''); ?>">">
                <a href="<?php echo e(url('/coordinator/doctor-profile-list')); ?>">
                    <span class="pcoded-micon">
                            <i class="icofont icofont-home"></i>
                            <!-- <i class="feather icon-home"></i> -->
                    </span>
                    <span class="pcoded-mtext">Doctor Profiles</span>
                </a>
            <?php endif; ?>
            </li>
            <li class="<?php echo e(request()->routeIs('survey-completed')  ? 'active' : ''); ?>">
                <a href="<?php echo e(url('/admin/survey-completed')); ?>">
                    <span class="pcoded-micon">
                        <i class="icofont icofont-home"></i>
                        <!-- <i class="feather icon-home"></i> -->
                    </span>
                    <span class="pcoded-mtext">Export Surveys Completed by Date</span>
                </a>
            </li>
            
            <li class="<?php echo e(request()->routeIs('loglist.activity_list')  ? 'active' : ''); ?>">              
                <a href="<?php echo e(url('/admin/activity_list')); ?>">
                    <span class="pcoded-micon"><i class="feather icon-globe"></i></span>
                    <span class="pcoded-mtext"> Dr Survey IPs</span>
                </a>                
            </li>
            <li class="<?php echo e(request()->routeIs('loginhistorylist')  ? 'active' : ''); ?>">             
                <a href="<?php echo e(url('/admin/loginHistory')); ?>">
                    <span class="pcoded-micon"><i class="feather icon-globe"></i></span>
                    <span class="pcoded-mtext"> Log In Out History</span>
                </a>                
            </li>
        </ul>
    </div>
</nav>
                    <?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/layouts/sidebar.blade.php ENDPATH**/ ?>