<?php

namespace App\Http\Controllers\API;

use Exception;
use App\Models\City;
use App\Models\Country;
use App\Models\Student;
use App\Models\fmcToken;
use App\Models\Timezone;
use App\Rules\UserExists;
use App\Models\NewRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use libphonenumber\PhoneNumberUtil;
use Illuminate\Support\Facades\Auth;
use libphonenumber\NumberParseException;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\ApiBaseController;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class AuthController extends ApiBaseController
{

    public function login(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'mobile' => ['required', 'string'],
        ]);

        if ($validation->fails()) {
            return $this->sendResponse([
                "message" => "mobile is required"
            ], 422);
        }
        $validation = Validator::make($request->all(), [
            'password' => ['required', 'string'],
        ]);

        if ($validation->fails()) {
            return $this->sendResponse([
                "message" => "password is required"
            ], 422);
        }

        $data = $request->only('mobile', 'password');
        $credentials = ['phone' => $data['mobile'], 'password' => $data['password']];
        $user = null;

        try {
            if ($token = Auth::guard('student-api')->attempt($credentials)) {
                $user = Auth::guard('student-api')->user();

                $city = City::find($user->city)->name;
                if ($user->status == "Active" or $user->status == "Trial") {
                    $data = [
                        "id" => $user->id,
                        "username" => $user->user_name,
                        "name" => "$user->first_name $user->last_name",
                        "email" => $user->email,
                        "mobile" => "$user->phone",
                        "city" => $city,
                        "user_type" => 1,
                        "country" => $user->counrty_object->name,
                        "timezone" => $user->timezone,
                        "total_hours" => $user->total_hour,
                        "age" => $user->age,
                        "image" => $user->image,
                        "status" => $user->status,
                        "token" => $token
                    ];
                } else {
                    $data = [
                        "message" => "Account $user->status",
                    ];
                }
            } else if ($token = Auth::guard('teacher-api')->attempt($credentials)) {
                $user = Auth::guard('teacher-api')->user();
                $city = City::find($user->city)->name;
                if ($user->status == "Active") {
                    $data = [
                        "id" => $user->id,
                        "username" => $user->user_name,
                        "name" => $user->first_name . " " . $user->last_name,
                        "email" => $user->email,
                        "mobile" => "$user->phone",
                        "age" => $user->age,
                        "city" => $city,
                        "user_type" => 2,
                        "image" => $user->image,
                        "timezone" => $user->timezone,
                        "country" => $user->counrty_object->name,
                        "status" => $user->status,
                        "token" => $token
                    ];
                } else {
                    $data = [
                        "message" => "Teacher $user->status",
                    ];
                }
            } else if ($token = Auth::guard('management-api')->attempt($credentials)) {
                $user = Auth::guard('management-api')->user();
                $name = explode(' ', $user->name);
                if ($user->status == "Active") {
                    $data = [
                        "id" => $user->id,
                        "username" => "$user->username",
                        "name" => "$name[0]" . " " . "$name[1]" ?? "",
                        "email" => $user->email,
                        "mobile" => "$user->phone",
                        "user_type" => 0,
                        "image" => $user->image,
                        "status" => $user->status,
                        "token" => $token
                    ];
                } else {
                    $data = [
                        "message" => "Teacher $user->status",
                    ];
                }
            }
            if (is_null($user) or $user->status == "Temporarily") {
                return $this->sendResponse([
                    "message" => "Phone number or password is incorrect. Please verify your information and try again."
                ], 401);
            } else {
                return $this->sendResponse($data);
            }
        } catch (JWTException $e) {
            return $this->sendResponse(['message' => 'Could not create token.'], 500);
        }
    }

    public function logout(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'user_type' => ['required', 'numeric', 'min:0', 'max:2'], // 0=>admin | 1=>student | 2=>teacher
            'token' => ['required', 'string'],
        ]);

        if ($validation->fails()) {
            return $this->sendResponse(["message" => "user type and token are required"], 400);
        }

        $token = $request->token;

        // Find records with the token in the tokens array
        $record = fmcToken::whereJsonContains('token', $token)
            ->first();

        if (!is_null($record)) {
            $tokensArray = json_decode($record->token, true);

            // Remove the specified token from the array
            if (($key = array_search($token, $tokensArray)) !== false) {
                unset($tokensArray[$key]);

                // Re-index the array to maintain proper indexing
                $tokensArray = array_values($tokensArray);

                // Update the tokens array in the database
                fmcToken::where('id', $record->id)
                    ->update(['token' => json_encode($tokensArray)]);
            }
        }

        switch ($request->user_type) {
            case 0:
                Auth::guard('management-api')->logout();
                break;
            case 1:
                Auth::guard('student-api')->logout();
                break;
            case 2:
                Auth::guard('teacher-api')->logout();
                break;
            default:
                return $this->sendResponse(["message" => "Undefined User Type"], 401);
        }

        return $this->sendResponse([
            'message' => 'Successfully logged out',
        ]);
    }

    public function refresh(Request $request)
    {
        switch ($request->guard) {
            case 0:
                $guard = "management-api";
                break;
            case 1:
                $guard = "student-api";
                break;
            case 2:
                $guard = "teacher-api";
                break;
            default:
                $guard = "student-api";
        }
        return $this->sendResponse([
            'token' => Auth::guard($guard)->refresh(),
            'type' => 'bearer',
        ]);
    }

    public function register(Request $request)
    {
        $validation = Validator::make($request->all(), [
            "first_name" => "required|string|max:255",
            "last_name" => "required|string|max:255",
            "timezone" => "required|string",
            "country" => "required|string",
            'email' => 'required|email|unique:students|unique:users|unique:teachers',
            'phone' => 'required|unique:students|unique:users|unique:teachers|unique:otp,phone_number',
        ]);

        if ($validation->fails()) {
            return $this->sendResponse([
                "message" => $validation->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $timezone = Timezone::where('name', $request->timezone)->first();
            if (is_null($timezone)) {
                return $this->sendResponse([
                    "message" => 'Invalid Timezone'
                ], 422);
            }

            $country = Country::where('name', $request->country)->first();

            $phoneUtil = PhoneNumberUtil::getInstance();

            $phone_data = $phoneUtil->parse($request->phone, $country->iso2);
            $phone = substr($phoneUtil->format($phone_data, \libphonenumber\PhoneNumberFormat::E164), 1);

            $phoneNumbers = NewRequest::pluck('phone')->toArray();

            if (in_array($phone, $phoneNumbers)) {
                return $this->sendResponse([
                    "message" => 'Phone number already exists, please wait for verification to complete'
                ], 409);
            }

            $inputs = $request->only(["first_name", "last_name", "email", "age", "phone"]);


            NewRequest::create($inputs);

            DB::commit();

            return $this->sendResponse([
                "message" => "Account Created Successfully. Verification Still Needed!"
            ]);
        } catch (NumberParseException $e) {
            DB::rollBack();

            return $this->sendResponse([
                "message" => 'Invalid Phone Number With Selected Country'
            ], 207);
        } catch (Exception $e) {
            DB::rollBack();

            return $this->sendResponse([
                "message" => "Something Went Wrong, Try Again Later",
                // "message" => $e->getTraceAsString(),
            ], 500);
        }
    }

    public function deleteAccount(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'token' => ['required', 'string'],
            'guard' => ['required', 'string'],
        ]);

        if ($validation->fails()) {
            return $this->sendResponse([
                "message" => $validation->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();
            if ($request->guard == "management-api") {
            } else {
                Auth::guard($request->guard)->user()->update(["status" => "Temporarily"]);
            }

            $token = $request->token;

            // Find records with the token in the tokens array
            $record = fmcToken::whereJsonContains('token', $token)
                ->first();

            if (!is_null($record)) {
                $tokensArray = json_decode($record->token, true);

                // Remove the specified token from the array
                if (($key = array_search($token, $tokensArray)) !== false) {
                    unset($tokensArray[$key]);

                    // Re-index the array to maintain proper indexing
                    $tokensArray = array_values($tokensArray);

                    // Update the tokens array in the database
                    fmcToken::where('id', $record->id)
                        ->update(['token' => json_encode($tokensArray)]);
                }
            }


            DB::commit();
            return $this->sendResponse(["message" => "Successfully Deleted Your Account"]);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->sendResponse(["message" => $e->getMessage()], 500);
        }
    }

    public function saveToken(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'user_id' => ['required', 'numeric', new UserExists],
            'user_type' => 'required|numeric|in:0,1,2',
            'token' => 'required|string',
        ]);

        if ($validation->fails()) {
            return $this->sendResponse([
                "message" => "Something went wrong, try again later",
                "errors" => $validation->errors()
            ], 422);
        }

        try {

            $id = $request->user_id;
            $user_tokens = fmcToken::where([["user_id", $id], ["user_type", $request->user_type]])->first();

            if (is_null($user_tokens)) {
                $data = fmcToken::create([
                    "user_id" => $id,
                    "user_type" => $request->user_type,
                    "token" => json_encode([$request->token])
                ]);
            } else {
                $tokens = json_decode($user_tokens->token);
                $tokens[] = $request->token;
                $data = fmcToken::updateOrCreate(
                    [
                        "user_id" => $id,
                        "user_type" => $request->user_type
                    ],
                    [
                        "token" => json_encode($tokens)
                    ]
                );
            }

            if ($data) {
                return $this->sendResponse([
                    'message' => 'Successfully added',
                    'status' => 1
                ]);
            } else {
                return $this->sendResponse([
                    'message' => 'Error try again later',
                    'status' => 0
                ], 500);
            }
        } catch (Exception $e) {
            return $this->sendResponse([
                'message' => 'Error try again later',
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'status' => 0
            ], 500);
        }
    }
}
