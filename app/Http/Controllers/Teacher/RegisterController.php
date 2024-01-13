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
    if (!$this->verify_reCAPTCHA($request->input('g-recaptcha-response'))) {
      return redirect()->back()->withErrors(['Invalid reCAPTCHA, Try Again']);
    }
    $request->validate([
      'first_name' => 'required',
      'last_name' => 'required',
      'user_name' => 'required',
      'email' => 'required|email|unique:users|unique:teachers',
      'password' => 'min:6',
      'phone' => 'required',
      'age' => 'required',
      'gender' => 'required',
      'country' => 'required',
      'city' => 'required',
      'timezone' => 'required',
    ]);

    // try {
    $teacher = new Teacher();
    $teacher->first_name = $request->input('first_name');
    $teacher->last_name = $request->input('last_name');
    $teacher->user_name = $request->input('user_name');
    $teacher->email = $request->input('email');
    $teacher->password = bcrypt($request->input('password'));
    $teacher->phone = $request->input('phone');
    $teacher->age = $request->input('age');
    $teacher->gender = $request->input('gender');
    $teacher->status = 'Uncomplete';
    $teacher->country = $request->input('country');
    $teacher->city = $request->input('city');
    $teacher->timezone = $request->input('timezone');
    $teacher->timezone_diff = $request->input('timezone_diff');
    $teacher->save();
    $this->sendCode($request->countryCode . $request->phone, $teacher->id, $teacher->first_name);
    // dd($request);
    $message = 'Account created successfully!';
    return redirect()->route('teacher.registerTeacher')->with('message', $message);
    //     } catch (\Exception $e) {
    //         $message = 'Failed to create account.';
    //         return redirect()->route('teacher.registerTeacher')->with('message', $message);
    //     }
  }

  public function resendCodeTeacher()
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
        'phone_number' => $phone_number,
        'user_type' => '2'
      ],
      [
        'code' => $otp
      ]
    );

    $message = "Assalam Alaikum *$user_firstName*\nYour Verification Code is _*$otp*_ valid for 5 minutes.\n\n$company_name support team";
    return $this->sendPrivate("send-message", "POST", [$phone_number . "@c.us"], $message);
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
