<?php

namespace App\Http\Controllers\Teacher;

use Carbon\Carbon;
use App\Models\OTP;
use GuzzleHttp\Client;
use App\Models\Teacher;
use App\Mail\ResetPassword;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PasswordReset;
use App\Models\passwordsUpdate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Validator;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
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

        $recaptchaResponse = $request->input('recaptcha_response');
        $recaptchaResult = $this->verify_reCAPTCHA($recaptchaResponse);
        if (!$recaptchaResult) {
            session()->flash('danger', 'Invalid reCAPTCHA, please try again.');
            return redirect()->back()->withInput();
        }
        if (Auth::guard('teacher')->attempt(['user_name' => $request->email, 'password' => $request->password], $request->remember)) {
            if (Auth::guard('teacher')->user()->status == 'Active') {

                return redirect(url()->previous());
            } else {
                session()->flash('danger', 'Your account is <b>' . Auth::guard('teacher')->user()->status . "</b> Please contact us");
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
        $secretKey = env('RECAPTCHA_SECRET_KEY');
        $client = new \GuzzleHttp\Client();

        try {
            $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
                'form_params' => [
                    'secret' => $secretKey,
                    'response' => $token,
                ],
            ]);

            $body = json_decode($response->getBody()->getContents());

            \Log::info('reCAPTCHA response:', (array) $body);

            if ($body->success && $body->score >= 0.5) {
                return true;
            } else {
                \Log::warning('reCAPTCHA validation failed', [
                    'score' => $body->score,
                    'errors' => $body->{'error-codes'}
                ]);
                return false;
            }
        } catch (\Exception $e) {
            \Log::error('reCAPTCHA request failed: ' . $e->getMessage());
            return false;
        }
    }

    public function logout(Request $request)
    {
        $user = Auth::guard('teacher');
        $user->user()->update(['remember_token' => null]);

        $user->logout();

        return redirect(route('teacher.login'));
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
                return redirect()->back()->with('danger', 'No user found with this email')->withInput();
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
        if (!$request->has(['token'])) {
            return redirect(route('teacher.login'))->with('danger', 'Invalid Token');
        }

        $token = $request->token;
        $resetRequest = PasswordReset::select('updated_at')->where('token', $token)->first();
        if (is_null($resetRequest)) {
            return redirect(route('teacher.forgotPassword'))->with('danger', 'Invalid Token');
        }
        if ($resetRequest->updated_at->addMinutes(5) < \Illuminate\Support\Carbon::now(system_tz())) {  // validate token for 5 mins
            return redirect(route('teacher.forgotPassword'))->with('danger', 'Outdated Token, Try Again');
        }
        return view('teacher.views.update_password', compact('token'));
    }

    public function updatePassword(Request $request)
    {
        if (!$request->has(['token'])) {
            return redirect(route('teacher.login'))->with('danger', 'Invalid Token');
        }

        $token = $request->token;
        $resetRequest = PasswordReset::select('id', 'updated_at', 'email')->where('token', $token)->first();
        if (is_null($resetRequest)) {
            return redirect(route('teacher.forgotPassword'))->with('danger', 'Invalid Token');
        }
        if ($resetRequest->updated_at->addMinutes(5) < \Illuminate\Support\Carbon::now(system_tz())) {  // validate token for 5 mins
            return redirect(route('teacher.forgotPassword'))->with('danger', 'Outdated Token, Try Again');
        }
        $teacher = Teacher::where('email', $resetRequest->email)->first(); // Execute the query and retrieve the result

        if (is_null($teacher)) {
            return redirect(route('teacher.login'))->with('danger', 'Teacher not found, password reset failed');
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
        $teacher->update([
            'password' => $newPassword,
        ]);

        // Update the password in passwordsUpdate table, if not found create it
        passwordsUpdate::updateOrCreate(
            [
                'user_id' => $teacher->id,
                'user_type' => '2'
            ],
            ['password' => $newPassword]
        );

        return redirect(route('teacher.login'))->with('success', 'Password Updated Successfully');
    }
}
