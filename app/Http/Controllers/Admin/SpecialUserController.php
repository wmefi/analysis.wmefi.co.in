<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\User;
use DataTables;
use Illuminate\Support\Facades\Hash;


class SpecialUserController extends Controller {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
//        $this->middleware('auth');
    }

    public function validator(array $data, Request $request) {

        if ($request->method() == "PUT") {
            $array['email'] = 'string|email|max:255|unique:tbl_special_doctors,email,'.$data['id'];
            $array['name'] = 'required|string|max:255';
            $array['mobile'] = 'required|unique:tbl_special_doctors,mobile,'.$data['id'];
        }
        else{
            $array = [
                'name' => 'required|string|max:255',
                'email' => 'string|nullable|email|max:255|unique:tbl_special_doctors,email',
                'mobile' => 'required|unique:tbl_special_doctors,mobile',
            ];
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'name' => 'Name',
            'email' => 'Email',
            'mobile' => 'Mobile'
        );
        return $validator->setAttributeNames($attributeNames);
    }

    public function listSpecialUsers()
    {
        return view('admin.manage_special_users.list');
    }
    
    public function addSpecialDoctor(Request $request)
    {   
        if ($request->method() == "POST") {
            $post = $request->all();

            $this->validator($post, $request)->validate();
            $data = \App\SpecialDoctor::create($post);

            if ($data->id) {
                $data->token = $this->encodeId($data->id);
                $data->save();
            }
            $this->showFlashMessage('success', 'SpecialDoctor');
            return redirect('admin/addSpecialDoctor');
        }
        return view('admin.manage_special_users.addUpdateSpecialDoctor');
    }

    public function updateSpecialDoctor(Request $request, $token) {
  
        $id = $this->decodeId($token);
        $post = $request->all();
       
        $editUser = \App\SpecialDoctor::findOrFail($id);
        if ($request->method() == "PUT") {
            $post = $request->all();
            
            $post['id'] = $id;
            $this->validator($post, $request)->validate();
        
            $editUser = \App\SpecialDoctor::find($id);
            $editUser->update($post);

            $this->showFlashMessage('info', 'SpecialDoctor');
            return redirect('admin/manageSpecialDoctors');
        }
       
        if ($id == $editUser->id) {
            return view('admin.manage_special_users.addUpdateSpecialDoctor', ['editUser' => $editUser]);
        } else {
            return redirect('admin/manageSpecialDoctors');
        }
    }

    public function deleteSpecialDoctor($token) {

        $id = $this->decodeId($token);

        \App\SpecialDoctor::destroy($id);
        $this->showFlashMessage('error', 'SpecialDoctor');
        return redirect('admin/manageSpecialDoctors');
    }

    public function dataTableData(Request $request)
    {
        $userlist = \App\SpecialDoctor::select(['id','token', 'name', 'email', 'mobile']);
        return DataTables::of($userlist)
                        ->addColumn('action', function ($userlist) {
                            $edit = '<a href="/admin/updateSpecialDoctor/' . $userlist->token . '"><button type="button" class="btn btn-sm btn-success btn-out-dotted">Edit</button></a>';
                            $delete = '<form method="POST" action="/admin/deleteSpecialDoctor/' . $userlist->token . '" accept-charset="UTF-8" class="delete" style="display:inline">
                            ' . csrf_field() . '
                            <input name="_method" value="DELETE" type="hidden">
                            <button type="button" class="btn btn-danger btn-sm user_delete_alert" title="Delete ">Delete</button>
                        </form>';

                            $return = $edit . ' ' . $delete;
                            return $return;
                        })
                        ->make(true);
    }

}