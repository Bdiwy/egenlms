<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MemberCourseDetails;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\Management\OnmeetingController;

class StartMeetingController extends Controller
{
    // run session for teaches and students
    public function startMeeting ($session_id,$user_type)
    {
        // sesion id to send it to om meeting class
        // user type in 1 as student and 2 as teacher

        $session = MemberCourseDetails::find($session_id);
        $teacher_link ='';
        $student_link ='';
        if (is_null($session->teacher_url) || is_null($session->student_url)){
            // still not create meeting
            $onMeeting = new OnmeetingController($session_id);
            $onMeeting->create_meeting();
            $student_link = $onMeeting->student_url;
            $teacher_link = $onMeeting->tutor_url;
        } else {
            $student_link = $session->student_url;
            $teacher_link = $session->teacher_url;
        }

        if ($user_type == '1' or $user_type == '3') {
            // is student
            return $student_link;
        }
        if ($user_type == '2') {
            return $teacher_link;
        }
    }

    public function runMeeting ($sessionId,$userType)
    {
        if (!is_null(env('ONLINEMEETINGS')) && env('ONLINEMEETINGS') == "on") {
            if ($userType == '2') {
                // is teacher
                $link = $this->startMeeting(base64_decode($sessionId),'2');
                return Redirect::to($link);
                // return $link;
            } else if ($userType == '1' or $userType == '3') {
                $link = $this->startMeeting(base64_decode($sessionId),'1');
                return Redirect::to($link);
            }
        } else {
            $link = meating_link_from_session(base64_decode($sessionId));
            return Redirect::to($link);
        }
    }

}
