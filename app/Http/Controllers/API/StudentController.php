<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
class StudentController extends Controller
{
        public function login(Request $request)
    {
        try {
            $validateTeacher = Validator::make($request->all(),
            [
                'email' => 'required|email',
                'password' => 'required'
            ]);

            if($validateTeacher->fails()){
                return response()->json([
                    'status' => false,
                    'message' => 'validation error',
                    'errors' => $validateTeacher->errors()
                ], 401);
            }

            if(!Auth::attempt($request->only('email', 'password'))){
            // if( ! Auth::attempt(['email'=>$request->email, 'password'=>$request->password])){

                return response()->json([
                    'status' => false,
                    'message' => 'Email & Password does not match with our record.',
                ], 401);
            } else {



            $student = Student::where('email', $request->email)->first();
             $token=$student->createToken("API TOKEN")->plainTextToken;
             Student::where('id',$student->id)->update([
                'api_token' =>$token
            ]);
            $stude=Student::where('email', $request->email)->first();
            $message= 'Student Logged In Successfully';
            return response()->json([
                'status' => true,
                 'api_token' =>$token,
                'message' =>  $message,
                'student' => $stude,

            ], 200);
        }
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 500,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
