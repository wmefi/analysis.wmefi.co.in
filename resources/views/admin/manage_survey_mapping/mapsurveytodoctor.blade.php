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
                                    <h5>Map Survey To Doctors</h5>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-6" style="text-align: right;">
                                    <button type="text" id="btnFiterClear" class="btn btn-sm btn-out-dashed btn-inverse btn-square">Clear Search</button>&nbsp;
                              </div>

                            </div>
                            <div class="border-below"></div>
                        </div>
                        <div class="card-block">
                            <div class="dt-responsive table-responsive">
                              <form id="frm-example" action="{{url('admin/mapsurveytodoctors')}}" method="POST">
                              @csrf
                              <div class="row">

                                <div id="table" class="col-sm-12 col-xl-4 m-b-30">
                                    <select style="width:150%;" name="survey_name" id="survey_name" tabindex="-1" aria-hidden="true" class="form-control">
                                        <option value="">Select Survey</option>
                                    @foreach ($surveys as $survey)
                                        @if (old('survey_name')==$survey->survey_id)
                                            <option value={{$survey->survey_id}} selected>{{ $survey->survey_name }}</option>
                                        @else
                                            <option value={{$survey->survey_id}} >{{ $survey->survey_name }}</option>
                                        @endif
                                    @endforeach
                                     </select>
                                       @if($errors->has('survey_name'))
                                      <span class="text-danger error">
                                          <strong>{{ $errors->first('survey_name') }}</strong>
                                     </span>
                                      @endif


                                </div>
                                 

                            </div>
                               @if ($message = Session::get('error'))
                                      <div class="alert alert-danger" role="alert">
                                      {{ Session::get('error') }}
                                     </div>
                                 @endif
                            <table id="example" class="table table-striped table-bordered nowrap" style="width: 100%">
                                {{-- <table id="example" class="display select" cellspacing="0" width="100%"> --}}
                                    <thead>
                                       <tr>
                                          <th><input name="select_all" value="1" type="checkbox"></th>
                                          <th>Name</th>
                                          <th>Email</th>
                                          <th>Mobile</th>
                                       </tr>
                                    </thead>
                                    <tfoot>
                                       <tr>
                                          <th></th>
                                          <th>Name</th>
                                          <th>Email</th>
                                          <th>Mobile</th>
                                       </tr>
                                    </tfoot>
                                 </table>
                                 <p><center><input type="submit" value="Submit" class="btn btn-primary"></center></p>
                              </form>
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
<link rel="stylesheet" type="text/css" href="{{ asset("admin/css/dataTables.checkboxes.css") }}">
@endsection

@section('custom_js')

<script src="{{ asset("admin/bower_components/datatables.net/js/jquery.dataTables.min.js") }}" ></script>
<script src="{{ asset("admin/bower_components/datatables.net-bs4/js/dataTables.bootstrap4.min.js") }}" ></script>
<script src="{{ asset("admin/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js") }}" ></script>
<script src="{{ asset("admin/js/dataTables.checkboxes.js") }}"></script>
<script src="{{ asset("admin/js/dataTables.checkboxes.min.js") }}"></script>

<script type="text/javascript">

function updateDataTableSelectAllCtrl(table){
   var $table             = table.table().node();
   var $chkbox_all        = $('tbody input[type="checkbox"]', $table);
   var $chkbox_checked    = $('tbody input[type="checkbox"]:checked', $table);
   var chkbox_select_all  = $('thead input[name="select_all"]', $table).get(0);

   // If none of the checkboxes are checked
   if($chkbox_checked.length === 0){
      chkbox_select_all.checked = false;
      if('indeterminate' in chkbox_select_all){
         chkbox_select_all.indeterminate = false;
      }

   // If all of the checkboxes are checked
   } else if ($chkbox_checked.length === $chkbox_all.length){
      chkbox_select_all.checked = true;
      if('indeterminate' in chkbox_select_all){
         chkbox_select_all.indeterminate = false;
      }

   // If some of the checkboxes are checked
   } else {
      chkbox_select_all.checked = true;
      if('indeterminate' in chkbox_select_all){
         chkbox_select_all.indeterminate = true;
      }
   }
}

$(document).ready(function (){
   // Array holding selected row IDs
   var rows_selected = [];
   var table = $('#example').DataTable({
      // 'ajax': 'https://gyrocode.github.io/files/jquery-datatables/arrays_id.json',
       'ajax': '/admin/getDoctorsformapping',
       'columnDefs': [{
         'targets': 0,
         'searchable':false,
         'orderable':false,
         'width':'1%',
         'className': 'dt-body-center',
         'render': function (data, type, full, meta){
             return '<input class="checkbox" value="'+data+'" type="checkbox">';
         }
      }],
      'order': [1, 'asc'],
      'rowCallback': function(row, data, dataIndex){
         // Get row ID
         var rowId = data[0];

         // If row ID is in the list of selected row IDs
         if($.inArray(rowId, rows_selected) !== -1){
            $(row).find('input[type="checkbox"]').prop('checked', true);
            $(row).addClass('selected');

         }
      }
   });

   jQuery(document).on("change", ".checkbox", function() {
                    if ($("#survey_name").val() == "") {
                        var $row = $(this).closest('tr');
                        $(this).prop("checked",false);
                        $row.removeClass('selected');
                        alert("Please select the Survey Name");
                    }
          });

   // Handle click on checkbox
   $('#example tbody').on('click', 'input[type="checkbox"]', function(e){
      var $row = $(this).closest('tr');

      // Get row data
      var data = table.row($row).data();

      // Get row ID
      var rowId = data[0];

      // Determine whether row ID is in the list of selected row IDs
      var index = $.inArray(rowId, rows_selected);

      // If checkbox is checked and row ID is not in list of selected row IDs
      if(this.checked && index === -1){
         rows_selected.push(rowId);

      // Otherwise, if checkbox is not checked and row ID is in list of selected row IDs
      } else if (!this.checked && index !== -1){
         rows_selected.splice(index, 1);
      }

      if(this.checked){
         $row.addClass('selected');
      } else {
         $row.removeClass('selected');
      }

      // Update state of "Select all" control
      updateDataTableSelectAllCtrl(table);

      // Prevent click event from propagating to parent
      e.stopPropagation();
   });

   // Handle click on table cells with checkboxes
   $('#example').on('click', 'tbody td, thead th:first-child', function(e){
      $(this).parent().find('input[type="checkbox"]').trigger('click');
   });
   $('#btnFiterClear').on('click', function () {
    table.search('').columns().search('').draw();
    });


   // Handle click on "Select all" control
   $('thead input[name="select_all"]', table.table().container()).on('click', function(e){
      if(this.checked){
         $('#example tbody input[type="checkbox"]:not(:checked)').trigger('click');
      } else {
         $('#example tbody input[type="checkbox"]:checked').trigger('click');
      }

      // Prevent click event from propagating to parent
      e.stopPropagation();
   });

   // Handle table draw event
   table.on('draw', function(){
      // Update state of "Select all" control
      updateDataTableSelectAllCtrl(table);
   });

   // Handle form submission event
   $('#frm-example').on('submit', function(e){
      var form = this;

      // Iterate over all selected checkboxes
      $.each(rows_selected, function(index, rowId){
         // Create a hidden element
         $(form).append(
             $('<input>')
                .attr('type', 'hidden')
                .attr('name', 'id[]')
                .val(rowId)
         );
      });



      // FOR DEMONSTRATION ONLY

      // Output form data to a console
      $('#example-console').text($(form).serialize());
      console.log("Form submission", $(form).serialize());

      // Remove added elements
      // $('input[name="id\[\]"]', form).remove();

      // Prevent actual form submission
      // e.preventDefault();
   });
});
</script>

@endsection
