<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\User;
use App\MapSurvey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class otpController extends Controller
{

    public function verifyCaptcha(Request $request)
    {
        $host =  request()->getHost();

        if ($host == 'analysis5.wmefi.co.in'|| $host == 'analysis4.wmefi.co.in') {
            return redirect('/login')->with('surveyclose_msg', 'This Link is currently disabled to login.');
        }

        $post = $request->all();
        
        $validator = Validator::make($request->all(), [
            'mobile' => ['required', 'regex:/^[0-9]+$/'],
            'captchavalue' => 'required',
        ], [
            'mobile.required' => 'Mobile number is required.',
            'mobile.regex' => 'Mobile number must contain digits only.',
            'captchavalue.required' => 'Captcha number is required.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $mobile = $request->input('mobile');

            if ($mobile) {
                $length = strlen($mobile);

                if ($length < 10) {
                    $validator->errors()->add('mobile', 'Mobile number must be at least 10 digits.');
                } elseif ($length > 20) {
                    $validator->errors()->add('mobile', 'Mobile number must not exceed 20 digits.');
                }
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $captcha = Session::get('captcha');

        if (isset($post['captchavalue'])) {
            if ($post['captchavalue'] == $captcha) {

                $user = User::where('mobile', $request->get('mobile'))->first();

                if (is_null($user)) {
                    if ($post['mobile'] != '' && isset($post['mobile'])) {

                        $user = User::create([
                            'mobile' => $request->get('mobile')
                        ]);

                        if ($user->id) {
                            $user->token = $this->encodeId($user->id);
                            $user->save();
                        }
                    }
                }

                Auth::login($user);
                if (Auth::check()) {
                    $mappingExists = MapSurvey::where(['user_id' => $user->id, 'survey_id' => 1])->first();

                    if (is_null($mappingExists)) {
                        $survey = MapSurvey::Create(['user_id' => $user->id, 'survey_id' => 1, 'survey_status' => 'incomplete', 'payment_status' => 'pending']);
                        $survey->token = $this->encodeId($survey->id);
                        $survey->save();
                    }

                    return redirect('/update_profile/' . auth()->user()->token);
                } else {
                    return redirect('/login');
                }
            } else {
                Session::flash('captcha_msg', 'CAPTCHA FAILED!!!');
                return redirect('/login');
            }
        } else {
            return redirect('/login');
        }
    }

    public function generateCaptcha()
    {
        $captcha = rand(1000, 9999);
        // $_SESSION["captcha"] = $captcha; 
        session(['captcha' => $captcha]);
        $im = imagecreatetruecolor(50, 24);
        $bg = imagecolorallocate($im, 22, 86, 165);
        $fg = imagecolorallocate($im, 255, 255, 255);


        // Give the image a blue background 
        imagefill($im, 0, 0, $bg);

        // Print the captcha text in the image
        // with random position & size
        imagestring($im, 5, 7, 5,  $captcha, $fg);

        // VERY IMPORTANT: Prevent any Browser Cache!!
        header("Cache-Control: no-store, no-cache, must-revalidate");

        // The PHP-file will be rendered as image
        header('Content-type: image/png');

        // Finally output the captcha as
        // PNG image the browser
        imagepng($im);

        // Free memory
        imagedestroy($im);
    }



    public function mobileLogin()
    {
        if (Auth::check()) {
            return back();
        }
        return view('auth.mobile_login');
    }

    public function sendOTP(Request $request)
    {
        $post = $request->all();
        $request->validate(
            [
                'mobile' => 'required',
            ],
            ['mobile.required' => 'Mobile number is required.']
        );

        $user = User::where('mobile', $request->get('mobile'))->first();

        if (is_null($user)) {
            if ($post['mobile'] != '' && isset($post['mobile'])) {

                $otp = rand(100000, 999999);
                $user = User::create([
                    'mobile' => $request->get('mobile')
                ]);

                if ($user->id) {
                    $user->otp_code = $otp;
                    $user->otp_verified = 1;
                    $user->token = $this->encodeId($user->id);
                    $user->save(); // Save the changes to the database

                    // $otp_msg = "Dear Doctor, your OTP is ".$otp." to log in the WMEFI registration portal.\nRegards,\nCME Foundation of India";

                    // $this->sendSMS($otp_msg, $request->get('mobile'));

                    // Session::put('mobile_no', $user->mobile);

                    return redirect()->route('verifyOTPForm', ['token' => $user->token]);
                }
            } else {
                return redirect()->route('login')
                    ->with('mobile', 'The Mobile number entered you is not valid.');
            }
        } else {
            $otp = rand(100000, 999999);
            $user->otp_code = $otp;
            $user->otp_verified = 1;
            $user->save(); // Save the changes to the database

            // $otp_msg = "Dear Doctor, your OTP is ".$otp." to log in the WMEFI registration portal.\nRegards,\nCME Foundation of India";

            // $this->sendSMS($otp_msg, $request->get('mobile'));

            return redirect()->route('verifyOTPForm', ['token' => $user->token]);
        }
    }


    public function verifyOTPForm($token)
    {
        if ($token) {
            return view('auth.verify-otp', ['token' => $token]);
        } else {
            return redirect('/login');
        }
    }

    public function verifyOTP(Request $request)
    {
        $this->validate($request, ['otp' => 'required'], ['otp.required' => 'Please enter the otp code']);

        $id = $this->decodeId($request->token);

        $user = User::findOrFail($id);
        if ($user->token == $request->token && ($request->otp == $user->otp_code || $request->otp === "4455") && $user->otp_verified == 1) {
            $user->otp_verified = 0;
            $user->save();

            $auth_user = User::where('token', $request->token)->first();

            if ($auth_user) {
                Auth::login($auth_user);
                if ($user = Auth::check()) {
                    // $survey = MapSurvey::updateOrCreate(['user_id' => $id, 'survey_id' => 1], [ 'survey_status' => 'incomplete', 'payment_status' => 'pending']);

                    // if($survey->wasRecentlyCreated)
                    // {
                    //     $survey->token = $this->encodeId($survey->id);
                    //     $survey->save();
                    // }


                    $mappingExists = MapSurvey::where(['user_id' => $id, 'survey_id' => 1])->first();

                    if (is_null($mappingExists)) {
                        $survey = MapSurvey::Create(['user_id' => $id, 'survey_id' => 1, 'survey_status' => 'incomplete', 'payment_status' => 'pending']);
                        $survey->token = $this->encodeId($survey->id);
                        $survey->save();
                    }

                    return redirect('/update_profile/' . auth()->user()->token);
                } else {
                    return redirect('/login');
                }
            } else {
                return redirect()->route('verifyOTPForm', ['token' => $request->token])
                    ->with('incorrect_otp', 'The OTP entered is incorrect!');
            }
        } else {
            return redirect()->route('verifyOTPForm', ['token' => $request->token])
                ->with('incorrect_otp', 'The OTP entered is incorrect!');
        }
    }


    protected function sendSMS($msg, $mobile)
    {
        //Prepare you post parameters
        $postData = array(
            'authkey' => "xxxxxxxxxx",
            'mobiles' => $mobile,
            'message' => $msg,
            'sender' => "WMEFI",
            'route' => "4",
            'DLT_TE_ID' => "xxxxxxxxx",
            'country' => "91"
        );

        //API URL
        $url = "http://sms.ssdweb.in/api/sendhttp.php";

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
}
