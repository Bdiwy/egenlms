<?php

namespace App\Http\Controllers\Teacher;

use Carbon\Carbon;
use App\Models\OTP;
use GuzzleHttp\Client;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Models\passwordsUpdate;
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
        if (Auth::guard('teacher')->check()) {
            return redirect('teacher/home');
        } else {
            return view('teacher.login');
        }
    }

    public function forgotPassword(Request $request)
    {
        if (Auth::guard('teacher')->check()) {
            return redirect('teacher/home');
        } else {
            return view('teacher.views.forgot_password');
        }
    }

    public function updatePassword(Request $request)
    {
        return $request;
        if (!$this->verify_reCAPTCHA($request->input('g-recaptcha-response'))) {
            return redirect()->back()->with('danger', 'Invalid reCAPTCHA, Try Again');
        }

        $request->validate([
            'credential' => 'required|string'
        ]);

        $credential = $request->credential;

        if (!$this->isValidEmailOrPhoneNumber($credential)) {
            return redirect()->back()->with('danger', 'Invalid Email or Phone Number, Try Again');
        } else {
            $user = Teacher::where('phone', $credential)->orWhere('alt_phone', $credential)->first();
            if (is_null($user)) {
                return redirect()->back()->with('danger', 'No user found with this phone number');
            }
            $this->sendCode($credential, $user->id, $user->first_name);
            return view('teacher.views.update_password');
        }

        return $request;
    }

    public function resendCode()
    {
        $user = Auth::guard('teacher')->user();
        $otp_user = OTP::where('user_id', $user->id)->first();
        if ($otp_user->updated_at->addMinutes(2) > Carbon::now(system_tz())) {
            return response()->json([
                'status' => 2,
                'msg' => "Please wait 2 minutes before resending code"
            ]);
        }
        $response = $this->sendCode($user->phone, $user->id, $user->first_name);
        if ($response == true) {
            return response()->json([
                'status' => 1,
                'msg' => "Code Has Been Resent Successfully"
            ]);
        } elseif ($response == "404") {
            return response()->json([
                'status' => 404,
                'msg' => "Error 404"
            ]);
        } else {
            return response()->json([
                'status' => 500,
                'msg' => 'Internal Server Error or Connection Error'
            ]);
        }
    }

    private function sendCode($phone_number, $user_id, $user_firstName)
    {
        $otps = OTP::pluck('code')->toArray();
        do {
            $otp = str_pad(mt_rand(1, 999999), 6, '0');
        } while (in_array($otp, $otps));

        $company_name = system_details()->company_name;

        OTP::updateOrCreate(
            [
                'user_id' => $user_id,
                'user_type' => '2'
            ],
            [
                'phone_number' => $phone_number,
                'code' => $otp
            ]
        );

        $message = "Assalam Alaikum *$user_firstName*\nYour Verification Code is _*$otp*_ valid for 5 minutes.\n\n$company_name support team";
        return $this->whatsappSender($phone_number . "@c.us", $message, 'high', true);
    }

    public function verifyCode($user_id, $code, $password)
    {
        $user = OTP::where([['user_id', $user_id], ['user_type', '2']])->first();

        if ($user->updated_at->addMinutes(5) < Carbon::now(system_tz())) {  // 
            $this->sendCode($user->phone_number, $user_id, 'again', false);
            return redirect()->back()->withErrors(['error' => 'OTP Expired, A New Code Has Been Sent'])->withInput();
        } else if ($user->code != $code) {
            return redirect()->back()->withErrors(['error' => 'Wrong Verification Code'])->withInput();
        }
        passwordsUpdate::updateOrCreate(
            [
                'user_id'     => $user_id,
                'user_type'     => '2'
            ],
            ['password'          => $password]
        );
        OTP::destroy($user->id);

        return redirect(route('teacher.login'))->with('success', 'Password Updated Successfully');
    }

    function isValidEmailOrPhoneNumber($input)
    {
        // Check if it is a valid phone number (simple example)
        $phoneRegex = '/^\+?[0-9]{1,4}[-. ]?\(?[0-9]+\)?[-. ]?[0-9]+[-. ]?[0-9]+$/';
        if (preg_match($phoneRegex, $input)) {
            return true;
        }

        // If not a valid email or phone number
        return false;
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

    public function logout(Request $request)
    {
        Auth::guard('teacher')->logout();

        return redirect(route('teacher.login'));
    }
}
