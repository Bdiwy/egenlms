<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::guard('teacher')->check())
        {
            return redirect('teacher/home');
        }else{
            return view('teacher.login');
        }

    }

    public function login(Request $request)
    {
        if (Auth::guard('teacher')->attempt(['email'=>$request->email, 'password'=>$request->password])){
            if(Auth::guard('teacher')->user()->status == 'active'){
                return redirect('teacher/home');
            }else{
                session()->flash('danger', 'You are not allowed');
                return redirect()->back();
            }

        }
        session()->flash('danger',__('dashboard.login_fail'));
        return back();
    }

    public function logout(Request $request)
    {
        Auth::guard('teacher')->logout();

        return redirect(route('teacher.login'));
    }

}
