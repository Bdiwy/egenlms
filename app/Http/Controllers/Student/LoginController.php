<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::guard('student')->check())
        {
            return redirect('student/home');
        }

        return view('student.login');
    }
    public function registerform()
    {
        if (Auth::guard('student')->check())
        {
            return redirect('student/home');
        }

        return view('student.register');
    }

    public function login(Request $request)
    {
        if (Auth::guard('student')->attempt(['user_name'=>$request->email, 'password'=>$request->password])){
            if(Auth::guard('student')->user()->status == 'Active'){
                
                return redirect(url()->previous());
            }else{
                Session::flash('danger', 'You account is <b>'.Auth::guard('student')->user()->status."</b> Please contact us");
                return redirect()->back();
            }

        }
        Auth::guard('teacher')->logout();
        Auth::logout();
        session()->flash('danger',"Username or password incorrect");
        return back();
    }

    public function register(Request $request)
    {
        if (Auth::guard('student')->attempt(['user_name'=>$request->email, 'password'=>$request->password])){
            if(Auth::guard('student')->user()->status == 'Active'){
                
                return redirect(url()->previous());
            }else{
                Session::flash('danger', 'You account is <b>'.Auth::guard('student')->user()->status."</b> Please contact us");
                return redirect()->back();
            }

        }
        Auth::guard('teacher')->logout();
        Auth::logout();
        session()->flash('danger',"Username or password incorrect");
        return back();
    }



    public function logout(Request $request)
    {
        Auth::guard('student')->logout();

        return redirect(route('student.login'));
    }

}
