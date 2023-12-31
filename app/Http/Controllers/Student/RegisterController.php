<?php

namespace App\Http\Controllers\Student;

use App\Models\OTP;
use App\Models\Country;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Models\passwordsUpdate;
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

    public function verificationform(Request $request)
    {
        if (!Auth::guard('student')->check() || !$request->phone_number) {
            return redirect('student/home');
        }

        return view('student.verification');
    }

    public function register(Request $request)
    {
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

        $this->sendCode($request->phone, $request->countryCode, $newUser->id);

        // session()->flash('success', 'Account Created Successfully');
        // Auth::guard('student')->login($newUser);


        return redirect(route('student.verify'))
            ->with(["phone" => $inputs["phone"], "countryCode" => $request->countryCode]);
    }

    private function sendCode($phone_number, $countryCode, $user_id)
    {
        $otps = OTP::pluck('code')->toArray();
        do {
            $otp = str_pad(mt_rand(1, 999999), 6, '0');
        } while (in_array($otp, $otps));

        OTP::create(
            [
                'user_id' => $user_id,
                'phone_number' => $countryCode . $phone_number,
                'code' => $otp
            ]
        );
    }

    public function verifyPhoneNumber(Request $request)
    {
        $phone_number = $request->phone_number;

        if (true) {
            return redirect(route('student.home'));
        } else {
            return redirect()->back()->withErrors(['error' => 'Wrong Verification Code'])->withInput();
        }
    }
}
