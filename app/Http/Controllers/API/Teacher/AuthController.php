<?php

namespace App\Http\Controllers\API\Teacher;

use App\Models\Country;
use App\Models\Student;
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
        $this->middleware('auth:teacher-api', ['except' => ['login', 'register']]);
    }


    public function me()
    {
        $user = Auth::guard('teacher-api')->user();
        $data = array('user'=>$user);
        return $this->sendResponse($data , 200);

    }

    public function login(Request $request)
    {
        $validation =Validator::make($request->all(),[
            'user_name' => ['required','string'],
            'password' => ['required','string'],
        ]);
        if ($validation->fails())
        {
            return response()->json($validation->errors(), 422);
        }

        $credentials = $request->only('user_name', 'password');

        try {
            if (! $token = Auth::guard('teacher-api')->attempt($credentials)) {
                return $data = $this->sendResponse('Login credentials are invalid.',400);
            }

            $user = Auth::guard('teacher-api')->user();
        } catch (JWTException $e) {
    	// return $credentials;
        return $data = $this->sendResponse('Could not create token.',500);
        }
        $user['country'] = Country::select('name')->find($user['country'])->name;
        $user['privacy'] = route('teacher.privacy');
 		//Token created, return with success response and jwt token
         $data =  $this->respondWithToken($token,$user);
         return $this->sendResponse($data , 200);
    }



    // public function register(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255|unique:users',
    //         'password' => 'required|string|min:6',
    //     ]);

    //     $user = Student::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'password' => Hash::make($request->password),
    //     ]);

    //     return response()->json([
    //         'message' => 'User created successfully',
    //         'user' => $user
    //     ]);
    // }

    public function logout()
    {
        Auth::guard('teacher-api')->logout();
        // Auth::logout();
        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }

    public function refresh()
    {
        return response()->json([
            'token' => Auth::refresh(),
            'type' => 'bearer',
        ]);
    }
}
