<?php

namespace App\Http\Controllers\API\Teacher;

use Carbon\Carbon;
use App\Models\Student;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\ApiBaseController;
use App\Http\Resources\Teacher\MemberCourseResource;
use App\Http\Resources\Teacher\MemberCourseDetailsResource;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class HomeController extends ApiBaseController
{
    public function __construct()
    {
        $this->middleware('auth:teacher-api');
    }




    public function homePage(Request $request){

         $teacher = Auth::guard('teacher-api')->user();
        if($teacher->member_course_datails){
            $member_courses = $teacher->member_course_datails;
            $member_courses = MemberCourseDetailsResource::collection($member_courses);

        }else{
            $member_courses = null;

        }

        $data = array('courses'=>$member_courses);
        return $this->sendResponse($data , 200);
    }


    // TimeTable Page
    public function TimeTablePage(Request $request){

        $teacher = Auth::guard('teacher-api')->user();
        $arry_of_days=collect(['Sat'=>null,'Sun'=>null,'Mon'=>null,'Tue'=>null,'Wed'=>null,'Thu'=>null,'Fri'=>null]);
        $arry=array('Sat'=>null,'Sun'=>null,'Mon'=>null,'Tue'=>null,'Wed'=>null,'Thu'=>null,'Fri'=>null);
        // return $arry_of_days;
        // return $teacher->member_courses;
        if($teacher->member_courses){
             $member_courses = $teacher->member_courses;
            foreach($member_courses as $member_course){
                 $schedule = $member_course->schedule;
                 $schedule = json_decode($schedule);
                 if($schedule){
                    foreach($schedule as $sched){
                        foreach($arry_of_days->keys() as $index=>$arry_of_day){
                            // return $arry_of_day;
                            if($sched->value == $arry_of_day){
                                $timeParts = explode(':', $sched->time);
                                $currentDate = Carbon::now(parent_tz($member_course->parent_id)); // Current date and time
                                $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                                $convertedTime = $currentDate->setTimezone(teacher_tz($member_course->teacher_id));
                                $formattedTime = $convertedTime->format('h:i A');
                                $new_data = array(
                                    'course_name'=>$member_course->course->name,
                                    'student_name'=>student_name($member_course->family_member_id),
                                    'class_time' => $formattedTime,
                                    'class_duration' => $sched->duration,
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



}
