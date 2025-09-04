@extends('layouts.app')

@section('content')
        
<div class="hansa-container-course" style="margin-top:103px">
    <div class="row">
        <div class="col-md-12 medical-practice">

        </div>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('You are logged innnn!') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
