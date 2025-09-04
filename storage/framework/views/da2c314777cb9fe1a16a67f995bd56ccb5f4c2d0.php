<?php $__env->startSection('content'); ?>
<div class="page-wrapper">
    <div class="page-body">
        <div class="row">
            <div class="col-xl-6">
                <!--<div class="col-8">-->
                <h4 >Welcome to Admin Dashboard</h4>
                <!--</div>-->
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-c-yellow update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white"><?php echo e($totalSurveysCompletedCount); ?></h4>
                            <h6 class="text-white m-b-0">Total Surveys Completed</h6>
                        </div>
                        <div class="col-4 text-right">
                            <canvas id="update-chart-1" height="50"></canvas>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <p class="text-white m-b-0"><i class="feather icon-clock text-white f-14 m-r-10"></i><?php echo e($formattedTime); ?></p>
            
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-c-green update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white"><?php echo e($surveysCompletedTodayCount); ?></h4>
                            <h6 class="text-white m-b-0">Surveys Completed Today</h6>
                        </div>
                        <div class="col-4 text-right">
                            <canvas id="update-chart-2" height="50"></canvas>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <p class="text-white m-b-0"><i class="feather icon-clock text-white f-14 m-r-10"></i><?php echo e($formattedTime); ?></p>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-md-12">
            <div class="card latest-update-card">
                <div class="card-header">
                    <h5>Today's Survey Wise Count</h5>
                </div>
                <div class="card-block">
                    <div class="">
                        <?php if(count($surveyWiseCount) > 0): ?> 
                            <?php $__currentLoopData = $surveyWiseCount; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $survey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                                <div class="row p-b-15">
                                    <div class="col-auto text-right">
                                        <p class="text-muted m-b-0 d-inline"><?php echo e($survey->completed_count); ?></p>
                                    </div>
                                    <div class="col">
                                        <h6><?php echo e($survey->survey_name); ?></h6>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <h6>No data found.</h6>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
        </div>


    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>