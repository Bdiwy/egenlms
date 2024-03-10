<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Mail\ResetPassword;
use App\Models\PasswordReset;
use App\Models\passwordsUpdate;
use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Validator;

class LoginController extends Controller
{

    public function index()
    {
        if (Auth::check()) {
            return redirect('management/home');
        } else {
            return view('management.login');
        }
    }

    public function login(Request $request)
    {
        if (!$this->verify_reCAPTCHA($request->input('g-recaptcha-response'))) {
            return redirect()->back()->with('danger', 'Invalid reCAPTCHA, Try Again')->withInput();
        }
        if (Auth::attempt(['username' => $request->email, 'password' => $request->password], $request->remember)) {
            Auth::guard('teacher')->logout();
            Auth::guard('student')->logout();
            return redirect()->intended();
            // return redirect(url()->previous());
        }
        session()->flash('danger', "Incorrect username or password");
        return back()->withInput();
    }

    private function verify_reCAPTCHA($token)
    {
        // Your reCAPTCHA secret key
        $secretKey = reCAPTCHA_secret_key();

        // Make a request to the reCAPTCHA verification API
        $client = new Client();
        $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
            'form_params' => [
                'secret' => $secretKey,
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

    public function logout(Request $request)
    {
        auth()->user()->update(['remember_token' => null]);
        Auth::logout();
        return redirect()->route('management.login');
    }

    public function forgotPasswordForm(Request $request)
    {
        if (Auth::check()) {
            return redirect('management/home');
        } else {
            return view('management.views.password-reset.forgot_password');
        }
    }

    public function forgotPassword(Request $request)
    {
        if (!$request->has(['email'])) {
            return redirect(route('management.login'));
        }

        $request->validate([
            'email' => 'required|string',
        ]);

        if (!$this->verify_reCAPTCHA($request->input('g-recaptcha-response'))) {
            return redirect()->back()->with('danger', 'Invalid reCAPTCHA, Try Again');
        }

        $email = $request->email;

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('danger', 'Invalid Email, Try Again')->withInput();
        } else {
            $user = User::select('name')->where('email', $email)->first();
            if (is_null($user)) { // check if user exists with this email
                return redirect()->back()->with('danger', 'No user found with this email');
            }
            // generate token for email

            do {
                $token = Str::random(60);
            } while (PasswordReset::where('token', $token)->exists());

            $link = route("management.updatePasswordForm") . "?token=" . $token;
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
                'name' => $user->name,
                'link' => $link,
            ];

            Mail::to($email)->queue(new ResetPassword($emailData));
            return view('management.views.password-reset.reset_msg', compact('email'));
        }
    }

    public function updatePasswordForm(Request $request)
    {
        if (!$request->has(['token'])) {
            return redirect(route('management.login'))->with('danger', 'Invalid Token');
        }

        $token = $request->token;
        $resetRequest = PasswordReset::select('updated_at')->where('token', $token)->first();
        if (is_null($resetRequest)) {
            return redirect(route('management.forgotPassword'))->with('danger', 'Invalid Token');
        }
        if ($resetRequest->updated_at->addMinutes(5) < Carbon::now(system_tz())) {  // validate token for 5 mins
            return redirect(route('management.forgotPassword'))->with('danger', 'Outdated Token, Try Again');
        }
        return view('management.views.password-reset.update_password', compact('token'));
    }

    public function updatePassword(Request $request)
    {
        if (!$request->has(['token'])) {
            return redirect(route('management.login'))->with('danger', 'Invalid Token');
        }

        $token = $request->token;
        $resetRequest = PasswordReset::select('id', 'updated_at', 'email')->where('token', $token)->first();
        if (is_null($resetRequest)) {
            return redirect(route('management.forgotPassword'))->with('danger', 'Invalid Token');
        }
        if ($resetRequest->updated_at->addMinutes(5) < Carbon::now(system_tz())) {  // validate token for 5 mins
            return redirect(route('management.forgotPassword'))->with('danger', 'Outdated Token, Try Again');
        }
        $user = User::where('email', $resetRequest->email)->first(); // Execute the query and retrieve the result

        if (is_null($user)) {
            return redirect(route('management.login'))->with('danger', 'User not found, password reset failed');
        }

        $validator = Validator::make($request->all(), [
            'password' => 'required|min:6',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return redirect()->back()->with('danger', 'Password must be at least 6 characters')->withInput();
        }

        $resetRequest->forceDelete();
        $newPassword = $request->password;

        // Update the password for the teacher
        $user->update([
            'password' => $newPassword,
        ]);

        // Update the password in passwordsUpdate table, if not found create it
        passwordsUpdate::updateOrCreate(
            [
                'user_id' => $user->id,
                'user_type' => '3'
            ],
            ['password' => $newPassword]
        );

        return redirect(route('management.login'))->with('success', 'Password Updated Successfully');
    }

}
