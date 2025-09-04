<?php $__env->startSection('content'); ?>

<div class="hansa-container-course">
    <div class="row">
        <div class="col-md-12 medical-practice">

        </div>
    </div>
</div>


<div class="row cme-content-services liveExam" >
    <section id="con1">
        <article class="cme-article" style="margin-left: 25px;text-align: center">
            <div class="col-md-12">
                <p style='text-align: center;font-size: 21px;line-height: 50px;margin: 22px 11px 38px 38px;'>
                    Thank you Dr. <?php echo e(auth()->user()->name); ?>,
                    we appreciate your enthusiastic participation in survey on “<?php echo e($surveyData['survey_name']); ?>”. </p>
            </div>
            <a class="navbar-brand" href="<?php echo e(url('/')); ?>">
                <a href="<?php echo e(url('/landingPage')); ?>" class="btn btn-danger" style="font-size: 15px;">&laquo; Home Page</a>
            </a>
        </article>
    </section>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('custom_css'); ?>
<style>
    .hansa-container-course {
        margin-top: 220px;
    }
      
    @media (min-width: 1024px) {
        .hansa-container-course {
          margin-top: 103px;
        }
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/thank_you.blade.php ENDPATH**/ ?>