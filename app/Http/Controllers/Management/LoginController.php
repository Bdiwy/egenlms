<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    public function index()
    {
        if (Auth::check()) {
            return redirect('management/home');
        }else{
            return view('management.login');
        }
    }

    public function login(Request $request)
    {
        if (Auth::attempt(['username'=>$request->email, 'password'=>$request->password])){
            Auth::guard('teacher')->logout();
            Auth::guard('student')->logout();
           return redirect()->intended();
            // return redirect(url()->previous());
        }
        session()->flash('danger',"Incorrect username or password");
        return back()->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        return redirect()->route('management.login');
    }

}
