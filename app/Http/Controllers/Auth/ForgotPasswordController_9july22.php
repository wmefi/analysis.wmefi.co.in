<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use App\User;
use DB;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Str;
use App\SpecialDoctor;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;


    protected function sendSMS($msg, $mobile)
    {
        //Prepare you post parameters
        $postData = array(
            'authkey' => "361802AyU0UZYD60b75bcaP1",
            'mobiles' => $mobile,
            'message' => $msg,
            'sender' => "Asianc",
            'route' => "4",
            'DLT_TE_ID' => "1007159800787127506",
            'country' => "91"
        );

        //API URL
        $url="http://sms.ssdweb.in/api/sendhttp.php";

        // init the resource
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData
        ));

        //Ignore SSL certificate verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

        //get response
        $output = curl_exec($ch);
        curl_close($ch);
    }


    public function verifyOTPForm($token)
    {
        return view('auth.verify-otp',['token' => $token]);
    }

    public function verifyOTP(Request $request)
    {
        $this->validate($request, ['otp' => 'required'],['otp.required' =>'Please enter the otp code']);
        
        $id = $this->decodeId($request->token);

        $user = User::findOrFail($id);
        if($user->token == $request->token && $request->otp  == $user->otp_code && $user->otp_verified == 1)
        {
            $user->otp_verified = 0;
            $user->save();
            Session::forget('mobile_no');
            $exists = DB::table('password_resets')->where('mobile',$user->mobile)->first();
            if($exists)
            {
                DB::table('password_resets')->where('mobile',$user->mobile)
                                            ->update(['token' => Str::random(60),
                                                    'created_at' => Carbon::now()]);
            }
            else{
                DB::table('password_resets')->insert([
                    'mobile' => $user->mobile,
                    'token' => Str::random(60),
                    'created_at' => Carbon::now()
                ]);
            }
            return redirect()->route('resetform',['token' => $user->token]);
        } 
        else{
            return redirect()->route('verifyOTPForm',['token' => $request->token])
                            ->with('incorrect_otp','The OTP entered is incorrect!');
        }
    }

    public function resetform($token)
    {
        $id = $this->decodeId($token);
        $user = User::findOrFail($id);

        //Get the token just created above
        $tokenData = DB::table('password_resets')->where('mobile', $user->mobile)->first();

        if(is_null($tokenData))
        {
            abort(404,'Page not found');
        }

        return view('auth.passwords.resetform',['tokenData' => $tokenData]);
    }

    public function resetpassword(Request $request)
    {
        $this->validate($request, ['password' => 'required|confirmed|min:6','token' =>'required'],
                                    ['password.required' =>'Please enter the new password']);

        $password = $request->password;

        // Validate the token

        $tokenData = DB::table('password_resets')->where('token', $request->token)->first();
        // Redirect the user back to the password reset request form if the token is invalid
        if (!$tokenData) return view('auth.passwords.mobile');

        $user = User::where('mobile', $tokenData->mobile)->first();
        // Redirect the user back if the email is invalid
        if (!$user) return redirect()->back()->withErrors(['mobile' => 'Mobile number not found']);
        //Hash and update the new password
        
        $user->password = \Hash::make($password);
        $user->update(); //or $user->save();

        //Delete the token
        DB::table('password_resets')->where('mobile', $user->mobile)->delete();

        return redirect('/')->with('success_msg','Password Reset Successful!');
   
    }

    public function forgotpasswordform()
    {
        return view('auth.passwords.mobile');
    }

    public function signupform()
    {
        return view('auth.passwords.signup');
    }


    public function verifymobileNoExists(Request $request)
    {
        $this->validate($request, ['mobile' => 'required'],['mobile.required' =>'Mobile no is required']);
        
        $special_doctor = SpecialDoctor::where("mobile", $request->mobile)->get();
        if(count($special_doctor))
        {
            if(url()->previous() == "https://survey.cecs.org.in/signupform")
                return redirect('https://survey.cecs.org.in/signupform');
            else if(url()->previous() == "https://survey.cecs.org.in/forgotpasswordform")
                return redirect('https://survey.cecs.org.in/forgotpasswordform');
            else if(url()->previous() == "https://survey.cecs.org.in/signupform")
                return redirect('https://survey.cecs.org.in/signupform');
            else if(url()->previous() == "https://survey.cecs.org.in/forgotpasswordform")
                return redirect('https://survey.cecs.org.in/forgotpasswordform');
            else if(url()->previous() == "http://survey.cecs.org.in/signupform")
                return redirect('https://survey.cecs.org.in/signupform');		//if CECS link is not secure https
            else if(url()->previous() == "http://survey.cecs.org.in/forgotpasswordform")
                return redirect('https://survey.cecs.org.in/forgotpasswordform');	//if CECS link is not secure https
        }
       
        $user = User::where('mobile',$request->get('mobile'))->first();
        if(is_null($user))
        {
            Session::flash('message','The mobile number you entered is not registered with us.');
            return redirect('/forgotpasswordform');
        }
        Session::put('mobile_no', $user->mobile);
        $user->otp_verified = 1;
        $otp = rand(100000, 999999);
        $user->otp_code = $otp;
        $user->save();
        $otp_msg = urlencode('Dear User, To proceed, please enter this OTP '.$otp.'.');
        
        $this->sendSMS($otp_msg,$request->get('mobile'));
        
        return redirect()->route('verifyOTPForm',['token' => $user->token]);
    }

    public function resendOTP()
    {
        $mobile  = Session::get('mobile_no');
        $user = User::where('mobile', $mobile)->first();
        if(is_null($user))
        {
            return;
        }
        $otp = rand(100000, 999999);
        $user->otp_code = $otp;
        $user->save();
        $otp_msg = urlencode('Dear User, To proceed, please enter this OTP '.$otp.'.');
        $this->sendSMS($otp_msg,$mobile);
    }

}
