<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{asset('frontend/css/bootstrap.min.css')}}">
    <title>Document</title>
</head>
<body>
    <nav class="hansa-nav" role="navigation">
        <div class="hansa-container">
            <div class="row">
                <div class="col-sm-2 col-xs-12">
                    <div id="hansa-logo">
                        <img src="{{asset('frontend/images/logo.jpg')}}"></div>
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
          <td>{{$data['name']}}</td>
          <th>PAN No.</th>
          <td>{{$data['pan_no']}}</td>
        </tr>
        <tr>
          <th>Email</th>
          <td>{{$data['email']}}</td>
          <th>Mobile No</th>
          <td>{{$data['mobile']}}</td>
        </tr>
        <tr>
          <th>Address</th>
          <td>{{$data['address']}}</td>
        </tr>
        <tr>
          <th>Specialty</th>
          <td>{{$data['specialty']}}</td>
          <th>Profession</th>
          <td>{{$data['profession']}}</td>
        </tr>
        <tr>
          <th>Degree</th>
          <td>{{$data['degree']}}</td>
          <th>Diploma</th>
          <td>{{$data['diploma']}}</td>
        </tr>
        <tr>
          <th>PG Degree</th>
          <td>{{$data['pg_degree']}}</td>
          <th>Diplomate</th>
          <td>{{$data['diplomate']}}</td>
        </tr>
        <tr>
          <th>Superspeciality</th>
          <td>{{$data['superspeciality']}}</td>
          <th>Gender</th>
          <td>{{$data['gender']}}</td>
        </tr>
        <tr>
          <th>State</th>
          <td>{{$data['state']}}</td>
          <th>City</th>
          <td>{{$data['city']}}</td>
        </tr>
        <tr>
          <th>Pin Code</th>
          <td>{{$data['pincode']}}</td>
        </tr>
        <tr>
          <th>GSTIN</th>
          @if($data['gst'] == 1)
            <td>{{$data['gst_in']}}</td>
          @else
            <td>No</td>
          @endif
        </tr>
        <tr>
          <th>Name as per Bank Account</th>
          <td>{{$data['name_in_bank']}}</td>
          <th>Bank Name</th>
          <td>{{$data['bank_name']}}</td>
        </tr>
        <tr>
          <th>Account No</th>
          <td>{{$data['account_no']}}</td>
          <th>Branch</th>
          <td>{{$data['branch']}}</td>
        </tr>
        <tr>
          <th>IFSC</th>
          <td>{{$data['ifsc_code']}}</td>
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
      <b>{{$data['name']}}</b>
    </p>-->
</body>
</html>