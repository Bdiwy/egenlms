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
        if (Auth::guard('teacher')->check()) {
            return redirect('teacher/home');
        } else {
            return view('teacher.login');
        }
    }

    public function login(Request $request)
    {
        if (Auth::guard('teacher')->attempt(['user_name' => $request->email, 'password' => $request->password])) {
            if (Auth::guard('teacher')->user()->status == 'Active') {

                return redirect(url()->previous());
            } else {
                session()->flash('danger', 'You account is <b>' . Auth::guard('teacher')->user()->status . "</b> Please contact us");
                return redirect()->back();
            }
        }
        Auth::logout();
        Auth::guard('student')->logout();
        session()->flash('danger', "Username or password incorrect");
        return back();
    }

    public function logout(Request $request)
    {
        Auth::guard('teacher')->logout();

        return redirect(route('teacher.login'));
    }
}
