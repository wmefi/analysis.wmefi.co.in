@extends('admin.layouts.app')

@section('content')

@php
    $i = $j = 1;
@endphp

    <div class="page-wrapper" style="padding-left: 0; padding-top: 0;">
        <div class="page-wrapper">
            <div class="page-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-sm-12 col-md-6">
                                        <h5>Bulk Import</h5>
                                    </div>
                                    <div class="border-below"></div>
                                </div>
                                <br>
                                @if ($message = Session::has('success'))
                                    <div class="alert alert-success" role="alert">
                                        {{ Session::get('success') }}
                                    </div>
                                @endif
                                <form style="border: 4px solid #a1a1a1;margin-top: 15px;padding: 20px;"
                                    action="{{ url('admin/bulkImport') }}" class="form-horizontal" method="post"
                                    enctype="multipart/form-data">

                                    <div id="table">
                                        <br />
                                        <input name="generatePassword" value="0" type="hidden">
                                        <input name="generatePassword" value="1" type="checkbox">&nbsp;&nbsp;Generate
                                        Password
                                    </div>
                                    <br>
                                    <input type="file" name="xl_file" id="xl_file" required />
                                    @csrf
                                    @if ($errors->has('xl_file'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('xl_file') }}</strong>
                                        </span>
                                    @endif
                                    <br />
                                    <br>
                                    <button type="submit" class="btn btn-primary">Import</button>
                                    <a href="{{ url('admin/dashboard') }}" class="btn btn-danger">Cancel</a><br /><br />
                                    <a href="/sample_users/import_bulk_survey_users_sample.xlsx"><span
                                            style="font-size: large;">Click Here</span></a> To Download Sample Excel Format
                                    <!--<a href="" >click here </a><span>to download sample excel format</span>-->
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (Session::has('success'))
            <div class="page-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-header">                        
                                @if (session('createdRecords'))
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-12 col-sm-12 col-md-6">
                                                <h5>Created Mapping Records: {{ Session::get('mapCreatedCount') }}</h5>
                                            </div>
                                        </div>
                                        <div class="border-below"></div>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <table id="admintable" class="table table-striped table-bordered nowrap" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <th>Sr. No</th>
                                                        <th>Email</th>
                                                        <th>Survey Name</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach (session('createdRecords') as $record)
                                                    <tr>
                                                        <td>{{ $i++ }}</td>
                                                        <td>{{ $record['email'] }}</td>
                                                        <td>{{ $record['survey_name'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

                                @if (session('skippedRecords'))
                                    <div class="card-header">
                                        <div class="row">
                                            <div class="col-xs-12 col-sm-12 col-sm-12 col-md-6">
                                                <h5>Skipped Mapping Records: {{ Session::get('mapSkipCount') }}</h5>
                                            </div>
                                        </div>
                                        <div class="border-below"></div>
                                    </div>
                                    <div class="card-block">
                                        <div class="dt-responsive table-responsive">
                                            <table id="admintable" class="table table-striped table-bordered nowrap" style="width: 100%">
                                                <thead>
                                                    <tr>
                                                        <th>Sr. No</th>
                                                        <th>Email</th>
                                                        <th>Survey Name</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach (session('skippedRecords') as $record)
                                                    <tr>
                                                        <td>{{ $j++ }}</td>
                                                        <td>{{ $record['email'] }}</td>
                                                        <td>{{ $record['survey_name'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>


    @endsection
