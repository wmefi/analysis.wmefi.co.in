<?php $__env->startSection('content'); ?>
<div class="page-wrapper">
    <div class="page-wrapper">
        <div class="page-body">
            <div class="row">
                <div class="col-sm-12">
                    <form class="form-horizontal row-fluid" action="<?php echo e(url('/admin/surveysCompleted')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-6">
                                        <h5>Export Surveys Completed by Date</h5>
                                    </div>
                                </div><br><br />
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group row">
                                            <label class="col-sm-4 col-form-label">Start Date</label>
                                            <div class="col-sm-8">
                                                <input type=datetime-local id="start_date" class="datepicker" name="start_date" step="1">
                                                <?php if($errors->has('start_date')): ?>
                                                <span id="error" class="help-block" style="color:red;margin-left:20px;">
                                                    <strong><?php echo e($errors->first('start_date')); ?></strong>
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group row">
                                            <label class="col-sm-4 col-form-label">End Date</label>
                                            <div class="col-sm-8">
                                                <input type=datetime-local id="end_date" class="datepicker" name="end_date" step="1">
                                                <?php if($errors->has('end_date')): ?>
                                                <span id="error" class="help-block" style="color:red;margin-left:20px;">
                                                    <strong><?php echo e($errors->first('end_date')); ?></strong>
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group row">
                                            <div class="col-sm-12">
                                                <button type="submit" class="btn btn-inverse" id="export" style="padding: 6px 19px;">Export Survey</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_css'); ?>
<style>
    i.icon-remove,
    i.icon-edit {
        color: #FFFFFF !important;
    }
</style>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/datatables.net-bs4/css/dataTables.bootstrap4.min.css")); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/pages/data-table/css/buttons.dataTables.min.css")); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css")); ?>">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.standalone.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_js'); ?>
<script src="<?php echo e(asset("admin/bower_components/datatables.net/js/jquery.dataTables.min.js")); ?>"></script>
<script src="<?php echo e(asset("admin/bower_components/datatables.net-bs4/js/dataTables.bootstrap4.min.js")); ?>"></script>
<script src="<?php echo e(asset("admin/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js")); ?>"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<script>
    // $('#completed_date').datepicker({
    //     //       endDate: new Date(),
    //     autoclose: true,
    // }).on("changeDate", function(e) {
    //     $('#end_date').datepicker('setDate', null);
    //     $('#end_date').datepicker('setStartDate', e.date); //code for datepicker restrict to select old date than start date
    // });
    // $('#end_date').datepicker({
    //     autoclose: true,
    // });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/manage_survey_details/surveysCompleted.blade.php ENDPATH**/ ?>