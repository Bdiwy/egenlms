<?php

namespace App\Http\Controllers\Student;

use App\Models\OTP;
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
        try {
            DB::beginTransaction();
            $request->validate([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required|email|unique:students|unique:users|unique:teachers',
                'password' => 'min:6',
                'phone' => 'required|unique:students|unique:users|unique:teachers',
            ]);

            $country = Country::where('phone_code', $request->countryCode)->first();

            $inputs = $request->only(["first_name", "last_name", "email", "password", "phone"]);
            $inputs['user_name'] = $request->email;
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
        return $this->sendCode($user->phone, $user->id, $user->first_name);
        return response()->json([
            'status' => 1,
            'msg' => "Success"
        ]);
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
                'phone_number' => $phone_number,
            ],
            [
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
        $user = OTP::where('user_id', $user_id)->first();

        if ($user->updated_at->addMinutes(5) < now()) {
            $this->sendCode($user->phone_number, $user->user_id, 'again');
            return redirect()->back()->withErrors(['error' => 'OTP Expired, A New Code Has Been Sent'])->withInput();
        } else if ($user->code != $code) {
            return redirect()->back()->withErrors(['error' => 'Wrong Verification Code'])->withInput();
        }
        Student::where('id', $user_id)->first()->update(['status' => 'Active']);
        OTP::where('user_id', $user_id)->delete();
        return redirect(route('student.home'));
    }
}
