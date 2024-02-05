<?php

namespace App\Http\Controllers\Teacher;

use Carbon\Carbon;
use App\Models\OTP;
use GuzzleHttp\Client;
use App\Models\Teacher;
use App\Mail\ResetPassword;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PasswordReset;
use App\Models\passwordsUpdate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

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

        if (!$this->verify_reCAPTCHA($request->input('g-recaptcha-response'))) {
            return redirect()->back()->with('danger', 'Invalid reCAPTCHA, Try Again');
        }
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

    public function forgotPasswordForm(Request $request)
    {
        if (Auth::guard('teacher')->check()) {
            return redirect('teacher/home');
        } else {
            return view('teacher.views.forgot_password');
        }
    }

    public function forgotPassword(Request $request)
    {
        if (!$request->has(['email', 'g-recaptcha-response'])) {
            return redirect(route('teacher.login'));
        }

        $request->validate([
            'email' => 'required|string',
        ]);

        if (!$this->verify_reCAPTCHA($request->input('g-recaptcha-response'))) {
            return redirect()->back()->with('danger', 'Invalid reCAPTCHA, Try Again');
        }

        $email = $request->email;

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('danger', 'Invalid Email, Try Again');
        } else {
            $user = Teacher::select('first_name')->where('email', $email)->first();
            if (is_null($user)) { // check if user exists with this email
                session()->flash('danger', "asdsadsadasds");
                return redirect()->back()->with('danger', 'No user found with this email');
            }
            // generate token for email

            do {
                $token = Str::random(60);
            } while (PasswordReset::where('token', $token)->exists());

            $link = route("teacher.updatePasswordForm") . "?token=" . $token;
            PasswordReset::updateOrCreate(
                [
                    'email' => $email,
                ],
                [
                    'token' => $token
                ]
            );

            // send email
            $emailData = [
                'name' => $user->first_name,
                'link' => $link,
            ];

            Mail::to($email)->queue(new ResetPassword($emailData));

            return view('teacher.views.reset_msg', compact('email'));
        }
    }
    public function updatePasswordForm(Request $request)
    {
        return view('teacher.views.update_password');
    }

    public function updatePassword(Request $request)
    {
        return $request;
    }

    public function logout(Request $request)
    {
        Auth::guard('teacher')->logout();

        return redirect(route('teacher.login'));
    }
}
