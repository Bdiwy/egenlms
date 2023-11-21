<?php

namespace App\Http\Controllers\Management;

use notify;
use DateTime;
use Validator;
use Carbon\Carbon;
use App\Models\Trial;
use App\Models\Course;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Language;
use Carbon\CarbonPeriod;
use App\Models\Class_queue;
use Illuminate\Support\Str;
use App\Models\MemberCourse;
use App\Traits\CheckInvoice;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\passwordsUpdate;
use App\Models\Whatsapp_sender;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
use App\Http\Controllers\Teacher\HomeController;


class MemberCourseDetailsController extends Controller
{
    use CheckInvoice;

    private $resources = 'member_course_details';
    private $resource = [
        'route' => 'management.members.member_course_details',
        'view' => "member_course_details",
        'icon' => "user-secret",
        'title' => "Member Course Details",
        'action' => "",
        'header' => "Member Course Details"
    ];

    public function reversActions(Request $request)
    {

        $data = MemberCourseDetails::find($request->id)->update(
            [
                'status' => '1',
                'summary' => NULL,
                'homework' => NULL,
                'note' => NULL,
                'files' => NULL
            ]
        );
        // return redirect()->back();
        if ($data) {
            MemberCourseDetails::where('reschedual_from', $request->id)->forcedelete();
            return  response()->json([
                'msg' => "Reversed successfully",
                'status' => 1
            ], 200);
        } else {
            return response()->json([
                'msg' => "Something is wrong try again later",
                'status' => 0
            ], 200);
        }
    }

    public function add_queueActions(Request $request)
    {

        $request->validate([
            'class_id' => 'required|numeric',
            'level' => 'required|numeric',
            'text' => 'required|string',

        ]);
        $admin = Auth::user()->id;
        $session_id = $request->class_id;
        $text = $request->text;
        $level = $request->level;
        $data = Class_queue::create([
            "user_id" => $admin,
            "class_id" => $session_id,
            "text" => $text,
            "level" => $level,
        ]);
        // $data = MemberCourseDetails::where('id', $request->id)->update(['status' => '1']);
        // return redirect()->back();
        if ($data) {
            return response()->json([
                'msg' => "Added successfully",
                'status' => 1
            ], 200);
        } else {
            return response()->json([
                'msg' => "Something is wrong try again later",
                'status' => 0
            ], 200);
        }
    }

    public function mark_as_attend(Request $request)
    {
        try {

            DB::beginTransaction();
            if ($request->markAsAttend == '0') {
                $request->validate([
                    'class_id' => 'required|numeric',
                ]);
                $data = MemberCourseDetails::find($request->class_id)->update(['status' => '8']);
                $member_course_id = MemberCourseDetails::select('member_course_id')->where('id', $request->class_id)->first()->member_course_id;
                $total_course__sessions = MemberCourseDetails::where('member_course_id', $member_course_id)->orderBy('student_date', 'ASC')->get();
                $last_session = $total_course__sessions->last();
                if ($last_session->id == $request->class_id) {
                    $this->renew_course($request->class_id);
                }
            }
            if ($request->markAsAttend == '1') {
                $request->validate([
                    'class_id' => 'required|numeric',
                    'homework' => 'required|string',
                    'summary' => 'required|string',
                ]);
                $data = MemberCourseDetails::find($request->class_id)->update([
                    'status' => '8',
                    'homework' => $request->homework,
                    'summary' => $request->summary

                ]);
                $member_course_id = MemberCourseDetails::select('member_course_id', 'student_id', 'active_course_id', 'parent_id')->where('id', $request->class_id)->first();
                $total_course__sessions = MemberCourseDetails::where('member_course_id', $member_course_id->member_course_id)->orderBy('student_date', 'ASC')->get();
                $last_session = $total_course__sessions->last();


                $Student_Name = student_name($member_course_id->student_id);
                $coursename = course_name($member_course_id->active_course_id);
                $sendToGroup = Student::select('group_id')->find($member_course_id->parent_id)->group_id;
                $message = "*DETAILS OF TODAY'S LESSON*\n\n*Student Name:* $Student_Name\n*Course:* $coursename\n*Lesson Summary:* $request->summary\n---------------\n*Homework Details:* $request->homework";

                if ($last_session->id == $request->class_id) {
                    $this->renew_course($request->class_id);
                }
                $data = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");
                if ($data == '404') {
                    $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
                } 

            }
            DB::commit();
            return response()->json([
                'msg' => "Added successfully",
                'status' => 1
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                // 'msg' => $e,
                'msg' => "Something is wrong try again later",
                'status' => 0
            ], 200);
        }
    }
    public function renew_course($class_id)
    {
        $course_memebr_id = MemberCourseDetails::select('day', 'student_id', 'student_date', 'member_course_id', 'teacher_id', 'parent_id')->where('id', $class_id)->first();
        MemberCourse::find($course_memebr_id->member_course_id)->update([
            'status' => '5',
        ]);
        MemberCourseDetails::where('member_course_id', $course_memebr_id->member_course_id)->update([
            'class_status' => '5',
        ]);
        # 1-> Non-Recurring ## 2-> Recurring
        $get_parent_details = Student::select('id', 'invoice_type', 'currency', 'payment_method', 'timezone', 'invoice_payment_type')->where('id', $course_memebr_id->parent_id)->first();
        $get_teacher_details = Student::select('id', 'timezone')->where('id', $course_memebr_id->teacher_id)->first();
        if ($get_parent_details->invoice_type == '2') {
            // is recurring
            $prfix = substr(system_details()->company_name, 0, 2);
            $serialNumber__course = $prfix . random_int(10000, 99999);
            while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                $serialNumber__course = $prfix . random_int(10000, 99999);
            }
            $new_course = MemberCourse::find($course_memebr_id->member_course_id)->replicate();
            $new_course->serial = $serialNumber__course;
            // $new_course->start_date = 'j';
            $new_course->status = '2';
            $new_course->has_invoice = '0';
            $new_course->save();

            $last_session = $course_memebr_id;  # last session in previous course
            $last_session__day = day_name($last_session->day, 'short'); # short day name of last session
            $last_session__date = $last_session->student_date; # date of last session
            $his__schedual = MemberCourse::select('course_id', 'total_hours', 'schedule')->where('id', $course_memebr_id->member_course_id)->first();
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

                if (
                    $item['value'] === $searchValue
                ) {
                    $found = true;
                }
            }
            if ($nextValue !== null) {
                // return "Next value after '$searchValue' is: $nextValue";
                $next_schedual__day = day_code($nextValue);
                $specificDate = Carbon::create($last_session__date)->copy()->addDay(1); // Replace with your desired date
                $targetDay = $next_schedual__day;
                $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;
                $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);
                $new_date_of_makup = $firstSundayAfter->toDateString();
                $new_course_will_started_at = date('Y-m-d', strtotime("$new_date_of_makup"));
                $new_course->start_date = $new_course_will_started_at;
            } else {
                // return "No value found after '$searchValue' ". end($collection)['value'];
                $next_schedual__day = day_code(reset($collection)['value']);
                $specificDate = Carbon::create($last_session__date)->copy()->addDays(2); // Replace with your desired date
                $targetDay = $next_schedual__day;
                $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;
                $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);
                $new_date_of_makup = $firstSundayAfter->toDateString();
                $new_course_will_started_at = date('Y-m-d', strtotime("$new_date_of_makup"));
                $new_course->start_date = $new_course_will_started_at;
            }

            $startDate = Carbon::createFromFormat('Y-m-d', $new_course_will_started_at); # start date of course getting from user
            $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d')); # add one month on date given
            $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
            $arry_of_dates = [];
            $final_schedual = [];
            $total_member_course_duration = 0;
            $total_member_course_price = 0;
            foreach ($dates as $index => $date) {
                $first_section = explode(
                    ',',
                    $date
                );
                $date = explode(' ', $first_section[0]);
                $arry_of_dates[$index]['date'] = $date[0]; # get all dates in this period like 2023-07-30,2023-07-31
                $arry_of_dates[$index]['name'] = $date[1]; # get all day name in this period like Sun,Mon

            }
            foreach ($arry_of_dates as $index1 => $arry_of_date) {
                foreach ($collection as $index2 => $sched) {
                    // return $sched['value'];
                    $contains = str_contains($sched['value'], $arry_of_date['name']);
                    if ($contains == true) {
                        if (($his__schedual->total_hours * 60) > $total_member_course_duration) {
                            $final_schedual[$index1]['date'] = $arry_of_date['date'];
                            $final_schedual[$index1]['name'] = $arry_of_date['name'];
                            $final_schedual[$index1]['time'] = $sched['time'];
                            $final_schedual[$index1]['duration'] = $sched['duration'];
                            $total_member_course_duration += $sched['duration'];
                        }
                    }
                }
            }
            $teacher_tz = $get_teacher_details->timezone; # get tz from DB
            $parent_tz  = $get_parent_details->timezone; # get parent tz from DB
            $system_tz  = system_tz(); # get system tz from DB
            foreach ($final_schedual as $schedual_item) {

                $date =  date("Y-m-d", strtotime($schedual_item['date']));
                $time =  date("H:i", strtotime($schedual_item['time']));

                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $schedual_item['duration'];
                $teacher_id = $get_teacher_details->id;
                $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);


                if ($checkTeacher[0]) {
                    # this is mean no classes found in this date and time according to teacher
                    $classesinputs['parent_id']             = $get_parent_details->id;
                    $classesinputs['student_id']            = $course_memebr_id->student_id;
                    $classesinputs['teacher_id']            = $teacher_id;
                    $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                    $classesinputs['student_date']          = $student_time;
                    $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                    $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                    $classesinputs['student_time']          = $student_time;
                    $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                    $classesinputs['day']                   = day_code($schedual_item['name']);
                    $classesinputs['duration']              = $duration;
                    $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                    $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                    $classesinputs['class_status']          = 2; # Status of payment (course status)
                    $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id']      = $his__schedual->course_id;
                    $classesinputs['member_course_id']      = $new_course->id;
                    MemberCourseDetails::create($classesinputs);
                } else {
                    # this is mean classes found in this date and time according to teacher
                    session()->flash('danger', "$checkTeacher[1]");
                    // return redirect()->route('management.members.show', $student_id)->withInput();
                    return redirect()->back()->withInput();
                }
            }

            if ($get_parent_details->invoice_payment_type == '1') {
                //For Every Student

                $prfix = substr(system_details()->company_name, 0, 2);
                $serialNumber = $prfix . random_int(10000, 99999);
                while (Invoice::where('serial', $serialNumber)->exists()) {
                    $serialNumber = $prfix . random_int(10000, 99999);
                }
                $invoice = new Invoice();
                $invoice->serial = $serialNumber;
                $invoice->price = $new_course->price;
                $invoice->currency = $get_parent_details->currency;
                $invoice->status = 0;
                $invoice->due_date = date('Y-m-d', time());
                $invoice->getway = $get_parent_details->payment_method;
                $invoice->parent_id = $get_parent_details->id;
                $invoice->member_course_id = ["$new_course->id"];
                $invoice->save();

                $new_course->has_invoice = $invoice->id;
                $new_course->save();
            } else {
                // is 2 => Combined

            }
        }
    }
    public function mark_as_absent(Request $request)
    {
        $request->validate([
            'class_id' => 'required|numeric',
            'absent_by' => 'required|numeric',
            'note' => 'nullable|string'
        ]);
        $familymember = MemberCourseDetails::select('student_id')->where('id', $request->class_id)->first();
        $familymemberData = FamilyMembers::select('name')->where('id', $familymember->student_id)->first();
        $message = '';
        $student_name = $familymemberData->name;
        if ($request->sendMessage == '0') {
            // default message
            if ($request->absent_by == "4") {

                $message = "*CLASS NOTIFICATION*\n*Student Name: $student_name*\n\nThe teacher has Marked the class for $student_name as an ABSENT Because our Admins at " . system_details()->company_name . " did not receive any notice from your side at least 1 hour before the class time.\n\n*There will be no Make-up class or adjustment in the invoice for this class.*\n\nPLEASE CHECK OUT THE POLICY FOR MORE DETAILS ABOUT ABSENCES :".route('student.privacy')."\n\n*Note:* If you have already informed our Admins in advance for this leave, please chat us.";
            } else {
                $message = "*Assalamu Alikum...*\n\nPlease keep in mind that the class for *$student_name* was marked as absent from your side and there will be a deduction from your salary.\n\nPlease check out policy for more details:\n" . route('teacher.privacy') . "\n\nJzakom Allah khairan.\n\n" .system_details()->company_name . " Support team";
            }
        }

        if ($request->sendMessage == '1') {
            // custtom message
            $request->validate([
                'message' => 'required|string',
            ]);
            $message = $request->message;
        }
        if ($request->absent_by == "4") {
            $parentId = MemberCourseDetails::select('parent_id', 'member_course_id')->where('id', $request->class_id)->first();
            $parentData = Student::select('phone', 'group_id')->where('id', $parentId->parent_id)->first();
            $sendToGroup = $parentData->group_id;
            $sendTonumber = $parentData->phone;

            $member_course_id = $parentId->member_course_id;
            $total_course__sessions = MemberCourseDetails::where('member_course_id', $member_course_id)->orderBy('student_date', 'ASC')->get();
            $last_session = $total_course__sessions->last();
            if ($last_session->id == $request->class_id) {
                $this->renew_course($request->class_id);
            }
        }

        if ($request->absent_by == "3") {
            $parentId = MemberCourseDetails::select('teacher_id')->where('id', $request->class_id)->first();
            $parentData = Teacher::select('phone', 'group_id')->where('id', $parentId->teacher_id)->first();
            $sendToGroup = $parentData->group_id;
            $sendTonumber = $parentData->phone;
        }

        DB::beginTransaction();

        $data = MemberCourseDetails::find($request->class_id)->update([
            'status' => $request->absent_by,
            'note'  => $request->note,
        ]);

        if ($request->sendMessage != '2') {
            // edit this function to check parent notification channal and send the report via it
            $data = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");
            if ($data == '404') {
                $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
            } 
        }

        DB::commit();
        return response()->json([
            'msg' => "Added successfully",
            'status' => 1
        ], 200);

        DB::rollBack();
        return response()->json([
            'msg' => "Something is wrong try again later",
            'status' => 0
        ], 200);
    }

    public function send_login_data(Request $request)
    {
        $request->validate([
            'type' => "required|string",
            'id' => 'required|numeric',
        ]);

        if ($request->type == 'teacher') {
            $parentData = Teacher::select('user_name', 'phone', 'group_id')->where('id', $request->id)->first();
            $sendToGroup = $parentData->group_id;
            $sendTonumber = $parentData->phone;
            $username = $parentData->user_name;
            $password = passwordsUpdate::select('password')->where([['user_type', '2'], ['user_id', $request->id]])->first()->password;
            $linkDirect = route('teacher.login.form');
        }
        if ($request->type == 'parent') {
            $parentData = Student::select('phone', 'user_name', 'group_id')->where('id', $request->id)->first();
            $sendToGroup = $parentData->group_id;
            $sendTonumber = $parentData->phone;
            $username = $parentData->user_name;
            $password = passwordsUpdate::select('password')->where([['user_type', '1'], ['user_id', $request->id]])->first()->password;
            $linkDirect = route('student.login.form');
        }

        $message = "*Your Login Details*\n\n*Direct link:* " . $linkDirect . "\n\n*Username:* $username\n*Password:* $password\n\n" . system_details()->company_name . " Support team";

        // $message = "*Loginde"
        // $data = Whatsapp_sender::create([
        //     'is_private' => '1',
        //     'group_id' => $sendToGroup,
        //     'number' => $sendTonumber,
        //     'alt_group' => system_details()->group_id,
        //     'message' => $message
        // ]);

        $data = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");
        if ($data == '404') {
            $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
        } 


        // return redirect()->back();
        if ($data) {
            return  response()->json([
                'msg' => "Sent successfully",
                'status' => 1
            ], 200);
        } else {
            return response()->json([
                'msg' => "Something is wrong try again later",
                'status' => 0
            ], 200);
        }
    }

    public function edit_one_class(Request $request)
    {
        return $request;
    }

    public function cancel_classes_reschdual(Request $request)
    {
        try {


            DB::beginTransaction();
            $request->validate([
                "cancel_by"     => "required|numeric",
                "class_id"      => "required|numeric",
                "makupclass"    => "required|numeric",
                "note"          => "nullable|string",
            ]);
            MemberCourseDetails::find($request->class_id)->update([
                'status'            => $request->cancel_by,
                'note'              => $request->note,
            ]);

            if ($request->makupclass == '0') {
                // auto make-up will applay

                $sourse__id_session = MemberCourseDetails::select('active_course_id', 'id', 'teacher_time', 'student_time', 'class_status', 'student_id', 'teacher_id', 'parent_id', 'member_course_id')->find($request->class_id);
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


                if ($request->has('sendMessage') and $request->sendMessage == '1') {
                    $request->validate([
                        "sendMessage"    => "required|numeric",
                    ]);
                    // send message two times for parent and teacher
                    $data1 = $this->whatsappSender("send-group-message", "POST", "$sendToGroupParent", "$messageParent");
                    $data2 = $this->whatsappSender("send-group-message", "POST", "$sendToGroupTeacher", "$messageTeacher");
                    if ($data1 == '404') {
                        $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroupParent", "$messageParent");
                    }
                    if ($data2 == '404') {
                        $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroupTeacher", "$messageTeacher");
                    } 
                }
            }

            if ($request->makupclass == '1') {
                $request->validate([
                    "date"          => "required|required|date|after_or_equal:today",
                    "time"          => "required|date_format:H:i",
                ]);
                // no make-up it is reschdual
                $classDetails = MemberCourseDetails::select('student_id', 'duration', 'parent_id', 'teacher_id', 'teacher_time', 'teacher_date', 'student_time', 'student_date')->find($request->class_id);

                $parentData = Student::select('timezone', 'group_id')->find($classDetails->parent_id);
                $sendToGroupParent = $parentData->group_id;

                $teacherDate = Teacher::select('timezone', 'group_id')->find($classDetails->teacher_id);
                $sendToGroupTeacher = $teacherDate->group_id;


                $date =  date("Y-m-d", strtotime($request->date));
                $time =  date("H:i", strtotime($request->time));

                $teacher_tz = $teacherDate->timezone; # get tz from DB
                $parent_tz  = $parentData->timezone; # get parent tz from DB
                $system_tz  = system_tz(); # get system tz from DB

                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $classDetails->duration;
                $teacher_id = $classDetails->teacher_id;

                $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);
                if ($checkTeacher[0]) {

                    $newClass = MemberCourseDetails::find($request->class_id)->replicate();

                    // MemberCourseDetails::find($request->class_id)->update([
                    $newClass->admin_date        = date('Y-m-d', strtotime($system_time));
                    $newClass->student_date      = $student_time;
                    $newClass->teacher_date      = date('Y-m-d', strtotime($teacher_time));
                    $newClass->admin_time        = date('H:i', strtotime($system_time));
                    $newClass->student_time      = $student_time;
                    $newClass->teacher_time      = date('H:i', strtotime($teacher_time));
                    $newClass->reschedual_from   = $request->class_id;
                    $newClass->status   = '1';
                    $newClass->re_status   = "9";

                    $newClass->save();
                    // ]);
                } else {
                    return response()->json([
                        'msg' => "Teacher has session in this time",
                        'status' => 0
                    ], 200);
                }

                $studentName = student_name($classDetails->student_id);
                $studentTime = date('h:i A', strtotime($classDetails->student_time));
                $oldTeacherTime = date('h:i A', strtotime($classDetails->teacher_time));

                $messageParent = "*DETAILS OF TODAY'S LESSON*\n\nThe session of *$studentName* at *$studentTime* is marked as canceled it will be made up at *$date " . date('h:i A', strtotime($time)) . "* Please be in time\n\njazakallah khayrn";

                $teacherNewDate = date('Y-m-d', strtotime($teacher_time));
                $teacherNewtime = date('h:i A', strtotime($teacher_time));

                $messageTeacher = "*DETAILS OF TODAY'S LESSON*\n\nSession of *$studentName* at *$oldTeacherTime* is marked as canceled it will be made up at *$teacherNewDate $teacherNewtime* Please Be in time\n\njazakallah khayrn";

                if ($request->has('sendMessage') and $request->sendMessage == '1') {
                    $request->validate([
                        "sendMessage"    => "required|numeric",
                    ]);
                    // send message two times for parent and teacher
                    $data1 = $this->whatsappSender("send-group-message", "POST", "$sendToGroupParent", "$messageParent");
                    $data2 = $this->whatsappSender("send-group-message", "POST", "$sendToGroupTeacher", "$messageTeacher");
                    if ($data1 == '404') {
                        $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroupParent", "$messageParent");
                    }
                    if ($data2 == '404') {
                        $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroupTeacher", "$messageTeacher");
                    } 
                }
            }
            DB::commit();
            return response()->json([
                'msg' => "Successfully",
                'status' => 1
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'msg' => $e,
                // 'msg' => "Something is wrong try again later",
                'status' => 0
            ], 200);
        }
    }

    public function changeStatus(Request $request, $id)
    {
        $new_request = MemberCourseDetails::findOrfail($id);
        $new_request->update(['status' => $request->status]);
        session()->flash('success', 'Update Class Status Successfully');
        return redirect()->back();
    }

    public function edit($user_id, $student_id, $course_member_id, $member_course_details_id)
    {
        $resource = $this->resource;
        $parent_id = $user_id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($student_id);
        $memberCourse = MemberCourse::findOrFail($course_member_id);
        $memberCourseDetails = MemberCourseDetails::findOrFail($member_course_details_id);
        // $languages = Language::select('id','code','name','name_native')->get();
        // $courses = Course::all();
        // $teachers = Teacher::where('status','Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count = $parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count);
        $hours_average = $parent_total_hours / $parent_family_member_count;
        $parent_member_courses = $parent->member_course()->where('status', 1)->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {

            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
        }
        $available_hours_count = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        $resource['action'] = 'Edit';

        return view('management.views.' . $this->resource['view'] . '.edit', compact(
            'resource',
            'parent_id',
            'hours_average',
            'parent',
            'item',
            'available_hours_count',
            'memberCourse',
            'memberCourseDetails'
        ));
    }

    public function update(Request $request, $user_id, $student_id, $course_member_id, $member_course_details_id)
    {

        // $request->all();
        $request->validate([
            'time' => 'required',
            'duration' => 'required|numeric',
            'date' => 'required|date|after:yesterday',
        ]);
        $student = FamilyMembers::find($student_id);
        $parent = Student::find($user_id);
        $member_course = MemberCourse::find($course_member_id);
        $parent_total_hours = $parent->total_hour;
        $parent_hour_rate = $parent->hour_rate;
        // $course_member = MemberCourse::find($course_member_id);
        $date = Carbon::createFromFormat('Y-m-d', $request['date'])->format('Y-m-d r');
        $first_section = explode(',', $date);
        $date = explode(' ', $first_section[0]);
        $new_date = $date[0];
        $new_name = $date[1];
        $schedual_item['date'] = $new_date;
        $schedual_item['time'] = $request->time;
        $schedual_item['day'] = $new_name;
        $schedual_item['duration'] = $request->duration;
        $arry_of_dates = [];
        $final_schedual = [];
        $total_member_course_duration = 0;
        $total_old_member_course_duration = 0;
        $total_member_course_price = 0;

        $total_member_course_duration = $request->duration;
        $today = Carbon::now()->format('Y-m-d');
        foreach ($member_course->member_course_details as $member_course_detail) {


            if ($member_course_detail->id != $member_course_details_id) {
                // $total_member_course_duration +=$member_course_detail->duration;
                $total_old_member_course_duration += $member_course_detail->duration;
            } else {
                // $total_member_course_duration+=$member_course_detail->duration;
            }
        }

        $request_suggested_total_hours = $member_course->total_hours;

        $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) - $total_old_member_course_duration;

        // return $total_old_member_course_duration;
        $total_member_course_hours = (($total_member_course_duration + $total_old_member_course_duration) / 60);
        // validation for total_member_course_hours
        $parent_member_courses = $parent->member_course()->where('status', 1)->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {

            if ($parent_member_course->id != $course_member_id) {
                $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
            }
        }
        // return $total_used_hours_of_parent_member_courses;
        $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        if (($total_member_course_hours > $total_unused_hours_of_parent_member_courses)) {
            // validation false
            // return 'here';
            session()->flash('danger', 'number of hourses of this course is greater than hourses allocated to parent');
            return back()->withInput();
        }

        // if(($total_member_course_hours + $total_unused_hours_of_parent_member_courses) > $parent_total_hours)
        // {
        //     // validation false
        //     // return 'here';
        //     session()->flash('danger', 'number of hourses of this course is greater than hourses allocated to parent');
        //     return back()->withInput();
        // }

        $total_member_course_hours;
        $total_member_course_price = $parent_hour_rate * $total_member_course_hours;


        $schedual_item['date'] = str_replace('T', ' ', $schedual_item['date']);
        $date =  date("Y-m-d", strtotime($schedual_item['date']));
        $time =  date("H:i", strtotime($schedual_item['time']));
        $date_time = date('Y-m-d H:i:s', strtotime("$date $time"));
        $End_Date = Carbon::parse($date_time, 'UTC')->addMinutes($schedual_item['duration']);
        $MemberCourseStartUTC = date('Y-m-d H:i:s', strtotime("$date $time"));
        $MemberCourseStartUTC = $this->convertTimeToUTCzone($MemberCourseStartUTC, 'UTC');
        $MemberCourseEndUTC = $this->convertTimeToUTCzone($End_Date,  'UTC');
        $MemberCourseStart = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseStartUTC, 'UTC');
        $MemberCourseEnd = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseEndUTC, 'UTC');
        // check teacher doesn't have any active trial same time
        $teacherMemberCourses = MemberCourse::where('teacher_id', $request['teacher_id'])
            ->where('family_member_id', '!=', $student_id)
            ->where('status', 1)
            ->get();
        foreach ($teacherMemberCourses as $teacherMemberCourse) {
            foreach ($teacherMemberCourse->member_course_details as $tecMemberCourses) {
                $teacherMemberCoursesStart = date('Y-m-d H:i:s', strtotime("$tecMemberCourses->date $tecMemberCourses->time"));
                $teacherMemberCoursesStart = $this->convertTimeToUTCzone($teacherMemberCoursesStart, 'UTC');
                $teacherMemberCoursesStart = Carbon::createFromFormat('Y-m-d H:i', $teacherMemberCoursesStart, 'UTC');
                $teacherMemberCoursesEnd = Carbon::parse($teacherMemberCoursesStart)->addMinutes($tecMemberCourses['duration']);
                $teacherMemberCourseDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $teacherMemberCoursesStart, 'UTC');
                $teacherMemberCourseDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $teacherMemberCoursesEnd, 'UTC');
                if (
                    (($teacherMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeStart->gte($MemberCourseStart)))
                    ||
                    (($teacherMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeEnd->lte($MemberCourseStart)))
                ) {
                    continue;
                } else {
                    $check['$MemberCourseStart'] = $MemberCourseStart;
                    $check['$MemberCourseEnd'] = $MemberCourseEnd;
                    $check['$teacherMemberCourseDateTimeStart'] = $teacherMemberCourseDateTimeStart;
                    $check['$teacherMemberCourseDateTimeEnd'] = $teacherMemberCourseDateTimeEnd;
                    $check['1st'] = (($teacherMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeStart->gte($MemberCourseStart)));
                    $check['2nd'] = (($teacherMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeEnd->lte($MemberCourseStart)));
                    session()->flash('danger', 'Teacher has another session in this time');
                    return back()->withInput();
                }
            }
        }

        $memberMemberCourses = MemberCourse::where('family_member_id', $student_id)
            ->where('course_id', '!=', $member_course->course_id)
            ->where('status', 1)
            ->get();
        foreach ($memberMemberCourses as $memberMemberCourse) {
            foreach ($memberMemberCourse->member_course_details as $memMemberCourse) {
                $studentMemberCoursesStart = date('Y-m-d H:i:s', strtotime("$memMemberCourse->date $memMemberCourse->time"));
                $studentMemberCoursesStart = $this->convertTimeToUTCzone($studentMemberCoursesStart, 'UTC');
                $studentMemberCoursesStart = Carbon::createFromFormat('Y-m-d H:i', $studentMemberCoursesStart, 'UTC');
                $studentMemberCoursesEnd = Carbon::parse($studentMemberCoursesStart)->addMinutes($memMemberCourse['duration']);
                $StudentMemberCourseDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $studentMemberCoursesStart, 'UTC');
                $StudentMemberCourseDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $studentMemberCoursesEnd, 'UTC');


                if ($memMemberCourse->id != $member_course_details_id) {
                    if (
                        (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)))
                        ||
                        (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)))
                    ) {
                        continue;
                    } else {
                        $check['$MemberCourseStart'] = $MemberCourseStart;
                        $check['$MemberCourseEnd'] = $MemberCourseEnd;
                        $check['$StudentMemberCourseDateTimeStart'] = $StudentMemberCourseDateTimeStart;
                        $check['$StudentMemberCourseDateTimeEnd'] = $StudentMemberCourseDateTimeEnd;
                        $check['1st'] = (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)));
                        $check['2nd'] = (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)));
                        session()->flash('danger', 'family member has another session in this time');
                        return back()->withInput();
                    }
                }
            }
        }






        // total_member_course_hours
        $member_course->update([
            'total_hours' => $total_member_course_hours,
            'price' => $total_member_course_price,

        ]);



        $member_course_detail = MemberCourseDetails::find($member_course_details_id);
        $member_course_detail->update([
            'date' => $schedual_item['date'],
            'time' => $schedual_item['time'],
            'duration' => $schedual_item['duration'],
            'day' => $schedual_item['day']
        ]);


        session()->flash('success', "Edit successfully");

        return redirect()->route('management.members.member_courses.show', [$user_id, $student_id, $course_member_id, $member_course_details_id]);
    }

    public function updateIfChanges($request, $id, $student_id, $member_course_id)
    {
        // return $request;
        $student = FamilyMembers::find($student_id);
        $parent = Student::find($id);
        $member_course = MemberCourse::find($member_course_id);
        $parent_total_hours = $parent->total_hour;
        $parent_hour_rate = $parent->hour_rate;
        $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']);
        $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d'));
        $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange));
        $arry_of_dates = [];
        $final_schedual = [];
        $total_member_course_duration = 0;
        $total_old_member_course_duration = 0;
        $total_member_course_price = 0;


        $today = Carbon::now()->format('Y-m-d');
        foreach ($member_course->member_course_details as $member_course_detail) {
            $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->date)->format('Y-m-d');
            $member_course_detail_date = Carbon::parse($member_course_detail_date);
            if ($member_course_detail_date->lessThanOrEqualTo($today)) {
                // $total_member_course_duration +=$member_course_detail->duration;
                $total_old_member_course_duration += $member_course_detail->duration;
            } else {
                // $member_course_detail->forceDelete();
            }
        }

        // return $total_member_course_duration;
        foreach ($dates as $index => $date) {
            $first_section = explode(',', $date);
            $date = explode(' ', $first_section[0]);
            $arry_of_dates[$index]['date'] = $date[0];
            $arry_of_dates[$index]['name'] = $date[1];
        }
        $request_suggested_total_hours = $request->suggested_total_hours;

        $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) - $total_old_member_course_duration;
        // return $dates ;
        foreach ($arry_of_dates as $index1 => $arry_of_date) {
            foreach ($request->schedule as $index2 => $sched) {
                if (isset($sched['value'])) {
                    if (!$sched['time']) {
                        return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                    }
                    if (!$sched['duration']) {
                        return back()->withErrors('somting went wrong some duration field on schedual is missing')->withInput();
                    }
                    $contains = str_contains($sched['value'], $arry_of_date['name']);
                    if ($contains == true) {
                        if ($request->suggested_total_hours != null) {
                            // $request_suggested_total_hours=$request->suggested_total_hours;
                            // $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) -$total_member_course_duration;
                            $total_member_course_duration;
                            // if(($request->suggested_total_hours * 60) >$total_member_course_duration){
                            if ($total_suggested_total_hours_after_edits > $total_member_course_duration) {
                                $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                $final_schedual[$index1]['time'] = $sched['time'];
                                $final_schedual[$index1]['duration'] = $sched['duration'];
                                $total_member_course_duration += $sched['duration'];
                            } else {
                            }
                        } else {
                            $final_schedual[$index1]['date'] = $arry_of_date['date'];
                            $final_schedual[$index1]['name'] = $arry_of_date['name'];
                            $final_schedual[$index1]['time'] = $sched['time'];
                            $final_schedual[$index1]['duration'] = $sched['duration'];
                            $total_member_course_duration += $sched['duration'];
                        }
                    } elseif ($contains == false) {
                    }
                } else {
                }
            }
        }

        $total_member_course_duration;

        if (count($final_schedual) <= 0) {
            return back()->withErrors('somting went wrong you must select at least one day from Schedule ')->withInput();
        }
        // return $total_old_member_course_duration;
        $total_member_course_hours = (($total_member_course_duration + $total_old_member_course_duration) / 60);
        // validation for total_member_course_hours
        $parent_member_courses = $parent->member_course()->where('status', 1)->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {

            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
        }
        // return $total_used_hours_of_parent_member_courses;
        $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        if (($total_member_course_hours > $total_unused_hours_of_parent_member_courses)) {
            // validation false
            // return 'here';
            session()->flash('danger', 'number of hourses of this course is greater than hourses allocated to parent');
            return back()->withInput();
        }

        $total_member_course_price = $parent_hour_rate * $total_member_course_hours;
        $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
        foreach ($final_schedual as $schedual_item) {
            $schedual_item;
            $schedual_item['date'] = str_replace('T', ' ', $schedual_item['date']);
            $date =  date("Y-m-d", strtotime($schedual_item['date']));
            $time =  date("H:i", strtotime($schedual_item['time']));
            $date_time = date('Y-m-d H:i:s', strtotime("$date $time"));
            $End_Date = Carbon::parse($date_time, 'UTC')->addMinutes($schedual_item['duration']);
            $MemberCourseStartUTC = date('Y-m-d H:i:s', strtotime("$date $time"));
            $MemberCourseStartUTC = $this->convertTimeToUTCzone($MemberCourseStartUTC, 'UTC');
            $MemberCourseEndUTC = $this->convertTimeToUTCzone($End_Date,  'UTC');
            $MemberCourseStart = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseStartUTC, 'UTC');
            $MemberCourseEnd = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseEndUTC, 'UTC');
            // check teacher doesn't have any active trial same time
            $teacherMemberCourses = MemberCourse::where('teacher_id', $request['teacher_id'])
                ->where('family_member_id', '!=', $student_id)
                ->where('status', 1)
                ->get();
            foreach ($teacherMemberCourses as $teacherMemberCourse) {
                foreach ($teacherMemberCourse->member_course_details as $tecMemberCourses) {
                    $teacherMemberCoursesStart = date('Y-m-d H:i:s', strtotime("$tecMemberCourses->date $tecMemberCourses->time"));
                    $teacherMemberCoursesStart = $this->convertTimeToUTCzone($teacherMemberCoursesStart, 'UTC');
                    $teacherMemberCoursesStart = Carbon::createFromFormat('Y-m-d H:i', $teacherMemberCoursesStart, 'UTC');
                    $teacherMemberCoursesEnd = Carbon::parse($teacherMemberCoursesStart)->addMinutes($tecMemberCourses['duration']);
                    $teacherMemberCourseDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $teacherMemberCoursesStart, 'UTC');
                    $teacherMemberCourseDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $teacherMemberCoursesEnd, 'UTC');
                    if (
                        (($teacherMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeStart->gte($MemberCourseStart)))
                        ||
                        (($teacherMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeEnd->lte($MemberCourseStart)))
                    ) {
                        continue;
                    } else {
                        $check['$MemberCourseStart'] = $MemberCourseStart;
                        $check['$MemberCourseEnd'] = $MemberCourseEnd;
                        $check['$teacherMemberCourseDateTimeStart'] = $teacherMemberCourseDateTimeStart;
                        $check['$teacherMemberCourseDateTimeEnd'] = $teacherMemberCourseDateTimeEnd;
                        $check['1st'] = (($teacherMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeStart->gte($MemberCourseStart)));
                        $check['2nd'] = (($teacherMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeEnd->lte($MemberCourseStart)));
                        session()->flash('danger', 'Teacher has another session in this time');
                        return back()->withInput();
                    }
                }
            }

            $memberMemberCourses = MemberCourse::where('family_member_id', $student_id)
                ->where('course_id', '!=', $request['course_id'])
                ->where('status', 1)
                ->get();
            foreach ($memberMemberCourses as $memberMemberCourse) {
                foreach ($memberMemberCourse->member_course_details as $memMemberCourse) {
                    $studentMemberCoursesStart = date('Y-m-d H:i:s', strtotime("$memMemberCourse->date $memMemberCourse->time"));
                    $studentMemberCoursesStart = $this->convertTimeToUTCzone($studentMemberCoursesStart, 'UTC');
                    $studentMemberCoursesStart = Carbon::createFromFormat('Y-m-d H:i', $studentMemberCoursesStart, 'UTC');
                    $studentMemberCoursesEnd = Carbon::parse($studentMemberCoursesStart)->addMinutes($memMemberCourse['duration']);
                    $StudentMemberCourseDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $studentMemberCoursesStart, 'UTC');
                    $StudentMemberCourseDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $studentMemberCoursesEnd, 'UTC');
                    if (
                        (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)))
                        ||
                        (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)))
                    ) {
                        continue;
                    } else {
                        $check['$MemberCourseStart'] = $MemberCourseStart;
                        $check['$MemberCourseEnd'] = $MemberCourseEnd;
                        $check['$StudentMemberCourseDateTimeStart'] = $StudentMemberCourseDateTimeStart;
                        $check['$StudentMemberCourseDateTimeEnd'] = $StudentMemberCourseDateTimeEnd;
                        $check['1st'] = (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)));
                        $check['2nd'] = (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)));
                        session()->flash('danger', 'family member has another session in this time');
                        return back()->withInput();
                    }
                }
            }
        }
        $inputs['total_hours'] = $total_member_course_hours;
        $inputs['price'] = $total_member_course_price;
        $inputs['start_date'] = $request['start_date'];
        $inputs['family_member_id'] = $student_id;
        $inputs['teacher_id'] = $request['teacher_id'];
        $inputs['course_id'] = $request['course_id'];
        $inputs['parent_id'] = $parent->id;
        $inputs['status'] = 1;

        $member_course->update($inputs);
        // $member_course = MemberCourse::create($inputs);

        $member_course->schedule = $request['schedule'];
        $member_course->save();


        $today = Carbon::now()->format('Y-m-d');
        foreach ($member_course->member_course_details as $member_course_detail) {
            $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->date)->format('Y-m-d');
            $member_course_detail_date = Carbon::parse($member_course_detail_date);
            if ($member_course_detail_date->lessThanOrEqualTo($today)) {
                // return 'here 1';
            } else {
                $member_course_detail->forceDelete();
            }
        }

        foreach ($final_schedual as $item) {
            MemberCourseDetails::create(
                [
                    'member_course_id' => $member_course->id,
                    'day' => $item['name'],
                    'date' => $item['date'],
                    'time' => $item['time'],
                    'duration' => $item['duration'],
                    'status' => '1',
                    'type' => '1'
                ]
            );
        }

        session()->flash('success', __('dashboard.updated'));
        return redirect()->route('management.members.show', $id);
    }

    public function add_classes(Request $request)
    {
        $request->validate([
            'member_course_id' => 'required|numeric',
            'date' => 'required|after:yesterday',
            'time' => 'required',
            'duration' => 'required|numeric',
            'teacher' => 'required|numeric',
            'accounting_statement' => 'required|numeric',
            // 'value.*' => 'required',
        ]);
        $date =  date("Y-m-d", strtotime($request->date));
        $time =  date("H:i", strtotime($request->time));
        $memberCourse = MemberCourse::find($request->member_course_id);
        if ($request->teacher == "0") {
            $teacherID = $memberCourse->teacher_id;
        } else {
            $teacherID = $request->teacher;
        }
        $parentID = $memberCourse->parent_id;
        $childID = $memberCourse->family_member_id;

        $teacher_tz = teacher_tz($teacherID); # get tz from DB
        $parent_tz  = parent_tz($parentID); # get parent tz from DB
        $system_tz  = system_tz(); # get system tz from DB

        $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
        $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
        $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

        $duration = $request['duration'];
        $teacher_id = $teacherID;
        $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);


        if ($checkTeacher[0]) {
            $datefor = Carbon::parse($date); // Replace with your date
            $shortDayName = $datefor->format('D');
            # this is mean no classes found in this date and time according to teacher
            $classesinputs['parent_id']             = $parentID;
            $classesinputs['student_id']            = $childID;
            $classesinputs['teacher_id']            = $teacherID;
            $classesinputs['user_id']               = Auth::user()->id;
            $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
            $classesinputs['student_date']          = $student_time;
            $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
            $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
            $classesinputs['student_time']          = $student_time;
            $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
            $classesinputs['day']                   = day_code($shortDayName);
            $classesinputs['duration']              = $duration;
            $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
            $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
            $classesinputs['class_status']          = $memberCourse->status; # Status of payment (course status)
            $classesinputs['accounting_statement']  = $request->accounting_statement; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
            $classesinputs['active_course_id']      = $memberCourse->course_id;
            $classesinputs['member_course_id']      = $request->member_course_id;
            MemberCourseDetails::create($classesinputs);
            session()->flash('success', "Added successfully");
            return redirect()->back();
        } else {
            # this is mean classes found in this date and time according to teacher
            session()->flash('danger', "$checkTeacher[1]");
            // return redirect()->route('management.members.show', $student_id)->withInput();
            return redirect()->back()->withInput();
        }
    }

    public function destroy($user_id, $student_id, $course_member_id, $member_course_details_id)
    {
        $member_course_detail = MemberCourseDetails::find($member_course_details_id);
        $member_course = MemberCourse::find($course_member_id);
        $member_course_rate = $member_course->price / $member_course->total_hours;
        $member_course->total_hours = $member_course->total_hours - ($member_course_detail->duration / 60);
        $member_course->save();
        $member_course->price = $member_course_rate *  $member_course->total_hours;
        $member_course->save();
        $member_course_detail->delete();

        // if (is_null($student->deleted_at)) {
        //     $student->delete();

        // session()->flash('success', "Deleted successfully");
        // } else {
        //     $student->forceDelete();
        //     session()->flash('success', "Force delete successfully");
        // }
        session()->flash('success', "Deleted successfully");
        return back();
    }

    public function member_class_details($id)
    {

        $data = MemberCourseDetails::where('id', $id)->first();
        // return $data->activity_log ;
        $timeline = Activity::where([['log_name', 'Classes'], ['subject_id', $id]])->orderBy('id', 'DESC')->paginate(150);
        $queues = Class_queue::where('class_id', $id)->orderBy('id', 'ASC')->get();
        $counter = 1;
        return view('management.views.member_course_details.show_class_details', compact('data', 'timeline', 'queues', 'counter'));
    }

    public function member_course_details($id)
    {
        // $data = MemberCourse::with('member_course_details')->where('id', $id)->first();
        $data = MemberCourse::with(['member_course_details' => function ($query) {
            $query->orderBy('student_date', 'ASC'); // Replace 'column_name' with the actual column you want to order by
        }])->where('id', $id)->first();
        //  $data = MemberCourseDetails::select('status','student_date', 'student_time', 'active_course_id','student_id', 'teacher_id', 'duration','summary','homework', 'note','files')->where('member_course_id', $id)->orderBy('id', 'ASC')->paginate(30);
        return view('management.views.member_course_details.show_course_details', compact('data'));
    }

    public function history_getdetails(Request $request)
    {
        // return $request;
        $sliderDelete = Activity::where('id', $request->id)->get()->first();


        $val = $sliderDelete->changes();

        $de = '<table class="table table-striped table-bordered table-hover table-responsive ">
                    <thead>
                        <tr>
                        <th scope="col">#</th>
                        <th scope="col" class="bg-primary text-white">Target </th>
                        <th scope="col" class="bg-danger text-white">Old Value </th>
                        <th scope="col" class="bg-success text-white">New value</th>
                        </tr>
                    </thead>
                    <tbody>';
        $counter = 1;
        foreach ($val['old'] as $attribute => $old) {
            $bb = $val['attributes'][$attribute];
            if ($attribute == "status") {
                $old = getStatusBadge($old);
                $bb = getStatusBadge($bb);
            }
            $de .= "<tr>
                        <th scope='row'>" . $counter++ . "</th>
                        <td><b>$attribute</b></td>
                        <td>$old</td>
                        <td>" . $bb . "</td>
                        </tr>";
        }

        $de .= "</tbody>
                    </table>
                    ";
        return response()->json([
            "status"    => '1',
            "msg"       => $de
        ]);
    }
}
