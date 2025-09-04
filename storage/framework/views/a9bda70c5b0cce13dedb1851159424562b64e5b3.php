<?php $__env->startSection('content'); ?>
<div class="page-wrapper" style="padding-left: 0; padding-top: 0;">
    <div class="page-wrapper">
        <div class="page-body">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-sm-12 col-md-6">
                                    <h5>Manage Payment UTR</h5>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-6" style="text-align: right;">
                                    <button type="text" id="btnFiterClear" class="btn btn-sm btn-out-dashed btn-inverse btn-square">Clear Search</button>&nbsp;
                                </div>
                            </div>
                            <div class="border-below"></div>
                        </div>
                        <div class="card-block">
                            <div class="dt-responsive table-responsive">
                            <form action="<?php echo e(url('/admin/mapsurveytouser')); ?>" method="post">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div id="table" class="col-sm-10 col-xl-3 m-b-30">
                                        <input value="<?php echo e(old('mobile_email')); ?>" placeholder="Search Mobile/Email" id="mobile_email" class="form-control" name="mobile_email" type="text">
                                        <?php if($errors->has('mobile_email')): ?>
                                            <span class="text-danger error">
                                                <strong><?php echo e($errors->first('mobile_email')); ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div id="table" class="col-sm-10 col-xl-3 m-b-30">
                                        <input class="btn btn-warning btn-sm" type="button" id="mobile_email_search" value="Search">
                                    </div>
                                </div>
                                <div class="row">
                                    <div id="table" class="col-sm-12 col-xl-4 m-b-30">
                                        <select style="width:175%;" name="survey_id" id="survey_id" tabindex="-1" aria-hidden="true" class="form-control">
                                            <option value="">Select Survey</option>
                                        <?php $__currentLoopData = $surveys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $survey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php if(old('survey_id')==$survey->survey_id): ?>
                                                <option value="<?php echo e($survey->survey_id); ?>" selected><?php echo e($survey->survey_name); ?></option>
                                            <?php else: ?>
                                                <option value="<?php echo e($survey->survey_id); ?>" ><?php echo e($survey->survey_name); ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <?php if($errors->has('survey_id')): ?>
                                            <span class="text-danger error">
                                                <strong><?php echo e($errors->first('survey_id')); ?></strong>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                    <div class="row">
                                        <div id="table" class="col-sm-12 col-xl-3 m-b-30">
                                            <label for=""><b>Name</b><font color="red"> *</font></label>
                                            <input value="<?php echo e(old('name')); ?>" class="form-control" name="name" id="name" type="text" autocomplete="off">
                                            <?php if($errors->has('name')): ?>
                                                <span class="text-danger error">
                                                    <strong><?php echo e($errors->first('name')); ?></strong>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div id="table" class="col-sm-12 col-xl-3 m-b-30">
                                            <label for=""><b>Amount</b><font color="red"> *</font></label>
                                            <input value="<?php echo e(old('amount')); ?>" class="form-control" name="amount" id="amount" type="text" autocomplete="off">
                                            <?php if($errors->has('amount')): ?>
                                                <span class="text-danger error">
                                                    <strong><?php echo e($errors->first('amount')); ?></strong>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div id="table" class="col-sm-12 col-xl-3 m-b-30">
                                            <label for=""><b>Password</b><font color="red"> *</font></label>
                                            <input value="<?php echo e(old('password')); ?>" class="form-control" name="password" id="password" type="text" autocomplete="off">
                                            <?php if($errors->has('password')): ?>
                                                <span class="text-danger error">
                                                    <strong><?php echo e($errors->first('password')); ?></strong>
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                    </div>
                                    <center><input type="submit" class="btn btn-primary" value="Submit"></center>
                                </form>
                                <table id="surveymap" class="table table-striped table-bordered nowrap" style="width: 100%">
                                    <div class="dt-responsive table-responsive">
                                        <thead>
                                            <tr>
                                                <th>Sr. No.</th>
                                                <th>Doctor Name</th>
                                                <th>Mobile</th>
                                                <th>Email</th>
                                                <th>Survey Name</th>
                                                <th>Survey Status</th>
                                                <th>Amount</th>
                                                <th>UTR</th>
                                                <th>Payment Date</th>
                                                <th>Payment Approval</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                </table>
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
    i.icon-remove, i.icon-edit {
        color: #FFFFFF !important;
    }
</style>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/datatables.net-bs4/css/dataTables.bootstrap4.min.css")); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/pages/data-table/css/buttons.dataTables.min.css")); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css")); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_js'); ?>
<script src="<?php echo e(asset("admin/bower_components/datatables.net/js/jquery.dataTables.min.js")); ?>" ></script>
<script src="<?php echo e(asset("admin/bower_components/datatables.net-bs4/js/dataTables.bootstrap4.min.js")); ?>" ></script>
<script src="<?php echo e(asset("admin/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js")); ?>" ></script>
<script type="text/javascript">
function isNum(v) {
//    return /\d/.test(v);
    return /^\d+$/.test(v);
}
jQuery(function () {
    jQuery.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        }
    });

    var survey_list = jQuery('#surveymap').DataTable({
        "processing": true,
        "serverSide": true,
        "serverSide": true,
        ajax: {
            url: "<?php echo e(url('/admin/mapsurvey-datatable-data')); ?>",
            data: function (d) {
                d.keyword = jQuery('input[type=search]').val();
                if(isNum($('#mobile_email').val())){
                    d.mobile = $('#mobile_email').val();
                }else{
                    d.email = $('#mobile_email').val();                    
                }
            }
        },
        columns: [
            {data: 'user_id', render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {data: 'user_id', name: 'user_id'},
            {data: 'mobile', name: 'mobile'},
            {data: 'email', name: 'email'},
            {data: 'survey_id', name: 'survey_id'},
            {data: 'survey_status', name:'survey_status'},
            {data: 'amount', name: 'amount'},
            {data: 'utr', name: 'utr'},
            {data: 'payment_date', name: 'payment_date'},
            {data: 'payment_approved', render: function (data, type, row, meta) {
                  return (data == 1) ? 'Yes' : 'No';}
              },
            {data: 'action', name: 'action', orderable: false, searchable: false},
           
        ]
    });

//    $("#mobile_email").keypress(function (e) {
//     //if the letter is not digit then display error and don't type anything
//     if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
//        //display error message
//        $("#errmsg").html("Digits Only").show().fadeOut("slow");
//               return false;
//    }
//   });


    jQuery(document).on("click", "button.add_alert", function () {
        if (confirm("Are you sure, want to add UTR?"))
            jQuery(this).parent().submit();
    });

    $('#btnFiterClear').on('click', function () {
        $('#mobile_email').val(""); $('#name').val("");
        $('#amount').val(""); $('#password').val("");
        survey_list.search('').columns().search('').draw();
    });

    function clearAutofillValues(data = null){
        if(data === undefined)  data = "";

        if(data == "" || $('#mobile_email').val() == ""){
            $('#name').val(""); //$('#email').val("");
        }
    }

    $('#mobile_email_search').on('click', function () {
        survey_list.draw();
        jQuery.ajax({
            url: '/admin/getUser',
            type: 'POST',
            data: JSON.stringify({mobile_email:$('#mobile_email').val()}),
            success: function(data) {
                if(data!="")
                {
                    data = jQuery.parseJSON(data);
                    $('#name').val(data.name);
//                        $('#email').val(data.email);
                }
                clearAutofillValues(data);
            } 
        });
    });

     $('#mobile_email').keyup(function(){
        if(isNum($('#mobile_email').val())){
            if($('#mobile_email').val().length != 10){
                clearAutofillValues();
            }
        }
        $('#mobile_email').val($('#mobile_email').val().replace(/ /g,''));
     });

    jQuery(document).on("click", "button.survey_map_delete", function () {
        if (confirm("Are you sure, want to delete?"))
            jQuery(this).parent().submit();
    });
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/manage_survey_mapping/surveyMappingList.blade.php ENDPATH**/ ?>