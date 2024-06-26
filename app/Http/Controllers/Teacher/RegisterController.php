<?php

namespace App\Http\Controllers\Teacher;

use App\Models\OTP;
use App\Models\State;
use GuzzleHttp\Client;
use App\Models\Teacher;
use App\Models\Timezone;
use Carbon\CarbonTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\passwordsUpdate;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
  public function registerForm()
  {

    $countries = DB::table('countries')->select('id', 'name')->get();
    if (Auth::guard('teacher')->check()) {
      return redirect('teacher/home');
    }
    return view('teacher.register', compact('countries'));
  }

  public function getCityTimezone(Request $request)
  {
    $state = State::where('country_id', $request->id)->get();
    $timeZone = Timezone::where('country_id', $request->id)->get();
    $newState = '';
    $newZone = '<option disabled selected>Choose timezone</option>';

    foreach ($state as $on) {
      $newState .= "<option value='" . $on->id . "'>" . $on->name . "</option>";
    }

    foreach ($timeZone as $item) {
      $newTz = new CarbonTimeZone($item->name);
      $selectTz = $newTz->toOffsetName();
      $newZone .= "<option value='" . $item->name . "'>" . $item->name . ' (' . $selectTz . ")</option>";
    }


    return response()->json([
      "status"    => '1',
      "msg"       => [$newState, $newZone]
    ]);
  }

  public function getTimeDifference(Request $request)
  {

    $datetime1 = Carbon::now($request->id);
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

  public function registerTeacher(Request $request)
  {
//      return $request;
    try {
      if (!$this->verify_reCAPTCHA($request->input('g-recaptcha-response'))) {
        return redirect()->back()->withErrors(['Invalid reCAPTCHA, Try Again']);
      }
      $request->validate([
        'first_name' => 'required',
        'last_name' => 'required',
        'user_name' => 'required',
        'email' => 'required|email|unique:users|unique:teachers',
        'password' => 'min:6',
        'phone' => 'required|unique:students|unique:users|unique:teachers|unique:otp,phone_number',
        'age' => 'required',
        'gender' => 'required',
        'country' => 'required',
        'city' => 'required',
        'timezone' => 'required',
      ]);

      $inputs = [];

      $inputs['first_name'] = $request->first_name;
      $inputs['last_name'] = $request->last_name;
      $inputs['user_name'] = $request->user_name;
      $inputs['email'] = $request->email;
      $inputs['password'] = $request->password;
      $inputs['phone'] = $request->phone;
      $inputs['phone'] = $request->countryCode . $request->phone;
      $inputs['age'] = $request->age;
      $inputs['age'] = $request->age;
      $inputs['gender'] = $request->gender;
      $inputs['status'] = 'Incomplete';
      $inputs['country'] = $request->country;
      $inputs['city'] = $request->city;
      $inputs['timezone'] = $request->timezone;
      $inputs['timezone_diff'] = $request->timezone_diff;
      $inputs['image'] = "https://ui-avatars.com/api/?name=" . $request->first_name . "+" . $request->last_name . "&background=random&rounded=true&bold=true&uppercase=true";

      $teacher = Teacher::create($inputs);

      passwordsUpdate::updateOrCreate(
        [
          'user_id'     => $teacher->id,
          'user_type'     => '2'
        ],
        ['password'          => $request['password']]
      );

      $this->sendCode($request->countryCode . $request->phone, $teacher->id, $teacher->first_name);
      $dataSender = "New Teacher registeration\n\nName: *$teacher->first_name* ";

      $this->whatsappSender([system_details()->group_id], $dataSender);
      Auth::guard('teacher')->login($teacher);

      return redirect(route('teacher.verify'));
    } catch (\Exception $th) {
      DB::rollBack();
      throw $th;
      return redirect()->back()->withErrors(['error' => $th->getMessage()])->withInput();
    }
  }

  public function verificationForm()
  {
    return view('teacher.verification');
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

  public function verifyPhoneNumber(Request $request)
  {
    $code = $request->code;
    $user_id = Auth::guard('teacher')->user()->id;
    $user = OTP::where([['user_id', $user_id], ['user_type', '2']])->first();

    if ($user->updated_at->addMinutes(5) < Carbon::now(system_tz())) {  //
      $this->sendCode($user->phone_number, $user->user_id, 'again', false);
      return redirect()->back()->withErrors(['error' => 'OTP Expired, A New Code Has Been Sent'])->withInput();
    } else if ($user->code != $code) {
      return redirect()->back()->withErrors(['error' => 'Wrong Verification Code'])->withInput();
    }
    Teacher::where('id', $user_id)->first()->update(['status' => 'Unconfirmed']);
    OTP::destroy($user->id);

    return redirect(route('teacher.home'));
  }

  public function changePhoneNumber(Request $request)
  {

    $phoneNumbers = Teacher::pluck('phone')->toArray();
    $phone_number = $request->code . $request->phone;

    if (in_array($phone_number, $phoneNumbers)) {
      return response()->json([
        'status' => 2,
        'msg' => "Phone number already exists",
      ]);
    }

    $user = Auth::guard('teacher')->user();
    Teacher::where('id', $user->id)->update(['phone' =>  $request->code . $request->phone]);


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
