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
                                    <h5>Manage Payment UTR</h5>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-6" style="text-align: right;">
                                    <button type="text" id="btnFiterClear" class="btn btn-sm btn-out-dashed btn-inverse btn-square">Clear Search</button>&nbsp;
                                </div>
                            </div>
                            <div class="border-below"></div>
                        </div>
                        <div class="card-block">
                            <div class="dt-responsive table-responsive">
                            <form action="{{url('/admin/mapsurveytouser')}}" method="post">
                                @csrf
                                <div class="row">
                                    <div id="table" class="col-sm-10 col-xl-3 m-b-30">
                                        <input value="{{old('mobile')}}" placeholder="Search Mobile" id="mobile_no" class="form-control" name="mobile" type="text">
                                        @if ($errors->has('mobile'))
                                            <span class="text-danger error">
                                                <strong>{{ $errors->first('mobile') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                    <div id="table" class="col-sm-10 col-xl-3 m-b-30">
                                        <input class="btn btn-warning btn-sm" type="button" id="mobile_search" value="Search">
                                    </div>
                                </div>
                                <div class="row">
                                    <div id="table" class="col-sm-12 col-xl-4 m-b-30">
                                        <select style="width:175%;" name="survey_id" id="survey_id" tabindex="-1" aria-hidden="true" class="form-control">
                                            <option value="">Select Survey</option>
                                        @foreach ($surveys as $survey)
                                            @if (old('survey_id')==$survey->survey_id)
                                                <option value="{{$survey->survey_id}}" selected>{{ $survey->survey_name }}</option>
                                            @else
                                                <option value="{{$survey->survey_id}}" >{{ $survey->survey_name }}</option>
                                            @endif
                                        @endforeach
                                        </select>
                                        @if ($errors->has('survey_id'))
                                            <span class="text-danger error">
                                                <strong>{{ $errors->first('survey_id') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                    <div class="row">
                                        <div id="table" class="col-sm-12 col-xl-4 m-b-30">
                                            <label for=""><b>Name</b><font color="red"> *</font></label>
                                            <input value="{{old('name')}}" class="form-control" name="name" id="name" type="text">
                                            @if ($errors->has('name'))
                                                <span class="text-danger error">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div id="table" class="col-sm-12 col-xl-4 m-b-30">
                                            <label for=""><b>Email</b><font color="red"> *</font></label>
                                            <input value="{{old('email')}}" class="form-control" name="email" id="email" type="text">
                                            @if ($errors->has('email'))
                                                <span class="text-danger error">
                                                    <strong>{{ $errors->first('email') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        <div id="table" class="col-sm-12 col-xl-4 m-b-30">
                                            <label for=""><b>Amount</b><font color="red"> *</font></label>
                                            <input value="{{old('amount')}}" class="form-control" name="amount" id="amount" type="text">
                                            @if ($errors->has('amount'))
                                                <span class="text-danger error">
                                                    <strong>{{ $errors->first('amount') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <center><input type="submit" class="btn btn-primary" value="Submit"></center>
                                </form>
                                <table id="surveymap" class="table table-striped table-bordered nowrap" style="width: 100%">
                                    <div class="dt-responsive table-responsive">
                                        <thead>
                                            <tr>
                                                <th>Sr. No.</th>
                                                <th>Doctor Name</th>
                                                <th>Mobile</th>
                                                <th>Email</th>
                                                <th>Survey Name</th>
                                                <th>Survey Status</th>
                                                <th>Amount</th>
                                                <th>UTR</th>
                                                <th>Payment Date</th>
                                                <th>Payment Approval</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                </table>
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
    i.icon-remove, i.icon-edit {
        color: #FFFFFF !important;
    }
</style>
<link rel="stylesheet" type="text/css" href="{{ asset("admin/bower_components/datatables.net-bs4/css/dataTables.bootstrap4.min.css") }}">
<link rel="stylesheet" type="text/css" href="{{ asset("admin/assets/pages/data-table/css/buttons.dataTables.min.css") }}">
<link rel="stylesheet" type="text/css" href="{{ asset("admin/bower_components/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css") }}">
@endsection

@section('custom_js')

<script src="{{ asset("admin/bower_components/datatables.net/js/jquery.dataTables.min.js") }}" ></script>
<script src="{{ asset("admin/bower_components/datatables.net-bs4/js/dataTables.bootstrap4.min.js") }}" ></script>
<script src="{{ asset("admin/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js") }}" ></script>



<script type="text/javascript">
jQuery(function () {
    jQuery.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '{{csrf_token()}}'
        }
    });

    var survey_list = jQuery('#surveymap').DataTable({
        "processing": true,
        "serverSide": true,
        "serverSide": true,
        ajax: {
            url: "{{ url('/admin/mapsurvey-datatable-data') }}",
            data: function (d) {
                d.keyword = jQuery('input[type=search]').val();
                d.mobile = jQuery('#mobile_no').val();
            }
        },
        columns: [
            {data: 'user_id', render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {data: 'user_id', name: 'user_id'},
            {data: 'mobile', name: 'mobile'},
            {data: 'email', name: 'email'},
            {data: 'survey_id', name: 'survey_id'},
            {data: 'survey_status', name:'survey_status'},
            {data: 'amount', name: 'amount'},
            {data: 'utr', name: 'utr'},
            {data: 'payment_date', name: 'payment_date'},
            {data: 'payment_approved', render: function (data, type, row, meta) {
                  return (data == 1) ? 'Yes' : 'No';}
              },
            {data: 'action', name: 'action', orderable: false, searchable: false},
           
        ]
    });

    $("#mobile_no").keypress(function (e) {
     //if the letter is not digit then display error and don't type anything
     if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        //display error message
        $("#errmsg").html("Digits Only").show().fadeOut("slow");
               return false;
    }
   });


    jQuery(document).on("click", "button.add_alert", function () {
        if (confirm("Are you sure, want to add UTR?"))
            jQuery(this).parent().submit();
    });

    $('#btnFiterClear').on('click', function () {
        $('#mobile_no').val(""); $('#name').val(""); $('#email').val("");
        survey_list.search('').columns().search('').draw();
    });

    function clearAutofillValues(data = null){
        if(data === undefined)  data = "";

        if(data == "" || $('#mobile_no').val() == ""){
            $('#name').val(""); $('#email').val("");
        }
    }

    $('#mobile_search').on('click', function () {
        survey_list.draw();
        if($('#mobile_no').val().length == 10)
        {
            jQuery.ajax({
                url: '/admin/getUser',
                type: 'POST',
                data: JSON.stringify({mobile:$('#mobile_no').val()}),
                success: function(data) {
                    if(data!="")
                    {
                        data = jQuery.parseJSON(data);
                        $('#name').val(data.name);
                        $('#email').val(data.email);
                    }
                    clearAutofillValues(data);
                } 
            });
        }
    });

     $('#mobile_no').keyup(function(){
        if($('#mobile_no').val().length != 10){
            clearAutofillValues();
        }    
     });

    jQuery(document).on("click", "button.survey_map_delete", function () {
        if (confirm("Are you sure, want to delete?"))
            jQuery(this).parent().submit();
    });

});
</script>

@endsection