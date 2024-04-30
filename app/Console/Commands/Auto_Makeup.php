<?php

namespace App\Console\Commands;

use App\Http\Controllers\Controller;
use App\Models\DefaultMemberCourse;
use App\Models\MemberCourse;
use App\Models\MemberCourseDetails;
use App\Models\Student;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Console\Command;

class Auto_Makeup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auto:makeup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = date('Y-m-d');
        $sessions = MemberCourseDetails::where([['status', 1], ['type', 1]])->whereHas('parent', function ($query) {
            $query->where('course_type', 1);
        })->whereIn('class_status', [0, 1, 2])->where('admin_date', '<', $today)->get();
        $controller = new Controller;
        foreach ($sessions as $session) {
            try {
                $session->update(["status" => 5]);
                $memebr_course__id = $session->member_course_id; # get course id to select all courses

                $total_course__sessions = MemberCourseDetails::select('id', 'admin_date', 'student_date', 'teacher_date', 'admin_time', 'student_time', 'teacher_time', 'day', 'active_course_id')->where('member_course_id', $memebr_course__id)->orderBy('student_date', 'ASC')->get();

                $parentData = Student::select('id', 'timezone', 'phone', 'group_id')->find($session->parent_id);
                $sendToGroupParent = $parentData->group_id;
                $sendTonumberParent = $parentData->phone;
                $studentName = student_name($session->student_id);
                $studentTime = date('h:i A', strtotime($session->student_time));
                // ***
                $messageParent = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *$studentTime* is marked as canceled it will be *made up at the end-of-course*\n\njazakallah khayrn";


                $teacherDate = Teacher::select('id', 'timezone', 'phone', 'group_id')->where('id', $session->teacher_id)->first();
                $sendToGroupTeacher = $teacherDate->group_id;
                $sendToPhoneTeacher = $teacherDate->phone;
                $teacherTime = date('h:i A', strtotime($session->teacher_time));

                $messageTeacher = "*DETAILS OF LESSON*\n\nThe session of *$studentName* at *$teacherTime* is marked as canceled it will be made up at the end-of-course\n\njazakallah khayrn";

                $last_session = $total_course__sessions->last();
                $last_session__day = day_name($last_session->day, 'short'); # short day name of last session
                $last_session__date = $last_session->student_date; # date of last session

                $his__schedual = MemberCourse::select('schedule')->find($memebr_course__id);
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

                    $parent_tz = parent_tz($parentData->id); # get parent tz from DB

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

                    $system_tz = system_tz(); # get system tz from DB

                    $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
                    $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                    $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)

                    $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                        ->where([['teacher_id', $teacherDate->id], ['member_course_id', '!=', $session->member_course_id]])
                        ->whereHas('member_course', function ($query) {
                            $query->whereIn('status', ['0', '1', '2', '3']);
                        })
                        ->get();
                    $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                        ->where('teacher_id', $teacherDate->id)
                        ->where('id', '!=', $session->id)
                        ->whereIn('class_status', ['0', '1', '2', '3'])
                        ->get();

                    $result = checkAvailablitiyTeacher($teacher_time, $session->duration, $default_courses, $check_sessions);

                    if ($result[0]) {
                        # this is mean no classes found in this date and time according to teacher
                        $classesinputs['parent_id'] = $session->parent_id;
                        $classesinputs['student_id'] = $session->student_id;
                        $classesinputs['teacher_id'] = $session->teacher_id;
                        $classesinputs['user_id'] = 0;
                        $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                        $classesinputs['student_date'] = $student_time;
                        $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                        $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                        $classesinputs['student_time'] = $student_time;
                        $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                        $classesinputs['day'] = $targetDay;
                        $classesinputs['duration'] = $next_schedual__duration;
                        $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                        $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                        $classesinputs['reschedual_from'] = $session->id; # Status of payment (course status)
                        $classesinputs['re_status'] = 11; # Status of payment (course status)
                        $classesinputs['class_status'] = $session->class_status;
                        $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                        $classesinputs['active_course_id'] = $session->active_course_id;
                        $classesinputs['member_course_id'] = $memebr_course__id;
                        MemberCourseDetails::create($classesinputs);
                    }
                } else {
                    // return "No value found after '$searchValue' ". end($collection)['value'];
                    $next_schedual__day = day_code(reset($collection)['value']);
                    $next_schedual__time = reset($collection)['time'];
                    $next_schedual__duration = reset($collection)['duration'];

                    $parent_tz = parent_tz($parentData->id); # get parent tz from DB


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
                    $system_tz = system_tz(); # get system tz from DB

                    $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
                    $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                    $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)

                    $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                        ->where([['teacher_id', $teacherDate->id], ['member_course_id', '!=', $session->member_course_id]])
                        ->whereHas('member_course', function ($query) {
                            $query->whereIn('status', ['0', '1', '2', '3']);
                        })
                        ->get();
                    $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                        ->where('teacher_id', $teacherDate->id)
                        ->where('id', '!=', $session->id)
                        ->whereIn('class_status', ['0', '1', '2', '3'])
                        ->get();

                    $result = checkAvailablitiyTeacher($teacher_time, $session->duration, $default_courses, $check_sessions);

                    if ($result[0]) {
                        # this is mean no classes found in this date and time according to teacher
                        $classesinputs['parent_id'] = $session->parent_id;
                        $classesinputs['student_id'] = $session->student_id;
                        $classesinputs['teacher_id'] = $session->teacher_id;
                        $classesinputs['user_id'] = 0;
                        $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                        $classesinputs['student_date'] = $student_time;
                        $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                        $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                        $classesinputs['student_time'] = $student_time;
                        $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                        $classesinputs['day'] = $targetDay;
                        $classesinputs['duration'] = $next_schedual__duration;
                        $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                        $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                        $classesinputs['reschedual_from'] = $session->id; # Status of payment (course status)
                        $classesinputs['re_status'] = 11; # Status of payment (course status)
                        $classesinputs['class_status'] = $session->class_status;
                        $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                        $classesinputs['active_course_id'] = $session->active_course_id;
                        $classesinputs['member_course_id'] = $memebr_course__id;
                        MemberCourseDetails::create($classesinputs);
                    }
                }


                // send message two times for parent and teacher
                $controller->whatsappSender(["$sendToGroupParent", "$sendTonumberParent"], "$messageParent");
                $controller->whatsappSender(["$sendToGroupTeacher", "$sendToPhoneTeacher"], "$messageTeacher");
            } catch (Exception $e) {

            }
        }
    }
}
