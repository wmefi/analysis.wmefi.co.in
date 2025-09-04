<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\User;
use App\Country;
use App\State;
use App\City;
use App\Profession;
use App\Specialty;
use DataTables;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade as PDF;

class UserController extends Controller {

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
    public function validator(array $data, $array2 = '', Request $request) {

        if ($request->method() == "POST") {
            $array = [
                'name' => 'required|string|max:255',
//                'mobile' => 'required|regex:/^\d{10}$/|unique:tbl_users',
//                'pan_no' => 'required',               
                'email' => 'required|string|email|max:255|unique:tbl_users',
//                'address' => 'required',
//                'profession' => 'required',
//                'specialty' => 'required',
//                'state' => 'required',
//                'city' => 'required',
//                'pincode' => 'required|numeric',
//                'name_in_bank' => 'required',
//                'gst' => 'required',
//                'bank_name' => 'required|string|max:255',
//                'account_no' => 'required',
//                'branch' => 'required|string|max:255',
//                'ifsc_code' => 'required|string|max:255',
                'pan_copy' => 'max:5000|mimes:jpeg,png,jpg,pdf',
                'cancelled_cheque' => 'max:5000|mimes:jpeg,png,jpg,pdf',
                'visiting_card' => 'max:5000|mimes:jpeg,png,jpg,pdf',
//                'password' => 'required',
            ];

            $validator = Validator::make($data, $array);
        } else {
            $array = [
                'name' => 'required|string|max:255',
//                'mobile' => 'required|regex:/^\d{10}$/',
//                'pan_no' => 'required',                
                'email' => 'required|string|email|max:255',
//                'address' => 'required',
//                'profession' => 'required',
//                'specialty' => 'required',
//                'state' => 'required',
//                'city' => 'required',
//                'pincode' => 'required|numeric',
//                'name_in_bank' => 'required',
//                'gst' => 'required',
//                'bank_name' => 'required|string|max:255',
//                'account_no' => 'required',
//                'branch' => 'required|string|max:255',
//                'ifsc_code' => 'required|string|max:255'
            ];
            $validator = Validator::make($data, array_merge($array, $array2));
        }
        $attributeNames = array(
            'name' => 'Name',
//            'mobile' => 'Mobile',
//            'pan_no' => 'PAN No',           
            'email' => 'Email',
//            'specialty' => 'Specialty',
//            'address' => 'Address',
//            'state' => 'State',
//            'city' => 'City',
//            'pincode' => 'Pincode',
//            'name_in_bank' => 'Name in Bank',
//            'bank_name' => 'Bank name',
//            'account_no' => 'Account no',
//            'branch' => 'Branch',
//            'gst' => 'GST',
//            'ifsc_code' => 'IFSC_Code',
//            'pan_copy' => 'Pan Copy',
//            'cancelled_cheque' => 'Cancelled Cheque',
//            'visiting_card' => 'Visiting Card',
//            'password' => 'Password',
        );

        return $validator->setAttributeNames($attributeNames);
    }

    public function specialties($id) {

        $specialties = Specialty::select('id', 'name')
                ->where('pid', $id)
                ->get();

        return view('admin.manage_users.specialties', compact('specialties'));
    }

    public function cities($id) {
        $cities = City::select('city_id', 'city_name')
                ->where('state_id', $id)
                ->get();
        return view('admin.manage_users.cities', compact('cities'));
    }

    public function manageDoctors() {
        return view('admin.manage_users.userList');
    }

    public function uploadfiles($files) {
        $filenames = array();
        foreach ($files as $directory => $file) {
            $destinationPath = public_path() . '/' . $directory . '/';
            $unique_name = date('Ymd') . "_" . time() . "_" . rand(1, 999);
            $filenames[$directory] = $unique_name . "_" . $file->getClientOriginalName();
            $file->move($destinationPath, $filenames[$directory]);
        }
        return $filenames;
    }

    public function create_array_of_files(Request $request) {
        $files = [];
        if ($request->hasFile('pan_copy')) {
            $files['pan_copies'] = $request->file('pan_copy');
        }

        if ($request->hasFile('cancelled_cheque')) {
            $files['cancelled_cheques'] = $request->file('cancelled_cheque');
        }

        if ($request->hasFile('visiting_card')) {
            $files['visiting_cards'] = $request->file('visiting_card');
        }
        return $files;
    }

    public function addDoctor(Request $request) {
        if ($request->method() == "POST") {
            $files = [];
            $fdata = [];
            $post = $request->all();
            $this->validator($post, $fdata, $request)->validate();
            if (!empty($post['password'])) {
                $post['password'] = Hash::make($post['password']);
            } else {
                unset($post['password']);
            }
            $files = $this->create_array_of_files($request);

            $filenames = $this->uploadfiles($files);
            $profile = User::create($post);
            $profile->profession = Profession::where('id', $request->get('profession'))->value('name');
            $profile->specialty = Specialty::where('id', $request->get('specialty'))->value('name');
            $profile->state = State::where('state_id', $request->get('state'))->value('state_name');
            if ($profile->pan_copy != null) {
                $profile->pan_copy = $filenames['pan_copies'];
            }
            if ($profile->cancelled_cheque != null) {
                $profile->cancelled_cheque = $filenames['cancelled_cheques'];
            }
            if ($profile->visiting_card != null) {
                $profile->visiting_card = $filenames['visiting_cards'];
            }
            if ($profile->id) {
                $profile->token = $this->encodeId($profile->id);
                $profile->save();
            }
            $this->showFlashMessage('success', 'Doctor');
            return redirect('admin/manageDoctors');
        }
        $professions = Profession::all()->pluck('name', 'id');
        $states = State::all()->pluck('state_name', 'state_id');
        return view('admin.manage_users.addUpdateUser', compact('professions', 'states'));
    }

    public function updateDoctor(Request $request, $token) {
        $id = $this->decodeId($token);
        $editProfile = User::findOrFail($id);

        if ($request->method() == "PUT") {

            $post = $request->all();
            $fdata = [];
            $updateProfile = User::find($id);

//            if ($updateProfile->pan_copy == null) {
//                $fdata['pan_copy'] = 'required|mimes:jpeg,png,jpg,pdf|max:5000';
//            } else {
//                $fdata['pan_copy'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
//            }
//            if ($updateProfile->cancelled_cheque == null) {
//                $fdata['cancelled_cheque'] = 'required|mimes:jpeg,png,jpg,pdf|max:5000';
//            } else {
//                $fdata['cancelled_cheque'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
//            }
//            if ($updateProfile->visiting_card == null) {
//                $fdata['visiting_card'] = 'required|mimes:jpeg,png,jpg,pdf|max:5000';
//            } else {
//                $fdata['visiting_card'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
//            }
            if ($updateProfile->pan_copy != null) {
                $fdata['pan_copy'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
            }
            if ($updateProfile->cancelled_cheque != null) {
                $fdata['cancelled_cheque'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
            }
            if ($updateProfile->visiting_card != null) {
                $fdata['visiting_card'] = 'mimes:jpeg,png,jpg,pdf|max:5000';
            }

//            if ($post['mobile'] != null) {
//                $fdata['mobile'] = Rule::unique('tbl_users')->ignore($editProfile->id);
//            }
            if ($post['email'] != null) {
                $fdata['email'] = Rule::unique('tbl_users')->ignore($editProfile->id);
            }


            $this->validator($post, $fdata, $request)->validate();
            if (!empty($post['password'])) {
                $post['password'] = Hash::make($post['password']);
            } else {
                unset($post['password']);
            }

            $files = $this->create_array_of_files($request);
            $filenames = $this->uploadfiles($files);

            foreach ($files as $key => $value) {
                if ($key == 'pan_copies') {
                    $post['pan_copy'] = $filenames['pan_copies'];
                    if ($updateProfile->pan_copy != null && file_exists(public_path() . '/' . $key . '/' . $updateProfile->pan_copy)) {
                        unlink(public_path() . '/' . $key . '/' . $updateProfile->pan_copy);
                    }
                }
                if ($key == 'cancelled_cheques') {
                    $post['cancelled_cheque'] = $filenames['cancelled_cheques'];
                    if ($updateProfile->cancelled_cheque != null && file_exists(public_path() . '/' . $key . '/' . $updateProfile->cancelled_cheque)) {
                        unlink(public_path() . '/' . $key . '/' . $updateProfile->cancelled_cheque);
                    }
                }
                if ($key == 'visiting_cards') {
                    $post['visiting_card'] = $filenames['visiting_cards'];
                    if ($updateProfile->visiting_card != null && file_exists(public_path() . '/' . $key . '/' . $updateProfile->visiting_card)) {
                        unlink(public_path() . '/' . $key . '/' . $updateProfile->visiting_card);
                    }
                }
            }

            $post['profession'] = Profession::where('id', $post['profession'])->value('name');
            $post['specialty'] = Specialty::where('id', $post['specialty'])->value('name');
            $post['state'] = State::where('state_id', $post['state'])->value('state_name');
            $updateProfile->update($post);

            $updateProfile->save();
            $this->showFlashMessage('info', 'Doctor');
            return redirect('admin/manageDoctors');
        }

        if ($id == $editProfile->id) {

            $editProfile->profession = Profession::where('name', $editProfile->profession)->value('id');
            $editProfile->specialty = Specialty::where('name', $editProfile->specialty)
                    ->where('pid', $editProfile->profession)
                    ->value('id');
            $editProfile->state = State::where('state_name', $editProfile->state)->value('state_id');
            $states = State::all()->pluck('state_name', 'state_id');
            $professions = Profession::all()->pluck('name', 'id');
            return view('admin.manage_users.addUpdateUser', ['editProfile' => $editProfile, 'states' => $states,
                'professions' => $professions]);
        } else {
            return redirect('admin/manageDoctors');
        }
    }

    public function deleteDoctor($token) {
        $id = $this->decodeId($token);
        $deleteUser = User::destroy($id);
        $this->showFlashMessage('error', 'Doctor');
        return redirect('admin/manageDoctors');
    }

    public function dataTableData(Request $request) {

        $userlist = User::select(['token', 'id', 'name', 'email', 'mobile']);
        return DataTables::of($userlist)
                        ->addColumn('action', function ($userlist) {
                            $edit = '<a href="/admin/updateDoctor/' . $userlist->token . '"><button type="button" class="btn btn-sm btn-success btn-out-dotted">Edit</button></a>';
                            $delete = '<form method="POST" action="/admin/deleteDoctor/' . $userlist->token . '" accept-charset="UTF-8" class="delete" style="display:inline">
                            ' . csrf_field() . '
                            <input name="_method" value="DELETE" type="hidden">
                            <button type="button" class="btn btn-danger btn-sm user_delete_alert" title="Delete ">Delete</button>
                        </form>';

                            $profile = '<a href="/admin/downloadProfile/' . $userlist->token . '"><button type="button" class="btn btn-sm btn-out-dotted btn-info"><i class="icofont icofont-download-alt"></i> Profile</button></a>';
                            $return = $edit . ' ' . $delete . ' ' . $profile;
                            return $return;
                        })
                        ->make(true);
    }
    
    public function downloadProfile($token) {
        
        $id = $this->decodeId($token);
           
        $data = User::find($id);
        
        if($id != null)
        {            
            if (is_numeric($data['state'])){
                $data['state'] = State::where('state_id',$data['state'])->value('state_name');
            }
            $data['city'] = City::where('city_id',$data['city'])->value('city_name');
            $pdf = PDF::loadView('admin.manage_users.printprofileform',['data' => $data]);
            return $pdf->download('ProfilePrint_'. $data->name . '_' . $data->mobile .'.pdf');
        }
        
        return redirect('admin/manageDoctors');        
    }

}
