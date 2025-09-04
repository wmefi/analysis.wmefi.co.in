@extends('admin.layouts.app')
@section('content')
<?php
$diploma = array();
$diploma[''] = '-- Select --';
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
?>
<div class="page-wrapper">
    <div class="page-body">
        <div class="row">
            <div class="col-sm-11">
                <div class="card">
                    <div class="card-block">
                        <div class="j-wrapper-900">
                            @if(isset($editProfile))
                            <h4 class="sub-title">Update Doctor</h4>
                            {!! Form::model($editProfile, ['method' => 'PUT', 'files' =>true,'url' => ['admin/updateDoctor/'.$editProfile->token], 'class' => 'j-pro']) !!}
                            @else
                            <h4 class="sub-title">Add Doctor</h4>

                            {{ Form::open(['method' => 'POST','url' => ['admin/addDoctor'],'files' =>true,'class'=>'j-pro']) }}
                            @endif
                            <div class="j-content">
                                <div class="j-row">
                                    <div class="j-span6">
                                        <div class="j-unit">
                                            <label class="j-label">Name <font color="red">*</font></label>
                                            <div class="j-input">
                                                {{ Form::text('name', null) }}
                                                @error('name')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit">
                                            <label class="j-label">Mobile</label>
                                            <div class="j-input">
                                                <label class="j-icon-right" for="">
                                                    <i class="icofont icofont-fax"></i>
                                                </label>
                                                {{ Form::text('mobile', null, ['readonly' => 'true']) }}
                                                @error('mobile')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit">
                                            <label class="j-label">Address </label>
                                            <div class="j-input">
                                                {!! Form::textarea('address',null,['rows' => 2, 'cols' => 0,'id' => 'address']) !!}
                                                @error('address')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Profession </label>
                                            <div class="j-input j-select">
                                                {!!Form::select('profession', $professions, null, [ 'placeholder'=>'-- Select --',
                                                'id'=>'profession'])!!}

                                                @error('profession')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Speciality </label>
                                            <div class="j-input j-select">
                                                {!!Form::select('specialty', ['' => '-- Select --'], null,
                                                ['id'=>'specialty'])!!}
                                                @error('specialty')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Superspeciality </label>
                                            <div class="j-input j-select">
                                                {!!Form::select('superspeciality', ['' => '-- Select --','MCH'=>'MCH','DM'=>'DM'],
                                                null)!!}
                                                @error('superspeciality')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Name In Bank </label>
                                            <div class="j-input j-select">
                                                {{ Form::text('name_in_bank', null) }}
                                                @error('name_in_bank')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Bank Name </label>
                                            <div class="j-input j-select">
                                                {{ Form::text('bank_name', null) }}
                                                @error('bank_name')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Account No </label>
                                            <div class="j-input j-select">
                                                {{ Form::text('account_no', null) }}
                                                @error('account_no')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Branch </label>
                                            <div class="j-input j-select">
                                                {{ Form::text('branch', null) }}
                                                @error('branch')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">IFSC</label>
                                            <div class="j-input j-select">
                                                {{ Form::text('ifsc_code', null) }}
                                                @error('ifsc_code')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Upload Cancelled Cheque</label>
                                            <div class="j-input">
                                                {{ Form::file('cancelled_cheque', null,['class' => 'validate', 'id' => 'cancelled_cheque']) }}
                                                @error('cancelled_cheque')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                            @if($editProfile->cancelled_cheque ?? '')
                                            <div class="col-sm-2">
                                                <a href="/cancelled_cheques/{{$editProfile->cancelled_cheque ?? ''}}" target="_blank" class="btn btn-sm btn-primary">View</a>
                                            </div>
                                            @endif
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Upload Visiting Card</label>
                                            <div class="j-input">
                                                {{ Form::file('visiting_card', null,['class' => 'validate', 'id' => 'visiting_card']) }}
                                                @error('visiting_card')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                            @if($editProfile->visiting_card ?? '')
                                            <div class="col-sm-2">
                                                <a href="/visiting_cards/{{$editProfile->visiting_card ?? ''}}" target="_blank" class="btn btn-sm btn-primary">View</a>
                                            </div>

                                            @endif
                                        </div>



                                    </div>
                                    <div class="j-span6">

                                        <div class="j-unit">
                                            <label class="j-label">Password </label>
                                            <div class="j-input">
                                                {{ Form::password('password') }}
                                                @error('password')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit">
                                            <label class="j-label">Email <font color="red">*</font></label>
                                            <div class="j-input">
                                                <label class="j-icon-right" for="email">
                                                    <i class="icofont icofont-envelope"></i>
                                                </label>
                                                {{ Form::email('email', null) }}
                                                @error('email')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit">
                                            <label class="j-label">PAN No</label>
                                            <div class="j-input">
                                                {{ Form::text('pan_no', null) }}
                                                @error('pan_no')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>


                                        <div class="j-unit" >
                                            <label class="j-label">State </label>
                                            <div class="j-input j-select">
                                                {!!Form::select('state', $states,null, ['placeholder'=>'-- Select --',
                                                'id'=>'state'])!!}
                                                @error('state')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">City</label>
                                            <div class="j-input j-select">
                                                {!!Form::select('city', ['' => '-- Select --'],
                                                null, ['id'=>'city'])!!}
                                                @error('city')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Diploma </label>
                                            <div class="j-input j-select">
                                                {!!Form::select('diploma', $diploma, null, )!!}
                                                @error('diploma')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Degree </label>
                                            <div class="j-input j-select">
                                                {!!Form::select('degree', ['' => '-- Select --','MBBS'=> 'MBBS','DM/DNB'=> 'DM/DNB','MD/DNB'=> 'MD/DNB'], null)!!}
                                                @error('degree')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">PG Degree</label>
                                            <div class="j-input j-select">
                                                {!!Form::select('pg_degree', ['' => '-- Select --','MD'=>'MD','MS'=>'MS'],
                                                null)!!}
                                                @error('pg_degree')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="j-unit" >
                                            <label class="j-label">Diplomate </label>
                                            <div class="j-input j-select">
                                                {!!Form::select('diplomate', ['' => '-- Select --','DNB'=>'DNB'], null)!!}
                                                @error('diplomate')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>



                                        <div class="j-unit" >
                                            <label class="j-label">Pincode</label>
                                            <div class="j-input j-select">
                                                {{ Form::text('pincode', null) }}
                                                @error('pincode')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit">
                                            <label class="j-label">Gender</label>
                                            <div class="j-input">
                                                <div class="form-radio">
                                                    <div class="radio radio-inline">
                                                        <label>
                                                            {{ Form::radio('gender', 'Male',True) }}
                                                            <i class="helper"></i>Male
                                                        </label>
                                                    </div>
                                                    <div class="radio radio-inline">
                                                        <label>
                                                            {{ Form::radio('gender', 'Female') }}
                                                            <i class="helper"></i>Female
                                                        </label>
                                                    </div>
                                                    @error('gender')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="j-unit">
                                            <label class="j-label">Are you registered under GST. </label>
                                            <div class="j-input">
                                                <div class="form-radio">
                                                    <div class="radio radio-inline">
                                                        <label>
                                                            {{ Form::radio('gst', '1',null,['class' => 'gst','id' => 'gst_yes']) }}
                                                            <i class="helper"></i>Yes
                                                        </label>
                                                    </div>
                                                    <div class="radio radio-inline">
                                                        <label>
                                                            {{ Form::radio('gst', '0',True,['class' => 'gst','id' => 'gst_no']) }}
                                                            <i class="helper"></i>No
                                                        </label>
                                                    </div>
                                                    @error('gst')
                                                    <span class="messages">
                                                        <p class="text-danger error">{{ $message }}</p>
                                                    </span>
                                                    @enderror

                                                </div>
                                            </div>
                                        </div>

                                        <div class="j-unit" >

                                            <div class="j-input j-select">
                                                {{ Form::text('gst_in', null, [ 'placeholder'=>'GST IN',
                                            'id' => 'gst_in']) }}
                                            </div>
                                        </div>


                                        <div class="j-unit" >
                                            <label class="j-label">Upload PAN Copy</label>
                                            <div class="j-input">
                                                {{ Form::file('pan_copy', null,[ 'id' => 'pan_copy']) }}
                                                @error('pan_copy')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                            @if($editProfile->pan_copy ?? '')
                                            <div class="col-sm-2">
                                                <a href="/pan_copies/{{$editProfile->pan_copy ?? ''}}" target="_blank" class="btn btn-sm btn-primary">View</a>
                                            </div>
                                            @endif
                                        </div>

                                    </div>
                                    <div class="j-response"></div>
                                </div>
                                <div class="j-footer">
                                    <div class="col-xs-12 col-sm-12 col-md-12" style="text-align: right;">
                                        <button type="submit" name="submit" class="btn btn-out btn-success btn-square">Submit</button>
                                        <a href="{{url('admin/manageDoctors')}}"  class="btn btn-out btn-danger btn-square m-r-20" >Cancel</a>
                                    </div>
                                </div>
                                {{Form::close()}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom_js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.standalone.css">
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<script type="text/javascript">
$(document).ready(function ()
{
    $('#gst_in').hide();
    if ($('#gst_yes').is(":checked"))
    {
        $('#gst_in').show();
    }

    jQuery("select#profession").on("change", function () {
        var profession_id = jQuery(this).val();

        jQuery.ajax({
            async: false,
            url: "{{ url('/admin/specialties_') }}/" + profession_id
        }).done(function (specialties) {
            jQuery("select#specialty").html(specialties);
        });
    });

    jQuery(".gst").on("click", function () {
        if ($(this).val() == 1)
        {
            $('#gst_in').show();
        } else {
            $('#gst_in').hide();
            $('#gst_in').val("");
        }
    });



    jQuery("select#state").on("change", function () {
        var state_id = jQuery(this).val();
        jQuery.ajax({
            async: false,
            url: "{{ url('/admin/cities') }}/" + state_id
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

});

</script>

@endsection


