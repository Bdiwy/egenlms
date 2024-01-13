<?php

namespace App\Http\Controllers\Student;

use Session;
use GuzzleHttp\Client;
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
        // if (!$this->verify_reCAPTCHA($request->input('g-recaptcha-response'))) {
        //     return redirect()->back()->with('danger', 'Invalid reCAPTCHA, Try Again');
        // }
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

    private function verify_reCAPTCHA($token)
    {
        // Your reCAPTCHA secret key
        $secretKey = reCAPTCHA_secret_key();

        // Make a request to the reCAPTCHA verification API
        $client = new Client();
        $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
            'form_params' => [
                'secret'   => $secretKey,
                'response' => $token,
            ],
        ]);

        // Decode the API response
        $body = json_decode($response->getBody());

        // Check if the reCAPTCHA verification was successful
        if ($body->success) {
            // The user is not a bot, proceed with your logic
            return true;
        } else {
            // The reCAPTCHA verification failed, handle accordingly
            return false;
        }
    }

    public function logout()
    {
        Auth::guard('student')->logout();

        return redirect(route('student.login'));
    }
}
