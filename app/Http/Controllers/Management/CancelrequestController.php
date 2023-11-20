<?php

namespace App\Http\Controllers\management;

use Auth;
use Carbon\Carbon;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Class_queue;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\Cancel_request;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;

class CancelrequestController extends Controller
{

    /*
    *
    * - status      => 0 -> pending # 1-> accepted # 2-> rejected
    * - type        => 1 ->auto makup # 2-> resqudual
    * - user_type   => 1-> student # 2-> teacher
    *
    */
    public function index()
    {
        $queues = Cancel_request::orderBy('status')->paginate(150);
        return view('management.views.cancelrequest.index', compact('queues'));
    }

    public function approve_request(Request $request)
    {
        $id = $request->id;
        
        
        $cancelr = Cancel_request::find($id);

        if ($cancelr->type == '1') {
            // it is Automakup
            $sessionID = $cancelr->class_id;

            $this->automackeupMethod();


        } elseif ($cancelr->type == '2') {
            // it is rechedual


        } else {
            return response()->json([
                "status" => '0',
                "msg"   => "Data entry wrong, refresh and try again",
            ]);
        }


        $cancelr->update([
            'admin_id' => Auth::user()->id,
            'status' => '1' # 0 -> still open || 1 -> in progress || 2 -> close
        ]);


        return response()->json([
            "status" => '1',
            "msg"   => "Update successfully"
        ]);
    }

    public function closequeues(Request $request)
    {
        $id = $request->id;
        Class_queue::find($id)->update([
            'user_deal' => Auth::user()->id,
            'status' => '2' # 0 -> still open || 1 -> in progress || 2 -> close
        ]);
        return response()->json([
            "status" => '1',
            "msg"   => "Update successfully"
        ]);
    }

    public function reversequeues(Request $request)
    {
        $id = $request->id;
        Class_queue::find($id)->update([
            'user_deal' => null,
            'status' => '0' # 0 -> still open || 1 -> in progress || 2 -> close
        ]);
        return response()->json([
            "status" => '1',
            "msg"   => "Update successfully"
        ]);
    }

    public function deletequeues(Request $request)
    {
        $id = $request->id;

        Class_queue::find($id)->delete();
        return response()->json([
            "status" => '1',
            "msg"   => "Deleted successfully"
        ]);
    }

    public function automackeupMethod ($sessionID)
    {
        $sourse__id_session = MemberCourseDetails::select('active_course_id', 'id', 'teacher_time', 'student_time', 'class_status', 'student_id', 'teacher_id', 'parent_id', 'member_course_id')->find($sessionID);
        $memebr_course__id = $sourse__id_session->member_course_id; # get course id to select all courses

        $total_course__sessions = MemberCourseDetails::select('id', 'admin_date', 'student_date', 'teacher_date', 'admin_time', 'student_time', 'teacher_time', 'day', 'active_course_id')->where('member_course_id', $memebr_course__id)->orderBy('student_date', 'ASC')->get();

        $parentData = Student::select('id', 'timezone', 'phone', 'group_id')->where('id', $sourse__id_session->parent_id)->first();
        $sendToGroupParent = $parentData->group_id;
        $sendTonumberParent = $parentData->phone;
        $studentName = student_name($sourse__id_session->student_id);
        $studentTime = date('h:i A', strtotime($sourse__id_session->student_time));
        // ***
        $messageParent = "*DETAILS OF TODAY'S LESSON*\n\nThe session of *$studentName* at *$studentTime* is marked as canceled it will be *made up at the end-of-course*\n\njazakallah khayrn";


        $teacherDate = Teacher::select('id', 'timezone', 'group_id')->where('id', $sourse__id_session->teacher_id)->first();
        $sendToGroupTeacher = $teacherDate->group_id;
        $teacherTime = date('h:i A', strtotime($sourse__id_session->teacher_time));

        $messageTeacher = "*DETAILS OF TODAY'S LESSON*\n\nThe session of *$studentName* at *$teacherTime* is marked as canceled it will be made up at the end-of-course\n\njazakallah khayrn";

        $last_session = $total_course__sessions->last();
        $last_session__day = day_name($last_session->day, 'short'); # short day name of last session
        $last_session__date = $last_session->student_date; # date of last session

        $his__schedual = MemberCourse::select('schedule')->where('id', $memebr_course__id)->first();
        //** */
        $searchValue = $last_session__day;
        $collection = json_decode($his__schedual->schedule, true);

        $nextValue = null;
        $found = false;
        $nextTime = '';
        $nextDuration = '';
        foreach ($collection as $item) {
            if ($found) {
                $nextValue = $item['value'];
                $nextTime = $item['time'];
                $nextDuration = $item['duration'];
                break;
            }

            if ($item['value'] === $searchValue) {
                $found = true;
            }
        }

        if ($nextValue !== null) {
            // return "Next value after '$searchValue' is: $nextValue";
            $next_schedual__day = day_code($nextValue);
            $next_schedual__time = $nextTime;
            $next_schedual__duration = $nextDuration;

            $parent_tz  = parent_tz($parentData->id); # get parent tz from DB

            $specificDate = Carbon::create($last_session__date)->copy()->addDay(1); // Replace with your desired date

            // Day of the week you want to find (0 for Sunday)
            $targetDay = $next_schedual__day;

            // Calculate the number of days to the target day
            $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;

            // Calculate the date of the first Sunday after the specific date
            $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);

            // Output the result
            $new_date_of_makup = $firstSundayAfter->toDateString();

            $teacher_tz = teacher_tz($teacherDate->id); # get tz from DB

            $system_tz  = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)


            $checkTeacher = checkAvailablitiyTeacher($sourse__id_session->teacher_id, $teacher_time, $next_schedual__duration);

            if ($checkTeacher[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id']             = $sourse__id_session->parent_id;
                $classesinputs['student_id']            = $sourse__id_session->student_id;
                $classesinputs['teacher_id']            = $sourse__id_session->teacher_id;
                $classesinputs['user_id']              = Auth::user()->id;
                $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date']          = $student_time;
                $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                $classesinputs['student_time']          = $student_time;
                $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                $classesinputs['day']                   = $targetDay;
                $classesinputs['duration']              = $next_schedual__duration;
                $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                $classesinputs['reschedual_from']       = $sourse__id_session->id; # Status of payment (course status)
                $classesinputs['re_status']             = 11; # Status of payment (course status)
                $classesinputs['class_status']          = $sourse__id_session->class_status;
                $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id']      = $sourse__id_session->active_course_id;
                $classesinputs['member_course_id']      = $memebr_course__id;
                MemberCourseDetails::create($classesinputs);
            } else {
                return response()->json([
                    'msg' => "Teacher has session in this time",
                    'status' => 0
                ], 200);
            }
        } else {
            // return "No value found after '$searchValue' ". end($collection)['value'];
            $next_schedual__day = day_code(reset($collection)['value']);
            $next_schedual__time = reset($collection)['time'];
            $next_schedual__duration = reset($collection)['duration'];

            $parent_tz  = parent_tz($parentData->id); # get parent tz from DB


            $specificDate = Carbon::create($last_session__date)->copy()->addDays(2); // Replace with your desired date


            // Day of the week you want to find (0 for Sunday)
            $targetDay = $next_schedual__day;

            // Calculate the number of days to the target day
            $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;

            // Calculate the date of the first Sunday after the specific date
            $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);

            // Output the result
            $new_date_of_makup = $firstSundayAfter->toDateString();

            $teacher_tz = teacher_tz($teacherDate->id); # get tz from DB
            $system_tz  = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)


            $checkTeacher = checkAvailablitiyTeacher($sourse__id_session->teacher_id, $teacher_time, $next_schedual__duration);

            if ($checkTeacher[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id']             = $sourse__id_session->parent_id;
                $classesinputs['student_id']            = $sourse__id_session->student_id;
                $classesinputs['teacher_id']            = $sourse__id_session->teacher_id;
                $classesinputs['user_id']              = Auth::user()->id;
                $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date']          = $student_time;
                $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                $classesinputs['student_time']          = $student_time;
                $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                $classesinputs['day']                   = $targetDay;
                $classesinputs['duration']              = $next_schedual__duration;
                $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                $classesinputs['reschedual_from']       = $sourse__id_session->id; # Status of payment (course status)
                $classesinputs['re_status']             = 11; # Status of payment (course status)
                $classesinputs['class_status']          = $sourse__id_session->class_status;
                $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id']      = $sourse__id_session->active_course_id;
                $classesinputs['member_course_id']      = $memebr_course__id;
                MemberCourseDetails::create($classesinputs);
            } else {
                return response()->json([
                    'msg' => "Teacher has session in this time",
                    'status' => 0
                ], 200);
            }
        }


            // send message two times for parent and teacher
        $data = $this->whatsappSender("send-group-message", "POST", "$sendToGroupParent", "$messageParent");
        $data = $this->whatsappSender("send-group-message", "POST", "$sendToGroupTeacher", "$messageTeacher");

        
    }
}
