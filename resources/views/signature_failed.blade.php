@extends('layouts.app')
@section('content')
    <div class="hansa-container-course" style="margin-top:103px">
        <div class="row">
            <div class="col-md-12 medical-practice">
            </div>
        </div>
    </div>
    <div class="row cme-content-services liveExam">
        <section id="con1">
            <article class="cme-article" style="margin-left: 25px;text-align: center">
                <div class="col-md-12">
                    <p style='text-align: center;font-size: 21px;line-height: 50px;margin: 22px 11px 38px 38px;'>
                        Dear Dr. {{ auth()->user()->name }},
                        your Digital Signature generation has failed due to some error.
                        Please sign agreement again.</p>
                </div>
                <a href="{{ url('/acceptAgreement' . '/' . $token) }}" class="btn btn-danger"
                    style="font-size: 15px;">&laquo; Agreement Page
                </a>
            </article>
        </section>
    </div>
@endsection