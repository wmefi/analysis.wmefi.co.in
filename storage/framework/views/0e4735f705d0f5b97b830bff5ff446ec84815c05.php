<?php $__env->startSection('content'); ?>

<?php
    $i = $j = 1;
?>

    <div class="page-wrapper" style="padding-left: 0; padding-top: 0;">
        <div class="page-wrapper">
            <div class="page-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-sm-12 col-md-6">
                                        <h5>Bulk Import</h5>
                                    </div>
                                    <div class="border-below"></div>
                                </div>
                                <br>
                                <?php if($message = Session::has('success')): ?>
                                    <div class="alert alert-success" role="alert">
                                        <?php echo e(Session::get('success')); ?>

                                    </div>
                                <?php endif; ?>
                                <form style="border: 4px solid #a1a1a1;margin-top: 15px;padding: 20px;"
                                    action="<?php echo e(url('admin/bulkImport')); ?>" class="form-horizontal" method="post"
                                    enctype="multipart/form-data">

                                    <div id="table">
                                        <br />
                                        <input name="generatePassword" value="0" type="hidden">
                                        <input name="generatePassword" value="1" type="checkbox">&nbsp;&nbsp;Generate
                                        Password
                                    </div>
                                    <br>
                                    <input type="file" name="xl_file" id="xl_file" required />
                                    <?php echo csrf_field(); ?>
                                    <?php if($errors->has('xl_file')): ?>
                                        <span class="help-block">
                                            <strong><?php echo e($errors->first('xl_file')); ?></strong>
                                        </span>
                                    <?php endif; ?>
                                    <br />
                                    <br>
                                    <button type="submit" class="btn btn-primary">Import</button>
                                    <a href="<?php echo e(url('admin/dashboard')); ?>" class="btn btn-danger">Cancel</a><br /><br />
                                    <a href="/sample_users/import_bulk_survey_users_sample.xlsx"><span
                                            style="font-size: large;">Click Here</span></a> To Download Sample Excel Format
                                    <!--<a href="" >click here </a><span>to download sample excel format</span>-->
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if(Session::has('success')): ?>
            <div class="page-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">                        
                                <?php if(session('createdRecords')): ?>
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-12 col-sm-12 col-md-6">
                                                <h5>Created Mapping Records: <?php echo e(Session::get('mapCreatedCount')); ?></h5>
                                            </div>
                                        </div>
                                        <div class="border-below"></div>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <table id="admintable" class="table table-striped table-bordered nowrap" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <th>Sr. No</th>
                                                        <th>Email</th>
                                                        <th>Survey Name</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $__currentLoopData = session('createdRecords'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td><?php echo e($i++); ?></td>
                                                        <td><?php echo e($record['email']); ?></td>
                                                        <td><?php echo e($record['survey_name']); ?></td>
                                                    </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if(session('skippedRecords')): ?>
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-12 col-sm-12 col-md-6">
                                                <h5>Skipped Mapping Records: <?php echo e(Session::get('mapSkipCount')); ?></h5>
                                            </div>
                                        </div>
                                        <div class="border-below"></div>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <table id="admintable" class="table table-striped table-bordered nowrap" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <th>Sr. No</th>
                                                        <th>Email</th>
                                                        <th>Survey Name</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $__currentLoopData = session('skippedRecords'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <tr>
                                                        <td><?php echo e($j++); ?></td>
                                                        <td><?php echo e($record['email']); ?></td>
                                                        <td><?php echo e($record['survey_name']); ?></td>
                                                    </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>


    <?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/import_users/bulkImport.blade.php ENDPATH**/ ?>