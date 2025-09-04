<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\MapSurvey;
use App\SurveyAnswers;
use Illuminate\Support\Facades\Validator;
use App\SurveyDetails;
use DataTables;
use Excel;
use Debugbar;
use App\MapSurveyCoordinator;
use App\User;
use DB;
use Illuminate\Support\Facades\File;

//use Illuminate\Support\Facades\Hash;

class SurveyController extends Controller {

    public function __construct() {
        
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function manageSurveyDetails() {

        return view('admin.manage_survey_details.surveyDetailsList');
    }

    public function validator(array $data, Request $request) {

        $array = [
            'survey_name' => 'required|string|max:255',
            'survey_guid' => 'required|string',
            'survey_start_date' => 'required',
            'survey_end_date' => 'required',
            'survey_description' => 'required'
        ];

        if ($request->method() == "PUT") {
            $array['survey_name'] = ['required', 'string', 'max:255'];
            $array['survey_guid'] = 'required';
            $array['survey_start_date'] = 'required';
            $array['survey_end_date'] = 'required';
            $array['survey_description'] = 'required';
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'survey_name' => 'Survey Name',
            'survey_guid' => 'Survey Link',
            'survey_end_date' => 'Survey End Date',
            'survey_start_date' => 'Survey Start Date',
            'survey_description' => 'Survey Description'
        );
        return $validator->setAttributeNames($attributeNames);
    }

    public function addSurveyDetails(Request $request) {
        if ($request->method() == "POST") {
            $post = $request->all();
//               dd($post);
            $this->validator($post, $request)->validate();
            
            $data = SurveyDetails::create($post);

            if ($data->survey_id) {
                $data->token = $this->encodeId($data->survey_id);
                $data->save();
            }
            $this->showFlashMessage('success', 'Survey Details');
            return redirect('admin/manageSurveyDetails');
        }
        return view('admin.manage_survey_details.addUpdateSurveyDetails');
    }

    public function updateSurveyDetails(Request $request, $token) {

        $id = $this->decodeId($token);

        $editSurvey = SurveyDetails::findOrFail($id);
        if ($request->method() == "PUT") {
            $post = $request->all();
            $post['survey_id'] = $id;


            $this->validator($post, $request)->validate();
            // dd($post);
            $updateSurveyDetails = SurveyDetails::find($id);
            $updateSurveyDetails->update($post);

            $this->showFlashMessage('info', 'Survey Details');
            return redirect('admin/manageSurveyDetails');
        }
        if ($id == $editSurvey->survey_id) {
            return view('admin.manage_survey_details.addUpdateSurveyDetails', ['editSurvey' => $editSurvey]);
        } else {
            return redirect('admin/manageSurveyDetails');
        }
    }

   

    public function dataTableData(Request $request) {

        $survey_list = SurveyDetails::select(['token', 'survey_id', 'survey_guid', 'survey_name', 'questions', 'survey_description', 'survey_end_date', 'survey_start_date']);

        return DataTables::of($survey_list)
                        ->addColumn('action', function ($survey_list) {
                            $edit = '<a href="/admin/updateSurveyDetails/' . $survey_list->token . '"><button type="button" class="btn btn-sm btn-success btn-out-dotted">Edit</button></a>';
                            ' . csrf_field() . ';

                            $return = $edit;
                            return $return;
                        })
                        ->make(true);
    }

    public function printExamSurvey($survey_id, $user_id)
        {
            
            $questions = SurveyDetails::where('survey_id', $survey_id)->first();      

            //dr answers from from table
            $surveyanswers = SurveyAnswers::select('questions_answers')
                                    ->where('survey_id',$survey_id)
                                    ->where('user_id',$user_id)
                                    ->first();
                                    
            $userdata = User::where('id',$user_id)->first();    //dr data from from table

            //dr agreement data from from table
            $agreementData = \App\MapSurvey::where('survey_id', $survey_id)
                                            ->where('user_id',$user_id)
                                            ->first();


            $pdf = \PDF::loadView('admin.printSurveyQueAnsPdf',['questions' => $questions, 'useranswers' => 
                                                    json_decode($surveyanswers->questions_answers),
                                                    'userdata' => $userdata, 'agreementData' => $agreementData]);
            return $pdf->download('ExamSurveyPrint-' .$survey_id. '-' .$user_id.'-'. time() . '.pdf');    
        }

    protected function exportValidator(array $fun, Request $request) {
        return validator::make($fun, [
                    'survey_id' => 'required'
                        ], [
                    "survey_id.required" => "select survey to export the list."
        ]);
    }

    public function surveyDoctorsList() {
        $surveys = SurveyDetails::select(['survey_id', 'survey_name'])->get();
        return view('admin.manage_survey_details.surveyDoctorsList', ['surveys' => $surveys]);
    }

    public function exportSurveyDoctors(Request $request) {
        $post = $request->all();
        $this->exportValidator($post, $request)->validate();
        $surveyName = SurveyDetails::select('survey_guid')->where('survey_id', $request->survey_id)->first();
        return Excel::download(new \App\Exports\SurveyDoctorsExport($request->all()), 'Doctors_List_Of_Survey_' . $surveyName->survey_guid . date('_d-m-Y_hia') . '.xlsx');
    }

    public function downloadPan($name) {

        $pathToFile = public_path().'/pan_copies/'.$name;   //path to be used in Live
        try{
            return response()->download($pathToFile);
        }catch(\Exception $e){
            return "<h2>File does not exist on this server!</h2>";
        }
        
    }
    
    public function downloadCheque($name) {

        $pathToFile = public_path().'/cancelled_cheques/'.$name;   //path to be used in Live
        try{
            return response()->download($pathToFile);
        }catch(\Exception $e){
            return "<h2>File does not exist on this server!</h2>";
        }
    }
    
    public function downloadVisitingCard($name) {
        
        $pathToFile = public_path().'/visiting_cards/'.$name;   //path to be used in Live
        try{
            return response()->download($pathToFile);
        }catch(\Exception $e){
            return "<h2>File does not exist on this server!</h2>";
        }
    }
    
    public function downloadGstIn($name) {
        
        $pathToFile = public_path().'/gst_invoices/'.$name;   //path to be used in Live
        try{
            return response()->download($pathToFile);
        }catch(\Exception $e){
            return "<h2>File does not exist on this server!</h2>";
        }
    }

    public function SurveyDoctorsTableData(Request $request) {

        $surveydata = SurveyAnswers::select(['tbl_survey_answers.id','tbl_survey_answers.user_id', 
                                    'tbl_survey_answers.survey_id'])
                                    ->orderBy('tbl_survey_answers.survey_end_date', 'asc');

        return DataTables::of($surveydata)
                        ->filter(function ($query) use ($request) {
                            if (intval($request->get('survey_id'))) {
                                $query->whereRaw('tbl_survey_answers.survey_id = ' . $request->get('survey_id'))
                                    ->join('tbl_survey_mapping', function($join)use($request) {
                                    $join->on('tbl_survey_answers.user_id', '=', 'tbl_survey_mapping.user_id')
                                    ->where('tbl_survey_mapping.survey_status','=','complete')
                                    ->where('tbl_survey_mapping.survey_id','=',$request->get('survey_id')); 
                                });
                            }
                        
                            if ($request->has('keyword') != "") {
                                $query->join('tbl_users', function($join)use($request) {
                                    $join->on('tbl_users.id', '=', 'tbl_survey_answers.user_id')
                                    ->whereRaw('(mobile like ? or name like ?)', ["%{$request->get('keyword')}%","%{$request->get('keyword')}%"]);
                                });
                            }

                        })
                        ->editColumn('name', function($doctor) {
                            return $doctor->getUser->name;
                        })
                        ->addColumn('email', function($doctor) {
                            return $doctor->getUser->email;
                        })
                        ->addColumn('profession', function($doctor) {
                            return $doctor->getUser->profession;
                        })
                        ->addColumn('address', function($doctor) {
                            return $doctor->getUser->address;
                        })
                        ->addColumn('mobile', function($doctor) {
                            return $doctor->getUser->mobile;
                        })
                        ->addColumn('action', function ($doctor) use ($request){
                            $return='';$pan='';$cheque='';$visiting='';

                            if(isset($doctor->getUser->pan_copy) &&  $doctor->getUser->cancelled_cheque =="" && $doctor->getUser->visiting_card ==""){
                                $pan='<a href="/admin/downloadPan/' . $doctor->pan_copy . '"><button type="button" class="btn btn-sm btn-out-dotted btn-primary" title="View PAN">PAN</button></a>&nbsp;';
                                
                            }elseif($doctor->getUser->pan_copy == "" && isset($doctor->getUser->cancelled_cheque) && $doctor->getUser->visiting_card ==""){
                                $cheque ='<a href="/admin/downloadCheque/' .  $doctor->getUser->cancelled_cheque . '"><button type="button" class="btn btn-sm btn-out-dotted btn-success" title="View Cheque">Cheque</button></a>&nbsp;'; 
                                
                            }elseif(isset($doctor->getUser->visiting_card) && $doctor->getUser->pan_copy == "" && $doctor->getUser->cancelled_cheque ==""){
                                $visiting ='<a href="/admin/downloadVisitingCard/' .  $doctor->getUser->visiting_card . '"><button type="button" class="btn btn-sm btn-out-dotted btn-info" title="View Visiting">Visiting Card</button></a>&nbsp;'; 
                                
                            }elseif(isset($doctor->getUser->pan_copy) && isset($doctor->getUser->cancelled_cheque) && $doctor->getUser->visiting_card ==""){
                                $pan='<a href="/admin/downloadPan/' . $doctor->getUser->pan_copy . '"><button type="button" class="btn btn-sm btn-out-dotted btn-primary" title="View PAN">PAN</button></a>&nbsp;';
                                $cheque ='<a href="/admin/downloadCheque/' .  $doctor->getUser->cancelled_cheque . '"><button type="button" class="btn btn-sm btn-out-dotted btn-success" title="View Cheque">Cheque</button></a>&nbsp;'; 
                                
                            }elseif(isset($doctor->getUser->pan_copy) && isset($doctor->getUser->visiting_card) && $doctor->getUser->cancelled_cheque ==""){
                                $pan='<a href="/admin/downloadPan/' . $doctor->getUser->pan_copy . '"><button type="button" class="btn btn-sm btn-out-dotted btn-primary" title="View PAN">PAN</button></a>&nbsp;';
                                $visiting ='<a href="/admin/downloadVisitingCard/' .  $doctor->getUser->visiting_card . '"><button type="button" class="btn btn-sm btn-out-dotted btn-info" title="View Visiting">Visiting Card</button></a>&nbsp;'; 
                                
                            }elseif(isset($doctor->getUser->cancelled_cheque) && isset($doctor->getUser->visiting_card) && $doctor->getUser->pan_copy ==""){
                                $cheque ='<a href="/admin/downloadCheque/' .  $doctor->getUser->cancelled_cheque . '"><button type="button" class="btn btn-sm btn-out-dotted btn-success" title="View Cheque">Cheque</button></a>&nbsp;';
                                $visiting ='<a href="/admin/downloadVisitingCard/' .  $doctor->getUser->visiting_card . '"><button type="button" class="btn btn-sm btn-out-dotted btn-info" title="View Visiting">Visiting Card</button></a>&nbsp;'; 
                                
                            }else{
                                $pan='<a href="/admin/downloadPan/' . $doctor->getUser->pan_copy . '"><button type="button" class="btn btn-sm btn-out-dotted btn-primary" title="View PAN">PAN</button></a>&nbsp;';
                                $cheque ='<a href="/admin/downloadCheque/' .  $doctor->getUser->cancelled_cheque . '"><button type="button" class="btn btn-sm btn-out-dotted btn-success" title="View Cheque">Cheque</button></a>&nbsp;'; 
                                $visiting ='<a href="/admin/downloadVisitingCard/' .  $doctor->getUser->visiting_card . '"><button type="button" class="btn btn-sm btn-out-dotted btn-info" title="View Visiting">Visiting Card</button></a>&nbsp;'; 
                            }
                            $return .= $pan;            
                            $return .= $cheque;         
                            $return .= $visiting;
                            if($request->get('survey_id')){
                                $return .= '<a href="/admin/printExamSurvey/' . $request->get('survey_id') .'/'.$doctor->user_id. '"><button type="button" 
                                            class="btn btn-sm btn-out-dotted btn-info" title="View Visiting">Exam Survey</button></a>';
                                $return .= '<a href="/admin/printagreement/' . $request->get('survey_id').'/'.$doctor->user_id. '">
                                            <button type="button" class="btn btn-sm btn-out-dotted btn-info">Agreement</button></a>&nbsp;';

                                $return .= '<a href="/admin/skipAgreementSign/' . $request->get('survey_id').'/'.$doctor->user_id. '">
                                            <button type="button" class="btn btn-sm btn-out-dotted btn-danger">Skip Sign</button></a>&nbsp;';
                            }
                            
                            if(isset($doctor->getUser->gst_invoice)){
                                $return .= $docs='<a href="/admin/downloadGstIn/' . $doctor->getUser->gst_invoice . '"><button type="button" class="btn btn-sm btn-out-dotted btn-primary" title="GST In">GST In</button></a>&nbsp;';                                
                            }
                            
                            $return .= $docs='<a href="/admin/downloadKycDocs/' . $doctor->getUser->token . '"><button type="button" class="btn btn-sm btn-out-dotted btn-inverse" title="KYC Docs">KYC Docs</button></a>&nbsp;';
                            
                            
                            return $return;
                        })
                        ->make(true);
    }

    public function downloadAgreement(){
        $surveys = SurveyDetails::select(['survey_id', 'survey_name'])->get();
        return view('admin.agreement', ['surveys' => $surveys]);
    }


    public function printAgreement($survey_id, $user_id)
    {
        error_reporting(E_ALL);
        $agreementData = \App\MapSurvey::where('survey_id', $survey_id)
                                        ->where('user_id', $user_id)
                                        ->first();
        
        $user  = \App\User::select('name','address','state')->where('id',$user_id)->first();
      
        $surveyData = SurveyDetails::where('survey_id', $survey_id)->first();
        $survey_name = $surveyData['survey_name'];      //sending survey name For Agreement
        
        $pdf = \PDF::loadView('printagreement',['user'=>$user,'survey_name' => $survey_name, 'agreementData' => $agreementData]);
        return $pdf->download('AgreementPrint.pdf');  
        //return view('printagreement', ['user'=>$user,'survey_name' => $survey_name, 'agreementData' => $agreementData]);
    }

    public function skipAgreementSign($survey_id, $user_id)
    {
        error_reporting(E_ALL);
        $agreementData = \App\MapSurvey::where('survey_id', $survey_id)
                                        ->where('user_id', $user_id)
                                        ->first();
        $updata['skip_sign'] = 1;
        $agreementData->update($updata);

        return redirect("/admin/survey-doctors-list");
    }

    public function agreementsdataTableData(Request $request)
    {
        $agreementsdata = \DB::table('tbl_survey_mapping')
                              ->join('tbl_users as users','tbl_survey_mapping.user_id','=','users.id')
                              ->where('tbl_survey_mapping.agreement_date','<>','')
                              ->select('tbl_survey_mapping.user_id','name','profession','email','address','mobile');


        return DataTables::of($agreementsdata)
                            ->filter(function ($query) use ($request) {

                                if (intval($request->get('survey_id'))) {
                                    $query->whereRaw('tbl_survey_mapping.survey_id = ' . $request->get('survey_id'));
                                }

                                if ($request->has('keyword') != "") {
                                    $query->whereRaw('(users.mobile like ? or users.name like ? 
                                    or users.email like ?)', ["%{$request->get('keyword')}%",
                                    "%{$request->get('keyword')}%","%{$request->get('keyword')}%"]);
                                }

                            })
                            ->addColumn('action', function ($doctor) use ($request){
                                if($request->get('survey_id'))
                                    return '<a href="/admin/printagreement/' . $request->get('survey_id').'/'.$doctor->user_id. '">
                                    <button type="button" class="btn btn-sm btn-out-dotted btn-info">Agreement</button></a>';
                            })
                            ->make(true);

    }
    
    public function downloadKycDocs($tokan) {       
        $FilePaths = User::select('name','pan_copy','cancelled_cheque','visiting_card','gst_invoice','optional_doc')->where('token', $tokan)->first();
        $isZipCreated = false;   //flag to check zip created or not            
        $zip = new \ZipArchive();
        $fileName = 'KycFiles-Dr-'.$FilePaths->name.'.zip'; // Name of our archive to download
        
        if ($zip->open(public_path($fileName), \ZipArchive::CREATE)== TRUE){
            if($FilePaths->visiting_card){
                $visit_file  = public_path().'/visiting_cards/'.$FilePaths->visiting_card;
                if(file_exists($visit_file)){
                    $relativeName = basename($visit_file);
                    $zip->addFile($visit_file, $relativeName);    
                    $isZipCreated = true;            
                }                
            }            
            if($FilePaths->pan_copy){
                $pan_file  = public_path().'/pan_copies/'.$FilePaths->pan_copy;
                if(file_exists($pan_file)){
                    $relativeName = basename($pan_file);
                    $zip->addFile($pan_file, $relativeName);
                    $isZipCreated = true;
                }
            }            
            if($FilePaths->cancelled_cheque){
                $cheque_file  = public_path().'/cancelled_cheques/'.$FilePaths->cancelled_cheque;
                if(file_exists($cheque_file)){
                    $relativeName = basename($cheque_file);
                    $zip->addFile($cheque_file, $relativeName);
                    $isZipCreated = true;
                }
            }
            if($FilePaths->gst_invoice){
                $gst_invoice_file  = public_path().'/gst_invoices/'.$FilePaths->gst_invoice;
                if(file_exists($gst_invoice_file)){
                    $relativeName = basename($gst_invoice_file);
                    $zip->addFile($gst_invoice_file, $relativeName);    
                    $isZipCreated = true;            
                }                
            }
            if($FilePaths->optional_doc){
                $optional_doc_file  = public_path().'/optional_docs/'.$FilePaths->optional_doc;
                if(file_exists($optional_doc_file)){
                    $relativeName = basename($optional_doc_file);
                    $zip->addFile($optional_doc_file, $relativeName);    
                    $isZipCreated = true;            
                }                
            }
        }
        if($isZipCreated == true){
            $zip->close();            
        }
        try{
            return response()->download(public_path($fileName))->deleteFileAfterSend(true); //download the zip file and delete from server
//            return response()->download($fileName);       //download the zip file
        }catch(\Exception $e){
            return "<h2>Files does not exist on this server!</h2>";
        }
    }

    public function exportAllDoctorsSurvey(Request $request) {
        $post = $request->all();
        $this->allSurveyDrsExportFormValidate($post, $request)->validate();
        $surveyName = SurveyDetails::select('survey_guid')->where('survey_id', $request->survey_id1)->first();
        return Excel::download(new \App\Exports\SurveyAllDoctorsExport($request->all()), 'All_Mapped_Drs_List_Of_Survey_' . $surveyName->survey_guid . date('_d-m-Y_hia') . '.xlsx');
    }

    public function surveysListExport() {

        return Excel::download(new \App\Exports\SurveysListExport(), 'List_Of_Surveys_Uploaded_Till_Date' . date('_d-m-Y_hia') . '.xlsx');
    }

    protected function allSurveyDrsExportFormValidate(array $fun, Request $request) {
        return validator::make($fun, [
                    'survey_id1' => 'required'
                        ], [
                    "survey_id1.required" => "select survey to export the list."
        ]);
    }

    protected function surveysCompletedtValidator(array $fun, Request $request) {
        return validator::make($fun, [
                    'start_date' => 'required',
                    'end_date' => 'required'
                        ], [
                    "start_date.required" => "Select Start Date to Export",
                    "end_date.required" => "Select End Date to Export"
        ]);
    }

    public function surveysCompletedForm(Request $request)
    {
        return view('admin.manage_survey_details.surveysCompleted');
    }

    public function surveysCompleted(Request $request) {
        $post = $request->all();
        $this->surveysCompletedtValidator($post, $request)->validate();
        return Excel::download(new \App\Exports\SurveyCompletedExport($request->all()), 'Completed_Surveys_By_Doctors_On' . date('_d-m-Y_hia') . '.xlsx');
    }

}