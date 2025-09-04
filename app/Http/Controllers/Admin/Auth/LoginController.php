<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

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
//    protected $redirectTo = RouteServiceProvider::HOME;
    protected $redirectTo = 'admin/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(){
//        echo 'here';exit;
        $this->middleware('guest:admin')->except('logout');
    }

    public function showLoginForm() {
        return view('admin.auth.login');
    }

    public function logout(Request $request) {
        
//        dd($this->guard());
        $this->guard()->logout();

//        $request->session()->invalidate();

        return redirect('/admin/login');
    }
    
    protected function guard() {
        return Auth::guard('admin');
    }
    
    protected function authenticated(Request $request, $user) {
        if(Auth::guard('admin')->user()->user_prefix == "coordinator"){
            return redirect('coordinator/dashboard');
        }
        return redirect('admin/dashboard');
    }
}
