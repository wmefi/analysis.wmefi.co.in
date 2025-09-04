<?php $__env->startSection('content'); ?>
<?php
$diploma = array();
$diploma[''] = '-- Select --';
$diploma['DA'] = 'DA';
$diploma['DPH'] = 'DPH';
$diploma['DVD'] = 'DVD';
$diploma['DORL'] = 'DORL';
$diploma['DFM'] = 'DFM';
$diploma['D Ortho'] = 'D Ortho';
$diploma['DOMS'] = 'DOMS';
$diploma['DGO'] = 'DGO';
$diploma['DCP'] = 'DCP';
$diploma['DPM'] = 'DPM';
$diploma['DTCD'] = 'DTCD';
$diploma['DMRD'] = 'DMRD';
$diploma['DMRT'] = 'DMRT';
$diploma['DTMH'] = 'DTMH';
?>
<div class="page-wrapper">
    <div class="page-body">
        <div class="row">
            <div class="col-sm-11">
                <div class="card">
                    <div class="card-block">
                        <div class="j-wrapper-900">
                            <?php if(isset($editProfile)): ?>
                            <h4 class="sub-title">Update Doctor</h4>
                            <?php echo Form::model($editProfile, ['method' => 'PUT', 'files' =>true,'url' => ['admin/updateDoctor/'.$editProfile->token], 'class' => 'j-pro']); ?>

                            <?php else: ?>
                            <h4 class="sub-title">Add Doctor</h4>

                            <?php echo e(Form::open(['method' => 'POST','url' => ['admin/addDoctor'],'files' =>true,'class'=>'j-pro'])); ?>

                            <?php endif; ?>
                            <div class="j-content">
                                <div class="j-row">
                                    <div class="j-span6">
                                        <div class="j-unit">
                                            <label class="j-label">Name <font color="red">*</font></label>
                                            <div class="j-input">
                                                <?php echo e(Form::text('name', null)); ?>

                                                <?php $__errorArgs = ['name'];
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
                                            <label class="j-label">Mobile</label>
                                            <div class="j-input">
                                                <label class="j-icon-right" for="">
                                                    <i class="icofont icofont-fax"></i>
                                                </label>
                                                <?php echo e(Form::text('mobile', null, ['readonly' => 'true'])); ?>

                                                <?php $__errorArgs = ['mobile'];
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
                                            <label class="j-label">Address </label>
                                            <div class="j-input">
                                                <?php echo Form::textarea('address',null,['rows' => 2, 'cols' => 0,'id' => 'address']); ?>

                                                <?php $__errorArgs = ['address'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">Profession </label>
                                            <div class="j-input j-select">
                                                <?php echo Form::select('profession', $professions, null, [ 'placeholder'=>'-- Select --',
                                                'id'=>'profession']); ?>


                                                <?php $__errorArgs = ['profession'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">Speciality </label>
                                            <div class="j-input j-select">
                                                <?php echo Form::select('specialty', ['' => '-- Select --'], null,
                                                ['id'=>'specialty']); ?>

                                                <?php $__errorArgs = ['specialty'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">Superspeciality </label>
                                            <div class="j-input j-select">
                                                <?php echo Form::select('superspeciality', ['' => '-- Select --','MCH'=>'MCH','DM'=>'DM'],
                                                null); ?>

                                                <?php $__errorArgs = ['superspeciality'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">Name In Bank </label>
                                            <div class="j-input j-select">
                                                <?php echo e(Form::text('name_in_bank', null)); ?>

                                                <?php $__errorArgs = ['name_in_bank'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">Bank Name </label>
                                            <div class="j-input j-select">
                                                <?php echo e(Form::text('bank_name', null)); ?>

                                                <?php $__errorArgs = ['bank_name'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">Account No </label>
                                            <div class="j-input j-select">
                                                <?php echo e(Form::text('account_no', null)); ?>

                                                <?php $__errorArgs = ['account_no'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">Branch </label>
                                            <div class="j-input j-select">
                                                <?php echo e(Form::text('branch', null)); ?>

                                                <?php $__errorArgs = ['branch'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">IFSC</label>
                                            <div class="j-input j-select">
                                                <?php echo e(Form::text('ifsc_code', null)); ?>

                                                <?php $__errorArgs = ['ifsc_code'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">Upload Cancelled Cheque</label>
                                            <div class="j-input">
                                                <?php echo e(Form::file('cancelled_cheque', null,['class' => 'validate', 'id' => 'cancelled_cheque'])); ?>

                                                <?php $__errorArgs = ['cancelled_cheque'];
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
                                            <?php if($editProfile->cancelled_cheque ?? ''): ?>
                                            <div class="col-sm-2">
                                                <a href="/cancelled_cheques/<?php echo e($editProfile->cancelled_cheque ?? ''); ?>" target="_blank" class="btn btn-sm btn-primary">View</a>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Upload Visiting Card</label>
                                            <div class="j-input">
                                                <?php echo e(Form::file('visiting_card', null,['class' => 'validate', 'id' => 'visiting_card'])); ?>

                                                <?php $__errorArgs = ['visiting_card'];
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
                                            <?php if($editProfile->visiting_card ?? ''): ?>
                                            <div class="col-sm-2">
                                                <a href="/visiting_cards/<?php echo e($editProfile->visiting_card ?? ''); ?>" target="_blank" class="btn btn-sm btn-primary">View</a>
                                            </div>

                                            <?php endif; ?>
                                        </div>



                                    </div>
                                    <div class="j-span6">

                                        <div class="j-unit">
                                            <label class="j-label">Password </label>
                                            <div class="j-input">
                                                <?php echo e(Form::password('password')); ?>

                                                <?php $__errorArgs = ['password'];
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
                                            <label class="j-label">Email <font color="red">*</font></label>
                                            <div class="j-input">
                                                <label class="j-icon-right" for="email">
                                                    <i class="icofont icofont-envelope"></i>
                                                </label>
                                                <?php echo e(Form::email('email', null)); ?>

                                                <?php $__errorArgs = ['email'];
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
                                            <label class="j-label">PAN No</label>
                                            <div class="j-input">
                                                <?php echo e(Form::text('pan_no', null)); ?>

                                                <?php $__errorArgs = ['pan_no'];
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


                                        <div class="j-unit" >
                                            <label class="j-label">State </label>
                                            <div class="j-input j-select">
                                                <?php echo Form::select('state', $states,null, ['placeholder'=>'-- Select --',
                                                'id'=>'state']); ?>

                                                <?php $__errorArgs = ['state'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">City</label>
                                            <div class="j-input j-select">
                                                <?php echo Form::select('city', ['' => '-- Select --'],
                                                null, ['id'=>'city']); ?>

                                                <?php $__errorArgs = ['city'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">Diploma </label>
                                            <div class="j-input j-select">
                                                <?php echo Form::select('diploma', $diploma, null, ); ?>

                                                <?php $__errorArgs = ['diploma'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">Degree </label>
                                            <div class="j-input j-select">
                                                <?php echo Form::select('degree', ['' => '-- Select --','MBBS'=> 'MBBS','DM/DNB'=> 'DM/DNB','MD/DNB'=> 'MD/DNB'], null); ?>

                                                <?php $__errorArgs = ['degree'];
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

                                        <div class="j-unit" >
                                            <label class="j-label">PG Degree</label>
                                            <div class="j-input j-select">
                                                <?php echo Form::select('pg_degree', ['' => '-- Select --','MD'=>'MD','MS'=>'MS'],
                                                null); ?>

                                                <?php $__errorArgs = ['pg_degree'];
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
                                        <div class="j-unit" >
                                            <label class="j-label">Diplomate </label>
                                            <div class="j-input j-select">
                                                <?php echo Form::select('diplomate', ['' => '-- Select --','DNB'=>'DNB'], null); ?>

                                                <?php $__errorArgs = ['diplomate'];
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



                                        <div class="j-unit" >
                                            <label class="j-label">Pincode</label>
                                            <div class="j-input j-select">
                                                <?php echo e(Form::text('pincode', null)); ?>

                                                <?php $__errorArgs = ['pincode'];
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
                                            <label class="j-label">Gender</label>
                                            <div class="j-input">
                                                <div class="form-radio">
                                                    <div class="radio radio-inline">
                                                        <label>
                                                            <?php echo e(Form::radio('gender', 'Male',True)); ?>

                                                            <i class="helper"></i>Male
                                                        </label>
                                                    </div>
                                                    <div class="radio radio-inline">
                                                        <label>
                                                            <?php echo e(Form::radio('gender', 'Female')); ?>

                                                            <i class="helper"></i>Female
                                                        </label>
                                                    </div>
                                                    <?php $__errorArgs = ['gender'];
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

                                        <div class="j-unit">
                                            <label class="j-label">Are you registered under GST. </label>
                                            <div class="j-input">
                                                <div class="form-radio">
                                                    <div class="radio radio-inline">
                                                        <label>
                                                            <?php echo e(Form::radio('gst', '1',null,['class' => 'gst','id' => 'gst_yes'])); ?>

                                                            <i class="helper"></i>Yes
                                                        </label>
                                                    </div>
                                                    <div class="radio radio-inline">
                                                        <label>
                                                            <?php echo e(Form::radio('gst', '0',True,['class' => 'gst','id' => 'gst_no'])); ?>

                                                            <i class="helper"></i>No
                                                        </label>
                                                    </div>
                                                    <?php $__errorArgs = ['gst'];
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

                                        <div class="j-unit" >

                                            <div class="j-input j-select">
                                                <?php echo e(Form::text('gst_in', null, [ 'placeholder'=>'GST IN',
                                            'id' => 'gst_in'])); ?>

                                            </div>
                                        </div>


                                        <div class="j-unit" >
                                            <label class="j-label">Upload PAN Copy</label>
                                            <div class="j-input">
                                                <?php echo e(Form::file('pan_copy', null,[ 'id' => 'pan_copy'])); ?>

                                                <?php $__errorArgs = ['pan_copy'];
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
                                            <?php if($editProfile->pan_copy ?? ''): ?>
                                            <div class="col-sm-2">
                                                <a href="/pan_copies/<?php echo e($editProfile->pan_copy ?? ''); ?>" target="_blank" class="btn btn-sm btn-primary">View</a>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                    </div>
                                    <div class="j-response"></div>
                                </div>
                                <div class="j-footer">
                                    <div class="col-xs-12 col-sm-12 col-md-12" style="text-align: right;">
                                        <button type="submit" name="submit" class="btn btn-out btn-success btn-square">Submit</button>
                                        <a href="<?php echo e(url('admin/manageDoctors')); ?>"  class="btn btn-out btn-danger btn-square m-r-20" >Cancel</a>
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

<?php $__env->startSection('custom_js'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.standalone.css">
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<script type="text/javascript">
$(document).ready(function ()
{
    $('#gst_in').hide();
    if ($('#gst_yes').is(":checked"))
    {
        $('#gst_in').show();
    }

    jQuery("select#profession").on("change", function () {
        var profession_id = jQuery(this).val();

        jQuery.ajax({
            async: false,
            url: "<?php echo e(url('/admin/specialties_')); ?>/" + profession_id
        }).done(function (specialties) {
            jQuery("select#specialty").html(specialties);
        });
    });

    jQuery(".gst").on("click", function () {
        if ($(this).val() == 1)
        {
            $('#gst_in').show();
        } else {
            $('#gst_in').hide();
            $('#gst_in').val("");
        }
    });



    jQuery("select#state").on("change", function () {
        var state_id = jQuery(this).val();
        jQuery.ajax({
            async: false,
            url: "<?php echo e(url('/admin/cities')); ?>/" + state_id
        }).done(function (cities) {
            jQuery("select#city").html(cities);
        });
    });


    $('select#state').val("<?php echo e(old('state') ? old('state') : $editProfile->state ?? ''); ?>")
            .trigger("change");

    $('select#city').val("<?php echo e(old('city') ? old('city') : $editProfile->city ?? ''); ?>");

    $('select#profession').val("<?php echo e(old('profession') ? old('profession') : $editProfile->profession ?? ''); ?>")
            .trigger("change");

    $('select#specialty').val("<?php echo e(old('specialty') ? old('specialty') : $editProfile->specialty ?? ''); ?>");

});

</script>

<?php $__env->stopSection(); ?>



<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/manage_users/addUpdateUser.blade.php ENDPATH**/ ?>