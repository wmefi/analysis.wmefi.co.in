@extends('admin.layouts.app')

@section('content')

<div class="page-wrapper">
    <div class="page-body">
        <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-sm-6">
                            <h5>Dr Survey IPs</h5>
                        </div>
                    </div>
                    <div class="border-below"></div>
                </div>
                <form class="form-horizontal row-fluid" id="filterForm">
                @csrf
                    <div class="card-block">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="block">Start Date<font color="red"> *</font></label>
                                    </div>
                                    <div class="col-sm-12">
                                        <input autocomplete="off" type="text" id="start_date" name="start_date"
                                            class="datepicker form-control" value="{{old('start_date')}}"
                                            data-date-format="yyyy-mm-dd" placeholder="Enter Start Date">
                                        <span class="text-danger error_start_date"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="block">End Date<font color="red"> *</font></label>
                                    </div>
                                    <div class="col-sm-12">
                                        <input autocomplete="off" type="text" id="end_date" name="end_date"
                                            class="datepicker form-control" value="{{old('end_date')}}" data-date-format="yyyy-mm-dd"
                                            placeholder="Enter End Date">
                                        <span class="text-danger error_end_date"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="block">Survey Name</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <select name="survey_id" id="survey_id" tabindex="-1" aria-hidden="true" class="search_user form-control">
                                            <option value="">Select Survey</option>
                                            @foreach ($surveys as $survey)
                                                @if (old('survey_id')==$survey->survey_id)
                                                    <option value="{{$survey->survey_id}}" selected>{{ $survey->survey_name }}</option>
                                                @else
                                                    <option value="{{$survey->survey_id}}" >{{ $survey->survey_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <span class="text-danger error_survey_id"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <label class="block">Doctor Name</label>
                                    </div>
                                    <div class="col-sm-12">
                                        <select name="doctor_name" id="doctor_name"
                                            class="doctor_name form-control">
                                            <option value="">-- Select Doctor Name --</option>
                                        @foreach ($doctors as $doctor)
                                            @if (old('doctor_name')==$doctor->id)
                                                <option value="{{$doctor->id}}" selected>{{ $doctor->name }}</option>
                                            @else
                                                <option value="{{$doctor->id}}" >{{ $doctor->name }}</option>
                                            @endif
                                        @endforeach
                                        </select>
                                        <span class="text-danger error_doctor_name"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <input type="button" class="btn btn-primary" value="Submit" id="filterBtn"><br>
                            </div>
                            <br><br><br>
                        </div>

                        <div class="card-block">
                            <div class="dt-responsive table-responsive">
                                <table id="log_listing" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Doctor Name</th>
                                            <th>IP Address</th>
                                            <th>Survey Name</th>
                                            <th>Survey Status</th>
                                            
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('custom_css')
<style>
    i.icon-remove, i.icon-edit {
        color: #FFFFFF !important;
    }
</style>
<link rel="stylesheet" type="text/css" href="{{ asset("admin/bower_components/datatables.net-bs4/css/dataTables.bootstrap4.min.css") }}">
<link rel="stylesheet" type="text/css" href="{{ asset("admin/assets/pages/data-table/css/buttons.dataTables.min.css") }}">
<link rel="stylesheet" type="text/css" href="{{ asset("admin/bower_components/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css") }}">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.standalone.css">
@endsection

@section('custom_js')
<script src="{{ asset("admin/bower_components/datatables.net/js/jquery.dataTables.min.js") }}" ></script>
<script src="{{ asset("admin/bower_components/datatables.net-bs4/js/dataTables.bootstrap4.min.js") }}" ></script>
<script src="{{ asset("admin/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js") }}" ></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<style>
td {
    white-space: pre-wrap !important;
    word-wrap:break-word;
}
</style>
<script>
    $(document).ready(function(){
        
    
        $('#filterBtn').on('click', function () {
    
            if($('#start_date').val() == '' && $('#end_date').val() == '' && $('#survey_id').val() == ''){
                $('span.error_start_date').html("The Start Date field is required.");
                $('span.error_end_date').html("The End Date field is required.");
                $('span.error_survey_id').html("The Survey Name field is required.");
      
            }else{
    
                if($('#start_date').val() != ''){
                    $('span.error_start_date').html("");
                }else{
                    $('span.error_start_date').html("The Start Date field is required.");
                }
    
                if($('#end_date').val() != ''){
                    $('span.error_end_date').html("");
                }else{
                    $('span.error_end_date').html("The End Date field is required.");
                }
    
                if($('#start_date').val() != '' && $('#end_date').val() != '' && $('#survey_id').val() == '' && $('#doctor_name').val() == ''){
                    
                    $('span.error_survey_id').html("The Survey Name field is required.");
                    $('span.error_doctor_name').html("The Doctro Name field is required.");
                }
    
                if($('#start_date').val() != '' && $('#end_date').val() != '' && $('#survey_id').val() != ''){
                    $('span.error_survey_id').html("");
                    $('span.error_doctor_name').html("");
                }
    
                if($('#start_date').val() != '' && $('#end_date').val() != '' && $('#doctor_name').val() != ''){
                    
                    $('span.error_survey_id').html("");
                    $('span.error_doctor_name').html("");
                }
            
                $('#log_listing').DataTable().destroy();
    
                var user_list = $('#log_listing').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    ajax: {
                        url: "{{ url('/admin/filter-doctors-datatable-data') }}",
                        data: {
                            start_date:$('#start_date').val(),
                            end_date:$('#end_date').val(),
                            survey_id:$('#survey_id').val(),
                            user_id:$('#doctor_name').val()
                        },
                        
                    },
                    columns: [                
                        { data: 'name', name: 'name', width: '25%'},
                        { data: 'ip_address', name: 'ip_address', width: '10%'},
                        { data: 'survey_name', name: 'survey_name', width: '60%'},
                        { data: 'survey_status', name: 'survey_status', width: '5%'}
                    ]
                });
            }
        });   
    
        $('#start_date').datepicker({
           autoclose: true,
           }).on("changeDate", function (e) {
                $('#end_date').datepicker('setDate', null);
                $('#end_date').datepicker('setStartDate', e.date); 
        });    
        $('#end_date').datepicker({
                autoclose: true,
        });
    
        $("#survey_id").on("change", function ()
        {   
            var survey_id = $(this).val();
            
            if(survey_id)
            { 
                $.ajax
                ({ 
                    url:'{{ url('/admin/getDoctorName') }}/' + survey_id,
                    async: false
                })
                
                .done(function (data) 
                {
                    $("select#doctor_name").html(data);
                });
            }else{
    
                $.ajax
                    ({ 
                        url:'{{ url('/admin/getDoctorName') }}',
                        async: false
                    }).done(function (data) 
                    {
                        $("select#doctor_name").html(data);
                    });
            }
        });
        
    });
</script>
@endsection
