<?php

namespace App\Http\Controllers\Coordinator;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use DB;
use Session;
use DataTables;
use App\MapSurvey;
use Auth;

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
        return view('coordinator.dashboard');
    }

    public function profilelist()
    {
        $surveys = DB::table('tbl_survey_details')
                    ->select('tbl_survey_details.survey_id','tbl_survey_details.survey_name')
                    ->join('tbl_survey_coordinators', function ($join) {
                        $join->on('tbl_survey_details.survey_id', '=', 'tbl_survey_coordinators.survey_id')
                            ->where('tbl_survey_coordinators.cid', auth('admin')->user()->id);
            })
            ->get();          
 
        return view('coordinator.doctorprofilelist',compact('surveys'));
    }

    public function viewProfile($token)
    {
        $id = $this->decodeId($token);
        $userprofile = \App\User::find($id,['name','email','mobile','address','state',
        'city','pincode','profession','specialty','degree','diploma','pg_degree',
        'pan_no','agree','gender','diplomate','superspeciality','bank_name','account_no',
        'branch','ifsc_code','gst']);    
        return view('coordinator.viewprofile')->with(['userprofile' => $userprofile]);
    }

    public function doctorProfileDataTable(Request $request)
    {
        $doctors = MapSurvey::select('tbl_survey_mapping.token  as mptoken','payment_approved','user_id','amount','survey_status','payment_status','utr','payment_date')
                            ->join('tbl_survey_coordinators', 'tbl_survey_mapping.survey_id', '=', 'tbl_survey_coordinators.survey_id')
                            ->where('tbl_survey_coordinators.cid',auth('admin')->user()->id);

        return DataTables::of($doctors)
                        ->filter(function ($query) use ($request) {
                            if ($request->get('survey_id')!="") {
                                $query->whereRaw('tbl_survey_mapping.survey_id = ' . $request->get('survey_id'));      
                            }
                            if ($request->get('survey_status')!="") {
                                $query->where('tbl_survey_mapping.survey_status', $request->get('survey_status'));      
                            }

                            if ($request->get('payment_status')!="") {
                                $query->where('tbl_survey_mapping.payment_status', $request->get('payment_status'));      
                            }

                            if ($request->get('registration_status')!="") {
                                $query->where('tbl_users.registration_complete', $request->get('registration_status') == "No" ? null : 1);      
                            }

                            if ($request->has('keyword') != "") {
                                $reg = $request->get('keyword');
                                if($reg == "Yes"){$reg = 1;}if($reg == "No"){$reg = 0;}
                                $query->join('tbl_users', function($join)use($request,$reg) {
                                    $join->on('tbl_users.id', '=', 'tbl_survey_mapping.user_id')
                                    ->whereRaw('(mobile like ? or name like ? or email like ? or payment_status like ? or survey_status like ?
                                    or utr like ? or registration_complete like ?)', 
                                    ["%{$request->get('keyword')}%","%{$request->get('keyword')}%","%{$request->get('keyword')}%",
                                    "%{$request->get('keyword')}%","%{$request->get('keyword')}%","%{$request->get('keyword')}%","%{$reg}%"]);
                                });
                            }
                            })
                            ->addColumn('registration_complete', function($doctor) {
                                if($doctor->getUser->registration_complete == 1)
                                    return "Complete";
                                else    
                                    return "Incomplete";
                            })
                            ->addColumn('name', function($doctor) {
                                return $doctor->getUser->name;
                            })
                            ->addColumn('mobile', function($doctor) {
                                return $doctor->getUser->mobile;
                            })
                            ->addColumn('email', function($doctor) {
                                return $doctor->getUser->email;
                            })
                            ->addColumn('action', function ($doctor) {
                                $return='';$pan='';$cheque='';$visiting='';$payment_approved ='';
                                if(isset($doctor->getUser->pan_copy) &&  $doctor->getUser->cancelled_cheque =="" && $doctor->getUser->visiting_card ==""){
                                    $pan='<a href="/admin/downloadPan/' . $doctor->pan_copy . '"><button type="button" class="btn btn-sm btn-out-dotted btn-primary" title="View PAN"><i class="icofont icofont-download-alt"></i> PAN</button></a>&nbsp;';
                                    
                                }elseif($doctor->getUser->pan_copy == "" && isset($doctor->getUser->cancelled_cheque) && $doctor->getUser->visiting_card ==""){
                                    $cheque ='<a href="/admin/downloadCheque/' .  $doctor->getUser->cancelled_cheque . '"><button type="button" class="btn btn-sm btn-out-dotted btn-success" title="View Cheque"><i class="icofont icofont-download-alt"></i> Cheque</button></a>&nbsp;'; 
                                    
                                }elseif(isset($doctor->getUser->visiting_card) && $doctor->getUser->pan_copy == "" && $doctor->getUser->cancelled_cheque ==""){
                                    $visiting ='<a href="/admin/downloadVisitingCard/' .  $doctor->getUser->visiting_card . '"><button type="button" class="btn btn-sm btn-out-dotted btn-info" title="View Visiting"><i class="icofont icofont-download-alt"></i> Visiting Card</button></a>'; 
                                    
                                }elseif(isset($doctor->getUser->pan_copy) && isset($doctor->getUser->cancelled_cheque) && $doctor->getUser->visiting_card ==""){
                                    $pan='<a href="/admin/downloadPan/' . $doctor->getUser->pan_copy . '"><button type="button" class="btn btn-sm btn-out-dotted btn-primary" title="View PAN"><i class="icofont icofont-download-alt"></i> PAN</button></a>&nbsp;';
                                    $cheque ='<a href="/admin/downloadCheque/' .  $doctor->getUser->cancelled_cheque . '"><button type="button" class="btn btn-sm btn-out-dotted btn-success" title="View Cheque"><i class="icofont icofont-download-alt"></i> Cheque</button></a>'; 
                                    
                                }elseif(isset($doctor->getUser->pan_copy) && isset($doctor->getUser->visiting_card) && $doctor->getUser->cancelled_cheque ==""){
                                    $pan='<a href="/admin/downloadPan/' . $doctor->getUser->pan_copy . '"><button type="button" class="btn btn-sm btn-out-dotted btn-primary" title="View PAN"><i class="icofont icofont-download-alt"></i> PAN</button></a>&nbsp;';
                                    $visiting ='<a href="/admin/downloadVisitingCard/' .  $doctor->getUser->visiting_card . '"><button type="button" class="btn btn-sm btn-out-dotted btn-info" title="View Visiting"><i class="icofont icofont-download-alt"></i> Visiting Card</button></a>'; 
                                    
                                }elseif(isset($doctor->getUser->cancelled_cheque) && isset($doctor->getUser->visiting_card) && $doctor->getUser->pan_copy ==""){
                                    $cheque ='<a href="/admin/downloadCheque/' .  $doctor->getUser->cancelled_cheque . '"><button type="button" class="btn btn-sm btn-out-dotted btn-success" title="View Cheque"><i class="icofont icofont-download-alt"></i> Cheque</button></a>&nbsp;';
                                    $visiting ='<a href="/admin/downloadVisitingCard/' .  $doctor->getUser->visiting_card . '"><button type="button" class="btn btn-sm btn-out-dotted btn-info" title="View Visiting"><i class="icofont icofont-download-alt"></i> Visiting Card</button></a>'; 
                                    
                                }else{
                                    $pan='<a href="/admin/downloadPan/' . $doctor->getUser->pan_copy . '"><button type="button" class="btn btn-sm btn-out-dotted btn-primary" title="View PAN"><i class="icofont icofont-download-alt"></i> PAN</button></a>&nbsp;';
                                    $cheque ='<a href="/admin/downloadCheque/' .  $doctor->getUser->cancelled_cheque . '"><button type="button" class="btn btn-sm btn-out-dotted btn-success" title="View Cheque"><i class="icofont icofont-download-alt"></i> Cheque</button></a>&nbsp;';
                                    $visiting ='<a href="/admin/downloadVisitingCard/' .  $doctor->getUser->visiting_card . '"><button type="button" class="btn btn-sm btn-out-dotted btn-info" title="View Visiting"><i class="icofont icofont-download-alt"></i> Visiting Card</button></a>';
                                }
                                $view = '<a href="/coordinator/viewprofile/'.$doctor->getUser->token . '"><button type="button" class="btn btn-sm btn-success btn-out-dotted"><i class="icofont icofont-eye"></i> Profile</button></a>&nbsp';
                                if($doctor->survey_status == "complete"){                                    
                                    if($doctor->payment_approved == 1)
                                        $payment_approved = '&nbsp;<label class="btn-sm btn-success">Payment Approved</label>';
                                    else    
                                        $payment_approved = '&nbsp;<button type="button" id="'.$doctor->mptoken.'" class="payment btn btn-sm btn-danger">Approval for Payment</button>&nbsp;';
                                }
                                $return .= $view;
                                $return .= $pan;            
                                $return .= $cheque;         
                                $return .= $visiting;
                                $return .= $payment_approved;
                                return $return;
                            })
                            ->make(true);
        
    }

    public function paymentApproval($token)
    {
        $id = $this->decodeId($token);
        $userSurveyMapping = MapSurvey::find($id);
        
        if($userSurveyMapping != null) {
            $userSurveyMapping->payment_approved = 1;
            $userSurveyMapping->approval_date = date('Y-m-d H:i:s');
            $userSurveyMapping->approved_by = Auth::guard('admin')->user()->id;
            $userSurveyMapping->save();
            return response()->json(['status' => TRUE, 'message' => 'Record Updated']);
        }
        return response()->json(['status' => FALSE, 'message' => 'Error, something went wrong']);
    }   
}
