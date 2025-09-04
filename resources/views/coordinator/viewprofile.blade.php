@extends('admin.layouts.app')
@section('content')
<div class="page-wrapper">    
    <div class="page-body">
        <div class="row">
            <div class="col-sm-11">
                <div class="card">                       
                    <div class="card-block">
                        <div class="j-wrapper-900"> 
                        <h4 class="sub-title">Profile</h4>
                         {!! Form::model($userprofile, ['class' => 'j-pro']) !!}   
                            <div class="j-content">                                
                                <div class="j-row">
                                    <div class="j-span6">
                                        <div class="j-unit">
                                            <label class="j-label">Name <font color="red">*</font></label>
                                            <div class="j-input">
                                                {{ Form::text('name', null) }}                                         
                                            </div>
                                        </div>                                        

                                        <div class="j-unit">
                                            <label class="j-label">Mobile<font color="red">*</font></label>
                                            <div class="j-input">
                                                <label class="j-icon-right" for="">
                                                    <i class="icofont icofont-fax"></i>
                                                </label>
                                                {{ Form::text('mobile', null) }}                                      
                                            </div>
                                        </div>

                                        <div class="j-unit">
                                            <label class="j-label">Address <font color="red">*</font></label>
                                            <div class="j-input">
                                                {!! Form::textarea('address',null,['rows' => 2, 'cols' => 0,'id' => 'address']) !!}                                   
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Profession <font color="red">*</font></label>
                                            <div class="j-input j-select">
                                                {{ Form::text('profession') }} 
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Speciality <font color="red">*</font></label>
                                            <div class="j-input j-select">
                                                {{ Form::text('specialty') }} 
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Superspeciality </label>
                                            <div class="j-input j-select">
                                                {{ Form::text('superspeciality') }} 
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Name In Bank <font color="red">*</font></label>
                                            <div class="j-input j-select">
                                                {{ Form::text('name_in_bank', null) }}
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Bank Name <font color="red">*</font></label>
                                            <div class="j-input j-select">
                                                {{ Form::text('bank_name', null) }}
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Account No <font color="red">*</font></label>
                                            <div class="j-input j-select">
                                                {{ Form::text('account_no', null) }}
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Branch <font color="red">*</font></label>
                                            <div class="j-input j-select">
                                                {{ Form::text('branch', null) }}
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">IFSC<font color="red">*</font></label>
                                            <div class="j-input j-select">
                                                {{ Form::text('ifsc_code', null) }}
                                            </div>
                                        </div>

                                        {{-- <div class="j-unit" >
                                            <label class="j-label">Upload Cancelled Cheque<font color="red">*</font></label>
                                            <div class="j-input">
                                                {{ Form::file('cancelled_cheque', null,['class' => 'validate', 'id' => 'cancelled_cheque']) }}
                                            </div>
                                            @if($editProfile->cancelled_cheque ?? '')
                                            <div class="col-sm-2">
                                                <a href="/cancelled_cheques/{{$editProfile->cancelled_cheque ?? ''}}" target="_blank" class="btn btn-sm btn-primary">View</a>
                                            </div>
                                            @endif
                                        </div> --}}

                                        {{-- <div class="j-unit" >
                                            <label class="j-label">Upload Visiting Card<font color="red">*</font></label>
                                            <div class="j-input">
                                                {{ Form::file('visiting_card', null,['class' => 'validate', 'id' => 'visiting_card']) }}
                                            </div>                                            
                                            @if($editProfile->visiting_card ?? '')
                                            <div class="col-sm-2">
                                                <a href="/visiting_cards/{{$editProfile->visiting_card ?? ''}}" target="_blank" class="btn btn-sm btn-primary">View</a>
                                            </div>
                                            @endif
                                        </div> --}}

                                    </div>
                                    <div class="j-span6">

                                        <div class="j-unit">
                                            <label class="j-label">Email <font color="red">*</font></label>
                                            <div class="j-input">
                                                <label class="j-icon-right" for="email">
                                                    <i class="icofont icofont-envelope"></i>
                                                </label>
                                                {{ Form::email('email', null) }}                                       
                                            </div>
                                        </div>

                                        <div class="j-unit">
                                            <label class="j-label">PAN No<font color="red">*</font></label>
                                            <div class="j-input">
                                                {{ Form::text('pan_no', null) }}                                        
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Country <font color="red">*</font></label>
                                            <div class="j-input j-select">
                                                {{ Form::text('state') }} 
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">City <font color="red">*</font></label>
                                            <div class="j-input j-select">
                                                {{ Form::text('city',$userprofile->getCity->city_name ?? '',['disabled']) }}
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Diploma </label>
                                            <div class="j-input j-select">
                                                {{ Form::text('diploma') }}
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Degree </label>
                                            <div class="j-input j-select">
                                                {{ Form::text('degree') }}
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">PG Degree</label>
                                            <div class="j-input j-select">
                                                {{ Form::text('pg_degree') }}
                                            </div>
                                        </div>
                                        <div class="j-unit" >
                                            <label class="j-label">Diplomate </label>
                                            <div class="j-input j-select">
                                                {{ Form::text('diplomate') }}
                                            </div>
                                        </div>

                                        <div class="j-unit" >
                                            <label class="j-label">Pincode <font color="red">*</font></label>
                                            <div class="j-input j-select">
                                                {{ Form::text('pincode', null) }}
                                            </div>
                                        </div>

                                        <div class="j-unit">
                                            <label class="j-label">Gender</label>
                                            <div class="j-input">                                          
                                                <div class="form-radio">
                                                    <div class="radio radio-inline">
                                                        <label>
                                                            {{ Form::radio('gender', 'male',True) }}
                                                            <i class="helper"></i>Male
                                                        </label>
                                                    </div>
                                                    <div class="radio radio-inline">
                                                        <label>
                                                            {{ Form::radio('gender', 'female') }}
                                                            <i class="helper"></i>Female
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>  

                                        <div class="j-unit">
                                            <label class="j-label">Are you registered under GST. <font color="red">*</font></label>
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
                                                            {{ Form::radio('gst', '0',null,['class' => 'gst','id' => 'gst_no']) }}
                                                            <i class="helper"></i>No
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>  

                                        <div class="j-unit" >

                                            <div class="j-input j-select">                                               
                                                {{ Form::text('gst_in', null, [ 'placeholder'=>'GST IN',
                                            'id' => 'gst_in']) }}
                                            </div>
                                        </div>

                                        {{-- <div class="j-unit" >
                                            <label class="j-label">Upload PAN Copy<font color="red">*</font></label>
                                            <div class="j-input">
                                                {{ Form::file('pan_copy', null,[ 'id' => 'pan_copy']) }}
                                            </div>
                                            @if($editProfile->pan_copy ?? '')
                                            <div class="col-sm-2">
                                                <a href="/pan_copies/{{$editProfile->pan_copy ?? ''}}" target="_blank" class="btn btn-sm btn-primary">View</a>
                                            </div>
                                            @endif
                                        </div> --}}

                                    </div>
                                    <div class="j-response"></div>
                                </div>  
                                <div class="j-footer">
                                    <div class="col-xs-12 col-sm-12 col-md-12" style="text-align: right;">
                                        <center><a href="{{url('coordinator/doctor-profile-list')}}"  class="btn btn-out btn-danger btn-square m-r-20" >Cancel</a></center>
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

<script type="text/javascript">
    $(document).ready(function() { 
        $("input, select,textarea").attr("disabled", "disabled");
    });
</script>

@endsection


