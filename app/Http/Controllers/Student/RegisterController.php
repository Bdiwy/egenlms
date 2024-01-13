<?php

namespace App\Http\Controllers\Student;

use Carbon\Carbon;
use App\Models\OTP;
use GuzzleHttp\Client;
use App\Models\Country;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Models\passwordsUpdate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function registerform()
    {
        if (Auth::guard('student')->check()) {
            return redirect('student/home');
        }

        return view('student.register');
    }

    public function register(Request $request)
    {
        if (!$this->verify_reCAPTCHA($request->input('g-recaptcha-response'))) {
            return redirect()->back()->withErrors(['Invalid reCAPTCHA, Try Again']);
        }
        try {
            DB::beginTransaction();
            $request->validate([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required|email|unique:students|unique:users|unique:teachers',
                'password' => 'min:6',
                'phone' => 'required|unique:students|unique:users|unique:teachers|unique:otp,phone_number',
            ]);

            $phoneNumbers = Student::pluck('phone')->toArray();
            if (in_array($request->countryCode . $request->phone, $phoneNumbers)) {
                return redirect()->back()->withErrors(['phone' => 'Phone number already exists'])->withInput();
            }

            $country = Country::where('phone_code', $request->countryCode)->first();

            $inputs = $request->only(["first_name", "last_name", "email", "password"]);
            $inputs['user_name'] = $request->email;
            $phone = $request->countryCode . $request->phone;
            $inputs['phone'] = $phone;
            $inputs['status'] = 'Incomplete';
            $inputs['country'] = $country->id;
            $inputs['city'] = '10';
            $inputs['timezone'] = 'Asia/Kolkata';
            $inputs['timezone_diff'] = '-2';
            $inputs['group_id'] = 'default';


            $inputs['image'] = "https://ui-avatars.com/api/?name=" . $request->first_name . "+" . $request->last_name . "&background=random&rounded=true&bold=true&uppercase=true";


            $newUser = Student::create($inputs);

            passwordsUpdate::updateOrCreate(
                [
                    'user_id'     => $newUser->id,
                    'user_type'     => '1'
                ],
                ['password'          => $request['password']]
            );

            $this->sendCode($request->countryCode . $request->phone, $newUser->id, $newUser->first_name);

            // session()->flash('success', 'Account Created Successfully');

            Auth::guard('student')->login($newUser);
            DB::commit();
            return redirect(route('student.verify'));
        } catch (\Exception $th) {
            DB::rollBack();
            throw $th;
            return redirect()->back()->withErrors(['error' => $th->getMessage()])->withInput();
        }
    }

    public function verificationForm()
    {
        return view('student.verification');
    }

    public function resendCode()
    {
        $user = Auth::guard('student')->user();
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
                'user_type' => 1, // 1 for student
            ],
            [
                'phone_number' => $phone_number,
                'code' => $otp
            ]
        );
        $message = "Assalam Alaikum *$user_firstName*\nYour Verification Code is _*$otp*_ valid for 5 minutes.\n\n$company_name support team";
        return $this->sendPrivate("send-message", "POST", [$phone_number . "@c.us"], $message);
    }

    public function verifyPhoneNumber(Request $request)
    {
        $code = $request->code;
        $user_id = Auth::guard('student')->user()->id;
        $user = OTP::where([['user_id', $user_id], ['user_type', '1']])->first();

        if ($user->updated_at->addMinutes(5) < Carbon::now(system_tz())) {  // 
            $this->sendCode($user->phone_number, $user->user_id, 'again', false);
            return redirect()->back()->withErrors(['error' => 'OTP Expired, A New Code Has Been Sent'])->withInput();
        } else if ($user->code != $code) {
            return redirect()->back()->withErrors(['error' => 'Wrong Verification Code'])->withInput();
        }
        Student::where('id', $user_id)->first()->update(['status' => 'Active']);
        OTP::destroy($user->id);

        return redirect(route('student.home'));
    }

    public function changePhoneNumber(Request $request)
    {

        $phoneNumbers = Student::pluck('phone')->toArray();
        $phone_number = $request->code . $request->phone;

        if (in_array($phone_number, $phoneNumbers)) {
            return response()->json([
                'status' => 2,
                'msg' => "Phone number already exists",
            ]);
        }

        $user = Auth::guard('student')->user();
        Student::where('id', $user->id)->update(['phone' =>  $request->code . $request->phone]);

        $response = $this->sendCode($phone_number, $user->id, $user->first_name);

        if ($response == true) {
            return response()->json([
                'status' => 1,
                'msg' => "Phone Number Changed Successfully",
            ]);
        }

        return response()->json([
            'status' => $response,
            'msg' => "Failed To Change Number",
        ]);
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
}
