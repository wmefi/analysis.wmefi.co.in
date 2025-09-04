<table>
    <tr>
        <th><strong> No.</strong></th>
        <th><strong> Name</strong></th>
        <th><strong> Email</strong></th>
        <th><strong> Address</strong></th>
        <th><strong> State</strong></th>
        <th><strong> City</strong></th>
        <th><strong> MCI No.</strong></th>
        <th><strong> PAN No.</strong></th>
        <th><strong> Profile Registration Status</strong></th>
        <th><strong> Activity No.</strong></th>
        <th><strong> Survey Status</strong></th>
        <th><strong> Amount</strong></th>
        <th><strong> Survey Mapping Date</strong></th>
        <th><strong> Survey Expiry Date</strong></th>
    </tr>
    <?php $__currentLoopData = $all_mapped_users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $q_user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
    $mappingDate =  date('d-m-Y', strtotime($q_user->created_at));
    $expiry =  date('d-m-Y', strtotime($mappingDate. ' + 60 days'));
    ?>
    <tr>
        <td> <?php echo e(($key + 1)); ?></td>
        <td> <?php echo e($q_user->name); ?></td>
        <td> <?php echo e($q_user->email); ?></td>
        <td> <?php echo e($q_user->address); ?></td>
        <td> <?php echo e($q_user->state); ?></td>
        <td> <?php echo e($q_user->city ? $q_user->getUser->getCity->city_name : ''); ?></td>
        <td> <?php echo e($q_user->mci_no); ?></td>
        <td> <?php echo e($q_user->pan_no); ?></td>
        <td> <?php echo e($q_user->registration_complete == 1 ? 'Yes' : 'No'); ?></td>
        <td> <?php echo e($q_user->activity_no); ?></td>
        <td> <?php echo e($q_user->survey_status); ?></td>
        <td> <?php echo e($q_user->amount); ?></td>
        <td> <?php echo e($mappingDate); ?></td>
        <td> <?php echo e($expiry); ?></td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/manage_survey_details/exportAllDoctorsSurvey.blade.php ENDPATH**/ ?>