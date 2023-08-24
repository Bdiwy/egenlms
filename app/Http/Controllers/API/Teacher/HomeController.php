<?php

namespace App\Http\Controllers\API\Teacher;

use Carbon\Carbon;
use App\Models\Student;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\Cancel_request;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\JWTAuth;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\ApiBaseController;
use App\Http\Resources\Teacher\MemberCourseResource;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use App\Http\Resources\Teacher\MemberCourseDetailsResource;


class HomeController extends ApiBaseController
{
    public function __construct()
    {
        $this->middleware('auth:teacher-api');
    }


    public function homePage(Request $request)
    {

        $teacher = Auth::guard('teacher-api')->user();
        if ($teacher->member_course_datails) {
            $member_courses = $teacher->member_course_datails;
            $member_courses = MemberCourseDetailsResource::collection($member_courses);
        } else {
            $member_courses = null;
        }

        $data = array('courses' => $member_courses);
        return $this->sendResponse($data, 200);
    }


    // TimeTable Page
    public function TimeTablePage(Request $request)
    {

        $teacher = Auth::guard('teacher-api')->user();
        $arry_of_days = collect(['Sat' => null, 'Sun' => null, 'Mon' => null, 'Tue' => null, 'Wed' => null, 'Thu' => null, 'Fri' => null]);
        $arry = array('Sat' => null, 'Sun' => null, 'Mon' => null, 'Tue' => null, 'Wed' => null, 'Thu' => null, 'Fri' => null);
        // return $arry_of_days;
        // return $teacher->member_courses;
        if ($teacher->member_courses) {
            $member_courses = $teacher->member_courses;
            foreach ($member_courses as $member_course) {
                $schedule = $member_course->schedule;
                $schedule = json_decode($schedule);
                if ($schedule) {
                    foreach ($schedule as $sched) {
                        foreach ($arry_of_days->keys() as $index => $arry_of_day) {
                            // return $arry_of_day;
                            if ($sched->value == $arry_of_day) {
                                $timeParts = explode(':', $sched->time);
                                $currentDate = Carbon::now(parent_tz($member_course->parent_id)); // Current date and time
                                $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                                $convertedTime = $currentDate->setTimezone(teacher_tz($member_course->teacher_id));
                                $formattedTime = $convertedTime->format('h:i A');
                                $new_data = array(
                                    'course_name' => $member_course->course->name,
                                    'student_name' => student_name($member_course->family_member_id),
                                    'class_time' => $formattedTime,
                                    'class_duration' => $sched->duration,
                                );
                                $arry[$arry_of_day][] = $new_data;
                                // $arry[$arry_of_day]['data']['ourse_name'] = $member_course->course->name;
                            } else {
                            }
                        }
                    }
                }
            }
            $member_courses = $arry;

            // $member_courses = MemberCourseResource::collection($member_courses);

        } else {
            $member_courses = null;
        }
        // return $arry;
        $member_courses = array_filter($member_courses, function ($value) {
            return $value !== null;
        });

        $data = array('courses' => $member_courses);
        return $this->sendResponse($data, 200);
    }


    public function cancelRequest(Request $request)
    {
        $user = Auth::guard('teacher-api')->user();
        $id = $user->id;
        $timezone = $user->timezone;
        if ($request->type == '1') {
            // is makup
            $validation = Validator::make($request->all(), [
                'type' => 'required|in:1,2',
                'class_id' => 'required|numeric',
            ]);
            if ($validation->fails()) {
                $data = array('errors'=> $validation->errors());
                return response()->json($data, 422);
            }
            $data = Cancel_request::create([
                'class_id' => $request->class_id,
                'user_id' => $id,
                'status' => '0',
                "type" => '1', # 2->is reschedual ## 1-> makup
                // 'date' => $date,
                // 'time' => $time,
                'timezone' => $timezone,
                "user_type" => '2', # 1-> student # 2-> teacher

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
                return response()->json($validation->errors(), 422);
            }


            $class_duration = MemberCourseDetails::select('parent_id', 'duration')->find($request->class_id);

            $teacher_time = Carbon::parse("$date $time");
            $duration = $class_duration->duration;

            $checkTeacher = checkAvailablitiyTeacher($id, $teacher_time, $duration);

            if (!$checkTeacher[0]) {
                return response()->json([
                    'msg' => 'You have another session in this time',
                    'status' => 0
                ], 200);
            }
            $data = Cancel_request::create([
                'class_id' => $request->class_id,
                'user_id' => $id,
                'status' => '0',
                "type" => '2', # 2->is reschedual ## 1-> makup
                'date' => $date,
                'time' => $time,
                'timezone' => $timezone,
                "user_type" => '2', # 1-> student # 2-> teacher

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
}
