<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
//use App\SurveyDetails;
use App\MapSurvey;
use App\User;
use DataTables;
use App\SurveyDetails;
use Session;
use App\Admin;
use App\MapSurveyCoordinator;
use DB;
use Illuminate\Support\Facades\Hash;

//use Illuminate\Support\Facades\Hash;

class MapSurveyController extends Controller {

    public function mapSurvey() {
        $surveys = \App\SurveyDetails::all(['survey_id','survey_name']);
        return view('admin.manage_survey_mapping.surveyMappingList')->with(['surveys' => $surveys]);
    }

// $flag=0;
//    if($editSurvey->survey_status=="complete" && $editSurvey->payment_status=="pending")
//    {
//        $flag=1;
//    }
// 
    public function validator(array $data, Request $request) {

        if ($request->method() == "PUT") {
            $array['amount'] = 'required';
//            $array['utr'] = 'required';
//            $array['payment_date'] = 'required';
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'amount' => 'Amount',
            'utr' => 'UTR',
            'payment_date' => 'Payment Date',
        );

        return $validator->setAttributeNames($attributeNames);
    }

    public function validator1(array $data, Request $request) {

        if ($request->method() == "POST") {
            $array['survey_name'] = 'required';
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'survey_name' => 'Survey Name',
        );

        return $validator->setAttributeNames($attributeNames);
    }

    public function addUTR(Request $request, $token) {
        $id = $this->decodeId($token);
        $editSurvey = MapSurvey::findOrFail($id);
//        dd($editSurvey);
        if ($request->method() == "PUT") {
            $post = $request->all();

            $this->validator($post, $request)->validate();

            $updateSurvey = MapSurvey::find($id);
            if($post['payment_date'] != null){
                $updateSurvey->payment_date = date('Y-m-d', strtotime($post['payment_date']));                
            }
//            dd($post['payment_date']);
            if($post['amount'] != null && $post['utr'] != null && $post['payment_date'] != null)
            {
                $post['payment_status'] = 'done';  
//                $updateSurvey->payment_status = 'done';  
            }
            unset($post['survey_status']);
            $updateSurvey->update($post);
            $this->showFlashMessage('success', 'UTR');

            return redirect('admin/paymentUtr');
        }

        $user = User::find($editSurvey->user_id);
        $survey = SurveyDetails::find($editSurvey->survey_id);
//         dd($editSurvey->survey_name);
        return view('admin.manage_survey_mapping.addUTR', ['editSurvey' => $editSurvey, 'user' => $user, 'survey' => $survey]);
    }

    public function dataTableData(Request $request) {

        $survey_map = MapSurvey::select(['tbl_survey_mapping.user_id', 
        'tbl_survey_mapping.token as mptoken', 'tbl_survey_mapping.survey_id', 
        'tbl_survey_mapping.amount', 'tbl_survey_mapping.payment_date', 'tbl_survey_mapping.utr','survey_status',
        'tbl_survey_mapping.payment_approved']);

        return DataTables::of($survey_map)
                        ->filter(function ($query) use ($request) {
                            if ($request->has('keyword') != "") {
                                $query->join('tbl_users', function($join)use($request) {
                                    $join->on('tbl_users.id', '=', 'tbl_survey_mapping.user_id')
                                    ->whereRaw('(tbl_users.email like ?)', ["%{$request->get('keyword')}%"]);
                                });
                            }
                            
                            if($request->get('mobile') != ""){
                                $query->where('tbl_users.mobile', $request->get('mobile'));
                            }
                            
                            if($request->get('email') != ""){
                                $query->where('tbl_users.email', $request->get('email'));
                            }

                        })
                        ->addColumn('action', function ($survey_map) {
                            $add = '<a href="/admin/addUTR/' . $survey_map->mptoken . '"><button type="button" class="btn btn-sm btn-success btn-out-dotted">Add</button></a>';
                            if($survey_map->survey_status == 'incomplete'){
                                $deleteSurveyMap = '<form method="POST" action="/admin/deleteSurveyMap/' . $survey_map->mptoken . '" accept-charset="UTF-8" class="delete" style="display:inline">
                                    ' . csrf_field() . '
                                    <input name="_method" value="DELETE" type="hidden">
                                    <button type="button" class="btn btn-sm btn-danger btn-out-dotted survey_map_delete" title="Delete ">Delete</button>
                                </form>';
                                $return = $add.' '.$deleteSurveyMap;
                            }else{
                                $return = $add;                                
                            }
                            return $return;
                        })
                        ->editColumn('user_id', function($survey_map) {
                            return $survey_map->getUser->name;
                        })
                        ->editColumn('survey_id', function($survey_map) {
                            return $survey_map->getSurveys->survey_name;
                        })
                        ->addColumn('mobile', function($survey_map) {
                            return $survey_map->getUser->mobile;
                        })
                        ->addColumn('email', function($survey_map) {
                            return $survey_map->getUser->email;
                        })
//                       
                        ->make(true);
    }

    public function mapSurveytoDoctors(Request $request) {
        if ($request->method() == "POST") {
            $this->validate($request, [
                'survey_name' => 'required',
                    ], ['survey_name.required' => 'Please select the Survey Name']);

            $survey_id = $request->get('survey_name');
//             dd($survey_id);
            if ($request->get('id') != null) {
                foreach ($request->get('id') as $id) {

                    $survey = MapSurvey::updateOrCreate(['user_id' => $id, 'survey_id' => $survey_id], ['survey_status' => 'incomplete', 'payment_status' => 'pending']);

                    $survey->token = $this->encodeId($survey->id);
                    $survey->save();
                }
            }
            if ($request->get('id') == null){
                Session::flash('error', 'Please select the Doctor!'); 
            }

            return redirect('admin/mapsurveytodoctors');
        }
        $surveys = SurveyDetails::select('survey_id', 'survey_name')->get();
        return view('admin.manage_survey_mapping.mapsurveytodoctor', compact('surveys'));
    }

    public function getDoctorsformapping() {
        $newusers_list = User::select('id', 'name', 'email', 'mobile')->get();
        foreach ($newusers_list->toArray() as $newuser) {
            $data['data'][] = array_values($newuser);
        }
        return $data;
    }

    public function  getCoordinatorsformapping()
    {
        $data['data']= [];
        
        $coordinators_list = Admin::select('id', 'name', 'email')->where('user_prefix',"coordinator")->get();
                                                          
        foreach ($coordinators_list->toArray() as $coordinator) {
            $data['data'][] = array_values($coordinator);
        }
        return $data;
    }

    public function mapSurveytoCoordinators(Request $request) {
        if ($request->method() == "POST") {
            $this->validate($request, [
                'survey_name' => 'required',
                    ], ['survey_name.required' => 'Please select the Survey Name']);

            $survey_id = $request->get('survey_name');
            if ($request->get('id') != null) {
                foreach ($request->get('id') as $id) {

                    $survey = MapSurveyCoordinator::updateOrCreate(['cid' => $id, 'survey_id' => $survey_id]);

                    $survey->token = $this->encodeId($survey->id);
                    $survey->save();
                }
            }
            if ($request->get('id') == null){
                Session::flash('error', 'Please select the Coordinator!'); 
            }

            return redirect('admin/mapsurveytocoordinators');
        }
        $surveys = SurveyDetails::select('survey_id', 'survey_name')->get();
        return view('admin.manage_survey_mapping.mapsurveytocoordinator', compact('surveys'));
    }

    public function getUser(Request $request)
    {
//        dd($request->json('mobile_email'));
        
        $mobile_email = $request->json('mobile_email');
        if(is_numeric($mobile_email)){
            $user = \App\User::select('name','email','mobile')
                            ->where('mobile', $mobile_email)
                            ->first();
        }else{
            $user = \App\User::select('name','mobile','email')
                                ->where('email', $mobile_email)
                                ->first();
        }

        if(!is_null($user)){
            return $user->toJson();
        }  
    }
    public function mapValidator(array $data, Request $request) {
            $array['survey_id'] = 'required';
            $array['name'] = 'required';
            $array['amount'] = 'required|numeric';      //check validation amt must be in number
            $array['password'] = 'required';
            if(is_numeric($data['mobile_email'])){
                $array['mobile_email'] = 'required|digits:10';      //check validation if mobile
            }else{
                $array['mobile_email'] = 'required|email';      //check validation if email
            }

            $validator = Validator::make($data, $array);
            $attributeNames = array(
                'mobile_email' => 'Entered Value',
                'survey_id' => 'Survey',
                'name' => 'Name',
                'amount' => 'Amount',
                'password' => 'Password'
            );

        return $validator->setAttributeNames($attributeNames);
    }

    public function mapSurveyToUser(Request $request)
    {
        $post = $request->except('_token');
        $this->mapValidator($post, $request)->validate();
            
        if(is_numeric($request->get('mobile_email'))){
            $user = \App\User::firstOrCreate(['mobile' => $request->get('mobile_email')],['name' =>$request->get('name')]);
        }else{
            $user = \App\User::firstOrCreate(['email' => $request->get('mobile_email')],['name' =>$request->get('name')]);
        }
        if (!empty($request->get('password'))) {
            $hash_password = Hash::make($request->get('password'));
        } else {
            $hash_password = Hash::make('weston@123');   //default password if not given
        }
        
        if($user->wasRecentlyCreated)
        {
            $user->token = $this->encodeId($user->id);  //create token for user if its new and recently created
        }
        $user->password = $hash_password;
        $user->save();
       
        $mapsurvey = \App\MapSurvey::firstOrCreate(['user_id' => $user->id,'survey_id' => $request->get('survey_id')],
        ['amount' =>$request->get('amount'),'survey_status' => 'incomplete','payment_status' => 'pending']);

        if($mapsurvey->wasRecentlyCreated)
        {
            $mapsurvey->token = $this->encodeId($mapsurvey->id);
            $mapsurvey->save();
        }
            
        return redirect('admin/paymentUtr');
    }
    
    public function deleteSurveyMap($token) {
        $id = $this->decodeId($token);
  
        $surveyMapping = MapSurvey::findOrFail($id);
        
        $surveyAnswer = \App\SurveyAnswers::where('user_id', $surveyMapping->user_id)
                                            ->where('survey_id', $surveyMapping->survey_id)
                                            ->first();
        if($surveyAnswer){
            $deleteAns = \App\SurveyAnswers::destroy($surveyAnswer->id);
        }
        $deleteMap = MapSurvey::destroy($id);
        
        return redirect('admin/paymentUtr');
    }

}
