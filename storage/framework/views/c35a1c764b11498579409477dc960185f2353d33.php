<?php $__env->startSection('content'); ?>
<div class="page-wrapper">    
    <div class="page-body">
        <div class="row">
            <div class="col-sm-11">
                <div class="card">                       
                    <div class="card-block">
                        <div class="j-wrapper-900"> 
                            <?php if(isset($editSurvey)): ?>
                            <h4 class="sub-title">Edit Survey</h4>
                            <?php echo Form::model($editSurvey, ['method' => 'PUT','url' => ['admin/updateSurveyDetails/'.$editSurvey->token],'class'=>'j-pro']); ?>

                            <?php else: ?>
                            <h4 class="sub-title">Add Survey</h4>
                            <?php echo e(Form::open(['method' => 'POST','url' => ['admin/addSurveyDetails'],'class'=>'j-pro'])); ?>

                            <?php endif; ?>
                            <div class="j-content">                                
                                <div class="j-row">
                                    <div class="j-span6">

                                        <div class="j-unit">
                                            <label class="j-label">Survey Name<font color="red">*</font></label>
                                            <div class="j-input">                                            
                                                <?php echo e(Form::text('survey_name',null)); ?>

                                                <?php $__errorArgs = ['survey_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="messages">
                                                    <p class="text-danger error"><?php echo e($message); ?></p>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                            </div>
                                        </div>

                                        <div class="j-unit">
                                            <label class="j-label">Survey Link <font color="red">*</font></label>
                                            <div class="j-input">
                                                <?php echo e(Form::text('survey_guid', null)); ?>

                                                <?php $__errorArgs = ['survey_guid'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="messages">
                                                    <p class="text-danger error"><?php echo e($message); ?></p>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>                                         
                                            </div>
                                        </div>                                        


                                    </div>
                                    <div class="j-span6">

                                        <div class="j-unit">
                                            <label class="j-label">Survey Start Date<font color="red">*</font></label>
                                            <?php echo e(Form::date('survey_start_date', null,['class'=>'form-control'])); ?>

                                            <?php $__errorArgs = ['survey_start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="messages">
                                                <p class="text-danger error"><?php echo e($message); ?></p>
                                            </span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> 
                                        </div>



                                        <div class="j-unit">
                                            <label class="j-label">Survey End Date<font color="red">*</font></label>
                                            <?php echo e(Form::date('survey_end_date', null,['class'=>'form-control'])); ?>

                                            <?php $__errorArgs = ['survey_end_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <span class="messages">
                                                <p class="text-danger error"><?php echo e($message); ?></p>
                                            </span>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> 
                                        </div>
                                        <div class="j-unit">
                                            <label class="j-label">Description<font color="red">*</font></label>
                                            <div class="j-input">

                                                <?php echo e(Form::text('survey_description', null)); ?>

                                                <?php $__errorArgs = ['survey_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <span class="messages">
                                                    <p class="text-danger error"><?php echo e($message); ?></p>
                                                </span>
                                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>                                        
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <div class="j-response"></div>
                            </div>  
                            <div class="j-footer">
                                <div class="col-xs-12 col-sm-12 col-md-12" style="text-align: right;">
                                    <button type="submit" name="submit" class="btn btn-out btn-success btn-square">Submit</button>
                                    <a href="<?php echo e(url('admin/manageSurveyDetails')); ?>"  class="btn btn-out btn-danger btn-square m-r-20" >Cancel</a>
                                </div>
                            </div>   
                            <?php echo e(Form::close()); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/manage_survey_details/addUpdateSurveyDetails.blade.php ENDPATH**/ ?>