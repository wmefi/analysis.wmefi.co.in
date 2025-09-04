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
                                    <h5>Manage Admin Users</h5>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-6" style="text-align: right;">
                                    <button type="text" id="btnFiterClear" class="btn btn-sm btn-out-dashed btn-inverse btn-square">Clear Search</button>&nbsp;
                                    <a href="<?php echo e(url('/admin/addAdmin')); ?>" class="btn btn-sm btn-out-dashed btn-primary btn-square">Add Admin</a>
                                </div>
                            </div>
                            <div class="border-below"></div>
                        </div>
                        <div class="card-block">
                            <div class="row">
                                <div id="table" class="col-sm-12 col-xl-4 m-b-30">
                                    <label for="">Please select the user type</label>
                                    <select style="width:150%;" name="user_type" id="user_type" tabindex="-1" aria-hidden="true" class="form-control">
                                        <option value="">Select UserType</option>
                                        <option value="admin">Admin</option>
                                        <option value="coordinator">Coordinator</option>
                                    </select>
                                </div>
                            </div>
                            <div class="dt-responsive table-responsive">
                                <table id="admintable" class="table table-striped table-bordered nowrap" style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>User Type</th>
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
jQuery(function () {
    jQuery.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        }
    });

   var admin_list = jQuery('#admintable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: "<?php echo e(url('/admin/admin-datatable-data')); ?>",
            data: function (d) {
                d.keyword = jQuery('input[type=search]').val();
                d.user_type = jQuery('select#user_type').val();
            }
        },
        columns: [
            {data: 'id', render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'user_prefix',name:'user_prefix'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ]
    });
 $('#btnFiterClear').on('click', function () {
    admin_list.search('').columns().search('').draw();
    });

    jQuery('select#user_type').on('change', function (e) {
        admin_list.draw();
    });
    


    jQuery(document).on("click", "button.admin_delete_alert", function () {
        if (confirm("Are you sure, want to delete?"))
            jQuery(this).parent().submit();
    });
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/manage_admin/adminList.blade.php ENDPATH**/ ?>