@extends('admin.layouts.app')
@section('content')
<div class="page-wrapper">
    <div class="page-body">
        <div class="row">
            <div class="col-sm-11">
                <div class="card">
                    <div class="card-block">
                        <div class="j-wrapper-900">
                            @if(isset($editUser))
                            <h4 class="sub-title">Update Special Doctor</h4>
                            {!! Form::model($editUser, ['method' => 'PUT', 'files' =>true,'url' => ['admin/updateSpecialDoctor/'.$editUser->token], 'class' => 'j-pro']) !!}
                            @else
                            <h4 class="sub-title">Add Special Doctor</h4>

                            {{ Form::open(['method' => 'POST','url' => ['admin/addSpecialDoctor'],'files' =>true,'class'=>'j-pro']) }}
                            @endif
                            <div class="j-content">
                                <div class="j-row">
                                    <div class="j-span6">
                                        <div class="j-unit">
                                            <label class="j-label">Name<font color="red">*</font></label>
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
                                            <label class="j-label">Mobile<font color="red">*</font></label>
                                            <div class="j-input">
                                                <label class="j-icon-right" for="">
                                                    <i class="icofont icofont-fax"></i>
                                                </label>
                                                {{ Form::text('mobile', null) }}
                                                @error('mobile')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="j-span6">

                                        <div class="j-unit">
                                            <label class="j-label">Email </label>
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
                                    </div>
                                    <div class="j-response"></div>
                                </div>
                                <div class="j-footer">
                                    <div class="col-xs-12 col-sm-12 col-md-12" style="text-align: right;">
                                        <button type="submit" name="submit" class="btn btn-out btn-success btn-square">Submit</button>
                                        <a href="{{url('admin/manageSpecialDoctors')}}"  class="btn btn-out btn-danger btn-square m-r-20" >Cancel</a>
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
    
});

</script>

@endsection


