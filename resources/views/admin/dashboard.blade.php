@extends('admin.layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="page-body">
        <div class="row">
            <div class="col-xl-6">
                <!--<div class="col-8">-->
                <h4 >Welcome to Admin Dashboard</h4>
                <!--</div>-->
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-c-yellow update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white">{{ $totalSurveysCompletedCount }}</h4>
                            <h6 class="text-white m-b-0">Total Surveys Completed</h6>
                        </div>
                        <div class="col-4 text-right">
                            <canvas id="update-chart-1" height="50"></canvas>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <p class="text-white m-b-0"><i class="feather icon-clock text-white f-14 m-r-10"></i>{{$formattedTime}}</p>
            
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-c-green update-card">
                <div class="card-block">
                    <div class="row align-items-end">
                        <div class="col-8">
                            <h4 class="text-white">{{ $surveysCompletedTodayCount }}</h4>
                            <h6 class="text-white m-b-0">Surveys Completed Today</h6>
                        </div>
                        <div class="col-4 text-right">
                            <canvas id="update-chart-2" height="50"></canvas>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <p class="text-white m-b-0"><i class="feather icon-clock text-white f-14 m-r-10"></i>{{$formattedTime}}</p>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-md-12">
            <div class="card latest-update-card">
                <div class="card-header">
                    <h5>Today's Survey Wise Count</h5>
                </div>
                <div class="card-block">
                    <div class="">
                        @if (count($surveyWiseCount) > 0) 
                            @foreach ($surveyWiseCount as $survey) 
                                <div class="row p-b-15">
                                    <div class="col-auto text-right">
                                        <p class="text-muted m-b-0 d-inline">{{$survey->completed_count}}</p>
                                    </div>
                                    <div class="col">
                                        <h6>{{$survey->survey_name }}</h6>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <h6>No data found.</h6>
                        @endif
                        
                    </div>
                </div>
            </div>
        </div>


    </div>

@endsection