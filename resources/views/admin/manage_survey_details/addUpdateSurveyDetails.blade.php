@extends('admin.layouts.app')
@section('content')
<div class="page-wrapper">    
    <div class="page-body">
        <div class="row">
            <div class="col-sm-11">
                <div class="card">                       
                    <div class="card-block">
                        <div class="j-wrapper-900"> 
                            @if(isset($editSurvey))
                            <h4 class="sub-title">Edit Survey</h4>
                            {!! Form::model($editSurvey, ['method' => 'PUT','url' => ['admin/updateSurveyDetails/'.$editSurvey->token],'class'=>'j-pro']) !!}
                            @else
                            <h4 class="sub-title">Add Survey</h4>
                            {{ Form::open(['method' => 'POST','url' => ['admin/addSurveyDetails'],'class'=>'j-pro']) }}
                            @endif
                            <div class="j-content">                                
                                <div class="j-row">
                                    <div class="j-span6">

                                        <div class="j-unit">
                                            <label class="j-label">Survey Name<font color="red">*</font></label>
                                            <div class="j-input">                                            
                                                {{ Form::text('survey_name',null) }}
                                                @error('survey_name')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="j-unit">
                                            <label class="j-label">Survey Link <font color="red">*</font></label>
                                            <div class="j-input">
                                                {{ Form::text('survey_guid', null) }}
                                                @error('survey_guid')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror                                         
                                            </div>
                                        </div>                                        


                                    </div>
                                    <div class="j-span6">

                                        <div class="j-unit">
                                            <label class="j-label">Survey Start Date<font color="red">*</font></label>
                                            {{ Form::date('survey_start_date', null,['class'=>'form-control']) }}
                                            @error('survey_start_date')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                            @enderror 
                                        </div>



                                        <div class="j-unit">
                                            <label class="j-label">Survey End Date<font color="red">*</font></label>
                                            {{ Form::date('survey_end_date', null,['class'=>'form-control']) }}
                                            @error('survey_end_date')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                            @enderror 
                                        </div>
                                        <div class="j-unit">
                                            <label class="j-label">Description<font color="red">*</font></label>
                                            <div class="j-input">

                                                {{ Form::text('survey_description', null) }}
                                                @error('survey_description')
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
                                    <a href="{{url('admin/manageSurveyDetails')}}"  class="btn btn-out btn-danger btn-square m-r-20" >Cancel</a>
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
