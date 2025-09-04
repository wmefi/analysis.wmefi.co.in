@extends('admin.layouts.app')

@section('content')

<div class="page-wrapper" style="padding-left: 0; padding-top: 0;">
    <div class="page-wrapper">
        <div class="page-body">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-sm-12 col-md-6">
                                    <h5>Import Users</h5>
                                </div>
                                <div class="border-below"></div>
                            </div>
                            <br>
                            @if ($message = Session::get('success'))
                            <div class="alert alert-success" role="alert">
                                {{ Session::get('success') }}
                            </div>
                            @endif
                            <form style="border: 4px solid #a1a1a1;margin-top: 15px;padding: 20px;" action="{{ url('admin/importAndMap') }}" class="form-horizontal" method="post" enctype="multipart/form-data">

                                <div id="table">
                                    <select style="width:50%;" name="surveyname" id="surveyname" tabindex="-1" aria-hidden="true" class="form-control">
                                        <option value="">Select Survey</option>
                                        @foreach ($surveys as $survey)
                                        <option value={{$survey->survey_id}} >{{ $survey->survey_id }} - {{ $survey->survey_name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('surveyname'))
                                    <span class="text-danger error">
                                        <strong>{{ $errors->first('surveyname') }}</strong>
                                    </span>
                                    @endif
                                    <br/>
                                    <input name="generatePassword" value="0" type="hidden">
                                    <input name="generatePassword" value="1" type="checkbox">&nbsp;&nbsp;Generate Password
                                </div>
                                <br>
                                <input type="file" name="import_file" id="import_file" required/>
                                @csrf
                                @if ($errors->has('import_file'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('import_file') }}</strong>
                                </span>
                                @endif
                                <br/>
                                <br>
                                <button type="submit" class="btn btn-primary">Import</button>
                                <a  href="{{ url('admin/dashboard') }}" class="btn btn-danger">Cancel</a><br/><br/>
                                <a href="/sample_users/import_survey_users_sample.xlsx" ><span style="font-size: large;">Click Here</span></a> To Download Sample Excel Format
                                <!--<a href="" >click here </a><span>to download sample excel format</span>-->
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @endsection
