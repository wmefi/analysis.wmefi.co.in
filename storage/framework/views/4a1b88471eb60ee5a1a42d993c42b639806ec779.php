<table>
    <tr>
        <th><strong> No.</strong></th>
        <th><strong> Names</strong></th>
        <th><strong> Mobile No.</strong></th>
        <th><strong> Email</strong></th>
        <th><strong> Payment Approval</strong></th>
        <th><strong> Bank Name</strong></th>
        <th><strong> Account No.</strong></th>
        <th><strong> Branch</strong></th>
        <th><strong> IFSC Code</strong></th>
        <th><strong> PAN No.</strong></th>
        <th><strong> Address</strong></th>
        <th><strong> State</strong></th>
        <th><strong> City</strong></th>
        <th><strong> MCI No.</strong></th>
        <th><strong> Degree</strong></th>
        <th><strong> Diploma</strong></th>
        <th><strong> PG Degree</strong></th>
        <th><strong> Specialty</strong></th>
        <th><strong> Survey Start Date</strong></th>
        <th><strong> Survey End Date</strong></th>
        <th><strong> Activity No.</strong></th>
        <th><strong> IP Address</strong></th>
        <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <th><strong> <?php echo e(strip_tags($question['question'])); ?></strong></th>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tr>
    <?php
        $k = 0;
    ?>
    <?php $__currentLoopData = $q_users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $q_user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
    $answers = array();
    $answers = json_decode($q_user->questions_answers, true);
    // $answers = collect($answers)->sortBy('qt', SORT_REGULAR);
    // info($answers);
    // dd($answers);
    ?>
    <tr>
        <td> <?php echo e(($key + 1)); ?></td>
        <td> <?php echo e($q_user->getUser->name); ?></td>
        <td> <?php echo e($q_user->getUser->mobile); ?></td>
        <td> <?php echo e($q_user->getUser->email); ?></td>
        <td> <?php echo e($q_user->payment_approved == 1 ? 'Yes' : 'No'); ?></td>
        <td> <?php echo e($q_user->getUser->bank_name); ?></td>
        <td> <?php echo e("Acc no=".$q_user->getUser->account_no); ?></td>
        <td> <?php echo e($q_user->getUser->branch); ?></td>
        <td> <?php echo e($q_user->getUser->ifsc_code); ?></td>
        <td> <?php echo e($q_user->getUser->pan_no); ?></td>
        <td> <?php echo e($q_user->getUser->address); ?></td>
        <td> <?php echo e($q_user->getUser->state); ?></td>
        <td> <?php echo e((!empty($q_user->getUser->getCity)) ? $q_user->getUser->getCity->city_name : ''); ?></td>
        <td> <?php echo e($q_user->getUser->mci_no); ?></td>
        <td> <?php echo e($q_user->getUser->degree); ?></td>
        <td> <?php echo e($q_user->getUser->diploma); ?></td>
        <td> <?php echo e($q_user->getUser->pg_degree); ?></td>
        <td> <?php echo e($q_user->getUser->specialty); ?></td>
        <td> <?php echo e($q_user->survey_start_date); ?></td>
        <td> <?php echo e($q_user->survey_end_date); ?></td>
        <td> <?php echo e($q_user->activity_no); ?></td>
        <td> <?php echo e($q_user->ip_address); ?></td>
        <?php if($answers ?? ''): ?>
            <?php for($i=0;$i<$q_cnt;$i++): ?>
                <?php if(array_key_exists('answer',$answers[$i])): ?>
                    <?php if(is_numeric($answers[$i]['answer'])): ?>
                        <td> <?php echo e(($answers[$i]['answer'] + 1)); ?></td>
                    <?php else: ?>
                        <td> <?php echo e(($answers[$i]['answer'])); ?></td>
                    <?php endif; ?>
                <?php else: ?>
                    <td></td>
                <?php endif; ?>
            <?php endfor; ?>
        <?php endif; ?>

        


    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table><?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/manage_survey_details/exportSurveyDoctors.blade.php ENDPATH**/ ?>