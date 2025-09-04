<?php

namespace App\Http\Controllers\Admin;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\LoginActivityLog;
use DB;

class ActivityLogController extends Controller {
    
    public function __construct() {
        $this->middleware('auth');
    }
    
    public function activityList() 
    {
        $surveys = \App\SurveyDetails::all(['survey_id','survey_name']);
        $doctors = \App\User::all(['id','name']);

        return view('admin.activitylog.loglist')->with(['surveys' => $surveys, 'doctors' => $doctors]);
    }

    public function getDoctorName($survey_id = null)
    { 
        if($survey_id)
        {
            $doctorname = DB::table('tbl_survey_mapping')
            ->join('tbl_users', 'tbl_survey_mapping.user_id', '=', 'tbl_users.id')
            ->select('tbl_survey_mapping.*', 'tbl_users.name')            
            ->where('tbl_survey_mapping.survey_id', $survey_id)
            ->get();

            return view('admin.activitylog.doctorname', ['doctorname' => $doctorname]);
            
        }else{
            
            $doctors = User::all(['id','name']);
            return view('admin.activitylog.Sdoctorname', ['doctors' => $doctors]);
        }
    }
    
    public function FilterSurveyDoctorsTableData(Request $request) {

            if($request->survey_id && $request->user_id)
            {
                $logs = DB::table('tbl_survey_mapping')
                                    ->join('tbl_users', 'tbl_survey_mapping.user_id', '=', 'tbl_users.id')
                                    ->join('tbl_survey_details', 'tbl_survey_mapping.survey_id', '=', 'tbl_survey_details.survey_id')
                                    ->where(['tbl_survey_mapping.survey_id' => $request->survey_id, 'tbl_survey_mapping.user_id' => $request->user_id])
                                    ->select('tbl_survey_mapping.*', 'tbl_users.name', 'tbl_survey_details.survey_name')
                                    ->whereBetween('tbl_survey_mapping.updated_at', [$request->start_date, $request->end_date])
                                    ->get()->toArray();
            }elseif($request->survey_id){
                $logs = DB::table('tbl_survey_mapping')
                                    ->join('tbl_users', 'tbl_survey_mapping.user_id', '=', 'tbl_users.id')
                                    ->join('tbl_survey_details', 'tbl_survey_mapping.survey_id', '=', 'tbl_survey_details.survey_id')
                                    ->where(['tbl_survey_mapping.survey_id' => $request->survey_id])
                                    ->select('tbl_survey_mapping.*', 'tbl_users.name', 'tbl_survey_details.survey_name')
                                    ->whereBetween('tbl_survey_mapping.updated_at', [$request->start_date, $request->end_date])
                                    ->get();
            }elseif($request->user_id){
                $logs = DB::table('tbl_survey_mapping')
                                    ->join('tbl_users', 'tbl_survey_mapping.user_id', '=', 'tbl_users.id')
                                    ->join('tbl_survey_details', 'tbl_survey_mapping.survey_id', '=', 'tbl_survey_details.survey_id')
                                    ->where(['tbl_survey_mapping.user_id' => $request->user_id])
                                    ->select('tbl_survey_mapping.*', 'tbl_users.name', 'tbl_survey_details.survey_name')
                                    ->whereBetween('tbl_survey_mapping.updated_at', [$request->start_date, $request->end_date])
                                    ->get();
            }else{
                $logs = [];
            }
            

        return DataTables::of($logs)
                            ->filter(function ($query) use ($request) {
                            })
                            ->editColumn('ip_address', function ($logs) use ($request){
                                if($logs->ip_address){
                                    return '<a href="https://whatismyipaddress.com/ip/' .$logs->ip_address. '" target="_blank">'.$logs->ip_address.'</a>';
                                }
                            })
                            ->escapeColumns([])
                            ->addIndexColumn()
                            ->make(true);
    }
    
    public function getLoginHistory(){
        return view('admin.login_history.loginhistorylist');
    }
    
    public function loginHistoryDataTableData(Request $request) {
        
        //$loginhistory = LoginActivityLog::select(['user_id', 'login_datetime', 'logout_datetime', 'ip_address', 'user_agent']);
        
        $loginhistory = DB::table('login_activity_log')
                                    ->join('tbl_users', 'login_activity_log.user_id', '=', 'tbl_users.id')
                                    ->select('login_activity_log.*', 'tbl_users.name');
                                    //->orderBy('login_activity_log.id', 'DESC')
                                    //->limit(5000)->get();
                                    
        return DataTables::of($loginhistory)
                            ->filter(function ($query) use ($request) {
                                if ($request->has('keyword') != "") {
                                    $query->whereRaw('(name like ? or login_datetime like ? or logout_datetime like ?)', 
                                    [
                                        "%{$request->get('keyword')}%",
                                        "%{$request->get('keyword')}%",
                                        "%{$request->get('keyword')}%"
                                    ]);
                                }
                            })
                            ->editColumn('ip_address', function ($loginhistory) use ($request){
                                if($loginhistory->ip_address){
                                    return '<a href="https://whatismyipaddress.com/ip/' .$loginhistory->ip_address. '" target="_blank">'.$loginhistory->ip_address.'</a>';
                                }
                            })
                            ->addIndexColumn()
                            ->escapeColumns([])
                            ->make(true);
    }
}
