<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\SurveyDetails;
use App\User;
use App\MapSurvey;
use Excel;
use Session;
use Mail;
use App\Mail\PaymentMail;

class ImportUserController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
//        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
//    public function importUsersAndMapView() {
//        return view('admin.import_users.importUserandMap');
//    }

    public function importUsersAndMap(Request $request) {
        if ($request->method() == "POST") {
            $this->validate($request, [
                'import_file' => 'required|mimes:xls,xlsx',
                 'surveyname' => 'required',
            ],['surveyname.required'=>'Please select the survey name']);
            $post = $request->except('import_file');

//        dd($request->all());
            if ($request->hasFile('import_file')) {

                $array = Excel::toArray(new \App\Imports\UsersImport, $request->file('import_file'))[0];
                $data = array_splice($array, 0, 1);
                
                if($post['generatePassword']){

                    if (count($array)) {
                        foreach ($array as $value) {
                            $row = array_combine($data[0], $value);
                            
                            $re = '/DR\.|DR\s\.|DR\s/i';
                            $str = $row['Customer Name'];
                            $subst = '';
                            $result = trim(preg_replace($re, $subst, $str));
                            $nameToLower = strtolower(preg_replace('/[^a-zA-Z]+/', '', $result));
//////                            $fname = substr($nameToLower, 0, 4);
//////                            $mob = substr($row['Mobile no. of Customer'], -4);
                            
//////                            $password = Hash::make($fname.'@'.$mob);
                            $password = Hash::make('weston@999');

                            $arr = ['name' => $row['Customer Name'], 'email' => $row['E-mail ID of Customer'], 'mobile' => "".$row['Mobile no. of Customer'], 'password' => $password, 'ask_password' => 1];
                            
                            // $user = User::firstOrCreate(['mobile' => $arr['mobile']], $arr);
                            
                            // $user = User::where('mobile',$row['Mobile no. of Customer'])
                            //                 ->orWhere('email',$row['E-mail ID of Customer'])->first();
                            
                            $user = User::where('email',$row['E-mail ID of Customer'])->first();
                            
                            // if user not exists then insert new record
                            if($user)
                            {
                                // here shud update the doctor email & phone. will do later.
                                // $user->email = $row['E-mail ID of Customer'];
                            }
                            else
                            {
                                $user = User::create($arr);
                            }
                            
                            $user->disableLogging();   //we disabled/paused logging in activity log
                            
                            $user->token = $this->encodeId($user->id);
                            
                            $user->password = $password;
                            $user->ask_password = 1;
                            
                            $user->save();
                            $sid = $request->get('surveyname');
                               

                            if ($user != null) {
                                
                                $row['RBM Mobile'] = $row['RBM Mobile']."";
                                $row['ABM Mobile'] = $row['ABM Mobile']."";
                                $row['Activity Number'] = $row['Activity Number']."";
                                $row['FLM Mobile'] = $row['FLM Mobile']."";
                                $row['SLM Mobile'] = $row['SLM Mobile']."";
                                $row['TLM Mobile'] = $row['TLM Mobile']."";
                                
                                $survey = MapSurvey::firstOrCreate(['user_id' => $user->id, 'survey_id' => $sid],['survey_status' => 'incomplete',
                                            'payment_status' => 'pending','amount' => $row['Activity Amount'],
                                            'rbm_mobile' => $row['RBM Mobile'], 'abm_mobile' => $row['ABM Mobile'],
                                            'flm_mobile' => $row['FLM Mobile'], 'slm_mobile' => $row['SLM Mobile'],
                                            'tlm_mobile' => $row['TLM Mobile'],
                                            'activity_no' => $row['Activity Number']]);
                                
                                $survey->disableLogging();   //we disabled/paused logging in activity log

                                $survey->token = $this->encodeId($survey->id);
                                $survey->save(); 
                                
                                //Send Welcome SMS Code to RBM, ABM, FLM, SLM, TLM
                                if($survey->wasRecentlyCreated){
                                        $survey->getSurveys->survey_name;
                                        $shortname = substr ($survey->getSurveys->survey_name, 0, 25);
                                        $dr_shortname = substr ($row['Customer Name'], 0, 25);

                                        $survey_welcome_sms_body = "Dear Dr. ".$dr_shortname.",\nWe have mailed a link for completing the survey on ".$shortname."...\nSincerely,\nWMEFI";
                                        $msg = urlencode($survey_welcome_sms_body);

                                        if($survey->rbm_mobile){
                                                Controller::sendWelcomeSMS($msg, $survey->rbm_mobile); //    send survey completion msg to RBM
                                        }
                                        if($survey->abm_mobile){
                                                Controller::sendWelcomeSMS($msg, $survey->abm_mobile); //    send survey completion msg to ABM
                                        }
                                        if($survey->flm_mobile){
                                                Controller::sendWelcomeSMS($msg, $survey->flm_mobile); //    send survey completion msg to FLM
                                        }
                                        if($survey->slm_mobile){
                                                Controller::sendWelcomeSMS($msg, $survey->slm_mobile); //    send survey completion msg to SLM
                                        }
                                        if($survey->tlm_mobile){
                                                Controller::sendWelcomeSMS($msg, $survey->tlm_mobile); //    send survey completion msg to TLM
                                        }                                    
                                } 
                            }
                        }
                    }
                    
                }else{
                    
                    if (count($array)) {
                        foreach ($array as $value) {
                            $row = array_combine($data[0], $value);
    //                        dd($row);
                            $arr = ['name' => $row['Customer Name'], 'email' => $row['E-mail ID of Customer'], 'mobile' => "".$row['Mobile no. of Customer']];
                            
                            // $user = User::firstOrCreate(['mobile' => $arr['mobile']], $arr);
                            
                            $user = User::where('mobile',$row['Mobile no. of Customer'])
                                            ->orWhere('email',$row['E-mail ID of Customer'])->first();
                            
                            // if user not exists then insert new record
                            if($user)
                            {
                                // here shud update the doctor email & phone. will do later.
                                $user->email = $row['E-mail ID of Customer'];
                            }
                            else
                            {
                                $user = User::create($arr);
                            }
                            
                            $user->disableLogging();   //we disabled/paused logging in activity log
                            
                            $user->token = $this->encodeId($user->id);
                            $user->save();
                            $sid = $request->get('surveyname');

                            if ($user != null) {
                                $row['RBM Mobile'] = $row['RBM Mobile']."";
                                $row['ABM Mobile'] = $row['ABM Mobile']."";
                                $row['Activity Number'] = $row['Activity Number']."";
                                
                                $survey = MapSurvey::firstOrCreate(['user_id' => $user->id, 'survey_id' => $sid],['survey_status' => 'incomplete',
                                            'payment_status' => 'pending','amount' => $row['Activity Amount'],
                                            'rbm_mobile' => $row['RBM Mobile'], 'abm_mobile' => $row['ABM Mobile'],
                                            'flm_mobile' => $row['FLM Mobile'], 'slm_mobile' => $row['SLM Mobile'],
                                            'tlm_mobile' => $row['TLM Mobile'],
                                            'activity_no' => $row['Activity Number']]);
                                
                                $survey->disableLogging();   //we disabled/paused logging in activity log

                                $survey->token = $this->encodeId($survey->id);
                                $survey->save(); 
                                
                                //Send Welcome SMS Code to RBM, ABM, FLM, SLM, TLM
                                if($survey->wasRecentlyCreated){
                                        $survey->getSurveys->survey_name;
                                        $shortname = substr ($survey->getSurveys->survey_name, 0, 25);
                                        $dr_shortname = substr ($row['Customer Name'], 0, 25);

                                        $survey_welcome_sms_body = "Dear Dr. ".$dr_shortname.",\nWe have mailed a link for completing the survey on ".$shortname."...\nSincerely,\nWMEFI";
                                        $msg = urlencode($survey_welcome_sms_body);

                                        if($survey->rbm_mobile){
                                                Controller::sendWelcomeSMS($msg, $survey->rbm_mobile); //    send survey completion msg to RBM
                                        }
                                        if($survey->abm_mobile){
                                                Controller::sendWelcomeSMS($msg, $survey->abm_mobile); //    send survey completion msg to ABM
                                        }
                                        if($survey->flm_mobile){
                                                Controller::sendWelcomeSMS($msg, $survey->flm_mobile); //    send survey completion msg to FLM
                                        }
                                        if($survey->slm_mobile){
                                                Controller::sendWelcomeSMS($msg, $survey->slm_mobile); //    send survey completion msg to SLM
                                        }
                                        if($survey->tlm_mobile){
                                                Controller::sendWelcomeSMS($msg, $survey->tlm_mobile); //    send survey completion msg to TLM
                                        }                                    
                                }
                            }

                        }
                    }                    
                }
            }

            Session::flash('success', 'Imported successfully..');
//            return redirect('admin/sendEmail');
        }
        $surveys = SurveyDetails::all();
//        dd($surveys);
        return view('admin.import_users.importUserandMap', ['surveys' => $surveys]);
    }

    public function importSpecialDoctors(Request $request)
    {
        if($request->method() == "POST")
        {
            $this->validate($request, ['import_file' => 'required|mimes:xls,xlsx'],
                ['import_file.required'=>'Please select the file']);
            
            Excel::import(new \App\Imports\SpecialUsersImport, $request->file('import_file'));
            Session::flash('success', 'Imported successfully..');
                
        }
        return view('admin.import_users.importspecialdoctors');
    }
    
    public function setPassword(Request $request){
        
        if ($request->method() == "POST") {
            $this->validate($request, [
                'import_file' => 'required|mimes:xls,xlsx',
            ]);
            $post = $request->except('import_file');

            if ($request->hasFile('import_file')) {

                $array = Excel::toArray(new \App\Imports\UsersImport, $request->file('import_file'))[0];
                $data = array_splice($array, 0, 1);
   
                if (count($array)) {
//                    $incomplete_reg_users = User::whereNull('registration_complete')->pluck('id','mobile')->toArray(); //mobile => key,id => value
                    $incomplete_reg_users = User::pluck('id','mobile')->toArray(); //mobile => key,id => value
                    $pass_arr = array();
                    foreach ($array as $value) {
                        $row = array_combine($data[0], $value);
                        $mobile = preg_replace("/\s+/", "", $row['Mobile no. of Customer']);

                        if(array_key_exists($mobile,$incomplete_reg_users)){
                            $re = '/DR\.|DR\s\.|DR\s/i';
                            $str = $row['Customer Name'];
                            $subst = '';
                            $result = trim(preg_replace($re, $subst, $str));
                            $nameToLower = strtolower(preg_replace('/[^a-zA-Z]+/', '', $result));
                            $fname = substr($nameToLower, 0, 4);
                            $mob = substr($mobile, -4);
                            $pass = $fname.'@'.$mob;
                            $password = Hash::make($pass);
                            $pass_arr[$mobile]['name'] = $str;
                            $pass_arr[$mobile]['pass'] = $pass;
                            $user = User::where('mobile',$mobile)->first();
                            $user->password = $password;
                            $user->ask_password = 1;
                            $user->save();
                        }
                    }
                    Session::flash('success', 'password updated successfully...');
                    return Excel::download(new \App\Exports\SetPasswordExport($pass_arr), 'SetPassword_' . date('_d-m-Y_hia') . '.xlsx');
                }
            }
        }
        return view('admin.import_users.setPassword');
    }
    
    public function importPaymentDoctors(Request $request) {
        
        if ($request->method() == "POST") {
            $this->validate($request, [
                'import_file' => 'required|mimes:xls,xlsx',
                 'surveyname' => 'required',
            ],['surveyname.required'=>'Please select the survey name']);
            
            $post = $request->except('import_file');
            $sid = $request->get('surveyname');
            
            $user_recs = User::select(['mobile','name','id'])->get()->toArray();
            foreach($user_recs as $user){
                $users[$user['mobile']]['name'] = $user['name'];
                $users[$user['mobile']]['id'] = $user['id'];
            }
            //123456 = ['id' = 12,'name' = 'abc'];
            
            if ($request->hasFile('import_file')) {
                $array = Excel::toArray(new \App\Imports\UsersImport, $request->file('import_file'))[0];
                $data = array_splice($array, 0, 1);
                if (count($array)) {
                    foreach ($array as $value) {
                        $row = array_combine($data[0], $value);
                        $mobile = $row['mobile'];
                        
                        if(array_key_exists($mobile, $users))
                        {
                            //update tbl_survey_mapping set amt = x and utr = x and payment_date = xx  WHERE mob = 123 and survey_id = x and survey_status = completed.
                            $arr = ['amount' => $row['amount'],
                                    'utr' => $row['utr'],
                                    'payment_date' => $row['date'],
                                    'tds' => $row['tds'],
                                    'amount_transferred' => $row['amount_transferred'],
                                    'bank_name' => $row['bank_name']
                                    ];

                            $affectedRows = MapSurvey::where('user_id',$users[$mobile]['id'])
                                                        ->where('survey_id',$sid)
                                                        ->where('survey_status',"complete")
                                                        ->update($arr);
                        }
                    }
                }
                echo 'Records updated successfully.....';
                exit;
            }
        }

        $surveys = SurveyDetails::all();
        return view('admin.import_users.importPaymentDoctors', ['surveys' => $surveys]);
    }
    
    public function sendPaymentEmail(Request $request) {

        if ($request->method() == "POST") {
            $this->validate($request, [
                'surveyname' => 'required',
            ],['surveyname.required'=>'Please select the survey name']);
            
            $sid = $request->get('surveyname');
            $temp_arr = $users = array();
            
            $user_recs = User::select(['name','email','id'])->get()->toArray();
            foreach($user_recs as $user){
                $users[$user['id']]['name'] = $user['name'];
                $users[$user['id']]['email'] = $user['email'];
            }

            //select * from tbl_survey_mapping where survey_id =x & survey_status = completed & mail_sent = 0 & amt >1 & UTR = not blank & payment_date = not blank LIMIT 50
            $recs = MapSurvey::where('survey_id',$sid)
                                ->where('survey_status','complete')
                                ->where('mail_sent',0)
                                ->where('amount','>',1)
                                ->whereNotNull('utr')
                                ->whereNotNull('payment_date')
                                ->take(50)->get();
            if(isset($recs)){
                foreach ($recs as $value) {
                    $user_id = $value['user_id'];
                    $email = $name = "";
                    if(array_key_exists($user_id, $users))
                    {
                        $email = $users[$user_id]['email'];
                        $name = $users[$user_id]['name'];
                        //$email = //"kondaaishwarya1998@gmail.com";
                                //"ratnakargundla@gmail.com";
                        $arr = ['name' => $name, 'email' => $email, 
                                'survey_name' => $value->getSurveys->survey_name,
                                'amount' => $value->amount,
                                'payment_date' => $value->payment_date,
                                'utr' => $value->utr,
                                'tds' => $value->tds,
                                'amount_transferred' => $value->amount_transferred,
                                'bank_name' => $value->bank_name];
                        try {
                            Mail::to($email)->send(new PaymentMail($arr,$value['utr']));
                            $value->update(['mail_sent' => 1]);
                        } catch (\Swift_RfcComplianceException $e) { 
                            $temp_arr[$user_id] = $email; 
                            continue ;
                        }
                    }
                }
            }
            echo '<pre>';
            print_r($temp_arr);
            echo '<br>';
            echo 'Email sent successfully.....';
            exit;
        }

        $surveys = SurveyDetails::all();
        return view('admin.import_users.sendPaymentEmail', ['surveys' => $surveys]);
    }


    public function bulkImport(Request $request)
    {
        if ($request->method() == "POST")
        {
            $request->validate([
                'xl_file' => 'required|mimes:xls,xlsx',
            ],[
                'xl_file.required' => 'Please choose Import File'
            ]);

            $post = $request->except('xl_file');

            if ($request->hasFile('xl_file'))
            {
                $xl_arr = Excel::toArray(new \App\Imports\UsersImport, $request->file('xl_file'))[0];
                
                array_splice($xl_arr, 0, 1);    //  remove the first rec/row of array

                if($post['generatePassword'])
                {
                    $password = 'weston@999';       //if generate pass checkbix selected by admin user.
                } else {
                    $password = 'weston@999';       //if not selected. added this condition for future use.
                }
            
                    $totalcount['docCreated'] = $totalcount['docExisting'] = $totalcount['mapCreatedCount'] = $totalcount['mapSkipCount'] = 0;
                    
                    if(count($xl_arr) > 0)
                    {
                        foreach ($xl_arr as $row)
                        {
                            $row[2] = trim($row[2]);    // name - remove white spaces from name
                            $row[3] = str_replace([' ', '+'],'', $row[3]);  // mobile - remove space & + from mobile
                            $row[4] = trim(preg_replace('!\s+!', '', $row[4])); // email - remove spaces
                            $row[5] = trim(preg_replace('!\s+!', '', $row[5])); // amount - remove spaces
                            $row[6] = trim(preg_replace('!\s+!', '', $row[6])); // rbm - remove spaces
                            $row[7] = trim(preg_replace('!\s+!', '', $row[7])); // abm - remove spaces
                            $row[9] = trim(preg_replace('!\s+!', '', $row[9])); // flm - remove spaces
                            $row[10] = trim(preg_replace('!\s+!', '', $row[10])); // slm - remove spaces
                            $row[11] = trim(preg_replace('!\s+!', '', $row[11])); // tlm - remove spaces
                            
                            $surveyName = SurveyDetails::select('survey_name')
                                                        ->where(['survey_id' => $row[1]])
                                                        ->first();

                            $user = User::where('email',$row[4])->first();

                            // if user not exists then insert new record
                            if(is_null($user))
                            {
                                $user_arr = [
                                    'name' => $row[2],
                                    'mobile' => $row[3],
                                    'email' => $row[4],
                                    'password' =>  Hash::make($password),
                                    'ask_password' => 1,
                                ];

                                $user = User::create($user_arr);

                                // $user->disableLogging();   //we disabled/paused logging in activity log

                                $user->token = $this->encodeId($user->id);

                                // $user->password = $password;
                                // $user->ask_password = 1;

                                $user->save();
                            }


                            if ($user->wasRecentlyCreated)
                            {
                                $totalcount['docCreated'] = $totalcount['docCreated'] + 1;
                            }
                            else
                            {
                                $totalcount['docExisting'] = $totalcount['docExisting'] + 1;
                            }

                            //// Below code is for check & Map the survey
                            if ($user != null)
                            {

                                $survey = MapSurvey::firstOrCreate(['user_id' => $user->id, 'survey_id' => $row[1]],['survey_status' => 'incomplete',
                                'payment_status' => 'pending','amount' => $row[5],
                                'rbm_mobile' => $row[6], 'abm_mobile' => $row[7],
                                'flm_mobile' => $row[9], 'slm_mobile' => $row[10],
                                'tlm_mobile' => $row[11],
                                'activity_no' => $row[8]]);

                                // $survey->disableLogging();   //we disabled/paused logging in activity log

                                
                                if($survey->wasRecentlyCreated){
                                    $survey->token = $this->encodeId($survey->id);
                                    $survey->save();

                                    //Send Welcome SMS Code to RBM, ABM, FLM, SLM, TLM
                                    $survey->getSurveys->survey_name;
                                    $shortname = substr ($survey->getSurveys->survey_name, 0, 25);
                                    $dr_shortname = substr ($row[2], 0, 25);

                                    $survey_welcome_sms_body = "Dear Dr. ".$dr_shortname.",\nWe have mailed a link for completing the survey on ".$shortname."...\nSincerely,\nWMEFI";
                                    $msg = urlencode($survey_welcome_sms_body);

                                    if($survey->rbm_mobile){
                                            Controller::sendWelcomeSMS($msg, $survey->rbm_mobile); //    send survey completion msg to RBM
                                    }
                                    if($survey->abm_mobile){
                                            Controller::sendWelcomeSMS($msg, $survey->abm_mobile); //    send survey completion msg to ABM
                                    }
                                    if($survey->flm_mobile){
                                            Controller::sendWelcomeSMS($msg, $survey->flm_mobile); //    send survey completion msg to FLM
                                    }
                                    if($survey->slm_mobile){
                                            Controller::sendWelcomeSMS($msg, $survey->slm_mobile); //    send survey completion msg to SLM
                                    }
                                    if($survey->tlm_mobile){
                                            Controller::sendWelcomeSMS($msg, $survey->tlm_mobile); //    send survey completion msg to TLM
                                    }                                    
                                } 
                            
                            }

                            if ($survey->wasRecentlyCreated) {
                                $totalcount['mapCreatedCount'] = $totalcount['mapCreatedCount'] + 1;

                                $createdRecords[] = [
                                    'email' => $user->email, 
                                    'survey_name' => $surveyName->survey_name
                                ];

                                Session::flash('createdRecords', $createdRecords);

                            } else {
                                $totalcount['mapSkipCount'] = $totalcount['mapSkipCount'] + 1;

                                // Stored the skipped record for display
                                $skippedRecords[] = [
                                    'email' => $user->email, 
                                    'survey_name' => $surveyName->survey_name
                                ];

                                Session::flash('skippedRecords', $skippedRecords);
                            }                     
                        }
                        
                        Session::flash('success', 'Imported successfully.');
                        Session::flash('docCreated', $totalcount['docCreated']);
                        Session::flash('docExisting', $totalcount['docExisting']);
                        Session::flash('mapCreatedCount', $totalcount['mapCreatedCount']);
                        Session::flash('mapSkipCount', $totalcount['mapSkipCount']);

                    } else
                    {
                        Session::flash('error', 'No records found. Please check import file.');
                    }
            }
            return redirect()->route('import.bulkImport');
        }
        $surveys = SurveyDetails::all();

        return view('admin.import_users.bulkImport', compact('surveys'));
    }
}
