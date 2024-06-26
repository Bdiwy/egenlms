<?php

namespace App\Http\Controllers\Student;

use Carbon\Carbon;
use App\Models\OTP;
use App\Models\City;
use App\Models\State;
use GuzzleHttp\Client;
use App\Models\Country;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Timezone;
use Illuminate\Http\Request;
use App\Models\passwordsUpdate;
use Torann\GeoIP\Facades\GeoIP;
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

            if (!is_null(Teacher::where('phone', $request->countryCode . $request->phone)->first())) {
                session()->flash("danger", "Number Already In Use");
                return redirect()->back()->withInput();
            }

            if (Student::where('phone', $request->countryCode . $request->phone)->exists() or OTP::where('phone_number', $request->countryCode . $request->phone)->exists()) {
                return redirect()->back()->withErrors(['phone' => 'Phone number already exists'])->withInput();
            }

            $country = Country::select('id')->where('phone_code', $request->countryCode)->first();
            $ip = $request->ip();
            $location = GeoIP::getLocation($ip);
            $ip_country = Country::select('id')->where('iso2', $location['iso_code'])->first();
            if ($ip_country->id == $country->id) {
                $timezone = $location['timezone'];
            } else {
                $timezone = Timezone::where('country_id', $country->id)->first()->name;
            }

            $inputs                     = $request->only(["first_name", "last_name", "email", "password"]);
            $phone                      = $request->countryCode . $request->phone;
            $city                       = City::where('name', $location['city'])->first();

            $inputs['user_name']        = $phone;
            $inputs['phone']            = $phone;
            $inputs['status']           = 'Incomplete';
            $inputs['country']          = $country->id;
            $inputs['city']             = $city ? $city->id : 24183;
            $inputs['timezone']         = $timezone;
            $inputs['timezone_diff']    = $this->getTimeDifference($timezone);
            $inputs['group_id']         = 'default';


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
            $dataSender = "New Student registeration\n\nName: *$newUser->first_name* ";
            $this->whatsappSender([system_details()->group_id], $dataSender);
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


    private function getTimeDifference($timezone)
    {

        $datetime1 = Carbon::now($timezone);
        $datetime2 = Carbon::now(system_tz());

        // Calculate timezone offsets
        $offset1 = $datetime1->offset / 3600; // Convert seconds to hours
        $offset2 = $datetime2->offset / 3600; // Convert seconds to hours

        // Calculate the difference in hours, considering the timezone offsets
        $diff = ($datetime1->timestamp - $datetime2->timestamp) / 3600;

        // Add the timezone offsets to the difference
        $diff += ($offset1 - $offset2);

        // Output the difference
        return $diff;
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
        return $this->whatsappSender($phone_number . "@c.us", $message, 'high', true);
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
        Student::where('id', $user_id)->first()->update(['status' => 'Trial']);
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
}
