@extends('admin.layouts.app')
@section('content')
<div class="page-wrapper">    
    <div class="page-body">
        <div class="row">
            <div class="col-sm-11">
                <div class="card">                       
                    <div class="card-block">
                        <div class="j-wrapper-900"> 
                            @if(isset($editAdmin))
                            <h4 class="sub-title">Update Admin</h4>
                            {!! Form::model($editAdmin, ['method' => 'PUT','url' => ['admin/updateAdmin/'.$editAdmin->token],'class'=>'j-pro']) !!}
                            @else
                            <h4 class="sub-title">Add Admin</h4>
                            {{ Form::open(['method' => 'POST','url' => ['admin/addAdmin'],'class'=>'j-pro']) }}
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
                                            <label class="j-label">Password <font color="red">*</font></label>
                                            <div class="j-input">                                            
                                                {{ Form::password('password') }}
                                                @error('password')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="j-span6">
                                             <div class="j-unit" >
                                            <label class="j-label">User Type <font color="red">*</font></label>
                                            <div class="j-input j-select">
                                                {!!Form::select('user_prefix', ['' => '-- Select --','admin'=>'Admin','coordinator'=>'Coordinator'], 
                                                null)!!}
                                                @error('user_prefix')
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
                                                {{ Form::text('email', null) }}
                                                @error('email')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror                                        
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="j-response"></div>
                            </div>  
                            <div class="j-footer">
                                <div class="col-xs-12 col-sm-12 col-md-12" style="text-align: right;">
                                    <button type="submit" name="submit" class="btn btn-out btn-success btn-square">Submit</button>
                                    <a href="{{url('admin/manageAdminUsers')}}"  class="btn btn-out btn-danger btn-square m-r-20" >Cancel</a>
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