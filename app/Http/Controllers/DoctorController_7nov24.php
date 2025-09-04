<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;
use App\User;
use App\SurveyDetails;
use App\Profession;
use App\Specialty;
use App\State;
use App\City;
use App\MapSurvey;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DoctorController extends Controller {

    public function __construct() {
        $this->middleware('auth',['except' => ['register', 'autoLoginSpecialDoctor']]);
    }
    
    public function autoLoginSpecialDoctor($token)
    {   
        $mp = explode("|", base64_decode(urldecode($token)));
        if(isset($mp[0]) && isset($mp[1]))
        {
            $credentials = ["mobile" => $mp[0], "password" => $mp[1]];

            if (Auth::attempt($credentials)) {
                return redirect()->intended('landingPage');
            }
        }
        
        return redirect('/');
    }

    public function validator(array $data, $array2 ='', Request $request) {

        if($request->method()=="POST")
        {
            $array = [
                'name' => 'required|string|max:255',
                'pan_no' => 'required|confirmed',
                'email' => 'required|string|email|max:255',
                'address' =>'required',
                'profession' =>'required',
                'specialty' => 'required',
                'state' => 'required',
                'city' => 'required',
                'pincode' => 'required|numeric',
                'name_in_bank' => 'required',
                'gst' => 'required',
                'bank_name' => 'required|string|max:255',
                'account_no' => 'required',
                'branch' => 'required|string|max:255',
                'ifsc_code' => 'required|string|max:255',
                'pan_copy' => 'required|mimes:jpeg,png,jpg,pdf|max:5000',
                'pan_no_confirmation' => 'required',
                'cancelled_cheque' =>'required|mimes:jpeg,png,jpg,pdf|max:5000',
                'visiting_card' =>'required|mimes:jpeg,png,jpg,pdf|max:5000'
            ];
            $validator = Validator::make($data, $array);
        }
        else{
            $array = [
                'name' => 'required|string|max:255',
                'pan_no' => 'required|confirmed',
                'pan_no_confirmation' => 'required',
                'email' => 'required|string|email|max:255',
                'address' =>'required',
                'profession' =>'required',
                'specialty' => 'required',
                'state' => 'required',
                'city' => 'required',
                'pincode' => 'required|numeric',
                'mci_no' => 'required',
                'name_in_bank' => 'required',
                'gst' => 'required',
                'bank_name' => 'required|string|max:255',
                'account_no' => 'required',
                'branch' => 'required|string|max:255',
                'ifsc_code' => 'required|string|max:255'
           ];
            if($request->get('gst')== 1){
                $array['gst_in'] = 'required';
                $array['gst_invoice'] = 'required|mimes:jpeg,png,jpg,pdf|max:5000';
            }
            $messages = [
                'pan_copy.max' => 'The Pan Copy may not be greater than 5mb.',
                'cancelled_cheque.max' => 'The Cancelled Cheque may not be greater than 5mb.',
                'visiting_card.max' => 'The Visiting Card may not be greater than 5mb.',
                'optional_doc.max' => 'The Optional Document may not be greater than 5mb.',
                'gst_invoice.max' => 'The GST Invoice may not be greater than 5mb.',
            ];

            $validator = Validator::make($data, array_merge($array,$array2),$messages);
        }   
        $attributeNames = array(
            'name' => 'Name',
            'pan_no' => 'PAN No',
            'pan_no_confirmation' => 'PAN No Confirmation',
            'email' => 'Email',
            'specialty' => 'Specialty',
            'address' =>'Address',
            'state' => 'State',
            'city' => 'City',
            'pincode' => 'Pincode',
            'mci_no' => 'MCI Registration No',
            'name_in_bank' => 'Name in Bank',
            'bank_name' => 'Bank name',
            'account_no' => 'Account no',
            'branch' => 'Branch',
            'gst' =>'GST',
            'gst_in' =>'GST In',
            'gst_invoice' =>'GST Invoice',
            'ifsc_code' => 'IFSC_Code',
            'pan_copy' =>'Pan Copy',
            'cancelled_cheque' => 'Cancelled Cheque',
            'visiting_card' =>'Visiting Card',
            'optional_doc' => 'Optional Document'
        );

        return $validator->setAttributeNames($attributeNames);
    }
    
    public function getProfileForm()
    {
        $professions = Profession::all()->pluck('name','id');
        $states = State::all()->pluck('state_name','state_id');
        return view('doctor_profile.profileForm',compact('professions','states'));
    }
    
    public function register(Request $request)
    {
        if($request->method()=="POST")
        {
            dd("Stop");
        }
        return view('register');
    }

    public function getLandingPage($filter = "open")
    {
        $date = Carbon::now()->subDays(60)->endOfDay();
        if($filter == "all")
        {
            $surveyData = MapSurvey::select('tbl_survey_mapping.*')
                                    ->where('tbl_survey_mapping.user_id', '=', auth()->user()->id)
                                    ->where('tbl_survey_mapping.created_at', '>=', $date)
                                    ->join('tbl_survey_details', 'tbl_survey_mapping.survey_id', '=', 'tbl_survey_details.survey_id')
                                    ->select('tbl_survey_mapping.*', 'tbl_survey_details.*', 'tbl_survey_mapping.created_at  as mappingDate')
                                    ->get();
        }
        elseif($filter == "completed")
        {
            $surveyData = MapSurvey::select('tbl_survey_mapping.*')
                                    ->where('tbl_survey_mapping.user_id',auth()->user()->id)
                                    ->where('tbl_survey_mapping.survey_status','complete')
                                    ->where('tbl_survey_mapping.payment_status','pending')
                                    ->join('tbl_survey_details', 'tbl_survey_mapping.survey_id', '=', 'tbl_survey_details.survey_id')
                                    ->select('tbl_survey_mapping.*', 'tbl_survey_details.*', 'tbl_survey_mapping.created_at  as mappingDate')
                                    ->get();
        }
        elseif($filter == "paid")
        {
            $surveyData = MapSurvey::select('tbl_survey_mapping.*')
                                    ->where('tbl_survey_mapping.user_id', auth()->user()->id)
                                    ->where('tbl_survey_mapping.survey_status','complete')
                                    ->where('tbl_survey_mapping.payment_status','done')
                                    ->join('tbl_survey_details', 'tbl_survey_mapping.survey_id', '=', 'tbl_survey_details.survey_id')
                                    ->select('tbl_survey_mapping.*', 'tbl_survey_details.*', 'tbl_survey_mapping.created_at  as mappingDate')
                                    ->get();
        }
        else
        {
            $surveyData = MapSurvey::select('tbl_survey_mapping.*')
                                    ->where('tbl_survey_mapping.user_id', auth()->user()->id)
                                    ->where('tbl_survey_mapping.created_at', '>=', $date)
                                    ->where('tbl_survey_mapping.survey_status','incomplete')
                                    ->join('tbl_survey_details', 'tbl_survey_mapping.survey_id', '=', 'tbl_survey_details.survey_id')
                                    ->select('tbl_survey_mapping.*', 'tbl_survey_details.*', 'tbl_survey_mapping.created_at  as mappingDate')
                                    ->get();
        }
       
        return view('landingPage', ['surveyData' => $surveyData,'filter'=>$filter]);
    }  


    public function specialties($id)
    {
        $specialties = Specialty::select('id','name')
                                    ->where('pid',$id)
                                    ->get();
        return view('doctor_profile.specialties',compact('specialties'));
    }

    public function cities($id)
    {
        $cities = City::select('city_id','city_name')
                                    ->where('state_id',$id)
                                    ->get();
        return view('doctor_profile.cities',compact('cities'));
    }

    public function uploadfiles($files)
    {
        $filenames = array();
        foreach($files as $directory => $file) {
            $destinationPath = public_path().'/'.$directory.'/';   
            $unique_name = date('Ymd') . "_" . time() . "_" . rand(1, 999);
            $filenames[$directory] = $unique_name . "_" . $file->getClientOriginalName();
            $file->move($destinationPath, $filenames[$directory]);
        }
        return $filenames;
    }

    public function create_array_of_files(Request $request)
    {
        $files=[];
        if($request->hasFile('pan_copy'))
        {
            $files['pan_copies'] = $request->file('pan_copy');
        }

        if($request->hasFile('cancelled_cheque'))
        {
            $files['cancelled_cheques'] = $request->file('cancelled_cheque');
        }

        if($request->hasFile('visiting_card'))
        {
            $files['visiting_cards'] = $request->file('visiting_card');
        }

        if($request->hasFile('gst_invoice'))
        {
            $files['gst_invoices'] = $request->file('gst_invoice');
        }

        if($request->hasFile('optional_doc'))
        {
            $files['optional_docs'] = $request->file('optional_doc');
        }
        return $files;
    }

    public function addProfile(Request $request)
    {   
        
        $files = [];$fdata=[];
        $post = $request->all();
        $this->validator($post, $fdata, $request)->validate();

        $files = $this->create_array_of_files($request);

        $filenames = $this->uploadfiles($files);

        $profile = User::create($request->all());
        $profile->profession = Profession::where('id',$request->get('profession'))->value('name');
        $profile->specialty = Specialty::where('id',$request->get('specialty'))->value('name');
        $profile->state = State::where('state_id',$request->get('state'))->value('state_name');
        $profile->pan_copy = $filenames['pan_copies'];
        $profile->cancelled_cheque = $filenames['cancelled_cheques'];
        $profile->visiting_card = $filenames['visiting_cards'];
        $profile->registration_complete = 1;

        if ($profile->id) {
            $profile->token = $this->encodeId($profile->id);
            $profile->save();
        }
        return redirect('/profileForm');
    }

    public function updateProfile(Request $request, $token)
    {
        $id = $this->decodeId($token);
        $editProfile = User::findOrFail($id);

        if($request->get('download') =='true')
        {
            $data = $request->all();
            $data['mobile'] = User::where('id',auth()->user()->id)->value('mobile');
            $data['profession'] = Profession::where('id',$data['profession'])->value('name');
            $data['specialty'] = Specialty::where('id',$data['specialty'])->value('name');
            $data['state'] = State::where('state_id',$data['state'])->value('state_name');
            $data['city'] = City::where('city_id',$data['city'])->value('city_name');
            $pdf = PDF::loadView('printprofileform',['data' => $data]);
            return $pdf->download('ProfileFormPrint.pdf');  
        }

        if ($request->method() == "PUT") {

            $post = $request->all();
            $fdata=[];
            $updateProfile = User::find($id);

            if($updateProfile->pan_copy == null) 
            { 
                $fdata['pan_copy'] = 'required|mimes:jpeg,png,jpg,pdf|max:5000';
            }
            else
            {
                $fdata['pan_copy'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
            }       
            if($updateProfile->cancelled_cheque == null) 
            { 
                $fdata['cancelled_cheque'] = 'required|mimes:jpeg,png,jpg,pdf|max:5000';
            }
            else
            {
                $fdata['cancelled_cheque'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
            }
            if($updateProfile->visiting_card == null) 
            { 
                $fdata['visiting_card'] = 'required|mimes:jpeg,png,jpg,pdf|max:5000';
            }
            else
            {
                $fdata['visiting_card'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
            }
            if($updateProfile->gst_invoice == null)
            { 
                // $fdata['gst_invoice'] = 'nullable|mimes:jpeg,png,jpg,pdf|max:5000';
            }
            else
            {
                $fdata['gst_invoice'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
            }
            if($updateProfile->optional_doc == null)
            { 
                $fdata['optional_doc'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
            }
            else
            {
                $fdata['optional_doc'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
            }

            $this->validator($post, $fdata, $request)->validate();

            $files = $this->create_array_of_files($request);
            $filenames = $this->uploadfiles($files);
        
            foreach($files as $key => $value)
            {
               if($key == 'pan_copies')
                { 
                    $post['pan_copy'] = $filenames['pan_copies']; 
                    if($updateProfile->pan_copy!=null && file_exists(public_path().'/'.$key.'/'.$updateProfile->pan_copy))
                    {
                        unlink(public_path().'/'.$key.'/'.$updateProfile->pan_copy); 
                    }
                }
               if($key == 'cancelled_cheques')
                { 
                    $post['cancelled_cheque'] = $filenames['cancelled_cheques'];
                    if($updateProfile->cancelled_cheque!=null && file_exists(public_path().'/'.$key.'/'.$updateProfile->cancelled_cheque)) 
                    {
                        unlink(public_path().'/'.$key.'/'.$updateProfile->cancelled_cheque); 
                    }
                }
               if($key == 'visiting_cards')
                {
                    $post['visiting_card'] = $filenames['visiting_cards'];
                    if($updateProfile->visiting_card!=null && file_exists(public_path().'/'.$key.'/'.$updateProfile->visiting_card))
                    {
                        unlink(public_path().'/'.$key.'/'.$updateProfile->visiting_card); 
                    }
                }
               if($key == 'gst_invoices')
                {
                    $post['gst_invoice'] = $filenames['gst_invoices'];
                    if($updateProfile->gst_invoice!=null && file_exists(public_path().'/'.$key.'/'.$updateProfile->gst_invoice))
                    {
                        unlink(public_path().'/'.$key.'/'.$updateProfile->gst_invoice);
                    }
                }
               if($key == 'optional_docs')
                {
                    $post['optional_doc'] = $filenames['optional_docs'];
                    if($updateProfile->optional_doc!=null && file_exists(public_path().'/'.$key.'/'.$updateProfile->optional_doc))
                    {
                        unlink(public_path().'/'.$key.'/'.$updateProfile->optional_doc);
                    }
                }
            }

            $post['specialty'] = Specialty::where('id',$post['specialty'])->value('name');
            $post['profession'] = Profession::where('id',$post['profession'])->value('name');
            $post['state'] = State::where('state_id',$post['state'])->value('state_name');
            $updateProfile->update($post);
            $updateProfile->registration_complete = 1;
            $updateProfile->save();
            return redirect('/landingPage');
        }

        if ($id == $editProfile->id) {

            $editProfile->profession = Profession::where('name',$editProfile->profession)->value('id');
            $editProfile->specialty = Specialty::where('name',$editProfile->specialty)
                                                ->where('pid',$editProfile->profession)
                                                ->value('id');
            $editProfile->state = State::where('state_name',$editProfile->state)->value('state_id');
            $states = State::all()->pluck('state_name', 'state_id');
            $professions = Profession::all()->pluck('name','id');
            return view('doctor_profile.profileForm', ['editProfile' => $editProfile,
                                                    'states' => $states,
                                                    'professions'=>$professions]);
        } else {
            return redirect('/profileForm');
        }
    }
    
    public function changePassword(Request $request) {
        $post = $request->all();
        $user = User::find(auth()->user()->id);
        
        if($post['change_pass'] != "" && $post['confirm_pass'] != "")
            $user->password = $post['password'] = Hash::make($post['change_pass']);;

        $user->ask_password = 0;
        $user->save();                        

        return response()->json(['status' => true]);
    }
}