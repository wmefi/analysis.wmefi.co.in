<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Excel;
use App\User;
use Mail;
use App\Mail\SendMail;
use Session;

class EmailController extends Controller {

    public function __construct() {
//        $this->middleware('auth');
    }

    public function importUsersView() {
        return view('mails.importUser');
    }

    public function importAndSendMail(Request $request) {
        if ($request->method() == "POST") {
            $this->validate($request, [
                'import_file' => 'required|mimes:xls,xlsx'
            ]);
            $post = $request->except('import_file');

//        dd($request->all());
            if ($request->hasFile('import_file')) {

                $array = Excel::toArray(new \App\Imports\UsersImport, $request->file('import_file'))[0];

                $data = array_splice($array, 0, 1);

                if (count($array)) {
                    foreach ($array as $value) {
                        $row = array_combine($data[0], $value);
                        $arr = ['name' => $row['name'], 'email' => $row['email'], 'mobile' => $row['mobile']];
//                        $user = User::firstOrCreate(['mobile' => $row['mobile']], $arr);
//                        $user->token = $this->encodeId($user->id);
//                        $user->save();
                        Mail::to(['email' => $row['email']])->send(new SendMail($arr));
                    }
                }
            }

            Session::flash('success', 'messages sent successfully..');
            return redirect('admin/sendEmail');
        }
    }

}
