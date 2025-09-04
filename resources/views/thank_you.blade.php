@extends('layouts.app')

@section('content')

<div class="hansa-container-course">
    <div class="row">
        <div class="col-md-12 medical-practice">

        </div>
    </div>
</div>


<div class="row cme-content-services liveExam" >
    <section id="con1">
        <article class="cme-article" style="margin-left: 25px;text-align: center">
            <div class="col-md-12">
                <p style='text-align: center;font-size: 21px;line-height: 50px;margin: 22px 11px 38px 38px;'>
                    Thank you Dr. {{ auth()->user()->name }},
                    we appreciate your enthusiastic participation in survey on “{{ $surveyData['survey_name'] }}”. </p>
            </div>
            <a class="navbar-brand" href="{{url('/')}}">
                <a href="{{url('/landingPage')}}" class="btn btn-danger" style="font-size: 15px;">&laquo; Home Page</a>
            </a>
        </article>
    </section>
</div>
@endsection


@section('custom_css')
<style>
    .hansa-container-course {
        margin-top: 220px;
    }
      
    @media (min-width: 1024px) {
        .hansa-container-course {
          margin-top: 103px;
        }
    }
</style>
@endsection