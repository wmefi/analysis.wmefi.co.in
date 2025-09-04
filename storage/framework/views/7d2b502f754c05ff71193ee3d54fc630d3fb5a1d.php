<?php $__env->startSection('content'); ?>
<div class="hansa-container-course">
    <div class="row">
        <div class="col-md-12 medical-practice">

        </div>
    </div>
</div>

<div class="container metformin_questionnaire_form">
    <?php if(isset($editProfile)): ?>
    <?php echo Form::model($editProfile, ['method' => 'PUT','url' => ['update_profile/'.$editProfile['token']],
                                                            'files' =>true]); ?>

    <?php else: ?>
    <?php echo e(Form::open(['method' => 'POST','url' => ['/add_profile'],'files' =>true])); ?>

    <?php endif; ?>

    <div class="row">
        <div class="col-sm-12">
            <h2>Profile Details </h2>
        </div>
    </div>

    <div class="row">
        <div class="input-field col-sm-6">
            <?php echo e(Form::text('name', null,['class' => 'validate','id' => 'name'])); ?>

            <label for="name">Name of the doctor (as per PAN) <font color="red">*</font></label>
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

        <div class="input-field col-sm-6">
            <label for="mobile"><b>Mobile: <?php echo e($editProfile->mobile ?? ''); ?></b></label>
        </div>
        
        <div class="col-sm-12 border_bt"></div>

        <div class="input-field col-sm-6">
            <?php echo e(Form::text('pan_no', null,['class' => 'validate', 'id' => 'pan_no'])); ?>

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
            <label for="pan_no">PAN No. <font color="red">*</font></label>
        </div>
        
        
        <div class="input-field  col-sm-6">
            <?php echo e(Form::text('email', null,['class' => 'validate', 'id' => 'email'])); ?>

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
            <label for="email">Email <font color="red">*</font></label>
        </div> 
        
        <div class="col-sm-4">
            <h3>Gender <font color="red">*</font></h3>
            <label class="radio">
                <?php echo e(Form::radio('gender', 'Male', True)); ?>

                <span>Male</span>
            </label>
            <label class="radio">
                <?php echo e(Form::radio('gender', 'Female')); ?>

                <span>Female</span>
            </label>
        </div>
        <div class="col-sm-12 border_bt"></div>

        <div class="input-field col-sm-4" style="margin-bottom: 30px;">
            <?php echo Form::select('state', $states,null, ['placeholder'=>'--Select --',
                            'id'=>'state','class' => 'validate form-control input-md']); ?>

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
            <label for="state" style="top: -25px;">State <font color="red">*</font></label>
        </div>

        <div class="input-field col-sm-4">
            <?php echo Form::select('city', ['' => '-- Select --'], 
                    null, ['id'=>'city','class' => 'validate form-control input-md']); ?>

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
            <label for="city" style="top: -25px;">City <font color="red">*</font></label><br>
        </div>



        <div class="input-field  col-sm-4">
            <?php echo e(Form::text('pincode', null,['class' => 'validate', 'id' => 'pincode'])); ?>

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
            <label for="pincode">Pincode <font color="red">*</font></label>
        </div>

        <div class="col-sm-12 border_bt"></div>
        <div class="input-field  col-sm-4">
            <?php echo e(Form::text('mci_no', null,['class' => 'validate', 'id' => 'mci_no'])); ?>

            <?php $__errorArgs = ['mci_no'];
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
            <label for="mci_no">MCI Registration No<font color="red">*</font></label>
        </div>
        
        <div class="col-sm-12 border_bt"></div>

        <div class="col-sm-12">
            <div class="col-sm-5">
                <label for="pan_copy"><b>Upload PAN Copy </b><font color="red">*</font></label>
                <br/><label style="font-size:small;">Allowed file types:jpeg,png,jpg,pdf.Max File size:5 MB</label>
            </div>
            <div class="col-sm-4">
            <?php echo e(Form::file('pan_copy', null,['class' => 'validate', 'id' => 'pan_copy'])); ?>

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
                <a href="/pan_copies/<?php echo e($editProfile->pan_copy ?? ''); ?>" target="_blank" class="btn-sm btn-info">View</a>
            </div>
            <?php endif; ?>
        </div>

        <div class="col-sm-12 border_bt"></div>

        <div class="col-sm-12">
            <div class="col-sm-5">
                <label for="cancelled_cheque"><b>Upload Cancelled Cheque </b><font color="red">*</font></label>
                <br/><label style="font-size:small;">Allowed file types:jpeg,png,jpg,pdf.Max File size:5 MB</label>
            </div>
            <div class="col-sm-4">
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
                <a href="/cancelled_cheques/<?php echo e($editProfile->cancelled_cheque ?? ''); ?>" target="_blank" class="btn-sm btn-info">View</a>
            </div>
            <?php endif; ?>
        </div>

        <div class="col-sm-12 border_bt"></div>
    </div>
    
    

    <div class="row">        
       <div style="text-align:center">
            <a href="<?php echo e(url('/landingPage')); ?>"><button type="button" style = "display:inline-block" class="submit">Back</button>  </a>         
            <?php if($editProfile->registration_complete != 1): ?>
                <button type="submit" id="submit" name="save_and_review_later" value="save_and_review_later" style = "background-color: #4CAF50; display:inline-block" class="submit">Save & Proceed to Survey</button>
            <?php endif; ?>
            <?php if($editProfile->registration_complete ?? ''): ?>           
                <!--<button type="" id="download" name="download" style ="display:inline-block" class="">Save & Download / Print</button>-->
            <?php endif; ?>
        </div>
    </div>
    <?php echo e(Form::close()); ?>


    <!-- </form> -->
</div>

<div class="modal fade" id="groupRegistration" role="dialog">
    <div class="modal-dialog hansa-modal">

        <div class="modal-dialog hansa-modal">
            <div class="modal-content">
                <div class="modal-header" style="border-bottom:0px;">
                    <h4 class="modal-title text-center" style="display:block"><b>Do You Want To Change Your Password ?</b></h4>
                </div>
                <div style="padding:15px 15px 0px 15px;" >
                    <div class="alert alert-danger fade in alert-dismissible error_div1" style="font-size: 13px;display:none">
                        <ul class="append-dinamic1">
                        </ul>
                    </div>
                </div>
                <form>
                    <div class="modal-body">
                        <div class=" register-btn-d text-center" style="border-top:0px;text-align:center;margin-top: -50px;padding-bottom: 20px;">
                            <button type="button" id="yes_btn" class="btn btn-success" style="width: 200px;">YES</button>
                            <button type="button" id="no_btn" class="btn btn-danger" style="width: 200px;">NO</button>
                        </div>
                        <input  type="password" id="change_password" class="form-control" name="change_password" placeholder="Change Password" required autocomplete="confirm_password" autofocus>
                        <span class="err_messages change_pass_err">
                            <p class="text-danger error"><?php echo e("Password cannot be blank"); ?></p>
                        </span>
                        <input  type="password" id="confirm_password" class="form-control" name="confirm_password" placeholder="Confirm Password" required autocomplete="confirm_password" autofocus>
                        <span class="err_messages confirm_pass_err">
                            <p class="text-danger error"><?php echo e("Confirm password cannot be blank"); ?></p>
                        </span>
                        <p class="text-danger error" id="CheckPasswordMatch" style="color:green;">Passwords does not match!</p>
                        <p class="text-danger error" id="passwordMatch" style="color:green;">Passwords match.</p>
                    </div>
                </form>
                <div class="modal-footer register-btn-d text-center" style="padding:15px;border-top:0px;text-align:center">
                    <button type="button" id="gr_submit" class="btn btn-default btn-block">Submit</button>
                </div>
            </div>

        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('custom_css'); ?>
<style>

    .hansa-container-course {
        margin-top: 200px;
    }
      
    @media (min-width: 1024px) {
        .hansa-container-course {
          margin-top: 103px;
        }
    }

    /* @media (max-width: 767px){ */
    @media (max-width: 500px){

        .modal {
            position: fixed;
            top: 20px;
            left: 20px;
            right: 20px;
            width: auto;
            margin: -91px;
        }
    }

    .model-button{
        padding: 10px 16px;
        font-size: 12px;
        line-height: 1.3333333;
        border-radius: 6px;
        color: white;
        background: #105fb5;
        text-decoration: none;
    }

    #wrapper {
        max-width: 246px;
        margin: 30px auto;
        padding-top: 50px;
    }

    input {
        width: 105%;  
    }

</style>


<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_js'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.standalone.css">
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>    
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>

<script type="text/javascript">
$(document).ready(function ()
{
//        $('#gst_in').hide();
        $('#gst_section').hide();
        
        if($('#gst_yes').is(":checked"))
        {
//            $('#gst_in').show();
            $('#gst_section').show();
        }

        // $(document).on('submit', 'form', function() {
        //     setTimeout(function() {
        //     window.location = "/landingPage";
        //     }, 1000);
        // });

        jQuery("select#profession").on("change", function () {
            var profession_id = jQuery(this).val();
            jQuery.ajax({
                async: false,
                url: "<?php echo e(url('/specialties')); ?>/" + profession_id
            }).done(function (specialties) {
                jQuery("select#specialty").html(specialties);
            });
        });

        jQuery(".gst").on("click", function () {
            if($(this).val() == 1)
            {
//                $('#gst_in').show();
                $('#gst_section').show();
            }
            else{
                $('#error_gst_in').remove();
//                $('#gst_in').hide();
                $('#gst_in').val("");
                $('#gst_invoice').val("");
                $('#gst_section').hide();
            }
        });

        jQuery("#download").on("click", function () {
            $('#download').val("true");
        });

        jQuery("#submit").on("click", function () {
            $('#download').val("")
        });
        
        jQuery("select#state").on("change", function () {
            var state_id = jQuery(this).val();
            jQuery.ajax({
                async: false,
                url: "<?php echo e(url('/cities')); ?>/" + state_id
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
        
        $("#change_password").hide();
        $("#confirm_password").hide();
        $("#gr_submit").hide();
        $(".err_messages").hide();
        $("#passwordMatch").hide();
        $("#CheckPasswordMatch").hide();
                
        var ask_pass_val = "0";
        console.log('val of ask pass =' + ask_pass_val)
        if(ask_pass_val == "1")
        {
            $('#groupRegistration').modal({
                backdrop: 'static'
            });
            $("#groupRegistration").modal('show');
        }

        $("#yes_btn").click(function(){
            $("#change_password").show();
            $("#confirm_password").show();
            $("#gr_submit").show();
            $("#gr_submit").prop('disabled', true);
        });
        
        $("#no_btn").click(function(){
            $("#change_password").hide();
            $("#change_password").val("");
            $("#confirm_password").hide();
            $("#confirm_password").val("");
            $("#gr_submit").hide();
            $(".err_messages").hide();
            $("#CheckPasswordMatch").hide();
            $("#passwordMatch").hide();
            
            $(document).find(".hansa-loader").addClass("loading");
            let anser_obj = {change_pass: "", confirm_pass: ""};
                
            $.ajax({
                type: 'POST',
                headers: {
//                        "_token": "<?php echo e(csrf_token()); ?>",
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                data: anser_obj,
                url: "<?php echo e(url('changePassword')); ?>",
                success: function (data) {
                    if (data.status) {
                        $("#groupRegistration").modal('hide');
                    }
                    $(document).find(".hansa-loader").removeClass("loading");
                }
            });
        });

        $("#change_password").keyup(function(){
            $("#gr_submit").prop('disabled', false);
        });
        
        $("#confirm_password").keyup(function(){
            
            var change_password = $("#change_password").val()
            var confirm_password = $("#confirm_password").val()

            if (change_password != confirm_password){
                $(".confirm_pass_err").hide();
                $("#passwordMatch").hide();
                $("#CheckPasswordMatch").show();
            }
            else{
                $(".confirm_pass_err").hide();
                $("#CheckPasswordMatch").hide();
                $("#passwordMatch").show();
            }
        
            $("#gr_submit").prop('disabled', false);
        });
        
        $("#gr_submit").click(function(){
            var change_password = $("#change_password").val()
            var confirm_password = $("#confirm_password").val()

            if(change_password == "")
                $(".change_pass_err").show();
            else
                $(".change_pass_err").hide();

            if(confirm_password == ""){
                $("#CheckPasswordMatch").hide();
                $(".confirm_pass_err").show();
            }
            else
                $(".confirm_pass_err").hide();
            
            if((confirm_password != "" && change_password != "") && change_password == confirm_password){
                $(document).find(".hansa-loader").addClass("loading");
                let anser_obj = {change_pass: "", confirm_pass: ""};
                anser_obj.change_pass = change_password;
                anser_obj.confirm_pass = confirm_password;

                $.ajax({
                        type: 'POST',
                        headers: {
    //                        "_token": "<?php echo e(csrf_token()); ?>",
                            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: anser_obj,
                        url: "<?php echo e(url('changePassword')); ?>",
                        success: function (data) {
                            if (data.status) {
                                $("#groupRegistration").modal('hide');
                            }
                            $(document).find(".hansa-loader").removeClass("loading");
                        }
                });
            }
                
        });
});

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/doctor_profile/profileForm.blade.php ENDPATH**/ ?>