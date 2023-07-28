<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Api;
use App\Models\Teacher;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use PhpParser\Node\Stmt\Return_;

class TeacherController extends Controller
{

    public function login(Request $request)
    {
        try {
            $validateTeacher = Validator::make($request->all(),
            [
                'email' => 'required',
                'password' => 'required'
            ]);

            if($validateTeacher->fails()){
                return response()->json([
                    'status' => false,
                    'message' => 'validation error',
                    'errors' => $validateTeacher->errors()
                ], 401);
            }

            if(!Auth::guard('teacher')->attempt(['user_name'=>$request->email, 'password'=>$request->password])){

              return response()->json([
                    'status' => false,
                    'message' => 'Email & Password does not match with our record.',
                ], 401);
            } else {
            $teacher = Teacher::where('user_name', $request->email)->first();
            $name= $teacher ->first_name ." ". $teacher ->last_name ;

             $token=$teacher->createToken("API TOKEN")->plainTextToken;
             Teacher::where('id',$teacher->id)->update([
                'api_token' =>$token
            ]);
            $message= 'Teacher Logged In Successfully';
            return response()->json([
                'status' => true,
                'api_token' =>$token,
                'message' =>  $message,
                'data' =>[
                    'name' => $name,
                    'photo'=>$teacher->image,
                  ],
            ], 200);
        }
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 500,
                'message' => $th->getMessage()
            ], 500);
        }
    }
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



    public function homepage(Request $request)
    {
        
        $teachers = Teacher::with('member_courses')->where('api_token', $request->api_token)->first();
        return response()->json([
                 'data' => $teachers = Teacher::with('member_courses')->where('api_token', $request->api_token)->first() 
             ]);

        foreach((array)$teachers->member_courses as $corse)
        {
            $cors =$corse->name;
        }
        $names= $teachers ->first_name ." ". $teachers ->last_name ;
            foreach($teachers->course as $fligh)
            {

            $all=
            [
            'course'=>$cors,
            'name'=> $names ,
            'duration'=>$fligh->duration,
            'time'=>$fligh->time,
            'status'=>$fligh->status,
            'zoom_meeting_link'=>$teachers->zoom_meeting_link
            ];
            }

            return response()->json([
                'data' => $all ,
            ]);

    }

    



///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
public function allCourses(Request $request)
 {
    if( $teachers = Teacher::all()->where('api_token', $request->api_token)->first())
    {
        foreach($teachers->cours as $corse)
        {
            $cors =$corse->schedule;
        }
        $name=$teachers->first_name ." ". $teachers->last_name;
        $teache = json_decode($cors);
        return response()->json([
        'name'=>$name,
        'schedule'=> $teache,
        ]);
}
else {
     return "error";
}
}
}
