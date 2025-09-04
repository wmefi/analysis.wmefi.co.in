@extends('layouts.app')
@section('content')
<div class="hansa-container-course" style="margin-top:103px">
    <div class="row">
        <div class="col-md-12 medical-practice">

        </div>
    </div>
</div>
<div class="row cme-content-services liveExam" >
    <section id="con1">
        <article class="cme-article" style="margin-left: 25px;text-align: center">
            <div class="col-md-12" style="padding-top: 75px;">                
                <p style='text-align: center;font-size: 21px;line-height: 50px;margin: 22px 11px 38px 38px;'>
                Sorry, You don't have an active survey or the survey is expired.
            </div>
            <a class="navbar-brand" href="{{url('/')}}">
                <a href="{{url('/landingPage')}}" class="btn btn-danger" style="font-size: 15px;">&laquo; Home Page</a>
            </a>
        </article>
    </section>
</div>
@endsection
