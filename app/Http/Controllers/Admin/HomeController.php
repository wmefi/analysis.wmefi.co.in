<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\User;
use App\MapSurvey;
use Carbon\Carbon;
use App\SurveyAnswers;
class HomeController extends Controller {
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
    public function index() {

        $today = Carbon::today();

        $surveysCompletedTodayCount = SurveyAnswers::join('tbl_survey_mapping', function ($join) use ($today) {
            $join->on('tbl_survey_answers.user_id', '=', 'tbl_survey_mapping.user_id')
                 ->where('tbl_survey_mapping.survey_status', '=', 'complete')
                 ->on('tbl_survey_answers.survey_id', '=', 'tbl_survey_mapping.survey_id');
            $join->whereDate('tbl_survey_answers.survey_end_date', $today);
          })
          ->count();

        $totalSurveysCompletedCount = SurveyAnswers::join('tbl_survey_mapping', function ($join) {
            $join->on('tbl_survey_answers.user_id', '=', 'tbl_survey_mapping.user_id')
                 ->where('tbl_survey_mapping.survey_status', '=', 'complete')
                 ->on('tbl_survey_answers.survey_id', '=', 'tbl_survey_mapping.survey_id');
          })
          ->count();

        
        $formattedDate = $today->toDateString();

        $currentTime = Carbon::now();

        $formattedTime = $currentTime->toTimeString();


        $surveyWiseCount = SurveyAnswers::select('tbl_survey_details.survey_name', DB::raw('count(*) as completed_count'))
          ->join('tbl_survey_mapping', function ($join) use ($today) {
            $join->on('tbl_survey_answers.user_id', '=', 'tbl_survey_mapping.user_id')
                 ->where('tbl_survey_mapping.survey_status', '=', 'complete')
                 ->on('tbl_survey_answers.survey_id', '=', 'tbl_survey_mapping.survey_id');
            $join->whereDate('tbl_survey_answers.survey_end_date', $today);
          })
          ->join('tbl_survey_details', 'tbl_survey_mapping.survey_id', '=', 'tbl_survey_details.survey_id')
          ->groupBy('tbl_survey_details.survey_name')
          ->get();
        

        return view('admin.dashboard', compact('surveysCompletedTodayCount','formattedTime','formattedDate','totalSurveysCompletedCount','surveyWiseCount'));
    }
    public function generateToken() {
//        dd('right');
                for($i = 900;$i<=1000;$i++)
                {
                    if ($i) {
                        $data['token'] = $this->encodeId($i);
                        echo "id = ". $i . " token = " . $data['token']. "<br />"; 
                    }
                        
                }     echo "Completed Successfully";   
    }
    public function dataMigration(Request $request) {
//        $post = $request->except('import_data');
        $oldUsers = DB::table('tbl_survey_doctors')->get();
        foreach ($oldUsers as $users) {
//                dd($users,$users->survey_id);
            // for inserting in New Users table tbl_user
            $newUsers = array();
            
            $newUsers['registration_complete'] = null;
            $newUsers['name'] = $users->name;
            $newUsers['email'] = $users->email;
            $newUsers['mobile'] = $users->mobile;
            $newUsers['address'] = $users->address;
            $newUsers['state'] = $users->state;
            $newUsers['city'] = $users->city;
            $newUsers['pincode'] = $users->pincode;
            $newUsers['profession'] = $users->profession;
            $newUsers['specialty'] = $users->specialty;
            $newUsers['degree'] = $users->degree;
            $newUsers['diploma'] = $users->diploma;
            $newUsers['pg_degree'] = $users->pg_degree;
            $newUsers['pan_no'] = $users->pan_no;
            $newUsers['agree'] = $users->agree;
            $newUsers['gender'] = $users->gender;
            $newUsers['diplomate'] = $users->diplomate;
            $newUsers['superspeciality'] = $users->superspeciality;
//                $newUsers['answers'] = $users->answers;
            $newUsers['bank_name'] = $users->bank_name;
            $newUsers['account_no'] = $users->account_no;
            $newUsers['branch'] = $users->branch;
            $newUsers['ifsc_code'] = $users->ifsc_code;
//            $newUsers['survey_start_date'] = $users->survey_start_date;
//            $newUsers['survey_end_date'] = $users->survey_end_date;
            $newUsers['payment'] = $users->payment;
            $newUsers['gst'] = $users->gst;
            $newUsers['gst_in'] = $users->gst_in;
            $newUsers['name_in_bank'] = $users->name_in_bank;
            $newUsers['pan_copy'] = $users->pan_copy;
            $newUsers['cancelled_cheque'] = $users->cancelled_cheque;
            $newUsers['visiting_card'] = $users->visiting_card;
            $newUsers['email_verified_at'] = date('Y-m-d H:i:s');
            $newUsers['password'] = Hash::make('doctor@2020');
            $newUsers['remember_token'] = null;
            $newUsers['created_at'] = date('Y-m-d H:i:s');
            $newUsers['updated_at'] = null;
            $newUsers['deleted_at'] = null;
            $newUsers['created_by'] = 1;
            $newUsers['updated_by'] = null;
            $newUsers['deleted_by'] = null;
            
            $existInUsers = User::select(['tbl_users.*'])->where('email', $newUsers['email'])->orWhere('mobile', $newUsers['mobile'])->first();
//            dd($existInUsers);
            
//            if(count($existInUsers)){
            if($existInUsers){
                $user_id = $existInUsers->id;
//		dd('in if',$existInUsers->name);
            } else {
//                dd('in else');
                $data = User::create($newUsers);
//                dd($data);
                $user_id = $data['id'];
                if ($user_id) {
                        $data['token'] = $this->encodeId($user_id);
                        $data->save();
                }
            }
//                dd($users->survey_id);
                $existsInAns = \App\SurveyAnswers::where(['user_id' => $user_id, 'survey_id' => $users->survey_id])->first();
                    if($existsInAns){
//        		dd('in if 11');
                        $existsInAns->update(['questions_answers' => $users->answers, 'survey_start_date' => $users->survey_start_date,
                            'survey_end_date' => $users->survey_end_date]);
                    } else {
                        
//                        " - insert into surveyanswers table 
//                        userid = rec [id] or NEW PK , surveyid = old rec surveyid, questionsanswers = old rec answrs"

//                            dd('in else 22');
                            // for inserting in New Answers Table
//
                                $insertInAnswers['user_id'] = $user_id;
                                $insertInAnswers['survey_id'] = $users->survey_id;
                                $insertInAnswers['questions_answers'] = $users->answers;
                                $insertInAnswers['survey_start_date'] = $users->survey_start_date;
                                $insertInAnswers['survey_end_date'] = $users->survey_end_date;
                                $insertInAnswers['created_by'] = 1;
                                
                            $ansData = \App\SurveyAnswers::create($insertInAnswers);
//                            dd($ansData);
                    }
                    
//                    s * f new survey mapp where userid = old recid and surveyid = old rec surveyid
//                    if rec not exists
//                    " - insert into survey mapping table 
//                    userid = rec [id] or NEW PK , surveyid = old rec surveyid,"                    
                    
                            $mapExistsIn = \App\MapSurvey::where(['user_id' => $user_id, 'survey_id' => $users->survey_id])->first();
                            // for inserting in New Mapping Table
                                     if($mapExistsIn){
//                                        dd('in if mapp');
                                    } else {
                                        $mappingInsert['user_id'] = $user_id;
                                        $mappingInsert['survey_id'] = $users->survey_id;
                                        $mappingInsert['survey_status'] = 'complete';
                                        $mappingInsert['payment_status'] = 'pending';
                                        $mappingInsert['amount'] = null;
                                        $mappingInsert['utr'] = null;
                                        $mappingInsert['payment_date'] = null;
                                        $mappingInsert['created_by'] = 1;
                                        $mapData = \App\MapSurvey::create($mappingInsert);
                                    }
//            dd('here');
        }
//            dd($newUsers);
        echo "Completed Successfully";
        exit;
    }
    
    public function importDoctor(Request $request) {
        $post = $request->except('import_data');
        if ($request->hasFile('import_data')) {

            $excel = Excel::toArray(new \App\Imports\UsersImport, $request->file('import_data'))[0];

            $keys = array_splice($excel, 0, 1);

            foreach ($excel as $key => $value) {
                $f_array = array();
                $f_array = array_combine($keys[0], $value);
                $f_array['docname'] = $f_array['docname'];
                $f_array['mobile'] = $f_array['mobile'];
                $f_array['email'] = $f_array['email'];
                $f_array['amount'] = $f_array['amount'];
//                $data = \App\User_Abc::create($f_array);
                dd($f_array);
                if ($data['user_id']) {
                    $data['token'] = $this->encodeId($data->user_id);
                    $data->save();
                }
            }
            echo "Completed Successfully";
            exit;
        }
    }
}