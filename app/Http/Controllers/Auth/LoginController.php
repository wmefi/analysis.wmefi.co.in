<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\LoginActivityLog;
use Session;
use App\User;
use App\MapSurvey;
use Carbon\Carbon;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    
    public function showLogin (){
        return view('auth.login'); 

    }
    
    public function username() {
        $login = request()->input('mobile');
        // $field = 'mobile';
        // If user wants to login with mobile or email still it shud work..
        if(is_numeric($login))
            $field = 'mobile';
        else
            $field = 'email';
            
        request()->merge([$field => $login]);
        return $field;
    }
    
    protected function validateLogin(Request $request)
    {
        $this->validate($request, [
            $this->username() => 'required|string',
            'password' => 'required|string',
            'mobile' => 'required',
        ],
        [
            'mobile.required' => 'Mobile should not be blank.',
            'password.required' => 'Password should not be blank.',
        ]);
    }
    
    protected function authenticated(Request $request, $user) {
        $charid = strtoupper(md5(uniqid(rand(), true)));
        $hyphen = chr(45); // "-"
        $uuid = chr(123) // "{"
                . substr($charid, 0, 8) . $hyphen
                . substr($charid, 8, 4) . $hyphen
                . substr($charid, 12, 4) . $hyphen
                . substr($charid, 16, 4) . $hyphen
                . substr($charid, 20, 12)
                . chr(125); // "}"
        $GUID = trim($uuid, "{}");

        
        $logData  = array();
            $logData['user_id'] = auth()->user()->id;
            $logData['log_name'] = "default";
            $logData['description'] = "login";
            $logData['activity_guid'] = $GUID;
            $logData['subject_type'] = "App\User";
            $logData['login_datetime'] = date('Y-m-d H:i:s');
            $logData['ip_address'] = $_SERVER['REMOTE_ADDR'];
            $logData['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
            
            $insertData = LoginActivityLog::create($logData);
            if($insertData){
               Session::put('activity_guid', $insertData->activity_guid); 
            }
        
        $user = User::find(auth()->user()->id);
        $expiry = Carbon::now()->subDays(60)->endOfDay();
        $activeSurveys = MapSurvey::where('user_id', auth()->user()->id)
                                    ->where('survey_status','incomplete')
                                    ->whereBetween('created_at', [$expiry, Carbon::now()])->get();
        
        if(auth()->user()->registration_complete != 1 && count($activeSurveys) == null ){
            return response()->view('expiry_survey');
        } 
        
        if(auth()->user()->registration_complete == 1)
        {
            return redirect('/landingPage');
        }
        return redirect('/update_profile/'. auth()->user()->token);
    }
    
    public function logout(Request $request)
    {
        $login_guid = session()->get('activity_guid');

        $updateLooutDateTime = LoginActivityLog::where('activity_guid', $login_guid)
                                                ->where('user_id', '=' , auth()->user()->id)
                                                ->where('logout_datetime', '=' , null)->first();
        if($updateLooutDateTime){
            $updateLooutDateTime->update(['logout_datetime' => date('Y-m-d H:i:s')]);
        }
        
        $this->guard()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if ($response = $this->loggedOut($request)) {
            return $response;
        }

        return $request->wantsJson()
            ? new Response('', 204)
            : redirect('/');
    }
    
}