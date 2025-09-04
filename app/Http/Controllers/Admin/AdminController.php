<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Admin;
use DataTables;
use Illuminate\Support\Facades\Hash;
use DB;

class AdminController extends Controller {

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
    public function manageAdminUsers() {
        return view('admin.manage_admin.adminList');
    }

    public function validator(array $data, Request $request) {

        if ($request->method() == "PUT") {
            $array['email'] = 'required|string|email|max:255|unique:tbl_admin,email,'.$data['id'];
            $array['name'] = 'required';
            $array['user_prefix'] = 'required';
        }
        else{
            $array = [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:tbl_admin',
                'password' => 'required|string',
                'user_prefix' => 'required',
            ];
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'name' => 'Name',
            'password' => 'Password',
            'email' => 'Email',
            'user_prefix' => 'User Type'
        );
        return $validator->setAttributeNames($attributeNames);
    }

    public function addAdmin(Request $request) {
        if ($request->method() == "POST") {
            $post = $request->all();

            $this->validator($post, $request)->validate();
            $post['password'] = Hash::make($post['password']);
            $data = Admin::create($post);

            if ($data->id) {
                $data->token = $this->encodeId($data->id);
                $data->save();
            }
            $this->showFlashMessage('success', 'Admin');
            return redirect('admin/manageAdminUsers');
        }
        return view('admin.manage_admin.addUpdateAdmin');
    }

    public function updateAdmin(Request $request, $token) {
  
        $id = $this->decodeId($token);
   
        $editAdmin = Admin::findOrFail($id);
        if ($request->method() == "PUT") {
            $post = $request->all();
            $post['id'] = $id;

            if ($request->password != "")
                $post['password'] = Hash::make($request->password);
            else
                unset($post['password']);
            $this->validator($post, $request)->validate();
            // dd($post);
            $updateAdmin = Admin::find($id);
            $updateAdmin->update($post);

            $this->showFlashMessage('info', 'Admin');
            return redirect('admin/manageAdminUsers');
        }
        if ($id == $editAdmin->id) {
            return view('admin.manage_admin.addUpdateAdmin', ['editAdmin' => $editAdmin]);
        } else {
            return redirect('admin/manageAdminUsers');
        }
    }

    public function deleteAdmin($token) {

        $id = $this->decodeId($token);

        $deleteAdmin = Admin::destroy($id);
        $this->showFlashMessage('error', 'Admin');
        return redirect('admin/manageAdminUsers');
    }

    public function dataTableData(Request $request) {

        $admin_list = Admin::select(['token', 'id', 'name', 'email','user_prefix']);

        return DataTables::of($admin_list)
                        ->filter(function ($query) use ($request) {
                            if ($request->get('user_type')!="") {
                                $query->whereRaw('(tbl_admin.user_prefix like ?)',["%{$request->get('user_type')}%"]);      
                            }
                            if ($request->has('keyword') != "") {
                                $query->whereRaw('(user_prefix like ? or name like ? or email like ?)', [
                                "%{$request->get('keyword')}%","%{$request->get('keyword')}%",
                                "%{$request->get('keyword')}%"]);      
                            }
                        })
                        ->addColumn('action', function ($admin_list) {
                            $edit = '<a href="/admin/updateAdmin/' . $admin_list->token . '"><button type="button" class="btn btn-sm btn-success btn-out-dotted">Edit</button></a>';
                            $delete = '<form method="POST" action="/admin/deleteAdmin/' . $admin_list->token . '" accept-charset="UTF-8" class="delete" style="display:inline">
                            ' . csrf_field() . '
                            <input name="_method" value="DELETE" type="hidden">
                            <button type="button" class="btn btn-danger btn-sm admin_delete_alert" title="Delete ">Delete</button>
                        </form>';

                            $return = $edit . ' ' . $delete;
                            return $return;
                        })
                        ->make(true);
    }

}
