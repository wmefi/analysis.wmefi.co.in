<?php $__env->startSection('content'); ?>
<?php 
//$today = Carbon\Carbon::now()->format('y-m-d');
$today =  strtotime(date('Y-m-d'));
?>
<div class="hansa-container-course">
    <div class="row">
        <div class="col-md-12 medical-practice">

        </div>
    </div>
</div>

<div class="hansa-section-overflow">
    <div class="hansa-section" id="hansa-portfolio" data-section="portfolio">
        <div class="hansa-container mb-container">
            <h2>My Surveys</h2>
            <div class="col-md-12 col-sm-12">
                <?php if($filter == "open"): ?>
                    <a href="<?php echo e(url('/landingPage/open')); ?>" class="btn btn-info">OPEN</a>
                <?php else: ?> 
                    <a href="<?php echo e(url('/landingPage/open')); ?>" class="btn btn-default">OPEN</a>
                <?php endif; ?>  

                <?php if($filter == "completed"): ?>
                    <a href="<?php echo e(url('/landingPage/completed')); ?>" class="btn btn-info">COMPLETED</a>
                <?php else: ?> 
                    <a href="<?php echo e(url('/landingPage/completed')); ?>" class="btn btn-default">COMPLETED</a>
                <?php endif; ?>    

                <?php if($filter == "paid"): ?>
                    <a href="<?php echo e(url('/landingPage/paid')); ?>" class="btn btn-info">PAID</a>
                <?php else: ?> 
                    <a href="<?php echo e(url('/landingPage/paid')); ?>" class="btn btn-default">PAID</a>
                <?php endif; ?> 

                <!--<?php if($filter == "all"): ?>
                    <a href="<?php echo e(url('/landingPage/all')); ?>" class="btn btn-info">ALL</a>
                <?php else: ?> 
                    <a href="<?php echo e(url('/landingPage/all')); ?>" class="btn btn-default">ALL</a>
                <?php endif; ?>  -->
            
            </div>
            <div class="row">
                <div class=" text-center hansa-heading">
                    <!-- <h2>CASE PROFILE DOCUMENTS</h2> -->
                    <!--<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </p>-->
                </div>
            </div>
            <br/>
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active" id="work">
                            <div class="row">
                                <p style="text-align: center;color: red"> <b>Please complete survey within 60 days from start date.</b></p>
                                <?php if($surveyData->isEmpty()): ?>
                                    <p style="text-align: center;"> <b>Currently you don't have any <?php echo e($filter); ?> Survey's.</b></p>
                                <?php else: ?>
                                    <?php $__currentLoopData = $surveyData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-6 col-sm-6">
                                            <div class="hansa-con">
                                                <div class="card">
                                                    <div class="hscontainer">                                               
                                                        <h4><?php echo e($data->survey_name); ?></h4><br/>
                                                        <!--<p><?php echo e($data->survey_description); ?></p>-->
                                                        <div class="btn-group dropup ">
                                                            <br/>
                                                            <!-- <a href="<?php echo e(url('/'.$data->token. '/'. $data->token)); ?>" class="btn btn-default">START QUESTIONNAIRE</a>                                                     -->
                                                            <?php if($data->survey_status == "incomplete"): ?>
                                                            <?php 
                                                                $surveyEndDate =  strtotime($data->survey_end_date);
                                                            ?>
                                                                <?php if($surveyEndDate >= $today): ?>
                                                                    <div class="col-md-12">
                                                                        <a href="<?php echo e(url('/acceptAgreement'.'/'. $data->token)); ?>" class="btn btn-info">START SURVEY</a>
                                                                    </div>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                            <div class="col-md-6">
                                                                <a href="<?php echo e(url('/showsurvey'.'/'. $data->token)); ?>" class="btn btn-info">VIEW  SURVEY</a> 
                                                            </div>
                                                            <div class="col-md-6">   
                                                                <a href="<?php echo e(url('/agreement'.'/'. $data->token)); ?>" class="btn btn-info" target="_blank">VIEW  AGREEMENT</a>
                                                            </div>
                                                            <?php endif; ?>
                                                            <div class="col-md-6">
                                                               <label> Survey Status:</label> 
                                                                <h4><?php echo e($data->survey_status); ?></h4>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>Payment Status: </label>
                                                                <h4><?php echo e($data->payment_status); ?></h4>
                                                            </div>
                                                            <?php 
                                                                $mappingDate =  date('d-m-Y', strtotime($data->mappingDate));
                                                            ?>
                                                            <div class="col-md-6">
                                                                <label>Start Date: </label>
                                                                <h4><?php echo e($mappingDate); ?></h4>
                                                            </div>
                                                            <?php if($data->payment_status == "done"): ?>                                                                
                                                                <div class="col-md-6">
                                                                    <label>Amount = Rs. </label>
                                                                    <h4><?php echo e($data->amount); ?></h4>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label>UTR = </label>
                                                                    <h4><?php echo e($data->utr); ?></h4>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <label>Payment Date = </label>
                                                                    <h4><?php echo e($data->payment_date); ?></h4>
                                                                </div>                                                            
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_css'); ?>
<style>
    .hansa-container-course {
        margin-top: 140px;
    }
      
    @media (min-width: 1024px) {
        .hansa-container-course {
          margin-top: 103px;
        }
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/landingPage.blade.php ENDPATH**/ ?>