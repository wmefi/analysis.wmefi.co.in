<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('frontend/css/bootstrap.min.css')); ?>">
    <title>Document</title>
</head>
<body>
    <nav class="hansa-nav" role="navigation">
        <div class="hansa-container">
            <div class="row">
                <div class="col-sm-2 col-xs-12">
                    <div id="hansa-logo">
                        <img src="<?php echo e(asset('frontend/images/logo.jpg')); ?>"></div>
                </div>
            </div>
        </div>
    </nav><br>
  <center><h3>Doctor Details</h3></center>
  <hr style="height:2px;border-width:0;color:blue;background-color:blue">
  <br>

  <font size="3" face="verdana">
      <table style="width:100%">
        <tr>
          <th>Name</th>
          <td><?php echo e($data['name']); ?></td>
          <th>PAN No.</th>
          <td><?php echo e($data['pan_no']); ?></td>
        </tr>
        <tr>
          <th>Email</th>
          <td><?php echo e($data['email']); ?></td>
          <th>Mobile No</th>
          <td><?php echo e($data['mobile']); ?></td>
        </tr>
        <tr>
          <th>Address</th>
          <td><?php echo e($data['address']); ?></td>
        </tr>
        <tr>
          <th>Specialty</th>
          <td><?php echo e($data['specialty']); ?></td>
          <th>Profession</th>
          <td><?php echo e($data['profession']); ?></td>
        </tr>
        <tr>
          <th>Degree</th>
          <td><?php echo e($data['degree']); ?></td>
          <th>Diploma</th>
          <td><?php echo e($data['diploma']); ?></td>
        </tr>
        <tr>
          <th>PG Degree</th>
          <td><?php echo e($data['pg_degree']); ?></td>
          <th>Diplomate</th>
          <td><?php echo e($data['diplomate']); ?></td>
        </tr>
        <tr>
          <th>Superspeciality</th>
          <td><?php echo e($data['superspeciality']); ?></td>
          <th>Gender</th>
          <td><?php echo e($data['gender']); ?></td>
        </tr>
        <tr>
          <th>State</th>
          <td><?php echo e($data['state']); ?></td>
          <th>City</th>
          <td><?php echo e($data['city']); ?></td>
        </tr>
        <tr>
          <th>Pin Code</th>
          <td><?php echo e($data['pincode']); ?></td>
        </tr>
        <tr>
          <th>GSTIN</th>
          <?php if($data['gst'] == 1): ?>
            <td><?php echo e($data['gst_in']); ?></td>
          <?php else: ?>
            <td>No</td>
          <?php endif; ?>
        </tr>
        <tr>
          <th>Name as per Bank Account</th>
          <td><?php echo e($data['name_in_bank']); ?></td>
          <th>Bank Name</th>
          <td><?php echo e($data['bank_name']); ?></td>
        </tr>
        <tr>
          <th>Account No</th>
          <td><?php echo e($data['account_no']); ?></td>
          <th>Branch</th>
          <td><?php echo e($data['branch']); ?></td>
        </tr>
        <tr>
          <th>IFSC</th>
          <td><?php echo e($data['ifsc_code']); ?></td>
        </tr>
      </table>
    </font>
<!--    <p style="margin-top: 200px">
      <b>_________________________________</b>
    </p>
    <p>
      <b>Signature & Stamp</b>
    </p>
    <p>
      <b><?php echo e($data['name']); ?></b>
    </p>-->
</body>
</html><?php /**PATH /home/ndb5bavr7fwq/analysis.wmefi.co.in/resources/views/admin/manage_users/printprofileform.blade.php ENDPATH**/ ?>