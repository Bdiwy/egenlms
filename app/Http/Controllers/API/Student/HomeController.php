<?php

namespace App\Http\Controllers\API\Student;

use Carbon\Carbon;
use App\Models\Student;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use App\Models\Cancel_request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\ApiBaseController;
use App\Http\Resources\Student\MemberCourseResource;
use App\Http\Resources\Student\MemberCourseDetailsResource;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class HomeController extends ApiBaseController
{
    public function __construct()
    {
        $this->middleware('auth:student-api');

    }

    public function homePage(Request $request)
    {
        $student = Auth::guard('student-api')->user();

        if ($student->member_course_datails) {
            $today = Carbon::now($student->timezone)->format('Y-m-d');
            $member_courses = $student->member_course_datails()
                ->whereDate('student_date', $today)
                ->get();
            $member_courses = MemberCourseDetailsResource::collection($member_courses);
        } else {
            $member_courses = null;
        }

        $data = array('courses' => $member_courses);
        return $this->sendResponse($data, 200);
    }



    // TimeTable Page
    public function TimeTablePage(Request $request){

        $student = Auth::guard('student-api')->user();
        $arry_of_days=collect(['Sat'=>null,'Sun'=>null,'Mon'=>null,'Tue'=>null,'Wed'=>null,'Thu'=>null,'Fri'=>null]);
        $arry=array('Sat'=>null,'Sun'=>null,'Mon'=>null,'Tue'=>null,'Wed'=>null,'Thu'=>null,'Fri'=>null);
        // return $arry_of_days;
        if($student->member_course){
            $member_courses = $student->member_course;
            foreach($member_courses as $member_course){
                $schedule = $member_course->schedule;
                $schedule = json_decode($schedule);
                if($schedule){
                    foreach($schedule as $sched){
                        foreach($arry_of_days->keys() as $index=>$arry_of_day){
                            // return $arry_of_day;
                            if($sched->value == $arry_of_day){
                                $new_data = array(
                                    'course_name'=>$member_course->course->name,
                                    'student_name'=>student_name($member_course->family_member_id),
                                    'teacher_name'=>teacher_name($member_course->teacher_id),
                                    'class_time'=> date("h:i A",strtotime($sched->time)),
                                    'class_duration'=> $sched->duration,
                                );
                                $arry[$arry_of_day][] = $new_data;
                                // $arry[$arry_of_day]['data']['ourse_name'] = $member_course->course->name;
                            }else{

                            }
                        }

                    }
                }

            }
            $member_courses =$arry;

            // $member_courses = MemberCourseResource::collection($member_courses);

        }else{
            $member_courses = null;

        }
        // return $arry;
        $member_courses = array_filter($member_courses, function ($value) {
            return $value !== null;
        });

        $data = array('courses'=>$member_courses);
        return $this->sendResponse($data , 200);
    }


    public function cancelRequest(Request $request)
    {
        $user = Auth::guard('student-api')->user();
        $id = $user->id;
        $timezone = $user->timezone;
        if ($request->type == '1') {
            // is makup
            $validation = Validator::make($request->all(), [
                'type' => 'required|in:1,2',
                'class_id' => 'required|numeric',
            ]);
            if ($validation->fails()) {
                $data = array('errors' => $validation->errors());
                return response()->json($data, 422);
            }
            $session = MemberCourseDetails::select('type', 'teacher_id')->find($request->class_id);
            if ($session->type == "2") {
                return response()->json([
                    'msg'   => "Can't makeup for Trial session ",
                    'status' => 0
                ]);
            }
            $data = Cancel_request::create([
                'class_id' => $request->class_id,
                'user_id' => $id,
                'to_user' => $session->teacher_id,
                'status' => '0',
                "type" => '1', # 2->is reschedual ## 1-> makup
                // 'date' => $date,
                // 'time' => $time,
                'timezone' => $timezone,
                "user_type" => '1', # 1-> student # 2-> teacher

            ]);
            if ($data) {
                return response()->json([
                    'msg' => 'Sent request successfully, You still have to be in the class on time until you receive a response from Admin',
                    'status' => 1
                ]);
            } else {
                return response()->json([
                    'msg' => 'Something is error, try again',
                    'status' => 0
                ]);
            }
        }
        if ($request->type == '2') {
            // is reschedual

            $validation = Validator::make($request->all(), [
                'type' => 'required|in:1,2',
                'class_id' => 'required|numeric',
                'date' => 'required|date|after_or_equal:today',
                'time' => 'required|date_format:H:i',
            ]);
            $date = Carbon::parse($request->date)->format('Y-m-d');
            $time = Carbon::parse($request->time)->format('H:i');
            if ($validation->fails()) {
                $data = array('errors' => $validation->errors());
                return response()->json($data, 422);
            }


            $class_duration = MemberCourseDetails::select('parent_id', 'teacher_id','duration')->find($request->class_id);

            $teacher_time = Carbon::parse("$date $time");
            $duration = $class_duration->duration;

            $checkTeacher = checkAvailablitiyTeacher($id, $teacher_time, $duration);

            if (!$checkTeacher[0]) {
                return response()->json([
                    'msg' => 'Teacher has another session in this time',
                    'status' => 0
                ], 200);
            }
            $data = Cancel_request::create([
                'class_id' => $request->class_id,
                'user_id' => $id,
                'to_user'=> $class_duration->teacher_id,
                'status' => '0',
                "type" => '2', # 2->is reschedual ## 1-> makup
                'date' => $date,
                'time' => $time,
                'timezone' => $timezone,
                "user_type" => '1', # 1-> student # 2-> teacher

            ]);
            if ($data) {
                return response()->json([
                    'msg' => 'Sent request successfully, You still have to be in the class on time until you receive a response from Admin',
                    'status' => 1
                ]);
            } else {
                return response()->json([
                    'msg' => 'Something is error, try again',
                    'status' => 0
                ]);
            }
        }

        return response()->json([
            'msg' => 'No data sent',
            'status' => 0
        ]);
    }

    public function get_request_cancel(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);
        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }

        
        $requesty_classes = Cancel_request::where([['user_id',$request->user_id],['user_type','1']])->get(); 
        
        $data=[];
        foreach($requesty_classes as $reqy) {
            $dde = [
                "id"    => $reqy->id,
                "status" => $reqy->status,
                "date"  => $reqy->updated_at->diffForHumans(),
                "student_name" => student_name(MemberCourseDetails::select('student_id')->find($reqy->class_id)->student_id),
                "message"  => $reqy->message,
                "seen"  => $reqy->seen,

            ];
            array_push($data,$dde);
        }
        return response()->json([
            'msg' => $data,
            'status' => 1
        ]);
    }
    public function set_request_seen(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'id' => 'required',
        ]);
        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }

        $requesty_classes = Cancel_request::find($request->id)->update(['seen' => '1']);

        if ($requesty_classes) {
            return response()->json([
                'msg' => "Successfully",
                'status' => 1
            ]);
        } else {

            return response()->json([
                'msg' => "Error, try again",
                'status' => 0
            ]);
        }
    }
    public function set_enter_class(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'class_id' => 'required',
        ]);
        if ($validation->fails()) {
            $data = array('errors' => $validation->errors());
            return response()->json($data, 422);
        }
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d h:i');

        $class_duration = MemberCourseDetails::select('teacher_id','status')->where('id', $request->class_id)->first();
        if ($class_duration->status == '1' and is_null($class_duration->s_start_at)) {
            MemberCourseDetails::find($request->class_id)->update([
                "status"    => '2',
                "s_start_at"    => $today,
            ]);
            return response()->json([
                'status' => 1,
                'msg'  => meating_link($class_duration->teacher_id)
                 
            ]);
        }
        if ($class_duration->status == '2' and is_null($class_duration->s_start_at)) {
            MemberCourseDetails::find($request->class_id)->update([
                "status"    => '10',
                "s_start_at"    => $today,
            ]);
            return response()->json([
                'status' => 1,
                'msg'  => meating_link($class_duration->teacher_id)

            ]);
        }
    }

    public function subscription () 
    {
        $user = Auth::guard('student-api')->user();
        $id = $user->id;

        $courses = MemberCourse::select('id','total_hours', 'course_id', 'family_member_id')->where('parent_id',$id)->get();

        $arr=[];
        foreach($courses as $course) {
            $student_name = student_name($course->family_member_id).' ( '.course_name($course->course_id).' )';
            $total = $course->total_hours;

            $attended = MemberCourseDetails::where([['status', '8'],['member_course_id', $course->id]])->sum('duration'); # in mins
            $newattended = $attended / 60; 

            $absent = MemberCourseDetails::where([['status', '4'],['member_course_id', $course->id]])->sum('duration'); # in mins
            $newabsent = $absent / 60; 


            array_push($arr,[
                "student_name"  =>$student_name,
                "total"         =>$total,
                "attended"      =>$newattended,
                "absent"        =>$newabsent
            ]);

        }


        return response()->json([
            'status' => 200,
            'data'  => $arr
        ]);
    }




}
