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
                                    <h5>Doctor Profiles</h5>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-6" style="text-align: right;">
                                    <button type="text" id="btnFiterClear" class="btn btn-sm btn-out-dashed btn-inverse btn-square">Clear Search</button>&nbsp;
                                </div>
                            </div>
                            <div class="border-below"></div>
                        </div>
                        <div class="card-block">
                            <div class="dt-responsive table-responsive">
                                <div class="row"> 
                                    <div id="table" class="col-sm-12 col-xl-4 m-b-30">
                                        <select style="width:175%;" name="survey_id" id="survey_id" tabindex="-1" aria-hidden="true" class="form-control">
                                            <option value="">Select Survey</option>
                                        @foreach ($surveys as $survey)
                                            @if (old('survey_name')==$survey->survey_id)
                                                <option value={{$survey->survey_id}} selected>{{ $survey->survey_name }}</option>
                                            @else
                                                <option value={{$survey->survey_id}} >{{ $survey->survey_name }}</option>
                                            @endif
                                        @endforeach
                        
                                        </select>
                                        @if ($errors->has('survey_name'))
                                            <span class="text-danger error">
                                                <strong>{{ $errors->first('survey_name') }}</strong>
                                            </span>
                                        @endif
                                        {{-- <span class="select2 select2-container select2-container--default select2-container--above select2-container--focus" dir="ltr" style="width: 313.391px;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-labelledby="select2-2p67-container"><span class="select2-selection__rendered" id="select2-2p67-container" title="Peter">Peter</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span> --}}
                                    </div>
                        
                                </div>
                                <div class="row">
                                    <div id="table" class="col-sm-10 col-xl-3 m-b-30">
                                        <label for=""><b>Payment Status</b></label>
                                        <select style="width:100%;" name="" id="payment_status" tabindex="-1" aria-hidden="true" class="form-control">
                                            <option value="">Select Payment Status</option>
                                            <option value="done">Done</option>
                                            <option value="pending">Pending</option>
                                        </select>
                                    </div>
                                    <div id="table" class="col-sm-12 col-xl-3 m-b-30">
                                        <label for=""><b>Survey Status</b></label>
                                        <select style="width:100%;" name="" id="survey_status" tabindex="-1" aria-hidden="true" class="form-control">
                                            <option value="">Select Survey Status</option>
                                            <option value="incomplete">Incomplete</option>
                                            <option value="complete">Complete</option>
                                        </select>
                                    </div>
                                    <div id="table" class="col-sm-12 col-xl-3 m-b-30">
                                        <label for=""><b>Reg. Status</b></label>
                                        <select style="width:100%;" name="" id="registration_status" tabindex="-1" aria-hidden="true" class="form-control">
                                            <option value="">Select Registration Status</option>
                                            <option value="No">Incomplete</option>
                                            <option value="Yes">Complete</option>
                                        </select>
                                    </div>
                                    {{-- <div id="table" class="col-sm-12 col-xl-3 m-b-30">
                                        <label for=""><b>KYC Status</b></label>
                                        <select style="width:100%;" name="" id="" tabindex="-1" aria-hidden="true" class="form-control">
                                            <option value="">KYC Status</option>
                                            <option value="">Yes</option>
                                            <option value="">No</option>
                                        </select>
                                    </div> --}}
                                </div>
                                <table id="doctorprofile" class="table table-striped table-bordered nowrap" style="width: 100%">
                                    <div class="dt-responsive table-responsive">
                                        <thead>
                                            <tr>
                                                <th>Sr. No.</th>
                                                <th>Reg. Status</th>
                                                <th>Doctor Name</th>
                                                <th>Mobile</th>
                                                <th>Email</th>
                                                <th>Amount</th>
                                                <th>Payment Status</th>
                                                <th>Survey Status</th>
                                                <th>UTR</th>
                                                <th>Payment Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                    </div>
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

    var survey_list = jQuery('#doctorprofile').DataTable({
        "processing": true,
        "serverSide": true,
        "serverSide": true,
        ajax: {
            url: "{{ url('/coordinator/doctorprofile-datatable-data') }}",
            data: function (d) {
                d.keyword = jQuery('input[type=search]').val();
                d.survey_id = jQuery('select#survey_id').val();
                d.survey_status = jQuery('select#survey_status').val();
                d.payment_status = jQuery('select#payment_status').val();
                d.registration_status = jQuery('select#registration_status').val();
            }
        },
        columns: [
            {data: 'user_id', render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {data: 'registration_complete', name: 'registration_complete'},
            {data: 'name', name: 'name'},
            {data: 'mobile', name: 'mobile'},
            {data: 'email', name: 'email'},
            {data: 'amount', name: 'amount'},
            {data:'payment_status',name:'payment_status'},
            {data:'survey_status',name:'survey_status'},
            {data: 'utr', name: 'utr'},
            {data: 'payment_date', name: 'payment_date'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
           
        ]
    });

    jQuery('select#survey_id').on('change', function (e) {
        survey_list.draw();
        if ($("#survey_id").val()!="") {
            $('#error').remove();
        }
    });

    jQuery('select#payment_status').on('change', function (e) {
        survey_list.draw();
        if ($("#payment_status").val()!="") {
            // $('#error').remove();
        }
    });

    jQuery('select#survey_status').on('change', function (e) {
        survey_list.draw();
        if ($("#survey_status").val()!="") {
            // $('#error').remove();
        }
    });

     jQuery('select#registration_status').on('change', function (e) {
        survey_list.draw();
        if ($("#registration_status").val()!="") {
            // $('#error').remove();
        }
    });


    jQuery(document).on("click", "button.add_alert", function () {
        if (confirm("Are you sure, want to add UTR?"))
            jQuery(this).parent().submit();
    });

    $('#btnFiterClear').on('click', function () {
        survey_list.search('').columns().search('').draw();
    });
    
    $(document).on('click','.payment',function() {
        var mapping_id = this.id;
        $("#" + mapping_id).prop('disabled',true);
         $.ajax({
            type: 'POST',
            headers: {
                'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
            },
            url: '/coordinator/paymentApproval/' + this.id, 
            success: function(data) {
                if (data.status) {
                    $("#" + mapping_id).replaceWith( "<label class='btn-sm btn-success'>Payment Approved</label>" );
                }else{                    
                    $("#" + mapping_id).prop('disabled',false);
                }
            }
        });
    });
});
</script>

@endsection