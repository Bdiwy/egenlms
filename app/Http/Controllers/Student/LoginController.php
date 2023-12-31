<?php

namespace App\Http\Controllers\Student;

use Session;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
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
        if (Auth::guard('student')->check()) {
            return redirect('student/home');
        }

        return view('student.login');
    }

    

    public function login(Request $request)
    {
        if (Auth::guard('student')->attempt(['user_name' => $request->email, 'password' => $request->password])) {
            if (Auth::guard('student')->user()->status == 'Active') {

                return redirect(url()->previous());
            } else {
                Session::flash('danger', 'You account is <b>' . Auth::guard('student')->user()->status . "</b> Please contact us");
                return redirect()->back();
            }
        }
        Auth::guard('teacher')->logout();
        Auth::logout();
        session()->flash('danger', "Username or password incorrect");
        return back();
    }

    public function logout()
    {
        Auth::guard('student')->logout();

        return redirect(route('student.login'));
    }
}
