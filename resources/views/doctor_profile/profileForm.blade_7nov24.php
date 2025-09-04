@extends('layouts.app')
@section('content')
<?php
    $diploma = array();
    $diploma['']='-- Select --';
    $diploma['DA'] = 'DA';
    $diploma['DPH'] = 'DPH';
    $diploma['DVD'] = 'DVD';
    $diploma['DORL'] = 'DORL';
    $diploma['DFM'] = 'DFM';
    $diploma['D Ortho'] = 'D Ortho';
    $diploma['DOMS'] = 'DOMS';
    $diploma['DGO'] = 'DGO';
    $diploma['DCP'] = 'DCP';
    $diploma['DPM'] = 'DPM';
    $diploma['DTCD'] = 'DTCD';
    $diploma['DMRD'] = 'DMRD';
    $diploma['DMRT'] = 'DMRT';
    $diploma['DTMH'] = 'DTMH';
    $ask_password = "".auth()->user()->ask_password;
?>

<div class="hansa-container-course" style="margin-top:103px">
    <div class="row">
        <div class="col-md-12 medical-practice">

        </div>
    </div>
</div>

<div class="container metformin_questionnaire_form">
    @if(isset($editProfile))
    {!! Form::model($editProfile, ['method' => 'PUT','url' => ['update_profile/'.$editProfile['token']],
                                                            'files' =>true]) !!}
    @else
    {{ Form::open(['method' => 'POST','url' => ['/add_profile'],'files' =>true]) }}
    @endif




    <div class="row">
        <div class="col-sm-12">
            <h2>Profile Details </h2>
        </div>
    </div>

    <div class="row">
        <div class="input-field col-sm-6">
            {{ Form::text('name', null,['class' => 'validate','id' => 'name','readonly' => 'true']) }}
            <label for="name">Name of the doctor (as per PAN) <font color="red">*</font></label>
            @error('name')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
        </div>

        <div class="input-field col-sm-6">
            <label for="mobile"><b>Mobile: {{$editProfile->mobile ?? ''}}</b></label>
        </div>
        
        <div class="col-sm-12 border_bt"></div>

        <div class="input-field col-sm-6">
            {{ Form::text('pan_no', null,['class' => 'validate', 'id' => 'pan_no']) }}
            @error('pan_no')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="pan_no">PAN No. <font color="red">*</font></label>
        </div>

        <div class="input-field col-sm-6">
            {{ Form::text('pan_no_confirmation',$editProfile->pan_no ?? '',null,['class' => 'validate', 'id' => 'pan_no_confirmation']) }}
            @error('pan_no_confirmation')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="pan_no_confirmation">Confirm PAN No.<font color="red">*</font></label>
        </div>
        
        <div class="col-sm-12 border_bt"></div>

        <div class="input-field  col-sm-6">
            {!! Form::textarea('address',null,['class'=>'validate', 'rows' => 2, 'cols' => 0,'id' => 'address']) !!}
            @error('address')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="address">Address <font color="red">*</font></label>
        </div>
        
        
        <div class="input-field  col-sm-6">
            {{ Form::text('email', null,['class' => 'validate', 'id' => 'email','readonly' => 'true']) }}
            @error('email')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="email">Email <font color="red">*</font></label>
        </div> 
        
        <div class="col-sm-12 border_bt"></div>

        <div class="input-field col-sm-6">
            {!!Form::select('profession', $professions, null, [ 'placeholder'=>'-- Select --',
                                                                'id'=>'profession','class' => 'validate form-control input-md'])!!}
             @error('profession')
             <span class="messages">
                 <p class="text-danger error">{{ $message }}</p>
             </span>
             @enderror
            <label for="Profession" style="top: -25px;">Profession <font color="red">*</font></label>
        </div>

        
        <div class="input-field col-sm-6">
            {!!Form::select('specialty', ['' => '-- Select --'], null,
                                         ['id'=>'specialty','class' => 'validate form-control input-md'])!!}
            @error('specialty')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="Specialty" style="top: -25px;">Specialty <font color="red">*</font></label>
        </div>

        <div class="col-sm-12 border_bt"></div>

        <div class="input-field col-sm-6">
            {!!Form::select('degree', ['' => '-- Select --','MBBS'=> 'MBBS','DM/DNB'=> 'DM/DNB','MD/DNB'=> 'MD/DNB'], null, ['class' => 'validate form-control input-md'])!!}
            <label for="Degree" style="top: -25px;">Degree</label>
        </div>

        <div class="input-field col-sm-6">
            {!!Form::select('diploma', $diploma, null, ['class' => 'validate form-control input-md'])!!}
            <label for="Diploma" style="top: -25px;">Diploma</label>
        </div>

        <div class="col-sm-12 border_bt"></div>

        <div class="input-field col-sm-4">
            {!!Form::select('pg_degree', ['' => '-- Select --','MD'=>'MD','MS'=>'MS'], 
                    null, ['class' => 'validate form-control input-md'])!!}
            <label for="pg_degree" style="top: -25px;">PG Degree</label>
        </div>

        <div class="input-field col-sm-4">
            {!!Form::select('diplomate', ['' => '-- Select --','DNB'=>'DNB'], null, ['class' => 'validate form-control input-md'])!!}
            <label for="diplomate" style="top: -25px;">Diplomate</label>
        </div>
        
        <div class="input-field col-sm-4">
            {!!Form::select('superspeciality', ['' => '-- Select --','MCH'=>'MCH','DM'=>'DM'], 
                    null, ['class' => 'validate form-control input-md'])!!}
            <label for="Superspeciality" style="top: -25px;">Superspeciality</label>
        </div>

        <div class="col-sm-12 border_bt"></div>
        
        <div class="col-sm-4">
            <h3>Gender <font color="red">*</font></h3>
            <label class="radio">
                {{ Form::radio('gender', 'Male', True) }}
                <span>Male</span>
            </label>
            <label class="radio">
                {{ Form::radio('gender', 'Female') }}
                <span>Female</span>
            </label>
        </div>                      

        <div class="input-field col-sm-4">
            {!!Form::select('state', $states,null, ['placeholder'=>'--Select --',
                            'id'=>'state','class' => 'validate form-control input-md'])!!}
            @error('state')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="state" style="top: -25px;">State <font color="red">*</font></label>
        </div>

        <div class="input-field col-sm-4">
            {!!Form::select('city', ['' => '-- Select --'], 
                    null, ['id'=>'city','class' => 'validate form-control input-md'])!!}
            @error('city')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="city" style="top: -25px;">City <font color="red">*</font></label>
        </div>


        <div class="col-sm-12 border_bt"></div>

        <div class="input-field  col-sm-4">
            {{ Form::text('pincode', null,['class' => 'validate', 'id' => 'pincode']) }}
            @error('pincode')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="pincode">Pincode <font color="red">*</font></label>
        </div>

        <div class="input-field  col-sm-4">
            {{ Form::text('mci_no', null,['class' => 'validate', 'id' => 'mci_no']) }}
            @error('mci_no')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="mci_no">MCI Registration No<font color="red">*</font></label>
        </div>
        
        <div class="col-sm-4">
            <h3>Are you registered under GST. <font color="red">*</font></h3>
            <label class="radio">
                {{ Form::radio('gst', '1',null,['class' => 'gst','id' => 'gst_yes']) }}
                <span>Yes</span>
            </label>
            <label class="radio">
                {{ Form::radio('gst', '0',null,['class' => 'gst','id' => 'gst_no']) }}
                <span>No</span>
            </label>
            @error('gst')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
        </div>

        <div class="col-sm-12" id="gst_section">
            <div class="col-sm-3">
                {{ Form::text('gst_in', null, ['class' => 'validate', 'placeholder'=>'GST IN', 'id' => 'gst_in']) }}
                 @error('gst_in')
                 <span id="error_gst_in" class="messages">
                     <p class="text-danger error">{{ $message }}</p>
                 </span>
                 @enderror            
            </div>
            <div class="col-sm-9">
                <div class="col-sm-7">
                    <label for="gst_invoice"><b>GST Invoice Copy </b><font color="red">*</font></label>
                    <br/><label style="font-size:small;">Allowed file types:jpeg,png,jpg,pdf.Max File size:5 MB</label>
                </div>
                <div class="col-sm-3">
                {{ Form::file('gst_invoice', null,['class' => 'validate', 'id' => 'gst_invoice']) }}
                @error('gst_invoice')
                <span class="messages">
                    <p class="text-danger error">{{ $message }}</p>
                </span>
                @enderror
                </div>
                @if($editProfile->gst_invoice ?? '')
                <div class="col-sm-2">
                    <a href="/gst_invoices/{{$editProfile->gst_invoice ?? ''}}" target="_blank" class="btn-sm btn-info">View</a>
                </div>
                @endif
            </div>
            <div class="col-sm-12">
                <label><b>Raise Invoice on below details:</b></label> 
                <p><b>WESTON MEDICAL EDUCATION FOUNDATION OF INDIA,</b><br/> office at No 99, 9th Floor, Kalpataru Avenue, Opp. ESIC Hospital, Kandivali (East), Mumbai - 400 101
                <br/><b>GST NO - 27AABAW1531A1Z1</b></p>
            </div>
        </div>
        
        <div class="col-sm-12 border_bt"></div>

        <div class="input-field  col-sm-6">
            {{ Form::text('name_in_bank', null,['class' => 'validate', 'id' => 'name_in_bank']) }}
            @error('name_in_bank')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="name_in_bank">Name as per Bank Account <font color="red">*</font></label>
        </div>
        
        <div class="input-field  col-sm-6">
            {{ Form::text('bank_name', null,['class' => 'validate', 'id' => 'bank_name']) }}
            @error('bank_name')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="bank_name">Bank Name <font color="red">*</font></label>
        </div>
        
        <div class="col-sm-12 border_bt"></div>

        <div class="input-field  col-sm-6">
            {{ Form::text('account_no', null,['class' => 'validate', 'id' => 'account_no']) }}
            @error('account_no')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="account_no">Account No <font color="red">*</font></label>
        </div>
        
        <div class="input-field  col-sm-6">
            {{ Form::text('branch', null,['class' => 'validate', 'id' => 'branch']) }}
            @error('branch')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="branch">Branch <font color="red">*</font></label>
        </div>
        
        <div class="col-sm-12 border_bt"></div>
        
        <div class="input-field  col-sm-6">
            {{ Form::text('ifsc_code', null,['class' => 'validate', 'id' => 'ifsc_code']) }}
            @error('ifsc_code')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            <label for="ifsc_code">IFSC <font color="red">*</font></label>
        </div> 
        
        <div class="col-sm-12 border_bt"></div>

        <div class="col-sm-12">
            <div class="col-sm-5">
                <label for="pan_copy"><b>Upload PAN Copy </b><font color="red">*</font></label>
                <br/><label style="font-size:small;">Allowed file types:jpeg,png,jpg,pdf.Max File size:5 MB</label>
            </div>
            <div class="col-sm-4">
            {{ Form::file('pan_copy', null,['class' => 'validate', 'id' => 'pan_copy']) }}
            @error('pan_copy')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            </div>
            @if($editProfile->pan_copy ?? '')
            <div class="col-sm-2">
                <a href="/pan_copies/{{$editProfile->pan_copy ?? ''}}" target="_blank" class="btn-sm btn-info">View</a>
            </div>
            @endif
        </div>

        <div class="col-sm-12 border_bt"></div>

        <div class="col-sm-12">
            <div class="col-sm-5">
                <label for="cancelled_cheque"><b>Upload Cancelled Cheque </b><font color="red">*</font></label>
                <br/><label style="font-size:small;">Allowed file types:jpeg,png,jpg,pdf.Max File size:5 MB</label>
            </div>
            <div class="col-sm-4">
            {{ Form::file('cancelled_cheque', null,['class' => 'validate', 'id' => 'cancelled_cheque']) }}
            @error('cancelled_cheque')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            </div>
            @if($editProfile->cancelled_cheque ?? '')
            <div class="col-sm-2">
                <a href="/cancelled_cheques/{{$editProfile->cancelled_cheque ?? ''}}" target="_blank" class="btn-sm btn-info">View</a>
            </div>
            @endif
        </div>

        <div class="col-sm-12 border_bt"></div>

        <div class="col-sm-12">
            <div class="col-sm-5">
                <label for="visiting_card"><b>Upload Visiting Card </b><font color="red">*</font></label>
                <br/><label style="font-size:small;">Allowed file types:jpeg,png,jpg,pdf.Max File size:5 MB</label>
            </div>
            <div class="col-sm-4">
            {{ Form::file('visiting_card', null,['class' => 'validate', 'id' => 'visiting_card']) }}
            @error('visiting_card')
            <span class="messages">
                <p class="text-danger error">{{ $message }}</p>
            </span>
            @enderror
            </div>
            @if($editProfile->visiting_card ?? '')
            <div class="col-sm-2">
                <a href="/visiting_cards/{{$editProfile->visiting_card ?? ''}}" target="_blank" class="btn-sm btn-info">View</a>
            </div>
            @endif
        </div>

        <div class="col-sm-12 border_bt"></div>

        <div class="col-sm-12">
            <div class="col-sm-5">
                <label for="optional_doc"><b>Upload Optional Document</b></label>
                <br/><label style="font-size:small;">Allowed file types:jpeg,png,jpg,pdf.Max File size:5 MB</label>
            </div>
            <div class="col-sm-4">
                {{ Form::file('optional_doc', null,['class' => 'validate', 'id' => 'optional_doc']) }}
                @error('optional_doc')
                <span class="messages">
                    <p class="text-danger error">{{ $message }}</p>
                </span>
                @enderror
            </div>
            @if($editProfile->optional_doc ?? '')
            <div class="col-sm-2">
                <a href="/optional_docs/{{$editProfile->optional_doc ?? ''}}" target="_blank" class="btn-sm btn-info">View</a>
            </div>
            @endif
        </div>

        <div class="col-sm-12 border_bt"></div>
    </div>
    
    

    <div class="row">
<!--        <div class="col-sm-12">
            <br/><h2>Vital Statistics</h2><br/>
        </div>

        <div class="col-sm-4">
            <label for="Age" style="top: -25px;"><h3>Age in years</h3></label>
            {{ Form::text('age', null,['class' => 'validate numbers_only' ]) }}
        </div>
        <div class="col-sm-1">
        </div>
        <div class="col-sm-7">
            <h3>Sex</h3>
            <label class="radio">
                {{ Form::radio('sex', 'Male') }}
                <span>Male</span>
            </label>
            <label class="radio">
                {{ Form::radio('sex', 'Female') }}
                <span>Female</span>
            </label>
            <label class="radio">
                {{ Form::radio('sex', 'Dont want to disclose') }}
                <span>Don't want to disclose</span>
            </label>
        </div>
        <div class="col-sm-12 border_bt_textfield"></div>
        

        

        <div class="input-field col-sm-6 border_bt_textfield">
            {{ Form::text('weight', null,['class' => 'validate numbers_only','id' => 'weight' ]) }}
            <label for="weight">Weight (Kg)</label>
        </div>

        <div class="input-field col-sm-6 border_bt_textfield">
            {{ Form::text('height', null,['class' => 'validate numbers_only','id' =>'height' ]) }}
            <label for="height">Height (cm)</label>
        </div>

        <div class="input-field  col-sm-6 border_bt_textfield">
            {{ Form::text('bmi', null,['class' => 'validate','id' => 'bmi' ]) }}
            <label for ="bmi">BMI (Kg/m<sup>2</sup>)</label> 
        </div>

        <div class="input-field  col-sm-6 border_bt_textfield">
            {{ Form::text('heart_rate_per_min', null,['class' => 'validate','id' =>'heart_rate_per_min']) }}
            <label for="heart_rate_per_min">Heart Rate (Per Minute)</label><br/>
        </div>-->

        
       <div style="text-align:center">
            <!--<button type="submit" name="save_and_review_now" value="save_and_review_now" style = "display:none" class="submit">Submit</button>-->
            <a href="{{url('/landingPage')}}"><button type="button" style = "display:inline-block" class="submit">Back</button>  </a>         
            @if($editProfile->registration_complete != 1)
                <button type="submit" id="submit" name="save_and_review_later" value="save_and_review_later" style = "background-color: #4CAF50; display:inline-block" class="submit">Save & Proceed to Survey</button>
            @endif
            @if($editProfile->registration_complete ?? '')           
                <!--<button type="" id="download" name="download" style ="display:inline-block" class="">Save & Download / Print</button>-->
            @endif
        </div> 


    </div>
    {{ Form::close()}}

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
                            <p class="text-danger error">{{ "Password cannot be blank" }}</p>
                        </span>
                        <input  type="password" id="confirm_password" class="form-control" name="confirm_password" placeholder="Confirm Password" required autocomplete="confirm_password" autofocus>
                        <span class="err_messages confirm_pass_err">
                            <p class="text-danger error">{{ "Confirm password cannot be blank" }}</p>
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

@endsection
@section('custom_css')
<style>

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


@endsection

@section('custom_js')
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
                url: "{{ url('/specialties') }}/" + profession_id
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
                url: "{{ url('/cities') }}/" + state_id
            }).done(function (cities) {
                jQuery("select#city").html(cities);
            });
        });

        $('select#state').val("{{ old('state') ? old('state') : $editProfile->state ?? '' }}")
                        .trigger("change");
        
        $('select#city').val("{{ old('city') ? old('city') : $editProfile->city ?? '' }}");
        
        $('select#profession').val("{{ old('profession') ? old('profession') : $editProfile->profession ?? '' }}")
                            .trigger("change");
        
        $('select#specialty').val("{{ old('specialty') ? old('specialty') : $editProfile->specialty ?? '' }}");
        
        $("#change_password").hide();
        $("#confirm_password").hide();
        $("#gr_submit").hide();
        $(".err_messages").hide();
        $("#passwordMatch").hide();
        $("#CheckPasswordMatch").hide();
                
        var ask_pass_val = @json($ask_password);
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
//                        "_token": "{{ csrf_token() }}",
                    'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                },
                data: anser_obj,
                url: "{{url('changePassword')}}",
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
    //                        "_token": "{{ csrf_token() }}",
                            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: anser_obj,
                        url: "{{url('changePassword')}}",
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

@endsection
