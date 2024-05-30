<?php

namespace App\Http\Controllers;

use App\Models\GroupSessions;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\MemberCourseDetails;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\Management\OnmeetingController;

class StartMeetingController extends Controller
{
    // run session for teaches and students
    public function runMeeting($sessionId, $userType)
    {
        $session_id = base64_decode($sessionId);
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d h:i');
        $session = MemberCourseDetails::select('id', 'status', 'group_id', 'type', 't_start_at', 's_start_at')->find($session_id);
        $isStudentGroupSession = false;
        if (is_null($session)) {
            $session = GroupSessions::select('id', 'status', 'session_id', 's_start_at')->find($session_id);
            $isStudentGroupSession = true;
        }
        if (!$isStudentGroupSession) {
            if ($session->status == '1') {
                if ($userType == 1) {
                    if (is_null($session->s_start_at)) {
                        $data = ["status" => '2', "s_start_at" => $today];
                        $session->update($data);
                        $this->sendClassUpdateByAllMethods($session->id, "1", reciever: 1);
                    }
                } else if ($userType == 2) {
                    if (is_null($session->t_start_at)) {
                        if ($session->type == 3) {
                            $session->groupSessions()->where([['session_id', $session_id]])->update(["status" => '2']);
                        }
                        $data = ["status" => '2', "t_start_at" => $today];
                        $session->update($data);
                        $this->sendClassUpdateByAllMethods($session->id, "1");
                    }
                }
            } elseif ($session->status == '2') {
                if ($userType == 1) {
                    if (is_null($session->s_start_at)) {
                        $data = ["status" => '10', "s_start_at" => $today];
                        $session->update($data);
                    }
                } else if ($userType == 2) {
                    if (is_null($session->t_start_at)) {
                        if ($session->type == 3) {
                            $session->groupSessions()->where([['session_id', $session_id]])->update(["status" => '10']);
                        }
                        $data = ["status" => '10', "t_start_at" => $today];
                        $session->update($data);
                    }
                }
            }
        } else if ($isStudentGroupSession) {
            if ($session->status == '1') {
                if (is_null($session->s_start_at)) {
                    MemberCourseDetails::find($session->session_id)->update(["status" => '2']);
                    $data = ["status" => '2', "s_start_at" => $today];
                    $session->update($data);
                }
            } elseif ($session->status == '2') {
                if (is_null($session->s_start_at)) {
                    MemberCourseDetails::find($session->session_id)->update(["status" => '10']);
                    $data = ["status" => '10', "s_start_at" => $today];
                    $session->update($data);
                }
            } else if ($session->status == '10') {
                $data = ["s_start_at" => $today];
                $session->update($data);
            }
        }

        if (!is_null(env('ONLINEMEETINGS')) && env('ONLINEMEETINGS') == "on") {
            if ($userType == '2') {
                // is teacher
                $link = $this->startMeeting(base64_decode($sessionId), '2');
                return Redirect::to($link);
                // return $link;
            } else if ($userType == '1' or $userType == '3') {
                $link = $this->startMeeting(base64_decode($sessionId), '1');
                return Redirect::to($link);
            }
        } else {

            $link = meating_link_from_session(base64_decode($sessionId));
            return Redirect::to($link);
        }
    }

    public function startMeeting($session_id, $user_type)
    {
        // sesion id to send it to om meeting class
        // user type in 1 as student and 2 as teacher

        $session = MemberCourseDetails::find($session_id);
        if (is_null($session->teacher_url) || is_null($session->student_url)) {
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

}
