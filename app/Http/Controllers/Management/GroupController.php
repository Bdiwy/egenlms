<?php

namespace App\Http\Controllers\Management;

use App\Models\DefaultMemberCourse;
use Carbon\Carbon;
use App\Models\Group;
use App\Models\Course;
use App\Models\Invoice;
use App\Models\Teacher;
use Carbon\CarbonPeriod;
use Exception;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\GroupSessions;
use Google\Service\Keep\Family;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    private $resources = 'groups';
    private $resource = [
        'route' => 'management.groups',
        'view' => "groups",
        'icon' => "user-secret",
        'title' => "groups",
        'action' => "",
        'header' => "groups"
    ];

    public function index()
    {
        $resource = $this->resource;

        $data = Group::with('teacher')->paginate(100);
        return view('management.views.' . $resource['view'] . '.index', compact('data', 'resource'));
    }

    public function checkGroupScheduleAvailability(Request $request)
    {
//                return $request;
        $containsValue = false;
        foreach ($request->schedule as $item) {
            if (isset($item['value'])) {
                $containsValue = true;
                break;
            }
        }

        if (!$containsValue) {
            return response()->json([
                "msg" => "Please provide a date and time",
                "status" => -1
            ]);
        }

        if (is_null($request->start_date)) {
            return response()->json([
                "msg" => "Please provide a start date",
                "status" => -1
            ]);
        }
        if (is_null($request->teacher)) {
            return response()->json([
                "msg" => "Please choose a teacher",
                "status" => -1
            ]);
        }

        switch ($request->type) {
            case 0: //store
                $max_course_duration = $request->suggested_total_hours * 60;

                $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                    ->where('teacher_id', $request->teacher)
                    ->whereHas('member_course', function ($query) {
                        $query->whereIn('status', ['0', '1', '2', '3']);
                    })
                    ->get();
                $sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration', 'member_course_id')
                    ->whereIn('class_status', ['0', '1', '2', '3'])
                    ->where('teacher_id', $request->teacher)->get();

                break;
            case 1: // update
                $usedHours = MemberCourseDetails::whereIn('status', ['4', '8'])->where('member_course_id', $request->group_id)->sum('duration');
                $max_course_duration = ($request->suggested_total_hours * 60) - $usedHours;
                $default_courses = [];
                $sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                    ->where([['teacher_id', $request->teacher], ['group_id', '!=', $request->group_id]])
                    ->whereIn('class_status', ['0', '1', '2', '3'])
                    ->get();
                break;
        }

        $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
        $total_course_duration = 0;
        $dates = [];
        $counter = 0;
        $currentDate = $startDate->copy();
        $condition = $total_course_duration < $max_course_duration;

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

                    if ($total_course_duration + $item['duration'] > $max_course_duration) {
                        $remaining = $max_course_duration - $total_course_duration;
                        $dates[$counter]['duration'] = $remaining;
                        $total_course_duration += $remaining;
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
            $condition = $total_course_duration < $max_course_duration;
        }

        $final_result = ["status" => 1, "sessions" => ["conflict_number" => 0, "conflicted_sessions" => []], "courses" => ["conflict_number" => 0, "conflicted_courses" => []]];

        foreach ($dates as $date) {
            $duration = $date['duration'];
            $teacher_time = date("Y-m-d H:i", strtotime($date['date'] . " " . $date['time'])); # get teacher time from student time (helper function in  public_helper.php)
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

        $msg = "Teacher " . teacher_name($request->teacher) . " has " . ($final_result["sessions"]["conflict_number"] != 0 ? "<b>" . $final_result["sessions"]["conflict_number"] . " session" . ($final_result["sessions"]["conflict_number"] > 1 ? "s" : null) . "</b>" : null) . ($final_result["courses"]["conflict_number"] != 0 ? ($final_result["sessions"]["conflict_number"] != 0 ? " and " : null) . "<b>" . $final_result["courses"]["conflict_number"] . " default course" . ($final_result["courses"]["conflict_number"] > 1 ? "s" : null) . "</b>" : null) . " conflicting with schedule";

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

    public function store(Request $request)
    {
        // return $request;
        // return $request->suggested_total_hours;
        // return $total_price = ($request->s_hour_rate * $request->total_hours) * 2;
        $request->validate([
            'name' => 'required|string',
            'course_id' => 'required|numeric',
            'teacher' => 'required|numeric',
            'students' => 'required|array|min:1',
            'start_date' => 'required|date',
            'schedule' => 'required|array',
            's_hour_rate' => 'required|numeric',
            't_hour_rate' => 'required|numeric',
            'suggested_total_hours' => 'required|numeric',
        ]);
        try {
            DB::beginTransaction();

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d')); # add one month on date given
            $dates = array_map(fn($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
            $arry_of_dates = [];
            $final_schedual = [];
            $total_member_course_duration = 0;
            foreach ($dates as $index => $date) {
                $first_section = explode(',', $date);
                $date = explode(' ', $first_section[0]);
                $arry_of_dates[$index]['date'] = $date[0]; # get all dates in this period like 2023-07-30,2023-07-31
                $arry_of_dates[$index]['name'] = $date[1]; # get all day name in this period like Sun,Mon

            }

            // return $request->schedule;
            foreach ($arry_of_dates as $index1 => $arry_of_date) {
                foreach ($request->schedule as $index2 => $sched) {
                    // return $sched['value'];
                    if (isset($sched['value'])) {
                        if (!$sched['time']) {
                            session()->flash('danger', 'something went wrong times field on schedual is missing');
                            return back()->withInput();
                            // return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                        }

                        if (!$sched['duration']) {
                            session()->flash('danger', 'something went wrong duration field on schedual is missing');
                            return back()->withInput();
                            // return back()->withErrors('somting went wrong some duration field on schedual is missing')->withInput();
                        }
                        $contains = str_contains($sched['value'], $arry_of_date['name']);
                        if ($contains == true) {
                            if ($request->suggested_total_hours != null && ($request->suggested_total_hours * 60) > $total_member_course_duration) {
                                if ($total_member_course_duration + $sched['duration'] > ($request->suggested_total_hours * 60)) {
                                    $final_schedual[$index1]['duration'] = $request->suggested_total_hours * 60 - $total_member_course_duration;
                                    $total_member_course_duration += $final_schedual[$index1]['duration'];
                                } else {
                                    $final_schedual[$index1]['duration'] = $sched['duration'];
                                    $total_member_course_duration += $sched['duration'];
                                }
                                $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                $final_schedual[$index1]['time'] = $sched['time'];
                            }
                        }
                    }
                }
            }
            if (count($final_schedual) <= 0) {
                session()->flash('danger', 'something wrong you must select at least one day from schedule');
                return back()->withInput();
                // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
            }

            $prfix = substr(system_details()->company_name, 0, 2);
            $serialNumber__course = $prfix . random_int(10000, 99999);
            while (Group::where('serial', $serialNumber__course)->exists()) {
                $serialNumber__course = $prfix . random_int(10000, 99999);
            }

            $students_data = [];

            foreach ($request->students as $student_id) {
                $students_data[$student_id] = ["hour_rate" => $request->s_hour_rate, "joined_in" => now()->format('Y-m-d H:i')];
            }

            $newGroup = Group::create([
                "serial" => $serialNumber__course,
                "name" => $request->name,
                "start_date" => $request->start_date,
                "total_hours" => $request->suggested_total_hours,
                "course_id" => $request->course_id,
                "teacher_id" => $request->teacher,
                "students" => $students_data,
                "t_hour_rate" => $request->t_hour_rate,
                "s_hour_rate" => $request->s_hour_rate,
                "status" => 0,
            ]);

            $originalArray = $request->schedule;
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            // Now, $filteredArray will only contain the items with the "value" key
            $newGroup->schedule = $filteredArray;
            $newGroup->save();

            // add sessions on member courses details
            // $students = FamilyMembers::select('id','name', 'parent_id')->whereIn('id', $newGroup->students)->get();
            $students = FamilyMembers::with(['parent' => function ($query) {
                $query->select('timezone', 'id');
            }])->select('id', 'name', 'parent_id')->whereIn('id', array_keys($newGroup->students))->get();

            $parents = [];
            foreach ($final_schedual as $schedual_item) {

                $date = date("Y-m-d", strtotime($schedual_item['date']));
                $time = date("H:i", strtotime($schedual_item['time']));

                $teacher_tz = teacher_tz($request->teacher); # get tz from DB
                $system_tz = system_tz(); # get system tz from DB

                $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $system_time = convertTimezone($teacher_time, $teacher_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $schedual_item['duration'];
                $teacher_id = $request->teacher;

                # this is mean no classes found in this date and time according to teacher
                $classesinputs['teacher_id'] = $teacher_id;
                $classesinputs['user_id'] = Auth::user()->id;
                $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                $classesinputs['day'] = day_code($schedual_item['name']);
                $classesinputs['duration'] = $duration;
                $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type'] = 3; # 1 => Class || 2 => Trial || 3 => Group
                $classesinputs['price'] =  $request->t_hour_rate;
                $classesinputs['class_status'] = 1; # Status of payment (course status)
                $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id'] = $request->course_id;
                $classesinputs['group_id'] = $newGroup->id;

                $Groupsession = MemberCourseDetails::create($classesinputs);

                foreach ($students as $student) {
                    // $student var have id and name and parent id and parent first and last name
                    $parent_tz = $student->parent->timezone;
                    $carbonDatetime = Carbon::parse($teacher_time, $teacher_tz);
                    $carbonDatetime->setTimezone($parent_tz);

                    $student_time = $carbonDatetime->toDateTimeString();

                    $NewGroupsession['session_id'] = $Groupsession->id;
                    $NewGroupsession['group_id'] = $newGroup->id;
                    $NewGroupsession['parent_id'] = $student->parent->id;
                    $NewGroupsession['student_id'] = $student->id;
                    $NewGroupsession['user_id'] = Auth::user()->id;
                    $NewGroupsession['student_date'] = date('Y-m-d', strtotime($student_time));
                    $NewGroupsession['student_time'] = date('H:i', strtotime($student_time));
                    // $NewGroupsession['day']
                    $NewGroupsession['duration'] = $duration;
                    $NewGroupsession['status'] = 1; # stauts of class and trial from 1 to 11
                    $NewGroupsession['class_status'] = 1;

                    GroupSessions::create($NewGroupsession);


                    // Check if the key exists in the array


                }
            }
            foreach ($students as $student) {
                if (array_key_exists($student->parent->id, $parents)) {
                    // If the key exists, increment its value by 1
                    $parents[$student->parent->id]++;
                } else {
                    // If the key doesn't exist, add it to the array with the value of 1
                    $parents[$student->parent->id] = 1;
                }
            }

            foreach ($parents as $parent => $studentNumber) {
                $parentProfile = Student::select('id', 'currency', 'payment_method')->find($parent);
                $total_price = ($request->s_hour_rate * $request->suggested_total_hours) * $studentNumber;
                // send invoices
                $prfix = substr(system_details()->company_name, 0, 2);
                $serialNumber = $prfix . random_int(10000, 99999);
                while (Invoice::where('serial', $serialNumber)->exists()) {
                    $serialNumber = $prfix . random_int(10000, 99999);
                }
                $invoice = new Invoice();
                $invoice->serial = $serialNumber;
                $invoice->price = $total_price;
                $invoice->currency = $parentProfile->currency;
                $invoice->status = 0;
                $invoice->due_date = date('Y-m-d', time());
                $invoice->parent_id = $parentProfile->id;
                $invoice->group_id = $newGroup->id;
                $invoice->save();

                $this->sendInvoiceNotificationByAllMethods($parentProfile->id, $invoice->id);
            }


            DB::commit();
            session()->flash('success', 'Group Created Successfully');
            return redirect()->route('management.groups.index');
        } catch (Exception $e) {
            DB::rollback();
            session()->flash('danger', $e->getMessage());
            // session()->flash('danger', "Something is wrong, please try again");
            return redirect()->route('management.groups.index')->withInput();
        }
    }

    public function create()
    {
        $resource = $this->resource;
        $courses = Course::select('id', 'name')->get();
        $teachers = Teacher::select('id', 'first_name', 'last_name')->get();
        $students = FamilyMembers::select('id', 'name', 'parent_id')->with('parent')->get();
        return view('management.views.' . $resource['view'] . '.create', compact('courses', 'teachers', 'students'));
    }

    public function show($id)
    {
        $data = Group::with(['teacherSessions' => function ($query) {
            $query->orderBy('teacher_date');
        }])->findOrFail($id);
        // return $data;
        return view('management.views.groups.show', compact('data'));
    }

    public function deleteStudent($group_id, $student_id)
    {
        $student = FamilyMembers::select('id', 'name')->find($student_id);
        $group = Group::find($group_id);
        if (!is_null($group)) {
            $old_students = $group->students;
            unset($old_students[$student_id]);
            $group->students = $old_students;
            $group->save();
            GroupSessions::where([['status', 1], ['student_id', $student_id]])->forceDelete();
            return response()->json([
                "status" => 1,
                "name" => $student->name,
                "id" => $student->id,
                "msg" => "Student Deleted Successfully"
            ]);
        }
        return response()->json([
            "status" => 0,
            "msg" => "Group Not Found"
        ]);
    }

    public function addStudent(Request $request, $group_id)
    {
        try {
            DB::beginTransaction();
            $group = Group::with('teacherSessions')->findOrFail($group_id);
            $student = FamilyMembers::with(['parent' => fn($query) => $query->select('id', 'timezone', 'currency')])
                ->select('parent_id', 'id')
                ->find($request->student_id);
            $old_students = $group->students;
            $old_students[$request->student_id] = [
                "hour_rate" => "$group->s_hour_rate",
                "joined_in" => now()->format('Y-m-d H:i')
            ];
            $group->students = $old_students;
            $group->save();

            foreach ($group->teacherSessions as $session) {
                // $student var have id and name and parent id and parent first and last name
                $parent_tz = $student->parent->timezone;
                $teacher_tz = Teacher::select('timezone')->find($session->teacher_id)->teacher_tz;
                $carbonDatetime = Carbon::parse("$session->teacher_date $session->teacher_time", $teacher_tz);
                $carbonDatetime->setTimezone($parent_tz);

                $student_time = $carbonDatetime->toDateTimeString();

                $NewGroupsession['session_id'] = $session->id;
                $NewGroupsession['group_id'] = $group->id;
                $NewGroupsession['parent_id'] = $student->parent->id;
                $NewGroupsession['student_id'] = $student->id;
                $NewGroupsession['user_id'] = Auth::user()->id;
                $NewGroupsession['student_date'] = date('Y-m-d', strtotime($student_time));
                $NewGroupsession['student_time'] = date('H:i', strtotime($student_time));
                // $NewGroupsession['day']
                $NewGroupsession['duration'] = $session->duration;
                $NewGroupsession['status'] = 1; # stauts of class and trial from 1 to 11
                $NewGroupsession['class_status'] = 1;

                GroupSessions::create($NewGroupsession);
            }

            $parentProfile = $student->parent;
            $total_price = $group->s_hour_rate * $group->total_hours;
            // send invoices
            $prfix = substr(system_details()->company_name, 0, 2);
            $serialNumber = $prfix . random_int(10000, 99999);
            while (Invoice::where('serial', $serialNumber)->exists()) {
                $serialNumber = $prfix . random_int(10000, 99999);
            }
            $invoice = new Invoice();
            $invoice->serial = $serialNumber;
            $invoice->price = $total_price;
            $invoice->currency = $parentProfile->currency;
            $invoice->status = 0;
            $invoice->due_date = date('Y-m-d', time());
            $invoice->parent_id = $parentProfile->id;
            $invoice->group_id = $group->id;
            $invoice->save();

            $this->sendInvoiceNotificationByAllMethods($parentProfile->id, $invoice->id);

            DB::commit();
            session()->flash('success', 'Student Added Successfully');
            return redirect(route('management.GroupDetailes', $group->id));
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', 'Something went wrong');
//            session()->flash('danger', $e->getMessage());
            return redirect()->back();
        }
    }

    public function editStudentHourRate(Request $request, $group_id, $student_id)
    {
        $group = Group::find($group_id);
        if (!is_null($group)) {
            $hour_rate = $request->hour_rate;
            $old_students = $group->students;
            $old_students[$student_id]['hour_rate'] = $hour_rate;
            $group->update([
                "students" => $old_students
            ]);
            return response()->json([
                "status" => 1,
                "msg" => "Student Hour Rate Updated Successfully"
            ]);
        }
        return response()->json([
            "status" => 0,
            "msg" => "Group Not Found"
        ]);
    }

    public function update(Request $request, $id)
    {
//        return $request;
        $request->validate([
            'name' => 'required|string',
            'course_id' => 'required|numeric',
            'teacher' => 'required|numeric',
            't_hour_rate' => 'required|numeric',
            'start_date' => 'required|date',
            'schedule' => 'required|array',
            'suggested_total_hours' => 'required|numeric',
        ]);
        try {
            DB::beginTransaction();
            $group = Group::find($id);
            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth()->format('Y-m-d')); # add one month on date given
            MemberCourseDetails::where([['status', '1'], ['group_id', $id]])->forceDelete();
            GroupSessions::where([['status', '1'], ['group_id', $id]])->forceDelete();
            $usedHours = MemberCourseDetails::whereIn('status', ['4', '8'])->where('group_id', $id)->sum('duration');
            $max_duration = ($request->suggested_total_hours * 60) - $usedHours;
            $dates = array_map(fn($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
            $arry_of_dates = [];
            $final_schedual = [];
            $total_member_course_duration = 0;
            foreach ($dates as $index => $date) {
                $first_section = explode(',', $date);
                $date = explode(' ', $first_section[0]);
                $arry_of_dates[$index]['date'] = $date[0]; # get all dates in this period like 2023-07-30,2023-07-31
                $arry_of_dates[$index]['name'] = $date[1]; # get all day name in this period like Sun,Mon

            }

            // return $request->schedule;
            foreach ($arry_of_dates as $index1 => $arry_of_date) {
                foreach ($request->schedule as $index2 => $sched) {
                    // return $sched['value'];
                    if (isset($sched['value'])) {
                        if (!$sched['time']) {
                            session()->flash('danger', 'something went wrong times field on schedual is missing');
                            return back()->withInput();
                            // return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                        }

                        if (!$sched['duration']) {
                            session()->flash('danger', 'something went wrong duration field on schedual is missing');
                            return back()->withInput();
                            // return back()->withErrors('somting went wrong some duration field on schedual is missing')->withInput();
                        }
                        $contains = str_contains($sched['value'], $arry_of_date['name']);
                        if ($contains) {
                            if ($request->suggested_total_hours != null && $max_duration > $total_member_course_duration) {
                                if ($total_member_course_duration + $sched['duration'] > $max_duration) {
                                    $final_schedual[$index1]['duration'] = $max_duration - $total_member_course_duration;
                                    $total_member_course_duration += $final_schedual[$index1]['duration'];
                                } else {
                                    $final_schedual[$index1]['duration'] = $sched['duration'];
                                    $total_member_course_duration += $sched['duration'];
                                }
                                $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                $final_schedual[$index1]['time'] = $sched['time'];
                            }
                        }
                    }
                }
            }

            if (count($final_schedual) <= 0) {
                session()->flash('danger', 'something wrong you must select at least one day from schedule');
                return back()->withInput();
                // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
            }

            $originalArray = $request->schedule;
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            // Now, $filteredArray will only contain the items with the "value" key
            $group->update([
                "name" => $request->name,
                "start_date" => $request->start_date,
                "total_hours" => $request->suggested_total_hours,
                "course_id" => $request->course_id,
                "teacher_id" => $request->teacher,
                "t_hour_rate" => $request->t_hour_rate,
                "schedule" => $filteredArray
            ]);

            // add sessions on member courses details
            $students = FamilyMembers::with(['parent' => function ($query) {
                $query->select('timezone', 'id');
            }])->select('id', 'name', 'parent_id')->whereIn('id', array_keys($group->students))->get();

            foreach ($final_schedual as $schedual_item) {

                $date = date("Y-m-d", strtotime($schedual_item['date']));
                $time = date("H:i", strtotime($schedual_item['time']));

                $teacher_tz = teacher_tz($request->teacher); # get tz from DB
                $system_tz = system_tz(); # get system tz from DB

                $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $system_time = convertTimezone($teacher_time, $teacher_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $schedual_item['duration'];
                $teacher_id = $request->teacher;
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['teacher_id'] = $teacher_id;
                $classesinputs['user_id'] = Auth::user()->id;
                $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                $classesinputs['day'] = day_code($schedual_item['name']);
                $classesinputs['duration'] = $duration;
                $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type'] = 3; # 1 => Class || 2 => Trial || 3 => Group
                $classesinputs['class_status'] = 1; # Status of payment (course status)
                $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id'] = $request->course_id;
                $classesinputs['group_id'] = $group->id;

                $Groupsession = MemberCourseDetails::create($classesinputs);

                foreach ($students as $student) {
                    // $student var have id and name and parent id and parent first and last name
                    $parent_tz = $student->parent->timezone;
                    $carbonDatetime = Carbon::parse($teacher_time, $teacher_tz);
                    $carbonDatetime->setTimezone($parent_tz);

                    $student_time = $carbonDatetime->toDateTimeString();

                    $NewGroupsession['session_id'] = $Groupsession->id;
                    $NewGroupsession['group_id'] = $group->id;
                    $NewGroupsession['parent_id'] = $student->parent->id;
                    $NewGroupsession['student_id'] = $student->id;
                    $NewGroupsession['user_id'] = Auth::user()->id;
                    $NewGroupsession['student_date'] = date('Y-m-d', strtotime($student_time));
                    $NewGroupsession['student_time'] = date('H:i', strtotime($student_time));
                    // $NewGroupsession['day']
                    $NewGroupsession['duration'] = $duration;
                    $NewGroupsession['status'] = 1; # stauts of class and trial from 1 to 11
                    $NewGroupsession['class_status'] = 1;

                    GroupSessions::create($NewGroupsession);
                }
            }

            DB::commit();
            session()->flash('success', 'Group Updated Successfully');
            return redirect()->route('management.groups.index');
        } catch (Exception $e) {
            DB::rollback();
//            session()->flash('danger', $e->getMessage());
            session()->flash('danger', "Something is wrong, please try again");
            return redirect()->back()->withInput();
        }
    }

    public function getTimetable(Request $request)
    {
        $id = $request->id;
        $type = $request->type;

        if ($type == '1') {
            // is time table
            $data = Group::select('schedule')->find($id);
            $schedule = json_decode($data->schedule);
            return response()->json($schedule);
        }
        if ($type == '2') {
            // is schedule
            $data = Group::select('students')->find($id);
            $dd = '';
            $counter = 1;
            if (is_null($data->students)) {
                $dd = '<tr><td colspan="3">No Students added</td></tr>';
            } else {
                $student_id = $data->students;
                $students = FamilyMembers::with('parent')->whereIn('id', array_keys($student_id))->get();

                foreach ($students as $student) {
                    $dd .= "<tr><td> " . $counter++ . " </td><td>
                    <a href='" . route('management.members.show', $student->id) . "'>" . $student->name . "</a> </td><td><a href='" . route('management.families.showy', $student->parent->id) . "'>" . $student->parent->first_name . ' ' . $student->parent->last_name . "</a></td></tr>";
                }
            }

            return response()->json([
                "status" => 1,
                "msg" => $dd
            ]);
        }
    }

    public function edit($id)
    {
        $group = Group::find($id);
        $resource = $this->resource;
        $courses = Course::select('id', 'name')->get();
        $teachers = Teacher::select('id', 'first_name', 'last_name')->get();
        $students = FamilyMembers::select('id', 'name', 'parent_id')->with('parent')->get();
        return view('management.views.' . $resource['view'] . '.edit', compact('courses', 'teachers', 'students', 'group'));
    }

    public function destroy(Request $request, $id)
    {

        $student = Group::withTrashed()->find($id);

        if (is_null($student->deleted_at)) {
            $student->delete();
            MemberCourseDetails::where('group_id', $id)->delete();
            GroupSessions::where('group_id', $id)->delete();
            session()->flash('success', "Group Deleted Successfully");
        } else {
            $student->forceDelete();
            session()->flash('success', "Force delete successfully");
        }
        return redirect()->back();

    }
}
