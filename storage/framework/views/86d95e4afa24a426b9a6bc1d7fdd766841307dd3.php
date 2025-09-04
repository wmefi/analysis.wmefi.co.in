<?php $__env->startSection('content'); ?>
<div class="page-wrapper">
    <div class="page-wrapper">
        <div class="page-body">
            <div class="row">
                <div class="col-sm-12">
                    <div class="col-sm-12">
                    <form class="form-horizontal row-fluid"  action="<?php echo e(url('/admin/exportAllDoctorsSurvey')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-6">
                                    <h5>Export All Doctors of Survey</h5>
                                </div>
                            </div><br><br />
                            <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group row">
                                            <label class="col-sm-4 col-form-label">Survey Name </label>
                                            <div class="col-sm-8">
                                                <select name="survey_id1" id="survey_id1" class="survey_id1 form-control">
                                                    <option value="">-- Select Survey --</option>
                                                    <?php $__currentLoopData = $surveys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $survey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($survey->survey_id); ?>"><?php echo e($survey->survey_id); ?>-<?php echo e($survey->survey_name); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                                <?php if($errors->has('survey_id1')): ?>
                                                    <span id="error" class="help-block" style="color:red;margin-left:20px;" >
                                                        <strong><?php echo e($errors->first('survey_id1')); ?></strong>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group row">                                            
                                            <div class="col-sm-12">
                                                <button type="submit" class="btn btn-inverse" id="export" style="padding: 6px 19px;">Export All Doctors of Survey</button>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                    </form>
                    
                    <form class="form-horizontal row-fluid"  action="<?php echo e(url('/admin/exportSurveyDoctors')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-6">
                                    <h5>Manage Survey Doctor</h5>
                                </div>
                            </div><br><br />
                            <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group row">
                                            <label class="col-sm-4 col-form-label">Survey Name </label>
                                            <div class="col-sm-8">
                                                <select name="survey_id" id="survey_id" class="survey_id form-control">
                                                    <option value="">-- Select Survey --</option>
                                                    <?php $__currentLoopData = $surveys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $survey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($survey->survey_id); ?>"><?php echo e($survey->survey_name); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                                <?php if($errors->has('survey_id')): ?>
                                                    <span id="error" class="help-block" style="color:red;margin-left:20px;" >
                                                        <strong><?php echo e($errors->first('survey_id')); ?></strong>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group row">
                                            <label class="col-sm-4 col-form-label">Start Date</label>
                                            <div class="col-sm-8">
                                                <input autocomplete="off" type="text" id="start_date" name="start_date" class="datepicker" value="<?php echo e(old('start_date')); ?>" 
                                                       data-date-format="yyyy-mm-dd" placeholder="Enter Start Date"> <br />                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group row">
                                            <label class="col-sm-4 col-form-label">End Date</label>
                                            <div class="col-sm-8">
                                                <input autocomplete="off" type="text" id="end_date" name="end_date" class="datepicker" value="<?php echo e(old('end_date')); ?>" 
                                                       data-date-format="yyyy-mm-dd" placeholder="Enter End Date"> <br />                                                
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
                        <div class="card-block">
                            <div class="dt-responsive table-responsive">
                                <table id="survey_doctors_listing" class="table table-striped table-bordered nowrap">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Doctor Name</th>
                                            <th>Email</th>
                                            <th>Profession</th>
                                            <!--<th>Address</th>-->
                                            <th>Mobile</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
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
    i.icon-remove, i.icon-edit {
        color: #FFFFFF !important;
    }
</style>
<link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/datatables.net-bs4/css/dataTables.bootstrap4.min.css")); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/assets/pages/data-table/css/buttons.dataTables.min.css")); ?>">
<link rel="stylesheet" type="text/css" href="<?php echo e(asset("admin/bower_components/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css")); ?>">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.standalone.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_js'); ?>
<script src="<?php echo e(asset("admin/bower_components/datatables.net/js/jquery.dataTables.min.js")); ?>" ></script>
<script src="<?php echo e(asset("admin/bower_components/datatables.net-bs4/js/dataTables.bootstrap4.min.js")); ?>" ></script>
<script src="<?php echo e(asset("admin/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js")); ?>" ></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<script>


    var user_list = jQuery('#survey_doctors_listing').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,

        ajax: {
            url: "<?php echo e(url('/admin/survey-doctors-datatable-data')); ?>",
            data: function (d) {
                d.survey_id = jQuery('select#survey_id').val();
                d.keyword = jQuery('input[type=search]').val();
            }
        },
        columns: [
            {data: 'user_id', render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'profession', name: 'profession'},
            // {data: 'address', name: 'address'},
            {data: 'mobile', name: 'mobile'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ]
    });
    
    jQuery('select#survey_id').on('change', function (e) {
        user_list.draw();
        if ($("#survey_id").val()!="") {
            $('#error').remove();
        }
    });
    
    $('#start_date').datepicker({
//       endDate: new Date(),
       autoclose: true,
       }).on("changeDate", function (e) {
            $('#end_date').datepicker('setDate', null);
            $('#end_date').datepicker('setStartDate', e.date);  //code for datepicker restrict to select old date than start date
    });    
    $('#end_date').datepicker({
            autoclose: true,
    });

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/manage_survey_details/surveyDoctorsList.blade.php ENDPATH**/ ?>