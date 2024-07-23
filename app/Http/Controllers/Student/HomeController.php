<?php

namespace App\Http\Controllers\Student;

use App\Models\DefaultMemberCourse;
use Carbon\Carbon;
use Stripe\Stripe;
use App\Models\Group;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Advertis;
use App\Models\Libirary;
use Stripe\PaymentIntent;
use App\Models\Transaction;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\Payment_mode;
use App\Models\GroupSessions;
use App\Models\Cancel_request;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Stripe\StripeClient;

class HomeController extends Controller
{

    private $id;
    private $timezone;

    public function showTodaySessions(Request $request)
    {
        $parentid = $this->id();
        $st_timezone = Auth::guard('student')->user()->timezone;
        $today_search = Carbon::parse(now($st_timezone))->format('Y-m-d');

        if (!empty($request->input('date'))) {
            if (str_contains($request->input('date'), 'to')) {
                $newDate = explode(' to ', $request->input('date'));
                $date1 = $newDate[0];
                $date2 = $newDate[1];
                $normal_sessions = MemberCourseDetails::whereIn('class_status', ['1', '2'])
                    ->where('parent_id', $parentid)
                    ->where('student_date', '>=', $date1)
                    ->where('student_date', '<=', $date2)
                    ->orderBy('student_date', 'ASC')->get();

                $group_sessions = GroupSessions::whereIn('class_status', ['1', '2'])
                    ->where('parent_id', $parentid)->join('groups', 'group_sessions.group_id', '=', 'groups.id')
                    ->select('group_sessions.*', 'groups.teacher_id as teacher_id', 'groups.course_id as active_course_id')
                    ->get();
                $group_sessions->map(function ($session) {
                    $session['type'] = 3;
                    return $session;
                });
                $sname = $normal_sessions->merge($group_sessions);
                $today = "['$date1' , '$date2']";
            } else {
                $date1 = $request->input('date');
                $sname = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['parent_id', $parentid], ['student_date', $date1]])->orderBy('student_date', 'ASC')->get();

                $today = "['$date1']";
            }
            return view('student.views.todaySessions', compact('sname', 'today', 'today_search'));
        }
        $today = "'" . Carbon::parse(now(), $st_timezone)->format('Y-m-d') . "'";
        $normal_sessions = MemberCourseDetails::whereIn('class_status', ['1', '2', '5'])->where([['parent_id', $parentid], ['student_date', $today_search]])->orderBy('student_date', 'ASC')->get();
        $group_sessions = GroupSessions::whereIn('class_status', ['1', '2', '5'])->where([['parent_id', $parentid], ['student_date', $today_search]])->get();
        $sname = $normal_sessions->merge($group_sessions);

        // return $sname;

        return view('student.views.todaySessions', compact('sname', 'today', 'today_search'));
    }

    public function id()
    {
        return $this->id = Auth::guard('student')->user()->id;
    }
    public function deleteStudent($id)
    {
        Advertis::where('id', $id)->update([
            'close_student' => json_encode(array_merge(
                json_decode(Advertis::find($id)->close_student, true) ?? [],
                [auth('student')->user()->id]
            )),
        ]);

        return redirect()->back();
    }
    public function home()
    {

        $parentid = $this->id();
        $user = Auth::guard('student')->user();
        $st_timezone = $user->timezone;
        $today_search = Carbon::parse(now($st_timezone));
        $today = "'" . Carbon::parse(now(), $st_timezone)->format('Y-m-d') . "'";
        $teachersAndStudents = $this->getTeachersAndStudents($user->member_course);
        $data = $this->getParentCoursesData($today_search);

        return view('student.home', compact('today', 'today_search', 'teachersAndStudents', 'data'));
    }
    public function attachement($id)
    {
        // $id = "NA==";
        $id_ = base64_decode($id);
        $session = MemberCourseDetails::find($id_);
        return view('student.views.attachement', compact('session'));
    }
    private function getTeachersAndStudents($user_courses)
    {
        $teachersAndStudents = [];
        foreach ($user_courses as $user_course) {
            $teacher = Teacher::find($user_course->teacher_id);
            $student = FamilyMembers::where("parent_id", $user_course->parent_id)->first();
            $teachersAndStudents["$teacher->first_name $teacher->last_name"] = [explode(" ", $student->name)[0], $teacher->image];
        }

        return $teachersAndStudents;
    }

    private function getParentCoursesData($search_date)
    {
        $total_hours = 0;
        $remaining_hours = 0;
        $taken_hours = 0;

        // getting normal sessions

        $courses = MemberCourse::with('member_course_details')->where('parent_id', $this->id)->whereIn('status', ['1', '2', '5'])->get(); // get all courses with their sessions
        $trials = MemberCourseDetails::where([['parent_id', $this->id], ['type', '2']])->whereIn('class_status', ['1', '2', '5'])->get(); // get all trials with their sessions

        $today_sessions = [];


        foreach ($courses as $course) {
            $total_hours += $course->total_hours;

            foreach ($course->member_course_details as $session) {
                if ($session->status == 1 || $session->status == 2 || $session->status == 10) {  // (pending / waiting / running)

                    $remaining_hours += $session->duration / 60;
                } else if ($session->status == 8 || $session->status == 4) { // (absent / taken)

                    $taken_hours += $session->duration / 60;
                }
                $student_date = Carbon::parse($session->student_date);
                if ($student_date->format('Y-m-d') == $search_date->format('Y-m-d')) {
                    $today_sessions[] = $session;
                }
            }
        }

        foreach ($trials as $trial) {
            $student_date = Carbon::parse($trial->student_date);
            if ($student_date->toDateString() == $search_date->toDateString()) {
                $today_sessions[] = $trial;
            }
        }


        $groups_sessions = GroupSessions::where('parent_id', $this->id)->whereIn('class_status', [1, 2, 5])
            ->join('groups', 'group_sessions.group_id', '=', 'groups.id')
            ->select('group_sessions.*', 'groups.total_hours as group_total_hours', 'groups.students as group_students', 'groups.teacher_id as teacher_id')
            ->get(); // get all groups with their sessions

        $done_groups = [];

        $group_sessions = [];


        foreach ($groups_sessions as $session) {
            if (!in_array($session->group_id, $done_groups)) {
                $parent_childs_in_group = FamilyMembers::where('parent_id', $this->id)->whereIn('id', array_keys(json_decode($session->group_students, true)))->select('id')->get();
                $total_hours += $session->group_total_hours * count($parent_childs_in_group);
                $done_groups[] = $session->group_id;
            }

            if ($session->status == 1 || $session->status == 2 || $session->status == 10) {  // (pending / waiting / running)

                $remaining_hours += $session->duration / 60;
            } else if ($session->status == 8 || $session->status == 4) { // (absent / taken)
                $taken_hours += $session->duration / 60;
            }

            $student_date = Carbon::parse($session->student_date, $session->parent->timezone);
            if ($student_date->toDateString() == $search_date->toDateString()) {
                $group_sessions[] = $session;
            }
        }

        return [$total_hours, $remaining_hours, $taken_hours, $today_sessions, $group_sessions];
    }
    /*
    public function timetable()
    {
        $student = Auth::guard('student')->user();
        $arry_of_days = collect([ 'Mon' => null, 'Tue' => null, 'Wed' => null, 'Thu' => null, 'Fri' => null,'Sat' => null, 'Sun' => null]);
        $arry = array( 'Mon' => null, 'Tue' => null, 'Wed' => null, 'Thu' => null, 'Fri' => null ,'Sat' => null, 'Sun' => null);
        // return $arry_of_days;
        if ($student->member_course) {
            $member_courses = $student->member_course;
            foreach ($member_courses as $member_course) {
                $schedule = $member_course->schedule;
                $schedule = json_decode($schedule);
                if ($schedule) {
                    foreach ($schedule as $sched) {
                        foreach ($arry_of_days->keys() as $index => $arry_of_day) {
                            // return $arry_of_day;
                            if ($sched->value == $arry_of_day) {
                                $new_data = array(
                                    'Course name' => $member_course->course->name,
                                    'Student name' => student_name($member_course->family_member_id),
                                    'Teacher name' => teacher_name($member_course->teacher_id),
                                    'Class time' => date('h:i A', strtotime($sched->time)),
                                    'Class duration' => $sched->duration,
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

        //  $data = array('courses' => $member_courses);
        $data = array_filter($member_courses, function ($value) {
            return $value !== null;
        });
        // return response()->json($data, 200);
        return view('student.views.timetable', compact('data'));
    }
*/
    public function timetable()
    {
        $id = Auth::guard('student')->user()->id;
        $teacher_schedule = $this->getTeacherSchedule($id);
        $data = Student::findOrFail($id);
        $resource['action'] = 'Timetable';

        return view('student.views.timetable', compact(
            'data',
            // 'total_teaching_hours',
            'resource',
            // 'count_of_teacher_students',
            // 'list_of_teacher_students',
            'teacher_schedule'
        ));
    }

    public function getTeacherSchedule($teacher_id)
    {
        $data = Student::find($teacher_id);
        $arr_of_hours = [];

        $startTime = strtotime('23:45');
        for ($i = 0; $i < 96; $i++) {

            $hour = date('H:i', $startTime = strtotime("+15 minutes", $startTime));
            $arr_of_hours[] = $hour;
        }
        $arry_of_days = collect([
            'Sat' => $arr_of_hours, 'Sun' => $arr_of_hours, 'Mon' => $arr_of_hours,
            'Tue' => $arr_of_hours, 'Wed' => $arr_of_hours, 'Thu' => $arr_of_hours, 'Fri' => $arr_of_hours
        ]);
        // $arry_of_hours=collect(['Sat'=>null,'Sun'=>null,'Mon'=>null,'Tue'=>null,'Wed'=>null,'Thu'=>null,'Fri'=>null]);
        $arry = array(
            '0' => $arr_of_hours, '1' => $arr_of_hours, '2' => $arr_of_hours,
            '3' => $arr_of_hours, '4' => $arr_of_hours, '5' => $arr_of_hours, '6' => $arr_of_hours
        );
        $courses = $data->member_course()->whereIn('status', [1, 2])->get();
        if ($courses) {
            $member_courses = $courses;
            foreach ($member_courses as $member_course) {
                $schedule = $member_course->schedule;
                $schedule = json_decode($schedule);
                if ($schedule) {
                    foreach ($schedule as $sched) {
                        foreach ($arry_of_days as $index => $arry_of_day) {
                            if (day_name_fun($sched->value) == day_name_fun($index)) {

                                $new_data_v1 = ['student_name' => $member_course->family_member->name, 'duration' => $sched->duration, 'student_id' => $member_course->family_member_id, 'course_id' => $member_course->id, 'course_status' => $member_course->status];


                                $timeParts = explode(':', $sched->time);

                                // Create a Carbon instance for the current date and set the time
                                // $currentDate = Carbon::now(parent_tz($member_course->parent_id)); // Current date and time
                                // $currentDate = $this->getCurrentTimeInTimezone(parent_tz($member_course->parent_id)); // Current date and time

                                // $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time

                                // // Convert the time to the desired timezone
                                // $convertedTime = $currentDate->setTimezone(teacher_tz($member_course->teacher_id));

                                // Format the converted time as 'h:i a'
                                // $formattedTime = $sched->time->format('H:i');
                                $formattedTime = date('H:i', strtotime($sched->time));

                                // if ($convertedTime->isSameDay()) {
                                $arry[day_name_fun($index)][$formattedTime] = $new_data_v1;
                                // } else if ($convertedTime->isNextDay()) {
                                //     $newindex = (day_name_fun($index) + 8) % 7;
                                //     $arry[$newindex][$formattedTime] = $new_data_v1;
                                // } else {
                                //     $newindex = (day_name_fun($index) + 6) % 7;
                                //     $arry[$newindex][$formattedTime] = $new_data_v1;
                                // }
                            } else {
                            }
                        }
                    }
                }
            }
            // return $member_courses =$arry;
            return $arry;
        } else {
            $member_courses = null;
        }
    }
    public function studentslist()
    {
        $data = FamilyMembers::where('parent_id', $this->id())->get();
        return view('student.views.studentslist', compact('data'));
    }

    public function change_class_status(Request $request)
    {
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d h:i');

        $class_duration = MemberCourseDetails::find($request->class_id);
        if ($class_duration->status == '1' and is_null($class_duration->s_start_at)) {
            $this->sendClassUpdateByAllMethods($request->class_id, "1", null, null, null, 1);

            MemberCourseDetails::find($request->class_id)->update([
                "status" => '2',
                "s_start_at" => $today,
            ]);
            return response()->json([
                'status' => '2',
                'link_class' => meating_link_from_session($request->class_id)

            ]);
        }

        if ($class_duration->status == '2' and is_null($class_duration->s_start_at)) {
            MemberCourseDetails::find($request->class_id)->update([
                "status" => '10',
                "s_start_at" => $today,
            ]);
            return response()->json([
                'status' => '10'
            ]);
        }
    }


    public function library(Request $request)
    {
        $request->validate([
            'query' => 'nullable|string',
            'query' => 'nullable|string'
        ]);
        $query = $request->query('query');
        $selectedCategory = $request->query('filter');

        if ($selectedCategory == 0) {
            if (!is_null($query)) {
                $posts = Libirary::where('name', 'LIKE', "%$query%")->paginate(100);
            } else {
                $posts = Libirary::whereNotNull('category_id')->paginate(100);
            }
        } else {
            if (!is_null($query)) {
                $posts = Libirary::where([['category_id', $selectedCategory], ['name', 'LIKE', "%$query%"]])->paginate(100);
            } else {
                $posts = Libirary::where('category_id', $selectedCategory)->paginate(100);
            }
        }

        $categories = Libirary::whereNull('category_id')->get();

        return view('student.views.library', compact('posts', 'categories', 'selectedCategory', 'query'));
    }

    public function billing()
    {
        $parentid = Auth::guard('student')->user()->id;

        $total_invoice = Invoice::where([['parent_id', $parentid], ['serial', '!=', null]])->get();
        return view('student.views.billing', compact('total_invoice'));
    }

    public function history($id)
    {
        $parentid = $this->id();
        //       return $id = Auth::guard('student')->user()->id;
        $sname = student_name($id);
        $data = MemberCourseDetails::select('student_date', 'student_time', 'active_course_id', 'student_id', 'teacher_id', 'duration', 'summary', 'homework', 'note', 'files', 'status')->where([['status', '!=', '1'], ['student_id', $id]])->orderBy('student_date', 'ASC')->paginate(30);
        $groupsession = GroupSessions::select('student_date', 'student_time', 'student_id', 'duration', 'status', 'session_id')->where([['status', '!=', '1'], ['student_id', $id]])->orderBy('student_date', 'ASC')->paginate(30);

        $students = FamilyMembers::where('parent_id', $parentid)->get();
        return view('student.views.history', compact('data', 'groupsession', 'students', 'sname'));
    }
    public function history_fillter(Request $request)
    {
        $filter = $request->filter;
        $parentid = $this->id();
        $students = FamilyMembers::where('parent_id', $parentid)->get();
        // Get the student's ID from the request
        $id = $request->id;
        // Get the student's name

        if (is_null($filter)) {
            $sname = "All Student";
        } else {
            $sname = student_name($filter);
        }
        // Retrieve historical data if student ID is provided
        $data = MemberCourseDetails::where([
            ['status', '!=', '1'],
            ['parent_id', $parentid]
        ])->whereIn('class_status', ['1', '2'])
            ->orderBy('student_date', 'DESC')
            ->paginate(30);
        $groupsession = GroupSessions::select('student_date', 'student_time', 'student_id', 'duration', 'status', 'session_id')->where([['status', '!=', '1'], ['parent_id', $parentid]])->orderBy('student_date', 'ASC')->paginate(30);

        if ($filter) {
            $data = MemberCourseDetails::where([
                ['status', '!=', '1'],
                ['student_id', $filter]
            ])->whereIn('class_status', ['1', '2'])
                ->orderBy('student_date', 'DESC')
                ->paginate(30);
            $groupsession = GroupSessions::select('student_date', 'student_time', 'student_id', 'duration', 'status', 'session_id')->where([['status', '!=', '1'], ['student_id', $filter]])->orderBy('student_date', 'ASC')->paginate(30);
        }
        return view('student.views.history', compact('data', 'sname', 'students', 'groupsession'));
    }
    public function course_details($id)
    {
        // $sname = student_name($id);
        $data = MemberCourseDetails::select('student_date', 'member_course_id', 'student_time', 'active_course_id', 'student_id', 'teacher_id', 'duration', 'summary', 'homework', 'note', 'files', 'status')->where('member_course_id', $id)->paginate(30);
        $spical_course = MemberCourse::find($data[0]->member_course_id);
        $hours_duration = $spical_course->total_hours * 60;
        // $data[0]->member_course_id
        $counter = 0;
        $val = 0;
        $dura = 0;
        $mergedDetails = [];
        /////////////////////////////////////////////////////////////l
        foreach ($data as $detail) {
            if ($detail->status != 1) {
                $counter += $detail->duration;
            }
            if ($detail->status == 8 || $detail->status == 4) {
                $dura += $detail->duration;
            }
            if ($val < $hours_duration || in_array($detail->status, [8, 5, 4, 3])) {
                $val += $detail->duration;
                $mergedDetails[] = $detail;
            } elseif ($counter >= $hours_duration || in_array($detail->status, [8, 5, 4, 3,])) {
                if ($detail->status == 1) {
                    $mergedDetails[] = $detail;
                    break;
                    $data->pop();
                }
            } else {
                $data->pop();
            }
        }
        return view('student.views.history_course', compact('data', 'mergedDetails'));
    }

    public function privacyPolicy()
    {
        return view('student.views.privacy');
    }


    public function Cancel_request(Request $request)
    {

        if ($request->type == '0') {
            // is reschedual
            $request->validate([
                "class_id" => "required|numeric",
                "teacher_id" => "required|numeric",
                "date" => "required|required|date|after_or_equal:today",
                "time" => "required|date_format:H:i",
                "type" => "required",
            ]);
            $date = date("Y-m-d", strtotime($request->date));
            $time = date("H:i", strtotime($request->time));
            $teacherDate = Teacher::select('timezone')->find($request->teacher_id);
            $class_duration = MemberCourseDetails::select('id', 'duration', 'member_course_id')->find($request->class_id);


            $teacher_tz = $teacherDate->timezone; # get tz from DB
            $parent_tz = $this->timezone(); # get parent tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $duration = $class_duration->duration;
            $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                ->where([['teacher_id', $request->teacher_id], ['member_course_id', '!=', $class_duration->member_course_id]])
                ->whereHas('member_course', function ($query) {
                    $query->whereIn('status', ['0', '1', '2', '3']);
                })
                ->get();
            $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                ->where('teacher_id', $request->teacher_id)
                ->where('id', '!=', $class_duration->id)
                ->whereIn('class_status', ['0', '1', '2', '3'])
                ->get();

            $result = checkAvailablitiyTeacher($teacher_time, $duration, $default_courses, $check_sessions);

            if ($result[0]) {
                Cancel_request::create([
                    "class_id" => $request->class_id,
                    "user_id" => $this->id(),
                    "to_user" => $request->teacher_id,
                    "status" => '0',
                    "type" => '2', # 2->is reschedual ## 1-> makup
                    "date" => $request->date,
                    "time" => $request->time,
                    "timezone" => $this->timezone(),
                    "user_type" => '1',  # 1-> student # 2-> teacher
                ]);
                return response()->json([
                    'msg' => "Sent request successfully",
                    'status' => 1
                ]);
            } else {
                return response()->json([
                    'msg' => "Teacher has session in this time",
                    'status' => 0
                ], 200);
            }
        }

        if ($request->type == '1') {
            // is makup
            $request->validate([
                "class_id" => "required|numeric",
                "type" => "required",
            ]);
            $session = MemberCourseDetails::select('type', 'teacher_id')->find($request->class_id);
            if ($session->type == "2") {
                return response()->json([
                    'msg' => "Can't makeup for Trial session ",
                    'status' => 0
                ]);
            }
            Cancel_request::create([
                "class_id" => $request->class_id,
                "user_id" => $this->id(),
                "to_user" => $session->teacher_id,
                "status" => '0',
                "type" => '1', # 2->is reschedual ## 1-> makup
                "timezone" => $this->timezone(),
                "user_type" => '1',  # 1-> student # 2-> teacher
            ]);
            $this->sendClassUpdateByAllMethods($request->class_id, "9");  // student
            return response()->json([
                'msg' => "Sent request successfully, You still have to be in the class on time until you receive a response from Admin ",
                'status' => 1
            ]);
        }
        return response()->json([
            'msg' => "Bad entries",
            'status' => 0
        ]);
    }

    public function timezone()
    {
        return $this->id = Auth::guard('student')->user()->timezone;
    }

    public function pay_paypal_invoice(Request $request)
    {
        $invoice = base64_decode($request->id);
        $data = Invoice::with('parent', 'manual_invoices')->where('serial', $invoice)->first();
        $courses = [];
        if ($data->group_id) {
            $courses = Group::where('id', $data->group_id)->get();
        } else {
            if ($data->member_course_id)
                $courses = MemberCourse::whereIn('id', $data->member_course_id)->get();
        }
        $payment_mode = Payment_mode::find($data->parent->payment_method);
        if ($payment_mode->payment_method != 1) {
            $payment_mode = Payment_mode::where('payment_method', 1)->first();
        }

        return view('student.views.payinvoice', compact('data', 'courses', 'payment_mode'));
    }

    public function pay_strip_invoice(Request $request)
    {
        $invoice = base64_decode($request->id);
        $data = Invoice::with('parent', 'manual_invoices')->where('serial', $invoice)->first();
        $courses = [];
        if ($data->group_id) {
            $courses = Group::where('id', $data->group_id)->get();
        } else {
            if ($data->member_course_id)
                $courses = MemberCourse::whereIn('id', $data->member_course_id)->get();
        }
        $payment_mode = Payment_mode::find($data->parent->payment_method);
        if ($payment_mode->payment_method != 2) {
            $payment_mode = Payment_mode::where('payment_method', 2)->first();
        }
        $secdrft = $this->createStripeOrderSecretKey($data, $payment_mode->key2);
        return view('student.views.paystripinvoice', compact('data', 'courses', 'secdrft', 'payment_mode'));
    }

    public function createStripeOrderSecretKey($invoice, $secretKey)
    {
        // Initialize Stripe client
        $stripe = new StripeClient($secretKey);

        // Calculate the total amount
        $total = $invoice->price * (1 - $invoice->discount) * (1 + $invoice->fees) + $invoice->additional;
        foreach ($invoice->manual_invoices as $manual_invoice) {
            $total += $manual_invoice->price * (1 - $manual_invoice->discount) * (1 + $manual_invoice->fees) + $manual_invoice->additional;
        }

        // Check if payment intent already exists
        if (!is_null($invoice->stripe_payment_intent_id)) {
            // Retrieve the existing payment intent
            $paymentIntent = $stripe->paymentIntents->retrieve($invoice->stripe_payment_intent_id);
            // Update the payment intent amount if necessary
            if ($paymentIntent->amount !== round($total, 2) * 100) {
                $paymentIntent = $stripe->paymentIntents->update(
                    $invoice->stripe_payment_intent_id,
                    ['amount' => round($total, 2) * 100]
                );
            }
        } else {
            // Create a new payment intent
            $paymentIntent = $stripe->paymentIntents->create([
                'amount' => round($total, 2) * 100,
                'currency' => $invoice->currency,
                'payment_method_types' => ['card']
            ]);

            // Save the payment intent ID to the invoice
            $invoice->stripe_payment_intent_id = $paymentIntent->id;
            $invoice->save();
        }

        // Prepare the output with the client secret
        $output = [
            'clientSecret' => $paymentIntent->client_secret,
            // 'id' => $paymentIntent->id,
        ];

        return json_encode($output);
    }


    public function pay_custom(Request $request)
    {
        $invoice = base64_decode($request->id);
        $data = Invoice::with('parent', 'manual_invoices')->where('serial', $invoice)->first();
        $courses = [];
        if ($data->group_id) {
            $courses = Group::where('id', $data->group_id)->get();
        } else {
            if ($data->member_course_id)
                $courses = MemberCourse::whereIn('id', $data->member_course_id)->get();
        }
        $payment_mode = Payment_mode::find($data->parent->payment_method);
        if ($payment_mode->payment_method != 3) {
            $payment_mode = Payment_mode::where('payment_method', 3)->first();
        }
        return view('student.views.paycustom', compact('data', 'courses', 'payment_mode'));
    }

    public function confirm_strip(Request $request, $callback, $secretKey)
    {
        //         $callback; # serial number of invoice
        //         $request;
        // $secretKey = "rk_test_51NrHu1AYMkjVOl3OSA5yL3Z1OdNwZj7N7FoXS8KBgM9z6XhAzrd32MpCxGLRbE9UzWxh8pFJXGh7bbmZXgNaetD900Wo2vPv2l";

        $invoice_serial = base64_decode($callback);
        $invoice = Invoice::with('parent')->where('serial', $invoice_serial)->first();

        $stripe = new StripeClient($secretKey);

        $payment = $stripe->paymentIntents->retrieve($request->payment_intent, []);

        if ($payment->id === $request->payment_intent and $payment->status === "succeeded") {
            if (!$invoice) {
                session()->flash('danger', "Something is wrong, contact us");
                // return redirect()->route('management.members.show', $student_id)->withInput();
                return redirect()->route('student.payment.failed', $callback);
            }

            DB::beginTransaction();
            Invoice::where('serial', $invoice_serial)->update([
                'status' => '1'
            ]);
            MemberCourse::where('has_invoice', $invoice->id)->update([
                'status' => '1'
            ]);
            if (!is_null($invoice->member_course_id)) {
                MemberCourseDetails::whereIn('member_course_id', $invoice->member_course_id)->update([
                    'class_status' => '1'
                ]);
            }

            $depart = Transaction::create([
                "head" => 'Invoice',
                "description" => "Invoice from student dashboard via strip",
                "basic" => $payment->amount,
                "additional" => 0,
                "taxes" => 0,
                "total" => $payment->amount,
                "currancy" => ucwords($payment->currency),
                "getway" => 'Strip',
                "transaction_id" => $payment->id,
                "type" => '1',
                "invoice_id" => $invoice->id
            ]);
            $this->sendConfirmationInvoicesPaid($invoice->parent_id, 0);
            $this->sendConfirmationInvoicesPaid($invoice->parent_id, 1);
            if ($depart) {

                DB::commit();
                return redirect()->route('student.payment.success');
            } else {
                DB::rollBack();
                return redirect()->route('student.payment.failed', $callback);
            }
        }
    }

    public function paymentsuccess()
    {
        return view('student.views.paymentsuccess');
    }

    public function paymentfailed($serial)
    {
        return view('student.views.paymentfailed', compact($serial));
    }

    public function success(Request $request)
    {

        if ($request->orderStatus == 'COMPLETED') {
            $invoice = Invoice::where('serial', $request->serial)->first();
            if (!$invoice) {
                return response()->json([
                    "status" => '0',
                    "msg" => 'Something is wrong please refresh page and try again'
                ]);
            }
            $request->validate([
                'amount' => ["required"],
                'currency' => ["required"],
                'orderStatus' => ["required"],
                'payee_address' => ["required"],
                'transactionId' => ["required"],
            ]);

            DB::beginTransaction();
            Invoice::where('serial', $request->serial)->update([
                'status' => '1'
            ]);
            MemberCourse::where('has_invoice', $invoice->id)->update([
                'status' => '1'
            ]);
            if (!is_null($invoice->member_course_id)) {
                MemberCourseDetails::whereIn('member_course_id', $invoice->member_course_id)->update([
                    'class_status' => '1'
                ]);
            }


            $depart = Transaction::create([
                "head" => 'Invoice',
                "description" => "Paypal Invoice from student dashboard",
                "basic" => $request->amount,
                "additional" => 0,
                "taxes" => 0,
                "total" => $request->amount,
                "currancy" => $request->currency,
                "getway" => 'Paypal',
                "transaction_id" => $request->transactionId,
                "type" => '1',
                "invoice_id" => $invoice->id
            ]);
            $this->sendConfirmationInvoicesPaid($invoice->parent_id, 0);
            $this->sendConfirmationInvoicesPaid($invoice->parent_id, 1);
            if ($depart) {

                DB::commit();
                return response()->json([
                    "status" => '1',
                    "msg" => 'Payment Successfully',
                ]);
            } else {
                DB::rollBack();
                return response()->json([
                    "status" => '0',
                    "msg" => 'Something is wrong please refresh page and try again'
                ]);
            }
        } else {
            return response()->json([
                "status" => '0',
                "msg" => "Payment uncompleted"
            ]);
        }
    }

    public function error()
    {
        return 'User declined the payment!';
    }

    public function logout()
    {
        return view('student.views.logout');
    }
}
