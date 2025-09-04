<option value="">-- Select --</option>
<?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $city): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<option value="<?php echo e($city->city_id); ?>"><?php echo e($city->city_name); ?></option>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH /home/wmefico/public_html/analysis.wmefi.co.in/resources/views/admin/manage_users/cities.blade.php ENDPATH**/ ?>