<?php

namespace App\Http\Controllers\API\Student;

use App\Models\Country;
use App\Models\Student;
use App\Models\NewRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\ApiBaseController;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class AuthController extends ApiBaseController
{
    public function __construct()
    {
        $this->middleware('auth:student-api', ['except' => ['login', 'register']]);
    }


    public function me()
    {
        $user = Auth::guard('student-api')->user();
        $data = array('user' => $user);
        return $this->sendResponse($data, 200);
    }

    public function login(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'user_name' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);
        if ($validation->fails()) {
            return response()->json($validation->errors(), 422);
        }

        $credentials = $request->only('user_name', 'password');

        try {
            if (!$token = Auth::guard('student-api')->attempt($credentials)) {
                return $data = $this->sendResponse('Login credentials are invalid.', 400);
                // return response()->json([
                // 	'success' => false,
                // 	'message' => 'Login credentials are invalid.',
                // ], 400);
            }
            $user = Auth::guard('student-api')->user();
        } catch (JWTException $e) {
            // return $credentials;
            return $data = $this->sendResponse('Could not create token.', 500);
            // return response()->json([
            //     	'success' => false,
            //     	'message' => 'Could not create token.',
            //     ], 500);
        }
        //Token created, return with success response and jwt token
        // $user['country'] = full_address($user['city'], $user['country']);
        $user['country'] = Country::select('name')->find($user['country'])->name;
        $user['privacy'] = route('student.privacy');
        $data =  $this->respondWithToken($token, $user);
        return $this->sendResponse($data, 200);
    }



    public function register(Request $request)
    {
        $request->validate([
            "first_name" => "required|string|max:255",
            "last_name" => "required|string|max:255",
            "country" => "required",
            "phone" => "required",
            'email' => 'required|email',
        ]);
        $inputs = $request->only(["first_name","last_name","country","phone","email"]);
        $newUser = NewRequest::create($inputs);

        if ($newUser) {

            return response()->json([
                'msg' => 'Submitted successfully, We are currently processing your information.',
                'status' => 1
            ]);
        } else {
            return response()->json([
                'msg' => 'Something is wrong, please try again later',
                'status' => 0
            ]);
        }
    }
    public function logout()
    {
        Auth::guard('student-api')->logout();
        // Auth::logout();
        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }

    public function refresh()
    {
        return response()->json([
            'user' => Auth::user(),
            'authorisation' => [
                'token' => Auth::refresh(),
                'type' => 'bearer',
            ]
        ]);
    }
}
