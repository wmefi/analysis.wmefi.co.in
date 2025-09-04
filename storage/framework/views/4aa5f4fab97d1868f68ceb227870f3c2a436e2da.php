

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
                                    <h5 >Login History</h5>
                                </div>
                            </div>
                            <div class="border-below"></div>
                        </div>
                        <div class="card-block">
                            <div class="dt-responsive table-responsive">
                                <table id="loginhistorylist" class="table table-striped table-bordered nowrap" style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Login</th>
                                            <th>Logout</th>
                                            <th>IP Address</th>
                                            <th>User Agent</th>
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

    var admin_list = jQuery('#loginhistorylist').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        order: [[1, 'desc']],
        autoWidth: true,
        ajax: {
            type : "GET",
            url: "<?php echo e(url('/admin/login-history-datatable-data')); ?>",
            data: function (d) {
                d.keyword = jQuery('input[type=search]').val();
            }
        },
        columns: [
            {data: 'name', name: 'name'},
            {data: 'login_datetime', name: 'login_datetime'},
            {data: 'logout_datetime', name: 'logout_datetime'},
            {data: 'ip_address', name: 'ip_address'},
            {data: 'user_agent', name: 'user_agent'},

        ]
    });
    $('#btnFiterClear').on('click', function () {
        admin_list.search('').columns().search('').draw();
    });

});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/login_history/loginhistorylist.blade.php ENDPATH**/ ?>