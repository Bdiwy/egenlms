<?php

namespace App\Http\Controllers\Management;

use App\Models\Conflicts;
use App\Models\DefaultMemberCourse;
use DateTime;
use Exception;
use Spatie\Activitylog\Models\Activity;
use Validator;
use Carbon\Carbon;
use App\Models\Trial;
use App\Models\Course;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\fmcToken;
use App\Models\Language;
use Carbon\CarbonPeriod;
use App\Mail\InvoiceEmail;
use App\Models\Stopstudent;
use App\Models\UserNotifay;
use App\Models\UserSetting;

use Illuminate\Support\Str;

use App\Models\MemberCourse;
use App\Models\SystemNotify;
use App\Traits\CheckInvoice;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class MemberCourseController extends Controller
{

    use CheckInvoice;


    private $resources = 'member_courses';
    private $resource = [
        'route' => 'management.members.member_courses',
        'view' => "member_courses",
        'icon' => "user-secret",
        'title' => "Families Members Courses",
        'action' => "",
        'header' => "Families Members Courses"
    ];

    public function index($user, $id)
    {
        // return $user ;
        //        return $data = MemberCourse::orderBy('id', 'DESC')->with('parent:first_name,last_name')->paginate(100);
        $data = MemberCourse::where('family_member_id', $id)->orderBy('id', 'DESC')->with(
            ['course' => function ($query) {
                $query->get('name');
            }, 'teacher' => function ($query) {
                $query->get('first_name');
            }, 'family_member' => function ($query) {
                $query->get('name');
            }]
        )->paginate(100);
        $resource = $this->resource;
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'resource'));
    }


    public function indexFamilyMemberCourses()
    {
        // return $user ;
        //        return $data = MemberCourse::orderBy('id', 'DESC')->with('parent:first_name,last_name')->paginate(100);
        $data = MemberCourse::orderBy('id', 'DESC')->with(
            ['course' => function ($query) {
                $query->get('name');
            }, 'teacher' => function ($query) {
                $query->get('first_name');
            }, 'family_member' => function ($query) {
                $query->get('name');
            }]
        )->paginate(100);
        $resource = $this->resource;
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'resource'));
    }


    // FamilyMemberCoursesByParent
    public function FamilyMemberCoursesByParent(Request $request)
    {
        if ($request->student_id) {
            $student_id = $request->student_id;
            $currency = Student::whereIn('id', $student_id)->first()->currency;
            $data = MemberCourse::whereIn('parent_id', $student_id)->get();
        } else {
            $data = MemberCourse::all();
            $currency = null;
        }

        foreach ($data as $item) {
            $item->name = $item->course->name . ' ( for student : ' . $item->family_member->name . ' )';
        }
        return response()->json(['currency' => $currency, 'data' => $data]);
    }

    // CalculateFamilyMemberCoursesTotalPrice
    public function CalculateFamilyMemberCoursesTotalPrice(Request $request)
    {
        if ($request->member_courses_id) {
            $member_courses_id = $request->member_courses_id;
            $data = MemberCourse::whereIn('id', $member_courses_id)->get()->sum('price');
        } else {
            $data = 0;
        }
        return response()->json($data);
    }

    public function seesion_homework(Request $request)
    {

        $request->validate([
            'session__id' => 'required',
        ]);
        $this->sendClassUpdateByAllMethods($request->session__id, 5);
        return redirect()->back();

    }

    public function getCourseSchedule($id)
    {
        $member_course = MemberCourse::find($id);
        // $member_course->schedule ;
        $schedule = json_decode($member_course->schedule);
        // $answers = OrderImportantInfoResource::collection($order->important_questions);
        return response()->json($schedule);
    }

    public function checkScheduleAvailability(Request $request)
    {
//        return $request;
        $containsValue = false;
        foreach ($request->schedule as $item) {
            if (isset($item['value'])) {
                $containsValue = true;
                break;
            }
        }

        if (!$containsValue) {
            return response()->json([
                "msg" => "Please Provide At Least 1 Day",
                "status" => 0
            ]);
        }

        $parent = Student::find($request->parent_id);
        $course_type = $parent->course_type;
        $total_hour_parent_duration = $parent->total_hour * 60;

        switch ($request->type) {
            case 0: //store
                $max_course_duration = $request->suggested_total_hours * 60;

                $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                    ->where('teacher_id', $request->teacher_id)
                    ->whereHas('member_course', function ($query) {
                        $query->whereIn('status', ['0', '1', '2', '3']);
                    })
                    ->get();
                $sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration', 'member_course_id')
                    ->whereIn('class_status', ['0', '1', '2', '3'])
                    ->where('teacher_id', $request->teacher_id)->get();

                break;
            case 1: // update
                $usedHours = MemberCourseDetails::whereIn('status', ['4', '8'])->where('member_course_id', $request->member_course_id)->sum('duration');
                $max_course_duration = ($request->suggested_total_hours * 60) - $usedHours;

                $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                    ->where([['teacher_id', $request->teacher_id], ['member_course_id', '!=', $request->member_course_id]])
                    ->whereHas('member_course', function ($query) {
                        $query->whereIn('status', ['0', '1', '2', '3']);
                    })
                    ->get();
                $sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                    ->where([['teacher_id', $request->teacher_id], ['member_course_id', '!=', $request->member_course_id]])
                    ->whereIn('class_status', ['0', '1', '2', '3'])
                    ->get();
                break;
        }

        $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
        $total_course_duration = 0;
        $unseen_total_course_duration = 0;
        $dates = [];
        $counter = 0;
        $startDates = Carbon::createFromFormat('Y-m-d', $request['start_date']);
        $currentDate = $startDates->copy();

        if ($course_type == "0") {
            $invoice_date = Carbon::now('UTC')->setDay($parent->invoice_day);
            if ($invoice_date->diffInDays($startDate, false) <= 0) {  // check if invoice date is before start date; if so, get the next invoice date
                $invoice_date->addMonth();
            }
            $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
        } else if ($course_type == "1") {
            $condition = $total_course_duration < $max_course_duration;
        } else if ($course_type == "2") {
            $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
        } else {
            return response()->json([
                "msg" => "Invalid Course Type",
                "status" => 0
            ]);
        }

        while ($condition) {
            foreach ($request->schedule as $item) {
                // Check if the value is present and matches the current day's English day name
                if (isset($item['value']) && $currentDate->shortEnglishDayOfWeek == $item['value']) {
                    if (!$item['time']) {
                        return response()->json([
                            "msg" => "someting went wrong times field on schedual is missing",
                            "status" => 0
                        ]);
                    }

                    if (!$item['duration']) {
                        return response()->json([
                            "msg" => "someting went wrong duration field on schedual is missing",
                            "status" => 0
                        ]);
                    }

                    if ($course_type == "2") {
                        if ($total_course_duration >= $max_course_duration) {
                            if ($total_course_duration + $unseen_total_course_duration + $item['duration'] >= $total_hour_parent_duration) {
                                $remaining = $total_hour_parent_duration - $total_course_duration - $unseen_total_course_duration;
                                $dates[$counter]['duration'] = $remaining;
                                $unseen_total_course_duration += $remaining;
                            } else {
                                $unseen_total_course_duration += $item['duration'];
                                $dates[$counter]['duration'] = $item['duration'];
                            }
                        } else {
                            if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                $remaining = $max_course_duration - $total_course_duration;
                                $dates[$counter]['duration'] = $remaining;
                                $total_course_duration += $remaining;
                            } else {
                                $total_course_duration += $item['duration'];
                                $dates[$counter]['duration'] = $item['duration'];
                            }
                        }
                    } else if ($course_type == "1") {

                        if ($total_course_duration + $item['duration'] > $max_course_duration) {
                            $remaining = $max_course_duration - $total_course_duration;
                            $dates[$counter]['duration'] = $remaining;
                            $total_course_duration += $remaining;
                        } else {
                            $total_course_duration += $item['duration'];
                            $dates[$counter]['duration'] = $item['duration'];
                        }
                    } else {
                        $total_course_duration += $item['duration'];
                        $dates[$counter]['duration'] = $item['duration'];
                    }

                    $dates[$counter]['date'] = $currentDate->format('Y-m-d');
                    $dates[$counter]['name'] = $currentDate->shortEnglishDayOfWeek;
                    $dates[$counter]['time'] = $item['time'];
                    $counter++;
                }
            }
            $currentDate->addDay();
            if ($course_type == "0") {
                $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
            } else if ($course_type == "1") {
                $condition = $total_course_duration < $max_course_duration;
            } else if ($course_type == "2") {
                // subscription
                $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
            }
        }

        $final_result = ["status" => 1, "sessions" => ["conflict_number" => 0, "conflicted_sessions" => []], "courses" => ["conflict_number" => 0, "conflicted_courses" => []]];

        $teacher_tz = teacher_tz($request->teacher_id); # get tz from DB
        $parent_tz = $parent->timezone; # get parent tz from DB

        foreach ($dates as $date) {
            $duration = $date['duration'];
            switch ($request->mode) {
                case 0: // student
                    $student_date = date("Y-m-d", strtotime($date['date']));
                    $student_time = date("H:i", strtotime($date['time']));

                    $student_time = date('Y-m-d H:i', strtotime("$student_date $student_time")); # date time to run in the function to get teacher time when equal student time
                    $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                    break;
                case 1: // teacher
                    $teacher_time = date("Y-m-d H:i", strtotime($date['date'] . " " . $date['time'])); # get teacher time from student time (helper function in  public_helper.php)
                    break;
            }

            $result = checkAvailablitiyTeacher($teacher_time, $duration, $default_courses, $sessions);
            if (!$result[0]) {
                $final_result["sessions"]["conflict_number"] += $result[1]["conflicted_sessions_number"];
                foreach ($result[1]["sessions"] as $session_conflict) {
                    $final_result["sessions"]["conflicted_sessions"][] = $session_conflict;
                }

                $final_result["courses"]["conflict_number"] += $result[2]["conflicted_courses_number"];
                foreach ($result[2]["courses"] as $course_conflict) {
                    $final_result["courses"]["conflicted_courses"][] = $course_conflict;
                }

                $final_result["status"] = 0;
            }
        }

        $msg = "Teacher " . teacher_name($request->teacher_id) . " has " . ($final_result["sessions"]["conflict_number"] != 0 ? "<b>" . $final_result["sessions"]["conflict_number"] . " session" . ($final_result["sessions"]["conflict_number"] > 1 ? "s" : null) . "</b>" : null) . ($final_result["courses"]["conflict_number"] != 0 ? ($final_result["sessions"]["conflict_number"] != 0 ? " and " : null) . "<b>" . $final_result["courses"]["conflict_number"] . " default course" . ($final_result["courses"]["conflict_number"] > 1 ? "s" : null) . "</b>" : null) . " conflicting with schedule";

        if ($final_result["sessions"]["conflict_number"] == 1 and $final_result["courses"]["conflict_number"] == 0) {
            $msg = $final_result["sessions"]["conflicted_sessions"][0];
        }

        if ($final_result["sessions"]["conflict_number"] == 0 and $final_result["courses"]["conflict_number"] == 1) {
            $msg = $final_result["courses"]["conflicted_courses"][0];
        }

        return response()->json([
            "msg" => $msg,
            "status" => $final_result["status"]
        ]);
    }

    public function store(Request $request, $id, $student_id)
    {
//        return $request;
        $request->validate([
            'start_date' => 'required',
            'suggested_total_hours' => 'nullable|numeric',
            'teacher_id' => 'required|numeric',
            'course_id' => 'required|numeric',
            'schedule' => 'required|array',
            's_hour_rate' => 'required|numeric',
            't_hour_rate' => 'required|numeric'
            // 'value.*' => 'required',
        ]);

        try {
            DB::beginTransaction();
            $parent = Student::find($id);
            $parent_hour_rate = $parent->hour_rate; # total parent hours
            $course_type = $parent->course_type;
            $max_course_duration = $request->suggested_total_hours * 60;
            $total_hour_parent_duration = $parent->total_hour * 60;

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $total_course_duration = 0;
            $unseen_total_course_duration = 0;
            $dates = [];
            $counter = 0;
            $startDates = Carbon::createFromFormat('Y-m-d', $request['start_date']);
            $currentDate = $startDates->copy();
            // Add four weeks to the start date
            // $dateAfterFourWeeks = $startDates->copy()->addWeeks(4);
            if ($course_type == "0") {
                $invoice_date = Carbon::now('UTC')->setDay($parent->invoice_day);
                if ($invoice_date->diffInDays($startDate, false) <= 0) {  // check if invoice date is before start date; if so, get the next invoice date
                    $invoice_date->addMonth();
                }
                $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
            } else if ($course_type == "1") {

                $condition = $total_course_duration < $max_course_duration;

            } else if ($course_type == "2") {
                // subscription
                // Add condition to check if the current date is not equal to the date after four weeks
                $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
            } else {
                session()->flash('danger', 'Unknown Course Type, please Ensure the course type from the parent profile');
                return redirect()->back()->withInput();
            }
            // $current_week = 1;
            while ($condition) {
                foreach ($request->schedule as $item) {
                    // Check if the value is present and matches the current day's English day name
                    if (isset($item['value']) && $currentDate->shortEnglishDayOfWeek == $item['value']) {
                        if (!$item['time']) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return back()->withInput();
                        }

                        if (!$item['duration']) {
                            session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                            return back()->withInput();
                        }

                        if ($course_type == "2") {
                            if ($total_course_duration >= $max_course_duration) {
                                if ($total_course_duration + $unseen_total_course_duration + $item['duration'] >= $total_hour_parent_duration) {
                                    $remaining = $total_hour_parent_duration - $total_course_duration - $unseen_total_course_duration;
                                    $dates[$counter]['duration'] = $remaining;
                                    $unseen_total_course_duration += $remaining;
                                } else {
                                    $unseen_total_course_duration += $item['duration'];
                                    $dates[$counter]['duration'] = $item['duration'];
                                }
                            } else {
                                if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                    $remaining = $max_course_duration - $total_course_duration;
                                    $dates[$counter]['duration'] = $remaining;
                                    $total_course_duration += $remaining;
                                } else {
                                    $total_course_duration += $item['duration'];
                                    $dates[$counter]['duration'] = $item['duration'];
                                }
                            }
                        } else if ($course_type == "1") {

                            if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                //   dd( $total_course_duration );
                                $remaining = $max_course_duration - $total_course_duration;
                                $dates[$counter]['duration'] = $remaining;
                                $total_course_duration += $remaining;
                            } else {
                                $total_course_duration += $item['duration'];
                                $dates[$counter]['duration'] = $item['duration'];
                            }
                        } else {
                            $total_course_duration += $item['duration'];
                            $dates[$counter]['duration'] = $item['duration'];
                        }

                        $dates[$counter]['date'] = $currentDate->format('Y-m-d');
                        $dates[$counter]['name'] = $currentDate->shortEnglishDayOfWeek;
                        $dates[$counter]['time'] = $item['time'];
                        $counter++;
                    }
                }
                $currentDate->addDay();
                if ($course_type == "0") {
                    $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
                } else if ($course_type == "1") {
                    $condition = $total_course_duration < $max_course_duration;
                } else if ($course_type == "2") {
                    // subscription
                    $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
                }
            }

            $total_member_course_hours = $total_course_duration / 60;
            if ($course_type == "0") {
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $parent->total_hour; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $parent->total_hour; # price of course
                }
            } else if ($course_type == "1") {
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $total_member_course_hours; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $total_member_course_hours; # price of course
                }
            } else if ($course_type == "2") {
                // subscription
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $parent->total_hour; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $parent->total_hour; # price of course
                }
            }
            // invoice creation
            $prfix = substr(system_details()->company_name, 0, 2);
            $serialNumber__course = $prfix . random_int(10000, 99999);
            while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                $serialNumber__course = $prfix . random_int(10000, 99999);
            }
            // create member course
            $inputs = $request->only(['duration', 'teacher_id', 'course_id',]);
            $inputs['serial'] = $serialNumber__course;
            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['update_hours'] = $total_member_course_hours;
            // $request->suggested_total_hours

            // $inputs['total_hours'] = $total_member_course_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['family_member_id'] = $student_id;
            $inputs['parent_id'] = $parent->id;
            $inputs['status'] = 0;
            $inputs['parent_hour_rate'] = $request->s_hour_rate_type == 1 ? $request->s_hour_rate : null;
            $inputs['teacher_hour_rate'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate : null;
            $member_course = MemberCourse::create($inputs);
            $allowedColumns = ['total_hours', 'price', 'family_member_id', 'parent_id', 'teacher_id', 'teacher_hour_rate', 'parent_hour_rate', 'schedule', 'course_id'];
            $filteredInputs = array_intersect_key($inputs, array_flip($allowedColumns));
            $filteredInputs['member_course_id'] = $member_course->id;
            $default_course = DefaultMemberCourse::create($filteredInputs);
            $originalArray = $request['schedule'];
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });
            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);

            $filteredArray_new = [];
            foreach ($filteredArray as $filteredArr) {
                $teacher_tz = teacher_tz($request->teacher_id);
                $new_filter_arr_time = convertTimeByTimezone($filteredArr['time'], $parent->timezone, $teacher_tz);

                $timeParts = explode(':', $filteredArr['time']); // time according to teacher timezone
                $currentDate = Carbon::parse("$timeParts[0]:$timeParts[1]", 'UTC'); // Current date and time
                $convertedTime = $currentDate->copy()->addHours($this->getTimezoneDiff($parent->timezone, $teacher_tz));

                if ($convertedTime->isSameDay()) {
                    $new_filter_arr_value = $filteredArr['value'];
                } else if ($convertedTime->isNextDay()) {
                    $newindex = (day_name_fun($filteredArr['value']) + 8) % 7;
                    $new_filter_arr_value = day_name($newindex, 'short');
                } else {
                    $newindex = (day_name_fun($filteredArr['value']) + 6) % 7;
                    $new_filter_arr_value = day_name($newindex, 'short');
                }

                $filteredArr['time'] = $new_filter_arr_time;
                $filteredArr['value'] = $new_filter_arr_value;
                $filteredArray_new[] = $filteredArr;
            }

            // Now, $filteredArray will only contain the items with the "value" key
            $member_course->schedule = $filteredArray;
            $default_course->schedule = $filteredArray;
            // $member_course->t_schedule = $filteredArray_new;
            $member_course->save();
            $default_course->save();
            $this->sendCourseUpdateByAllMethods($member_course->id, $member_course->satatus, courseupdate: "courseupdates_student", reciever: 0);
            $this->sendCourseUpdateByAllMethods($member_course->id, $member_course->satatus, courseupdate: "course_updates", reciever: 1);

            // create sessions in member course details
            foreach ($dates as $schedual_item) {

                $date = date("Y-m-d", strtotime($schedual_item['date']));
                $time = date("H:i", strtotime($schedual_item['time']));

                $teacher_tz = teacher_tz($inputs['teacher_id']); # get tz from DB
                $parent_tz = $parent->timezone; # get parent tz from DB
                $system_tz = system_tz(); # get system tz from DB

                $student_time = date('Y-m-d H:i', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $schedual_item['duration'];
                $teacher_id = $inputs['teacher_id'];

                $classesinputs['parent_id'] = $id;
                $classesinputs['student_id'] = $student_id;
                $classesinputs['teacher_id'] = $teacher_id;
                $classesinputs['user_id'] = Auth::user()->id;
                $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date'] = $student_time;
                $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                $classesinputs['student_time'] = $student_time;
                $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                $classesinputs['day'] = day_code($schedual_item['name']);
                $classesinputs['duration'] = $duration;
                $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                $classesinputs['price'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate * $duration / 60 : null;
                $classesinputs['class_status'] = 0; # Status of payment (course status)
                $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id'] = $inputs['course_id'];
                $classesinputs['member_course_id'] = $member_course->id;
                MemberCourseDetails::create($classesinputs);
            }
            if ($request->createInvoice == 1) {
                if (!empty($parent->payment_method)) {
                    // add invoice
                    $prfix = substr(system_details()->company_name, 0, 2);
                    $serialNumbers = Invoice::pluck('serial')->toArray();
                    do {
                        $serialNumber = $prfix . random_int(10000, 99999);
                    } while (in_array($serialNumber, $serialNumbers));
                    $invoice = new Invoice();
                    $invoice->serial = $serialNumber;
                    $invoice->price = $total_member_course_price;
                    $invoice->currency = $parent->currency;
                    $invoice->status = 0;
                    $invoice->due_date = date('Y-m-d', time());
                    $invoice->parent_id = $parent->id;
                    $invoice->member_course_id = ["$member_course->id"];
                    $invoice->save();

                    $member_course->has_invoice = $invoice->id;
                    $member_course->save();

                    $this->sendInvoiceNotificationByAllMethods($parent->id, $invoice->id);
                } else {
                    session()->flash('danger', "Can't Send invoice becuase parent hasn't payment method");
                    // return redirect()->route('management.members.show', $student_id)->withInput();
                    return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
                }
            }

            DB::commit();
            session()->flash('success', "Create Course successfully");
            return redirect()->route('management.members.show', $student_id);
        } catch (Exception $e) {

            DB::rollBack();
//            session()->flash('danger', $e->getMessage());
            session()->flash('danger', "Something is error try again later");
            // return redirect()->route('management.members.show', $student_id)->withInput();
            return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
        }
    }

    public function create(Request $request, $id, $family_member_id)
    {
        $resource = $this->resource;
        $parent_id = $id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($family_member_id);
        $languages = Language::select('id', 'code', 'name', 'name_native')->get();
        $courses = Course::all();
        $teachers = Teacher::where('status', 'Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count = $parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count);
        $hours_average = $parent_total_hours / $parent_family_member_count;
        $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2', '3'])->where('has_invoice', '!=', '-1')->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {

            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
        }
        $available_hours_count = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        $total_courses_hour_count = $parent->member_course()->whereIn('status', [0, 1, 2])->sum('total_hours');
        // return$hours_average;
        return view('management.views.' . $this->resource['view'] . '.create', compact('resource', 'parent_id', 'hours_average', 'parent', 'languages', 'courses', 'teachers', 'item', 'available_hours_count', 'total_courses_hour_count'));
    }

    public function store_free_course(Request $request, $id, $student_id)
    {
        // return $request;
        $student = FamilyMembers::find($student_id);
        $request->validate([
            'start_date' => 'required|after:yesterday',
            'suggested_total_hours' => 'required|numeric',
            'teacher_id' => 'required|numeric',
            'course_id' => 'required|numeric',
            'schedule' => 'required|array',
            's_hour_rate' => 'required|numeric',
            't_hour_rate' => 'required|numeric'
            // 'value.*' => 'required',
        ]);
        try {

            $containsValue = false;
            foreach ($request->schedule as $item) {
                if (isset($item['value'])) {
                    $containsValue = true;
                    break;
                }
            }

            if (!$containsValue) {
                session()->flash('danger', 'Please Select At Least 1 Day');
                return redirect()->back()->withInput();
            }

            DB::beginTransaction();
            $parent = Student::find($id);
            $parent_hour_rate = $parent->hour_rate; # total parent hours
            $course_type = $parent->course_type;
            $total_hour_parent_duration = $parent->total_hour * 60;
            $max_course_duration = $request->suggested_total_hours * 60;

            $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                ->where('teacher_id', $request->teacher_id)
                ->whereHas('member_course', function ($query) {
                    $query->whereIn('status', ['0', '1', '2', '3']);
                })
                ->get();
            $sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                ->whereIn('class_status', ['0', '1', '2', '3'])
                ->where('teacher_id', $request->teacher_id)->get();


            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $total_course_duration = 0;
            $unseen_total_course_duration = 0;
            $currentDate = $startDate->copy();
            $dates = [];
            $counter = 0;
            if ($course_type == "0") {
                $invoice_date = Carbon::now('UTC')->setDay($parent->invoice_day);
                if ($invoice_date->diffInDays($startDate, false) <= 0) {  // check if invoice date is before start date; if so, get the next invoice date
                    $invoice_date->addMonth();
                }
                // return $invoice_date;
                $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
            } else if ($course_type == "1") {
                $condition = $total_course_duration < $max_course_duration;
            } else if ($course_type == "2") {
                // subscription
                $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
            } else {
                session()->flash('danger', 'Unknown Course Type, please Ensure the course type from the parent profile');
                return redirect()->back()->withInput();
            }
            while ($condition) {
                foreach ($request->schedule as $item) {
                    // Check if the value is present and matches the current day's English day name
                    if (isset($item['value']) && $currentDate->shortEnglishDayOfWeek == $item['value']) {
                        if (!$item['time']) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return back()->withInput();
                        }

                        if (!$item['duration']) {
                            session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                            return back()->withInput();
                        }

                        if ($course_type == "2") {
                            if ($total_course_duration >= $max_course_duration) {
                                if ($total_course_duration + $unseen_total_course_duration + $item['duration'] >= $total_hour_parent_duration) {
                                    $remaining = $total_hour_parent_duration - $total_course_duration - $unseen_total_course_duration;
                                    $dates[$counter]['duration'] = $remaining;
                                    $unseen_total_course_duration += $remaining;
                                } else {
                                    $unseen_total_course_duration += $item['duration'];
                                    $dates[$counter]['duration'] = $item['duration'];
                                }
                            } else {
                                if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                    $remaining = $max_course_duration - $total_course_duration;
                                    $dates[$counter]['duration'] = $remaining;
                                    $total_course_duration += $remaining;
                                } else {
                                    $total_course_duration += $item['duration'];
                                    $dates[$counter]['duration'] = $item['duration'];
                                }
                            }
                        } else if ($course_type == "1") {
                            if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                $remaining = $max_course_duration - $total_course_duration;
                                $dates[$counter]['duration'] = $remaining;
                                $total_course_duration += $remaining;
                            } else {
                                $total_course_duration += $item['duration'];
                                $dates[$counter]['duration'] = $item['duration'];
                            }
                        } else {
                            $total_course_duration += $item['duration'];
                            $dates[$counter]['duration'] = $item['duration'];
                        }
                        $dates[$counter]['date'] = $currentDate->format('Y-m-d');
                        $dates[$counter]['name'] = $currentDate->shortEnglishDayOfWeek;
                        $dates[$counter]['time'] = $item['time'];
                        // $dates[$counter]['duration'] = $item['duration'];
                        $counter++;
                    }
                }
                $currentDate->addDay();
                if ($course_type == "0") {
                    $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
                } else if ($course_type == "1") {
                    $condition = $total_course_duration < $max_course_duration;
                } else if ($course_type == "2") {
                    // subscription
                    $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
                }
            }

            $total_member_course_hours = $total_course_duration / 60;
            if ($course_type == "0") {
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $parent->total_hour; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $parent->total_hour; # price of course
                }
            } else if ($course_type == "1") {
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $total_member_course_hours; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $total_member_course_hours; # price of course
                }
            } else if ($course_type == "2") {
                // subscription
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $parent->total_hour; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $parent->total_hour; # price of course
                }
            }

            $prfix = substr(system_details()->company_name, 0, 2);
            $serialNumber__course = $prfix . random_int(10000, 99999);
            while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                $serialNumber__course = $prfix . random_int(10000, 99999);
            }
            // create member course
            $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
            $inputs['serial'] = $serialNumber__course;
            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['family_member_id'] = $student_id;
            $inputs['teacher_id'] = $request['teacher_id'];
            $inputs['course_id'] = $request['course_id'];
            $inputs['parent_id'] = $parent->id;
            $inputs['parent_hour_rate'] = $request->s_hour_rate_type == 1 ? $request->s_hour_rate : null;
            $inputs['teacher_hour_rate'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate : null;
            $inputs['status'] = 1;
            $member_course = MemberCourse::create($inputs);
            $allowedColumns = ['total_hours', 'price', 'family_member_id', 'parent_id', 'teacher_id', 'teacher_hour_rate', 'parent_hour_rate', 'schedule', 'course_id'];
            $filteredInputs = array_intersect_key($inputs, array_flip($allowedColumns));
            $filteredInputs['member_course_id'] = $member_course->id;
            $default_course = DefaultMemberCourse::create($filteredInputs);

            $mesg = "update active course";
            $this->sendCourseUpdateByAllMethods($member_course->id, $member_course->satatus, courseupdate: "courseupdates_student", customMessage: $mesg, reciever: 0);
            $this->sendCourseUpdateByAllMethods($member_course->id, $member_course->satatus, courseupdate: "course_updates", customMessage: $mesg, reciever: 1);


            $originalArray = $request['schedule'];
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            // Now, $filteredArray will only contain the items with the "value" key
            $member_course->schedule = $filteredArray;
            $default_course->schedule = $filteredArray;
            $member_course->has_invoice = '-1';
            $member_course->save();
            $default_course->save();
            // create sessions in member course details
            foreach ($dates as $schedual_item) {

                $date = date("Y-m-d", strtotime($schedual_item['date']));
                $time = date("H:i", strtotime($schedual_item['time']));

                $teacher_tz = teacher_tz($inputs['teacher_id']); # get tz from DB
                $parent_tz = $parent->timezone; # get parent tz from DB
                $system_tz = system_tz(); # get system tz from DB

                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $schedual_item['duration'];
                $teacher_id = $inputs['teacher_id'];
                $checkTeacher = checkAvailablitiyTeacher($teacher_time, $duration, $default_courses, $sessions);


                if ($checkTeacher[0]) {
                    # this is mean no classes found in this date and time according to teacher
                    $classesinputs['parent_id'] = $id;
                    $classesinputs['student_id'] = $student_id;
                    $classesinputs['teacher_id'] = $teacher_id;
                    $classesinputs['user_id'] = Auth::user()->id;
                    $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                    $classesinputs['student_date'] = date('Y-m-d', strtotime($student_time));
                    $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                    $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                    $classesinputs['student_time'] = date('H:i', strtotime($student_time));
                    $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                    $classesinputs['day'] = day_code($schedual_item['name']);
                    $classesinputs['duration'] = $duration;
                    $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                    $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                    $classesinputs['class_status'] = 1; # Status of payment (course status)
                    $classesinputs['price'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate * $duration / 60 : null;
                    $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id'] = $inputs['course_id'];
                    $classesinputs['member_course_id'] = $member_course->id;
                    MemberCourseDetails::create($classesinputs);
                } else {
                    # this is mean classes found in this date and time according to teacher
                    session()->flash('danger', "$checkTeacher[1]");
                    // return redirect()->route('management.members.show', $student_id)->withInput();
                    return redirect()->back()->withInput();
                }
            }


            DB::commit();
            session()->flash('success', __('dashboard.created'));
            return redirect()->route('management.members.show', $student_id);
        } catch (Exception $e) {

            DB::rollBack();
            session()->flash('danger', "Something is error try again later");
            // return redirect()->route('management.members.show', $student_id)->withInput();
            return redirect()->back()->withInput();
        }
    }


    public function show($user_id, $student_id, $course_member_id)
    {
        $UserInfo = FamilyMembers::findOrFail($student_id);
        $CourseInfo = MemberCourse::findOrFail($course_member_id);
        $data['UserInfo'] = $UserInfo;
        $data['CourseInfo'] = $CourseInfo;
        $data['UserCourseDetails'] = $CourseInfo->member_course_details;
        $resource = $this->resource;
        $resource['action'] = 'Show';
        // return $data['UserInfo']->parent;
        return view('management.views.' . $this->resources . '.show', compact('data', 'resource'));
    }


    public function member_courses($id)
    {
        $UserInfo = MemberCourse::findOrFail($id);
        // $familyMembers = MemberCourse::where( 'parent_id', $UserInfo->parent_id)->get()->except($id);
        $data['UserInfo'] = $UserInfo;
        $resource = $this->resource;
        $resource['action'] = 'Show ';
        // return $data['UserInfo']->parent;
        return view('management.views.' . $this->resources . '.courses', compact('data', 'resource'));
    }

    public function edit($user_id, $student_id, $course_member_id)
    {
        $resource = $this->resource;
        $parent_id = $user_id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($student_id);
        $memberCourse = MemberCourse::findOrFail($course_member_id);
        $conflict = Conflicts::where('existing_member_course_id', $memberCourse->id)->orWhere('conflicting_member_course_id', $memberCourse->id)->where('status', 0)->first();
        // $languages = Language::select('id','code','name','name_native')->get();
        $courses = Course::all();
        $teachers = Teacher::where('status', 'Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count = $parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count);
        $hours_average = $parent_total_hours / $parent_family_member_count;
        $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2'])->where('has_invoice', '!=', '-1')->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {
            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
        }
        $available_hours_count = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        $total_courses_hour_count = $parent->member_course()->whereIn('status', [0, 1, 2])->sum('total_hours');
        $resource['action'] = 'Edit';
        $array_of_days = [];
        foreach ($memberCourse->member_course_details as $member_course_details_item) {
            if (!in_array($member_course_details_item->day, $array_of_days)) {
                $array_of_days[] = $member_course_details_item->day;
            }
        }
        return view('management.views.' . $this->resource['view'] . '.edit', compact('resource', 'parent_id', 'hours_average', 'parent', 'courses', 'teachers', 'item', 'available_hours_count', 'memberCourse', 'array_of_days', 'total_courses_hour_count', 'conflict'));
    }

    public function activateCourse($user_id, $student_id, $course_member_id)
    {
        $resource = $this->resource;
        $parent_id = $user_id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($student_id);
        $memberCourse = MemberCourse::findOrFail($course_member_id);
        // $languages = Language::select('id','code','name','name_native')->get();
        $conflict = Conflicts::where('existing_member_course_id', $memberCourse->id)->orWhere('conflicting_member_course_id', $memberCourse->id)->where('status', 0)->first();
        $courses = Course::all();
        $teachers = Teacher::where('status', 'Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count = $parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count);
        $hours_average = $parent_total_hours / $parent_family_member_count;
        $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2'])->where('has_invoice', '!=', '-1')->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {
            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
        }
        $available_hours_count = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        $resource['action'] = 'Edit';
        $array_of_days = [];
        foreach ($memberCourse->member_course_details as $member_course_details_item) {
            if (!in_array($member_course_details_item->day, $array_of_days)) {
                $array_of_days[] = $member_course_details_item->day;
            }
        }
        $memberCourse->member_course_details;
        //  return $array_of_days;
        // return $memberCourse;
        return view('management.views.' . $this->resource['view'] . '.activatecourse', compact('resource', 'parent_id', 'hours_average', 'parent', 'courses', 'teachers', 'item', 'available_hours_count', 'memberCourse', 'array_of_days', 'conflict'));
    }

    public function updateActivatecourse(Request $request, $id, $student_id, $member_course_id)
    {
        $request->validate([
            'start_date' => 'required',
            'suggested_total_hours' => 'required|numeric',
            'teacher_id' => 'required|numeric',
            'course_id' => 'required|numeric',
            'schedule' => 'required|array',
            's_hour_rate' => 'required|numeric',
            't_hour_rate' => 'required|numeric',
            'course_edit_type' => 'required'  // 0 => current | 1 => default
        ]);
        try {
            DB::beginTransaction();

            $containsValue = false;
            foreach ($request->schedule as $item) {
                if (isset($item['value'])) {
                    $containsValue = true;
                    break;
                }
            }

            if (!$containsValue) {
                session()->flash('danger', 'Please Select At Least 1 Day');
                return redirect()->back()->withInput();
            }

            $course_member = MemberCourse::find($member_course_id);
            $usedHours = MemberCourseDetails::whereIn('status', ['4', '8'])->where('member_course_id', $member_course_id)->sum('duration');
            $max_course_duration = ($request->suggested_total_hours * 60) - $usedHours;
            $parent = Student::find($id);
            $parent_hour_rate = $parent->hour_rate; # total parent hours
            $course_type = $parent->course_type;
            $total_hour_parent_duration = $parent->total_hour * 60;
            $unseen_total_course_duration = 0;

            $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                ->where([['teacher_id', $request->teacher_id], ['student_id', '!=', $course_member->family_member_id]])
                ->whereHas('member_course', function ($query) {
                    $query->whereIn('status', ['0', '1', '2', '3']);
                })
                ->get();
            $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                ->where([['teacher_id', $request->teacher_id], ['student_id', '!=', $course_member->family_member_id]])
                ->whereIn('class_status', ['0', '1', '2', '3'])
                ->get();

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $total_course_duration = 0;
            $currentDate = $startDate->copy();
            $dates = [];
            $counter = 0;
            if ($course_type == "0") {
                $invoice_date = Carbon::now('UTC')->setDay($parent->invoice_day);
                if ($invoice_date->diffInDays($startDate, false) <= 0) {  // check if invoice date is before start date; if so, get the next invoice date
                    $invoice_date->addMonth(1);
                }
                // return $invoice_date;
                $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
            } else if ($course_type == "1") {
                $condition = $total_course_duration < $max_course_duration;
            } else if ($course_type == "2") {
                // subscription
                $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
            } else {
                session()->flash('danger', 'Unknown Course Type, please Ensure the course type from the parent profile');
                return redirect()->back()->withInput();
            }
            while ($condition) {
                foreach ($request->schedule as $item) {
                    // Check if the value is present and matches the current day's English day name
                    if (isset($item['value']) && $currentDate->shortEnglishDayOfWeek == $item['value']) {
                        if (!$item['time']) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return back()->withInput();
                        }

                        if (!$item['duration']) {
                            session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                            return back()->withInput();
                        }

                        if ($course_type == "2") {
                            if ($total_course_duration >= $max_course_duration) {
                                if ($total_course_duration + $unseen_total_course_duration + $item['duration'] >= $total_hour_parent_duration) {
                                    $remaining = $total_hour_parent_duration - $total_course_duration - $unseen_total_course_duration;
                                    $dates[$counter]['duration'] = $remaining;
                                    $unseen_total_course_duration += $remaining;
                                } else {
                                    $unseen_total_course_duration += $item['duration'];
                                    $dates[$counter]['duration'] = $item['duration'];
                                }
                            } else {
                                if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                    $remaining = $max_course_duration - $total_course_duration;
                                    $dates[$counter]['duration'] = $remaining;
                                    $total_course_duration += $remaining;
                                } else {
                                    $total_course_duration += $item['duration'];
                                    $dates[$counter]['duration'] = $item['duration'];
                                }
                            }
                        } else if ($course_type == "1") {
                            if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                $remaining = $max_course_duration - $total_course_duration;
                                $dates[$counter]['duration'] = $remaining;
                                $total_course_duration += $remaining;
                            } else {
                                $total_course_duration += $item['duration'];
                                $dates[$counter]['duration'] = $item['duration'];
                            }
                        } else {
                            $total_course_duration += $item['duration'];
                            $dates[$counter]['duration'] = $item['duration'];
                        }

                        $dates[$counter]['date'] = $currentDate->format('Y-m-d');
                        $dates[$counter]['name'] = $currentDate->shortEnglishDayOfWeek;
                        $dates[$counter]['time'] = $item['time'];
                        $counter++;
                    }
                }
                $currentDate->addDay();
                if ($course_type == "0") {
                    $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
                } else if ($course_type == "1") {
                    $condition = $total_course_duration < $max_course_duration;
                } else if ($course_type == "2") {
                    $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
                }
            }

            $total_member_course_hours = ($total_course_duration + $usedHours) / 60;
            if ($course_type == "0") {
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $parent->total_hour; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $parent->total_hour; # price of course
                }
            } else if ($course_type == "1" or $course_type == "2") {
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $total_member_course_hours; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $total_member_course_hours; # price of course
                }
            }

            // create member course
            $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
            $inputs['parent_hour_rate'] = $request->s_hour_rate_type == 1 ? $request->s_hour_rate : null;
            $inputs['teacher_hour_rate'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate : null;
            $inputs['price'] = $total_member_course_price;
            if ($usedHours > 0) {
                $inputs['start_date'] = $request['start_date'];
            }
            if (in_array(0, $request->course_edit_type)) {
                $course_member->update($inputs);
            }

            $stopCourses = Stopstudent::where('student_id', $student_id)->get();
            $old__status = '';
            foreach ($stopCourses as $stopcourse) {
                $collection = collect($stopcourse->courses_status);
                foreach ($collection as $item) {
                    if (array_key_exists($member_course_id, $item)) {
                        $value = $item[$member_course_id];
                        $old__status = $value;
                    }
                }
            }
            // create member course
            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['teacher_id'] = $request['teacher_id'];
            $inputs['course_id'] = $request['course_id'];
            $inputs['status'] = $old__status;
            $inputs['stop_at'] = null;
            if (in_array(0, $request->course_edit_type)) {
                $course_member->update($inputs);
            }

            if (in_array(1, $request->course_edit_type)) {
                // -------
                $allowedColumns = ['total_hours', 'price', 'family_member_id', 'parent_id', 'teacher_id', 'teacher_hour_rate', 'parent_hour_rate', 'schedule', 'course_id'];
                $filteredInputs = array_intersect_key($inputs, array_flip($allowedColumns));
                $course_member->default_course->update($filteredInputs);
                // -------
            }

            if (in_array(0, $request->course_edit_type)) {
                $mesg = "update active course";
                $this->sendCourseUpdateByAllMethods($course_member->id, $course_member->satatus, courseupdate: "courseupdates_student", customMessage: $mesg, reciever: 0);
                $this->sendCourseUpdateByAllMethods($course_member->id, $course_member->satatus, courseupdate: "course_updates", customMessage: $mesg, reciever: 1);
            }

            $originalArray = $request['schedule'];
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            $filteredArray_new = [];
            foreach ($filteredArray as $filteredArr) {
                $teacher_tz = teacher_tz($request->teacher_id);
                $new_filter_arr_time = convertTimeByTimezone($filteredArr['time'], $parent->timezone, $teacher_tz);

                $timeParts = explode(':', $filteredArr['time']); // time according to teacher timezone
                $currentDate = Carbon::parse("$timeParts[0]:$timeParts[1]", 'UTC'); // Current date and time
                $convertedTime = $currentDate->copy()->addHours($this->getTimezoneDiff($parent->timezone, $teacher_tz));

                if ($convertedTime->isSameDay()) {
                    $new_filter_arr_value = $filteredArr['value'];
                } else if ($convertedTime->isNextDay()) {
                    $newindex = (day_name_fun($filteredArr['value']) + 8) % 7;
                    $new_filter_arr_value = day_name($newindex, 'short');
                } else {
                    $newindex = (day_name_fun($filteredArr['value']) + 6) % 7;
                    $new_filter_arr_value = day_name($newindex, 'short');
                }

                $filteredArr['time'] = $new_filter_arr_time;
                $filteredArr['value'] = $new_filter_arr_value;
                $filteredArray_new[] = $filteredArr;
            }

            // Now, $filteredArray will only contain the items with the "value" key
            $course_member->schedule = $filteredArray;
            // $course_member->t_schedule = $filteredArray_new;
            if (in_array(0, $request->course_edit_type)) {
                $course_member->save();
            }

            if (in_array(1, $request->course_edit_type)) {
                // ------
                $course_member->default_course->schedule = $filteredArray;
                $course_member->default_course->save();
                // ------
            }

            if (in_array(0, $request->course_edit_type)) {
                // create sessions in member course details
                foreach ($dates as $schedual_item) {

                    $date = date("Y-m-d", strtotime($schedual_item['date']));
                    $time = date("H:i", strtotime($schedual_item['time']));

                    $teacher_tz = teacher_tz($inputs['teacher_id']); # get tz from DB
                    $parent_tz = $parent->timezone; # get parent tz from DB
                    $system_tz = system_tz(); # get system tz from DB

                    $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                    $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                    $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                    $duration = $schedual_item['duration'];
                    $teacher_id = $inputs['teacher_id'];
                    $checkTeacher = checkAvailablitiyTeacher($teacher_time, $duration, $default_courses, $check_sessions);


                    if ($checkTeacher[0]) {
                        # this is mean no classes found in this date and time according to teacher
                        $classesinputs['parent_id'] = $id;
                        $classesinputs['student_id'] = $student_id;
                        $classesinputs['teacher_id'] = $teacher_id;
                        $classesinputs['user_id'] = Auth::user()->id;
                        $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                        $classesinputs['student_date'] = date('Y-m-d', strtotime($student_time));
                        $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                        $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                        $classesinputs['student_time'] = date('H:i', strtotime($student_time));
                        $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                        $classesinputs['day'] = day_code($schedual_item['name']);
                        $classesinputs['duration'] = $duration;
                        $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                        $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                        $classesinputs['class_status'] = $course_member->status; # Status of payment (course status)
                        $classesinputs['price'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate * $duration / 60 : null;
                        $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                        $classesinputs['active_course_id'] = $inputs['course_id'];
                        $classesinputs['member_course_id'] = $course_member->id;
                        MemberCourseDetails::create($classesinputs);
                    } else {
                        # this is mean classes found in this date and time according to teacher
                        session()->flash('danger', "$checkTeacher[1]");
                        // return redirect()->route('management.members.show', $student_id)->withInput();
                        return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
                    }
                }
            }

            DB::commit();
            session()->flash('success', "Edit Successfully");
            return redirect()->back();
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', "$e");
            // session()->flash('danger', 'Error, try again');
            return redirect()->back();
        }
    }

    public function update(Request $request, $id, $student_id, $member_course_id)
    {
        $request->validate([
            'start_date' => 'required',
            'suggested_total_hours' => 'numeric',
            'teacher_id' => 'required|numeric',
            'course_id' => 'required|numeric',
            'schedule' => 'required|array',
            's_hour_rate' => 'required|numeric',
            't_hour_rate' => 'required|numeric',
            'course_edit_type' => 'required'  // 0 => current | 1 => default
        ]);

        try {
            DB::beginTransaction();

            $course_member = MemberCourse::with('invoice')->find($member_course_id);
            if (in_array(0, $request->course_edit_type)) {
                MemberCourseDetails::where([['member_course_id', $member_course_id], ['status', '1']])->forceDelete();
            }
            $usedHours = MemberCourseDetails::whereIn('status', ['4', '8'])->where('member_course_id', $member_course_id)->sum('duration');
            $max_course_duration = ($request->suggested_total_hours * 60) - $usedHours;
            $parent = Student::find($id);
            $parent_hour_rate = $parent->hour_rate; # total parent hours
            $course_type = $parent->course_type;
            $total_hour_parent_duration = $parent->total_hour * 60;
            $unseen_total_course_duration = 0;

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $total_course_duration = 0;
            $currentDate = $startDate->copy();
            $dates = [];
            $counter = 0;
            if ($course_type == "0") {
                $invoice_date = Carbon::now('UTC')->setDay($parent->invoice_day);
                if ($invoice_date->diffInDays($startDate, false) <= 0) {  // check if invoice date is before start date; if so, get the next invoice date
                    $invoice_date->addMonth(1);
                }
                // return $invoice_date;
                $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
            } else if ($course_type == "1") {
                $condition = $total_course_duration < $max_course_duration;
            } else if ($course_type == "2") {
                // subscription
                $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
            } else {
                session()->flash('danger', 'Unknown Course Type, please Ensure the course type from the parent profile');
                return redirect()->back()->withInput();
            }
            while ($condition) {
                foreach ($request->schedule as $item) {
                    // Check if the value is present and matches the current day's English day name
                    if (isset($item['value']) && $currentDate->shortEnglishDayOfWeek == $item['value']) {
                        if (!$item['time']) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return back()->withInput();
                        }

                        if (!$item['duration']) {
                            session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                            return back()->withInput();
                        }
                        if ($course_type == "2") {
                            if ($total_course_duration >= $max_course_duration) {
                                if ($total_course_duration + $unseen_total_course_duration + $item['duration'] >= $total_hour_parent_duration) {
                                    $remaining = $total_hour_parent_duration - $total_course_duration - $unseen_total_course_duration;
                                    $dates[$counter]['duration'] = $remaining;
                                    $unseen_total_course_duration += $remaining;
                                } else {
                                    $unseen_total_course_duration += $item['duration'];
                                    $dates[$counter]['duration'] = $item['duration'];
                                }
                            } else {
                                if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                    $remaining = $max_course_duration - $total_course_duration;
                                    $dates[$counter]['duration'] = $remaining;
                                    $total_course_duration += $remaining;
                                } else {
                                    $total_course_duration += $item['duration'];
                                    $dates[$counter]['duration'] = $item['duration'];
                                }
                            }
                        } else if ($course_type == "1") {
                            if ($total_course_duration + $item['duration'] > $max_course_duration) {
                                $remaining = $max_course_duration - $total_course_duration;
                                $dates[$counter]['duration'] = $remaining;
                                $total_course_duration += $remaining;
                            } else {
                                $total_course_duration += $item['duration'];
                                $dates[$counter]['duration'] = $item['duration'];
                            }
                        } else {
                            $total_course_duration += $item['duration'];
                            $dates[$counter]['duration'] = $item['duration'];
                        }
                        $dates[$counter]['date'] = $currentDate->format('Y-m-d');
                        $dates[$counter]['name'] = $currentDate->shortEnglishDayOfWeek;
                        $dates[$counter]['time'] = $item['time'];
                        $counter++;
                    }
                }
                $currentDate->addDay();
                if ($course_type == "0") {
                    $condition = $currentDate->format('Y-m-d') != $invoice_date->format('Y-m-d');
                } else if ($course_type == "1") {
                    $condition = $total_course_duration < $max_course_duration;
                } else if ($course_type == "2") {
                    $condition = $total_course_duration + $unseen_total_course_duration < $total_hour_parent_duration;
                }
            }

            $total_member_course_hours = ($total_course_duration + $usedHours) / 60;
            if ($course_type == "0") {
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $parent->total_hour; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $parent->total_hour; # price of course
                }
            } else if ($course_type == "1" or $course_type == "2") {
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent_hour_rate * $total_member_course_hours; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $total_member_course_hours; # price of course
                }
            }

            if (count($dates) <= 0) {
                session()->flash('danger', 'something went wrong you must select at least one day from schedule');
                return back()->withInput();
                // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
            }

            // create member course
            $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['parent_hour_rate'] = $request->s_hour_rate_type == 1 ? $request->s_hour_rate : null;
            $inputs['teacher_hour_rate'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate : null;
            $inputs['price'] = $total_member_course_price;
            if ($usedHours == 0) {
                $inputs['start_date'] = $request['start_date'];
            }
            if (in_array(0, $request->course_edit_type)) {
                $course_member->update($inputs);
            }
            // -------
            if (in_array(1, $request->course_edit_type)) {
                $allowedColumns = ['total_hours', 'price', 'family_member_id', 'parent_id', 'teacher_id', 'teacher_hour_rate', 'parent_hour_rate', 'schedule', 'course_id'];
                $filteredInputs = array_intersect_key($inputs, array_flip($allowedColumns));
                $course_member->default_course->update($filteredInputs);
            }
            // -------
            if (in_array(0, $request->course_edit_type)) {
                $mesg = "update status";

                $this->sendCourseUpdateByAllMethods($course_member->id, $course_member->status, courseupdate: "courseupdates_student", customMessage: $mesg);
                $this->sendCourseUpdateByAllMethods($course_member->id, $course_member->status, courseupdate: "course_updates", customMessage: $mesg, reciever: 1);
            }
            $originalArray = $request['schedule'];
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            $filteredArray_new = [];
            foreach ($filteredArray as $filteredArr) {
                $teacher_tz = teacher_tz($request->teacher_id);
                $new_filter_arr_time = convertTimeByTimezone($filteredArr['time'], $parent->timezone, $teacher_tz);

                $timeParts = explode(':', $filteredArr['time']); // time according to teacher timezone
                $currentDate = Carbon::parse("$timeParts[0]:$timeParts[1]", 'UTC'); // Current date and time
                $convertedTime = $currentDate->copy()->addHours($this->getTimezoneDiff($parent->timezone, $teacher_tz));

                if ($convertedTime->isSameDay()) {
                    $new_filter_arr_value = $filteredArr['value'];
                } else if ($convertedTime->isNextDay()) {
                    $newindex = (day_name_fun($filteredArr['value']) + 8) % 7;
                    $new_filter_arr_value = day_name($newindex, 'short');
                } else {
                    $newindex = (day_name_fun($filteredArr['value']) + 6) % 7;
                    $new_filter_arr_value = day_name($newindex, 'short');
                }

                $filteredArr['time'] = $new_filter_arr_time;
                $filteredArr['value'] = $new_filter_arr_value;
                $filteredArray_new[] = $filteredArr;
            }

            // Now, $filteredArray will only contain the items with the "value" key
            $course_member->schedule = $filteredArray;
            // $course_member->t_schedule = $filteredArray_new;
            if (in_array(0, $request->course_edit_type)) {
                $course_member->save();
            }
            // ------
            if (in_array(1, $request->course_edit_type)) {
                $course_member->default_course->schedule = $filteredArray;
                $course_member->default_course->save();
            }
            // ------
            // create sessions in member course details

            if (in_array(0, $request->course_edit_type)) {
                $teacher_tz = teacher_tz($inputs['teacher_id']); # get tz from DB
                $parent_tz = $parent->timezone; # get parent tz from DB
                $system_tz = system_tz(); # get system tz from DB

                foreach ($dates as $schedual_item) {

                    $date = date("Y-m-d", strtotime($schedual_item['date']));
                    $time = date("H:i", strtotime($schedual_item['time']));


                    $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                    $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                    $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                    $duration = $schedual_item['duration'];
                    $teacher_id = $inputs['teacher_id'];

                    $classesinputs['parent_id'] = $id;
                    $classesinputs['student_id'] = $student_id;
                    $classesinputs['teacher_id'] = $teacher_id;
                    $classesinputs['user_id'] = Auth::user()->id;
                    $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                    $classesinputs['student_date'] = date('Y-m-d', strtotime($student_time));
                    $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                    $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                    $classesinputs['student_time'] = date('H:i', strtotime($student_time));
                    $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                    $classesinputs['day'] = day_code($schedual_item['name']);
                    $classesinputs['duration'] = $duration;
                    $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                    $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                    $classesinputs['class_status'] = $course_member->status; # Status of payment (course status)
                    $classesinputs['price'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate * $duration / 60 : null;
                    $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id'] = $inputs['course_id'];
                    $classesinputs['member_course_id'] = $course_member->id;
                    MemberCourseDetails::create($classesinputs);
                }
            }

            // update invoice
            if (!is_null($course_member->invoice) and $course_member->invoice->status == 0 and $course_type == 1 and in_array(0, $request->course_edit_type)) { // check if it has invoice and if it is unpaid and course type
                $final_price = $course_member->invoice->price - $course_member->price + $total_member_course_price;
                $course_member->invoice->update([
                    "price" => $final_price
                ]);
            }

            DB::commit();
            session()->flash('success', "Updated Successfully");
            return redirect()->back();
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', "$e");
            // session()->flash('danger', 'Error, try again');
            return redirect()->back();
        }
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
            if ($attribute == "schedule") {
                $bb = $val['attributes'][$attribute];
                $de .= "<tr>
                        <th scope='row'>" . $counter++ . "</th>
                        <td><b>$attribute</b></td>
                        <td>";
                // Compare array1 to array2
                $array1 = json_decode($old, true);
                $array2 = json_decode($bb, true);
                $de .= '<table class="table table-striped table-bordered table-hover table-responsive ">
                    <thead>
                        <tr>
                        <th scope="col" class="text-white">Day </th>
                        <th scope="col" class="text-white">Time</th>
                        <th scope="col" class="text-white">Duration</th>
                        </tr>
                    </thead>
                    <tbody>';

                foreach ($array1 as $index => $item) {
                    $day_removed = "Removed";
                    foreach ($array2 as $index1 => $item2) {
                        if ($item['value'] == $item2['value']) {
                            $day_removed = "";
                            break;
                        }
                    }
                    $de .= "<tr><td> <strong style='text-transform:uppercase' >{$item['value']}</strong> {$day_removed}</td>
                            <td>{$item['time']}</td>
                            <td>{$item['duration']}</td>
                            </tr>
                            ";
                }
                $de .= "</tbody>
                    </table> </td>
                    ";

                $de .= '<td> <table class="table table-striped table-bordered table-hover table-responsive ">
                    <thead>
                        <tr>
                        <th scope="col" class="text-white">Day</th>
                        <th scope="col" class="text-white">Time</th>
                        <th scope="col" class="text-white">Duration</th>
                        </tr>
                    </thead>
                    <tbody>';

                foreach ($array2 as $index => $item1) {
                    $day_exists = "New";
                    foreach ($array1 as $index => $item2) {
                        if ($item1['value'] == $item2['value']) {
                            $day_exists = "";
                            break;
                        }
                    }

                    $de .= "<tr><td> <strong style='text-transform:uppercase' >{$item1['value']}</strong> {$day_exists}</td>
                            <td>{$item1['time']}</td>
                            <td>{$item1['duration']}</td>
                            </tr>
                            ";
                }
                $de .= "</tbody>
                    </table> </td>
                    ";
            } else {
                $bb = $val['attributes'][$attribute];
                $de .= "<tr>
                        <th scope='row'>" . $counter++ . "</th>
                        <td><b>$attribute</b></td>
                        <td>$old</td>
                        <td>" . $bb . "</td>
                        </tr>";
            }
        }

        $de .= "</tbody>
                    </table>
                    ";
        return response()->json([
            "status" => '1',
            "msg" => $de
        ]);
    }

    public function updateStatus(Request $request)
    {
        // Validate the request if needed
        $request->validate([
            'status' => 'required',
            'member_course_id' => 'required|numeric', // member_course_id
        ]);
        if ($request->input('status') == 2) {
            $this->mark_as_active_unpaid($request->member_course_id);
        } elseif ($request->input('status') == 1) {
            $this->mark_as_active($request->member_course_id);
        } elseif ($request->input('status') == 5) {
            $this->mark_as_completed($request->member_course_id);

        }
        // Redirect back or return a response as needed
        return back();
    }

    public function mark_as_active_unpaid($id)
    {
        // dd($id);
        $data = MemberCourse::find($id)->update([
            'status' => '2'
        ]);
        $this->sendCourseUpdateByAllMethods($id, 2, courseupdate: "courseupdates_student", reciever: 0);
        if ($data) {
            MemberCourseDetails::where('member_course_id', $id)->update([
                'class_status' => '2'
            ]);
            session()->flash('success', "Updated successfully");
            return redirect()->back();
        }


        session()->flash('danger', "Error");
        return redirect()->back();
    }

    public function mark_as_active($id)
    {

        $data = MemberCourse::find($id)->update([
            'status' => '1'
        ]);
        // dd($data->has_invoice);
        // if($data->has_invoice != 0){
        $this->sendCourseUpdateByAllMethods($id, 1, courseupdate: "courseupdates_student", reciever: 0);
        // }
        if ($data) {
            MemberCourseDetails::where('member_course_id', $id)->update([
                'class_status' => '1'
            ]);
            session()->flash('success', "Updated successfully");
            return redirect()->back();
        }

        session()->flash('danger', "Error");
        return redirect()->back();
    }

    // create_new_copy

    public function mark_as_completed($id)
    {

        $data = MemberCourse::find($id)->update([
            'status' => '5'
        ]);

        $this->sendCourseUpdateByAllMethods($id, 5, courseupdate: "courseupdates_student", reciever: 0);

        if ($data) {
            MemberCourseDetails::where([['member_course_id', $id], ['status', 1]])->forceDelete();
            MemberCourseDetails::where('member_course_id', $id)->update([
                'class_status' => '5'
            ]);
            $course_hours = MemberCourseDetails::where('member_course_id', $id)->sum('duration');
            MemberCourse::find($id)->update([
                "total_hours" => $course_hours / 60,
            ]);
            session()->flash('success', "Updated successfully");
            return redirect()->back();
        }

        session()->flash('danger', "Error");
        return redirect()->back();
    }

    public function create_new_copy($user_id, $student_id, $course_member_id)
    {
        $resource = $this->resource;
        $parent_id = $user_id;
        $resource['new_action'] = 'Create New Copy';
        $item = FamilyMembers::find($student_id);
        $memberCourse = MemberCourse::findOrFail($course_member_id);
        $memberCourse->start_date = null;
        $languages = Language::select('id', 'code', 'name', 'name_native')->get();
        $conflict = Conflicts::where('existing_member_course_id', $memberCourse->id)->orWhere('conflicting_member_course_id', $memberCourse->id)->where('status', 0)->first();
        $courses = Course::all();
        $teachers = Teacher::where('status', 'Active')->get();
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
        $array_of_days = [];
        foreach ($memberCourse->member_course_details as $member_course_details_item) {
            if (!in_array($member_course_details_item->day, $array_of_days)) {
                $array_of_days[] = $member_course_details_item->day;
            }
        }
        $memberCourse->member_course_details;
        $total_courses_hour_count = $parent->member_course()->whereIn('status', [0, 1, 2])->sum('total_hours');

        //  return $array_of_days;
        // return $memberCourse;
        return view('management.views.' . $this->resource['view'] . '.edit', compact('resource', 'parent_id', 'hours_average', 'parent', 'languages', 'courses', 'teachers', 'item', 'available_hours_count', 'memberCourse', 'array_of_days', 'total_courses_hour_count', 'conflict'));
    }

    /*
    public function update(Request $request, $id, $student_id, $member_course_id)
    {
        // return $request;
        try {
            DB::beginTransaction();
            $request->validate([
                'start_date' => 'required',
                'suggested_total_hours' => 'required|numeric',
                'teacher_id' => 'required|numeric',
                'course_id' => 'required|numeric',
                'schedule' => 'required|array',
            ]);
            $member_course = MemberCourse::find($member_course_id);
            $memberCourseSchedule = json_decode($member_course->schedule, true);
            //   $request->all();
            // return $memberCourseSchedule;
            foreach ($memberCourseSchedule as $member_course_index => $member_course_schedule) {
                foreach ($request->schedule as $request_index => $request_schedule) {
                    if ($member_course_index == $request_index) {
                        // return $request_index;
                        if (isset($member_course_schedule['value']) && isset($request_schedule['value'])) {
                            // return 'true 1';
                            // there is a value in two cases
                            if (str_contains($member_course_schedule['value'], $request_schedule['value'])) {
                                if ($member_course_schedule['duration'] == $request_schedule['duration']) {
                                    if ($member_course_schedule['time'] == $request_schedule['time']) {
                                    } else {
                                        // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                        return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                        // return '1';
                                    }
                                } else {
                                    // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                    return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                    // return '2';
                                }
                            } else {
                                // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                // return '3';
                            }
                        } elseif (!isset($member_course_schedule['value']) && !isset($request_schedule['value'])) {
                            // return 'true 2';
                            // there is now value in two cases

                            if ($member_course_schedule['duration'] == $request_schedule['duration']) {

                                if ($member_course_schedule['time'] == $request_schedule['time']) {
                                } else {
                                    // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                    return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                    // return '4';
                                }
                            } else {
                                // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                // return '5';
                            }
                        }
                        // else {
                        //     // return 'false 1';
                        //     // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                        //     // return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                        //     return '6';
                        // }
                    } else {
                    }
                }
            }

            // return 'here 1';

            // chech if there is changes

            if ($member_course->total_hours != $request->suggested_total_hours) {
                // true
                // return 'here 1';
                return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
            } elseif ($member_course->start_date != $request->start_date) {
                // true
                // return 'here 2';
                return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
            } elseif ($member_course->teacher_id != $request->teacher_id) {
                return $this->updateIfChanges($request, $id, $student_id, $member_course_id);

            } else {
                $inputs['family_member_id'] = $student_id;
                $inputs['teacher_id'] = $request['teacher_id'];
                $inputs['course_id'] = $request['course_id'];
                $inputs['parent_id'] = $id;
                $member_course->update($inputs);
            }
            // return redirect()->route('management.members.member_courses.index', [$id, $student_id]);

            DB::commit();
            session()->flash('success', "Edit Successfully");
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('danger', "$e");
            // session()->flash('danger', 'Error, try again');
            return redirect()->back();
        }
    }


    public function updateIfChanges($request, $id, $student_id, $member_course_id, $old__status = null)
    {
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
            if ($member_course_detail->status == '4' || $member_course_detail->status == '8') {
                $total_member_course_duration += $member_course_detail->duration;
            }
        }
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
                        session()->flash('danger', 'something went wrong times field on schedual is missing');
                        return back()->withInput();
                    }
                    if (!$sched['duration']) {
                        session()->flash('danger', 'something went wrong duration field on schedual is missing');
                        return back()->withInput();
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
                            }
                        } else {
                            $final_schedual[$index1]['date'] = $arry_of_date['date'];
                            $final_schedual[$index1]['name'] = $arry_of_date['name'];
                            $final_schedual[$index1]['time'] = $sched['time'];
                            $final_schedual[$index1]['duration'] = $sched['duration'];
                            $total_member_course_duration += $sched['duration'];
                        }
                    }
                } else {
                }
            }
        }

        $total_member_course_duration;

        if (count($final_schedual) <= 0) {
            session()->flash('danger', 'something went wrong you must select at least one day from schedule');
            return back()->withInput();
            // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
        }
        // return $total_old_member_course_duration;
        $total_member_course_hours = (($total_member_course_duration + $total_old_member_course_duration) / 60);

        // validation for total_member_course_hours

        $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2'])->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {
            if ($parent_member_course->id != $member_course->id) {
                $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
            }
        }
        // return $total_used_hours_of_parent_member_courses;
        $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        if (($total_member_course_hours > $total_unused_hours_of_parent_member_courses)) {
            session()->flash('danger', 'number of hourses of this course is greater than hourses allocated to parent');
            return back()->withInput();
        }

        $total_member_course_price = $parent_hour_rate * $total_member_course_hours;
        $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
        foreach ($final_schedual as $schedual_item) {
            $date =  date("Y-m-d", strtotime($schedual_item['date']));
            $time =  date("H:i", strtotime($schedual_item['time']));

            $teacher_tz = teacher_tz($request['teacher_id']); # get tz from DB
            $parent_tz  = $parent->timezone; # get parent tz from DB
            $system_tz  = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)
            $duration = $schedual_item['duration'];
            $teacher_id = $request['teacher_id'];

            $today = Carbon::now()->format('Y-m-d');
            foreach ($member_course->member_course_details as $member_course_detail) {
                // $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->student_date)->format('Y-m-d');
                // $member_course_detail_date = Carbon::parse($member_course_detail_date);
                if ($member_course_detail->status != '4' or $member_course_detail->status != '8') {
                    // $member_course_detail->forceDelete();
                }
            }

            $checkTeacher = checkAvailablitiyTeacherOnUpdate($teacher_id, $teacher_time, $duration, $student_id);
            if ($checkTeacher[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id']             = $id;
                $classesinputs['student_id']            = $student_id;
                $classesinputs['teacher_id']            = $teacher_id;
                $classesinputs['user_id']              = Auth::user()->id;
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
                $classesinputs['class_status']          = $member_course->status; # Status of payment (course status)
                $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id']      = $inputs['course_id'];
                $classesinputs['member_course_id']      = $member_course->id;
                MemberCourseDetails::create($classesinputs);
            } else {
                # this is mean classes found in this date and time according to teacher
                session()->flash('danger', "$checkTeacher[1]");
                // return redirect()->route('management.members.show', $student_id)->withInput();
                return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
            }

            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['family_member_id'] = $student_id;
            $inputs['teacher_id'] = $request['teacher_id'];
            $inputs['course_id'] = $request['course_id'];
            // $inputs['parent_id'] = $parent->id;

            $member_course->update($inputs);
            // $member_course = MemberCourse::create($inputs);

            $originalArray = $request['schedule'];
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            // Now, $filteredArray will only contain the items with the "value" key
            $member_course->schedule = $filteredArray;

            $member_course->save();
        }
        session()->flash('success', "Edit Successfully");
        return redirect()->back();
    }
*/

    public function destroy($id, $student_id, $member_course_id)
    {
        try {
            $member_course = MemberCourse::withTrashed()->find($member_course_id);
            if (is_null($member_course->deleted_at)) {
                $member_course->delete();
                MemberCourseDetails::withTrashed()->where('member_course_id', $member_course_id)->delete();
                Conflicts::where('existing_member_course_id', $member_course_id)->orWhere('conflicting_member_course_id', $member_course_id)->where('status', 0)->delete();
                session()->flash('success', "Deleted successfully");
            } else {
                $member_course->forceDelete();
                MemberCourseDetails::withTrashed()->where('member_course_id', $member_course_id)->forceDelete();
                Conflicts::where('existing_member_course_id', $member_course_id)->orWhere('conflicting_member_course_id', $member_course_id)->where('status', 0)->forceDelete();
                session()->flash('success', "Force delete successfully");
            }
            DB::commit();
            return back();
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', "Action failed");
            return back();
        }
    }

    public function restore($id, $student_id, $member_course_id)
    {
        try {
            DB::beginTransaction();
            MemberCourse::withTrashed()->find($member_course_id)->restore();
            MemberCourseDetails::withTrashed()->where('member_course_id', $member_course_id)->update(['deleted_at' => null]);
            Conflicts::where('existing_member_course_id', $member_course_id)->orWhere('conflicting_member_course_id', $member_course_id)->where('status', 0)->update(['deleted_at' => null]);
            DB::commit();
            session()->flash('success', "Restore successfully");
            return back();
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', "Restore failed");
            return back();
        }
    }

    public function free_course($id, $parentID)
    {
        // return $id;
        // $member_course = MemberCourse::find($id);
        $item = FamilyMembers::find($id);
        $courses = Course::select('id', 'name')->get();
        $teachers = Teacher::where('status', 'Active')->get();
        $parent = Student::findOrFail($parentID);
        $conflict = null;
        $resource = $this->resource;
        return view('management.views.' . $this->resource['view'] . '.free_course', compact('item', 'courses', 'teachers', 'resource', 'parent', 'conflict'));
    }
}
