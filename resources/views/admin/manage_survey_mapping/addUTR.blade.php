@extends('admin.layouts.app')
@section('content')
<div class="page-wrapper">    
    <div class="page-body">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">                       
                    <div class="card-block">
                        <div class="j-wrapper-900"> 
                            <h4 class="sub-title">Add UTR</h4>
                            {!! Form::model($editSurvey, ['method' => 'PUT','url' => ['admin/addUTR/'.$editSurvey->token], 'class' => 'j-pro']) !!}
                            <div class="j-content">                                
                                <div class="j-row">
                                    <div class="j-span2">
                                        <div class="j-unit">
                                            <label class="j-label">Doctor Name</label>
                                            <p>{{$user->name}}</p>
                                        </div> 
                                    </div>
                                    <div class="j-span2">
                                        <div class="j-unit">
                                            <label class="j-label">Email</label>
                                            <p>{{$user->email}}</p>
                                        </div> 
                                    </div>
                                    <div class="j-span2">
                                        <div class="j-unit">
                                            <label class="j-label">Mobile</label>
                                            <p>{{$user->mobile}}</p>
                                        </div> 
                                    </div>
                                    <div class="j-span6">
                                        <div class="j-unit">
                                            <label class="j-label">Survey Name</label>
                                            <p>{{$survey->survey_name}}</p>
                                        </div> 
                                    </div>
                                </div>
                                <div class="j-row">
                                    <div class="j-span2">
                                        <div class="j-unit">
                                            <label class="j-label">Survey Status</label>
                                            <p>{{$editSurvey->survey_status}}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="j-span2">
                                        <div class="j-unit">
                                            <label class="j-label">Amount<font color="red">*</font></label>
                                            <div class="j-input">
                                                {{ Form::number('amount', null) }}
                                                @error('amount')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror                                         
                                            </div>
                                        </div> 
                                    </div>

                                    <div class="j-span4">
                                        <div class="j-unit">
                                            <label class="j-label">Activity No</label>
                                            <div class="j-input">
                                                {{ Form::text('activity_no', null) }}
                                                @error('activity_no')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror                                         
                                            </div>
                                        </div> 
                                    </div>

                                    <div class="j-span2">
                                        <div class="j-unit">
                                            <label class="j-label">UTR</label>
                                            <div class="j-input">
                                                {{ Form::text('utr', null) }}
                                                @error('utr')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror                                         
                                            </div>
                                        </div>
                                    </div>

                                    <div class="j-span2">
                                        <div class="j-unit">
                                            <h4 class="j-label">Payment Date</h4>
                                            {{ Form::date('payment_date', null, ['class'=>"form-control"]) }}
                                            @error('payment_date')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                            @enderror 
                                        </div>
                                    </div>
                                </div>
                                <div class="j-row">
                                    <div class="j-span3">
                                        <div class="j-unit">
                                            <label class="j-label">RBM Mobile</label>
                                            <div class="j-input">
                                                {{ Form::text('rbm_mobile', null) }}
                                                @error('rbm_mobile')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror                                         
                                            </div>
                                        </div> 
                                    </div>

                                    <div class="j-span3">
                                        <div class="j-unit">
                                            <label class="j-label">ABM Mobile</label>
                                            <div class="j-input">
                                                {{ Form::text('abm_mobile', null) }}
                                                @error('abm_mobile')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror                                         
                                            </div>
                                        </div> 
                                    </div>

                                    <div class="j-span2">
                                        <div class="j-unit">
                                            <label class="j-label">FLM Mobile</label>
                                            <div class="j-input">
                                                {{ Form::text('flm_mobile', null) }}
                                                @error('flm_mobile')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror                                         
                                            </div>
                                        </div> 
                                    </div>

                                    <div class="j-span2">
                                        <div class="j-unit">
                                            <label class="j-label">SLM Mobile</label>
                                            <div class="j-input">
                                                {{ Form::text('slm_mobile', null) }}
                                                @error('slm_mobile')
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                                @enderror                                         
                                            </div>
                                        </div> 
                                    </div>

                                    <div class="j-span2">
                                        <div class="j-unit">
                                            <label class="j-label">TLM Mobile</label>
                                            <div class="j-input">
                                                {{ Form::text('tlm_mobile', null) }}
                                                @error('tlm_mobile')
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
                                    <a href="{{url('admin/paymentUtr')}}"  class="btn btn-out btn-danger btn-square m-r-20" >Cancel</a>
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