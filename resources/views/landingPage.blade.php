@extends('layouts.app')
@section('content')
<?php 
//$today = Carbon\Carbon::now()->format('y-m-d');
$today =  strtotime(date('Y-m-d'));
?>
<div class="hansa-container-course">
    <div class="row">
        <div class="col-md-12 medical-practice">

        </div>
    </div>
</div>

<div class="hansa-section-overflow">
    <div class="hansa-section" id="hansa-portfolio" data-section="portfolio">
        <div class="hansa-container mb-container">
            <h2>My Surveys</h2>
            <div class="col-md-12 col-sm-12">
                @if($filter == "open")
                    <a href="{{url('/landingPage/open')}}" class="btn btn-info">OPEN</a>
                @else 
                    <a href="{{url('/landingPage/open')}}" class="btn btn-default">OPEN</a>
                @endif  

                @if($filter == "completed")
                    <a href="{{url('/landingPage/completed')}}" class="btn btn-info">COMPLETED</a>
                @else 
                    <a href="{{url('/landingPage/completed')}}" class="btn btn-default">COMPLETED</a>
                @endif    

                @if($filter == "paid")
                    <a href="{{url('/landingPage/paid')}}" class="btn btn-info">PAID</a>
                @else 
                    <a href="{{url('/landingPage/paid')}}" class="btn btn-default">PAID</a>
                @endif 

                <!--@if($filter == "all")
                    <a href="{{url('/landingPage/all')}}" class="btn btn-info">ALL</a>
                @else 
                    <a href="{{url('/landingPage/all')}}" class="btn btn-default">ALL</a>
                @endif  -->
            
            </div>
            <div class="row">
                <div class=" text-center hansa-heading">
                    <!-- <h2>CASE PROFILE DOCUMENTS</h2> -->
                    <!--<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. </p>-->
                </div>
            </div>
            <br/>
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active" id="work">
                            <div class="row">
                                <p style="text-align: center;color: red"> <b>Please complete survey within 60 days from start date.</b></p>
                                @if($surveyData->isEmpty())
                                    <p style="text-align: center;"> <b>Currently you don't have any {{ $filter }} Survey's.</b></p>
                                @else
                                    @foreach($surveyData as $data)
                                        <div class="col-md-6 col-sm-6">
                                            <div class="hansa-con">
                                                <div class="card">
                                                    <div class="hscontainer">                                               
                                                        <h4>{{ $data->survey_name }}</h4><br/>
                                                        <!--<p>{{ $data->survey_description }}</p>-->
                                                        <div class="btn-group dropup ">
                                                            <br/>
                                                            <!-- <a href="{{url('/'.$data->token. '/'. $data->token)}}" class="btn btn-default">START QUESTIONNAIRE</a>                                                     -->
                                                            @if($data->survey_status == "incomplete")
                                                            <?php 
                                                                $surveyEndDate =  strtotime($data->survey_end_date);
                                                            ?>
                                                                @if($surveyEndDate >= $today)
                                                                    <div class="col-md-12">
                                                                        <a href="{{url('/acceptAgreement'.'/'. $data->token)}}" class="btn btn-info">START SURVEY</a>
                                                                    </div>
                                                                @endif
                                                            @else
                                                            <div class="col-md-6">
                                                                <a href="{{url('/showsurvey'.'/'. $data->token)}}" class="btn btn-info">VIEW  SURVEY</a> 
                                                            </div>
                                                            <div class="col-md-6">   
                                                                <a href="{{url('/agreement'.'/'. $data->token)}}" class="btn btn-info" target="_blank">VIEW  AGREEMENT</a>
                                                            </div>
                                                            @endif
                                                            <div class="col-md-6">
                                                               <label> Survey Status:</label> 
                                                                <h4>{{ $data->survey_status}}</h4>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label>Payment Status: </label>
                                                                <h4>{{ $data->payment_status}}</h4>
                                                            </div>
                                                            <?php 
                                                                $mappingDate =  date('d-m-Y', strtotime($data->mappingDate));
                                                            ?>
                                                            <div class="col-md-6">
                                                                <label>Start Date: </label>
                                                                <h4>{{ $mappingDate }}</h4>
                                                            </div>
                                                            @if($data->payment_status == "done")                                                                
                                                                <div class="col-md-6">
                                                                    <label>Amount = Rs. </label>
                                                                    <h4>{{ $data->amount}}</h4>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <label>UTR = </label>
                                                                    <h4>{{ $data->utr }}</h4>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <label>Payment Date = </label>
                                                                    <h4>{{ $data->payment_date }}</h4>
                                                                </div>                                                            
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom_css')
<style>
    .hansa-container-course {
        margin-top: 140px;
    }
      
    @media (min-width: 1024px) {
        .hansa-container-course {
          margin-top: 103px;
        }
    }
</style>
@endsection