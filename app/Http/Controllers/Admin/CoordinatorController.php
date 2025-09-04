<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Coordinator;
use DataTables;
use Illuminate\Support\Facades\Hash;
use App\NewUser;
use App\User;


class CoordinatorController extends Controller{


    public function manageCoordinators() {
        return view('admin.manage_coordinators.CoordinatorList');
    }

    public function validator(array $data, Request $request) {

        $array = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:tbl_coordinators',
            'password' => 'required|string',
        ];

        if ($request->method() == "PUT") {
            $array['email'] = ['required', 'string', 'email', 'max:255'];
            $array['password'] = 'string|min:8';
            $array['name'] = 'required';
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'name' => 'Name',
            'password' => 'Password',
            'email' => 'Email'
        );
        return $validator->setAttributeNames($attributeNames);
      
    }

    public function addCoordinator(Request $request) {
        if ($request->method() == "POST") {
            $post = $request->all();

            $this->validator($post, $request)->validate();
            $post['password'] = Hash::make($post['password']);
            $data = Coordinator::create($post);

            if ($data->id) {
                $data->token = $this->encodeId($data->id);
                $data->save();
            }
            $this->showFlashMessage('success', 'Coordinator');
            return redirect('admin/manageCoordinators');
        }
        return view('admin.manage_coordinators.addUpdateCoordinator');
    }

    public function updateCoordinator(Request $request, $token) {

        $id = $this->decodeId($token);
        $editCoordinator = Coordinator::findOrFail($id);
        if ($request->method() == "PUT") {
            $post = $request->all();

            if ($request->password)
                $post['password'] = Hash::make($request->password);
            $this->validator($post, $request)->validate();
            $updateCoordinator = Coordinator::find($id);
            $updateCoordinator->update($post);

            $this->showFlashMessage('info', 'Coordinator');

            return redirect('admin/manageCoordinators');
        }
        if ($id == $editCoordinator->id) {
            return view('admin.manage_coordinators.addUpdateCoordinator', ['editCoordinator' => $editCoordinator]);
        } else {
            return redirect('admin/manageCoordinators');
        }
        
    }

    public function deleteCoordinator($token) {
        $id = $this->decodeId($token);
        $deleteCoordinator = Coordinator::destroy($id);

        $this->showFlashMessage('error', 'Coordinator');
        return redirect('admin/manageCoordinators');
    }

    public function newDoctors(Request $request)
    {
        if($request->method()=="POST"){
           $newusers = NewUser::find($request->id);
           foreach($newusers as $newuser)
           {
                $user = User::create($newuser->toArray());
                $newuser->delete();
                $user->cid = auth()->user()->id;
                $user->save();
           }
        }
        return view('admin/newdoctors');
    }

    public function getNewDoctors(Request $request){
        
        $newusers_list = NewUser::select('id','name','email','mobile')->get();
        $data['data']= [];
        
        foreach($newusers_list->toArray() as $newuser)
        {
            $data['data'][] = array_values($newuser);
        }
        return $data;
    }

    public function coordinatorDataTableData(Request $request) {

        $coordinator_list = Coordinator::select(['token', 'id', 'name', 'email']);
        return DataTables::of($coordinator_list)
                        ->addColumn('action', function ($coordinator_list) {
                            $edit = '<a href="/admin/updateCoordinator/' . $coordinator_list->token . '"><button type="button" class="btn btn-sm btn-success btn-out-dotted">Edit</button></a>';
                            $delete = '<form method="POST" action="/admin/deleteCoordinator/' . $coordinator_list->token . '" accept-charset="UTF-8" class="delete" style="display:inline">
                            ' . csrf_field() . '
                            <input name="_method" value="DELETE" type="hidden">
                            <button type="button" class="btn btn-danger btn-sm admin_delete_alert" title="Delete ">Delete</button>
                        </form>';

                            $return = $edit . ' ' . $delete;
                            return $return;
                        })
                        ->make(true);
    }

    public function deleteCoordinatorMapping($token)
    {   
        $id = $this->decodeId($token);
        $mapsurveycoordinator = \App\MapSurveyCoordinator::find($id);
        $mapsurveycoordinator->delete();
        return redirect('admin/maplistcoordinators');

    }

    public function maplistcoordinator()
    {
        $surveys = \App\SurveyDetails::all(['survey_id','survey_name']);
        return view('admin.maplistcoordinator',compact('surveys'));        
    }

    public function coordinatorsMapListDataTable(Request $request)
    {
        $coordinator_mplist = \App\MapSurveyCoordinator::select(['survey_id', 'cid','tbl_survey_coordinators.token']);
        return DataTables::of($coordinator_mplist)
                        ->filter(function($query) use ($request){
                            if($request->get('survey_id')!=""){
                                $query->whereRaw('tbl_survey_coordinators.survey_id = ' . intval($request->get('survey_id')));
                            }

                            if($request->has('keyword') != ""){
                                $query->join('tbl_admin', function($join)use($request) {
                                    $join->on('tbl_admin.id', '=', 'tbl_survey_coordinators.cid')
                                    ->whereRaw('(name like ? or email like ?)', 
                                    ["%{$request->get('keyword')}%","%{$request->get('keyword')}%"]);
                                });
                            }
                        })
                        ->editColumn('survey_id',function($coordinator){
                            return $coordinator->getSurvey->survey_name;
                        })
                        ->addColumn('name',function($coordinator){
                            return $coordinator->getUser->name;
                        })
                        ->addColumn('email',function($coordinator){
                           return $coordinator->getUser->email;
                        })
                        ->addColumn('mobile',function($coordinator){
                            return $coordinator->getUser->mobile;
                        })
                        ->addColumn('action',function($mapcoordinator){
                            return '<form method="POST" action="/admin/deleteCoordinatorMapping/' . $mapcoordinator->token . '" accept-charset="UTF-8" class="delete" style="display:inline">
                            ' . csrf_field() . '
                                <input name="_method" value="DELETE" type="hidden">
                                <button type="button" class="btn btn-danger btn-sm admin_delete_alert" title="Delete ">Delete</button>
                            </form>';
                        })
                        ->make(true);
    }
        
    

}