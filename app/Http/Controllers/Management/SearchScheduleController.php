<?php

namespace App\Http\Controllers\Management;

use DB;
use Exception;
use Carbon\Carbon;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Language;
use App\Models\Conflicts;
use App\Models\MemberCourse;
use App\Models\UserCategory;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\Whatsapp_sender;
use App\Models\Schedule_request;
use App\Models\DefaultMemberCourse;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;


class SearchScheduleController extends Controller
{

    private $resources = 'search_schedule';
    private $resource = [
        'route' => 'management.members.member_courses',
        'view' => "member_courses",
        'icon' => "user-secret",
        'title' => "Families Members Courses",
        'action' => "",
        'header' => "Families Members Courses"
    ];

    public function index()
    {
        $teachercategory = UserCategory::where('type', '1')->get();
        return view('management.views.searchschedule.index', compact('teachercategory'));
    }

    public function request_schedule()
    {
        $courses = Course::select('id', 'name')->get();
        // $teachers = Teacher::select('id','first_name','last_name')->get();
        $teachercategory = UserCategory::where('type', '1')->get();

        return view('management.views.searchschedule.reqsched', compact('courses', 'teachercategory'));
    }

    public function search_available_teacher(Request $request)
    {
        // return $request;
        $request->validate([
            'from' => 'required',
            'to' => 'required',
            'category_selected' => 'required|array|min:1',
        ]);

        $from = $request->from;
        $to = $request->to;
        $duration = Carbon::parse($from)->diffInSeconds(Carbon::parse($to)) / 60;
        $category_selected = $request->category_selected;
        $filter_by_available = $request->filter_by_available;
        $filter_by_courses = $request->filter_by_courses;
        $teachercategory = UserCategory::where([['status', 'Active'], ['type', '1']])->get();

        if (collect($category_selected)->contains('all')) {
            $teachers = Teacher::select('id', 'last_name', 'first_name')->where('status', 'Active')->get();
        } else {
            $categories_members = UserCategory::whereIn('id', $category_selected)->get();
            $uniqueMemberIds = [];
            foreach ($categories_members as $oneCat) {
                $memberIds = json_decode($oneCat->members); // Assuming members are stored as a JSON array
                $uniqueMemberIds = array_merge($uniqueMemberIds, $memberIds);
            }
            $finalUniqueMemberIds = array_values(array_unique($uniqueMemberIds));

            $teachers = Teacher::select('id', 'last_name', 'first_name')->whereIn('id', $finalUniqueMemberIds)->get();
        }

        $teachers = $teachers->reject(function ($teacher) use ($from, $duration, $to, $filter_by_courses, $filter_by_available) {
            if (!is_null($filter_by_courses)) {
                $default_courses = MemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                    ->where('teacher_id', $teacher->id)
                    ->whereIn('status', ['0', '1', '2'])
                    ->get();

                $result = checkAvailablitiyTeacher($from, $duration, $default_courses, [], includeDate: false);
                return !$result[0];
            }

            if (!is_null($filter_by_available)) {
                $availability_result = checkAvailability($from, $to, [0, 1, 2, 3, 4, 5, 6], $teacher->id);
                return !$availability_result;
            }

            return false;
        });

        return view('management.views.searchschedule.result_search', compact('from', 'to', 'teachers', 'category_selected', 'teachercategory', 'filter_by_available', 'filter_by_courses'));
    }

    public function search_in_category_teacher(Request $request)
    {
        $category_selected = $request->category;
        $teachercategory = UserCategory::where([['status', 'Active'], ['type', '1']])->get();
        if (empty($category_selected)) {
            $oo = "<tr>
                        <td colspan='3'>
                            <div class='alert alert-info'>Select categories to send request</div>
                        </td>
                    </tr>";
            return response()->json([
                'msg' => $oo,
                'status' => 1
            ]);
        }
        if (collect($category_selected)->contains('all')) {
            $teachers = Teacher::select('id', 'last_name', 'first_name')->where('status', 'Active')->get();
        } else {
            $categories_members = UserCategory::whereIn('id', $category_selected)->get();
            $uniqueMemberIds = [];
            foreach ($categories_members as $oneCat) {
                $memberIds = json_decode($oneCat->members); // Assuming members are stored as a JSON array
                $uniqueMemberIds = array_merge($uniqueMemberIds, $memberIds);
            }
            $finalUniqueMemberIds = array_values(array_unique($uniqueMemberIds));

            $teachers = Teacher::select('id', 'last_name', 'first_name')->whereIn('id', $finalUniqueMemberIds)->get();
        }
        $dd = '';


        $counter = 1;
        foreach ($teachers as $key => $teacher) {

            $dd .= "<tr>
                        <td>" . $counter++ . " </td>
                        <td><input class='form-check-input permision_input me-1' id='sdasdasdas" . $key . "'
                                type='checkbox' name='teachers[]' value='" . $teacher->id . "'><label for='sdasdasdas" . $key . "'> Select</label></td>
                        <td>" . $teacher['first_name'] . ' ' . $teacher['last_name'] . "</td>
                    </tr>";
        }
        $dd .= "<script>$('.permision_input').on('change', function() {
                        var totalCheckboxes = $('.permision_input').length;
                        var checkedCheckboxes = $('.permision_input:checked').length;
            // console.log(totalCheckboxes)
            // console.log('checkedCheckboxes')

            $('.select_all_btn').prop('checked', totalCheckboxes === checkedCheckboxes);
        });</script>";
        return response()->json([
            'msg' => $dd,
            'status' => 1
        ]);
    }

    public function search_in_category_student(Request $request)
    {
        $category_selected = $request->category;
        $studentcategory = UserCategory::where([['status', 'Active'], ['type', '2']])->get();
        if (empty($category_selected)) {
            $oo = "<tr>
                        <td colspan='3'>
                            <div class='alert alert-info'>Select categories to send request</div>
                        </td>
                    </tr>";
            return response()->json([
                'msg' => $oo,
                'status' => 1
            ]);
        }
        if (collect($category_selected)->contains('all student')) {
            $students = Student::select('id', 'last_name', 'first_name')->where('status', 'Active')->get();
        } else {
            $categories_members = UserCategory::whereIn('id', $category_selected)->get();
            $uniqueMemberIds = [];
            foreach ($categories_members as $oneCat) {
                $memberIds = json_decode($oneCat->members); // Assuming members are stored as a JSON array
                $uniqueMemberIds = array_merge($uniqueMemberIds, $memberIds);
            }
            $finalUniqueMemberIds = array_values(array_unique($uniqueMemberIds));

            $students = Student::select('id', 'last_name', 'first_name')->whereIn('id', $finalUniqueMemberIds)->get();
        }
        $dd = '';


        $counter = 1;
        foreach ($students as $key => $student) {

            $dd .= "<tr>
                        <td>" . $counter++ . " </td>
                        <td><input class='form-check-input permision_input_ me-1' id='sdasdas" . $key . "'
                                type='checkbox' name='students[]' value='" . $student->id . "'><label for='sdasdas" . $key . "'> Select</label></td>
                        <td>" . $student['first_name'] . ' ' . $student['last_name'] . "</td>
                    </tr>";
        }
        $dd .= "<script>$('.permision_input_').on('change', function() {
                        var totalCheckboxe = $('.permision_input_').length;
                        var checkedCheckboxe = $('.permision_input_:checked').length;
            // console.log(totalCheckboxes)
            // console.log('checkedCheckboxes')

            $('.select_all_student_btn').prop('checked', totalCheckboxe === checkedCheckboxe);
        });</script>";
        return response()->json([
            'msg' => $dd,
            'status' => 1
        ]);
    }

    public function store_request_schedule(Request $request)
    {
        // return $request;
        try {
            DB::beginTransaction();
            $request->validate([
                'request_type' => 'required|numeric'
            ]);
            if ($request->request_type == '1') {
                //  is classes request
                $request->validate([
                    'course_id' => 'required|numeric',
                    'start_date' => 'required|date',
                    'total_hours' => 'required|numeric',
                    'teachers' => 'required|array|min:1',
                    'schedule' => 'required|array|min:1',
                ]);
                $schedule = array_filter($request->schedule, function ($item) {
                    return isset($item['value']);
                });
                $transformedArray = collect($schedule)->values()->map(function ($item) {
                    return [
                        "value" => $item["value"],
                        "time" => $item["time"],
                        "duration" => $item["duration"]
                    ];
                })->all();

                // If you want to convert it to JSON format
                $transformedJson = json_encode($transformedArray);

                $insert = Schedule_request::create([
                    "student_id" => $request->student_id,
                    "parent_id" => $request->parent_id,
                    "members" => $request->teachers,
                    "course_id" => $request->course_id,
                    "start_date" => $request->start_date,
                    "total_hours" => $request->total_hours,
                    "accountant_statment" => '2',
                    "schedule" => $transformedJson,
                    "type" => $request->request_type
                ]);


                $teachers = Teacher::select('id', 'first_name', 'last_name', 'group_id', 'phone', 'timezone')->whereIn('id', $request->teachers)->get();
                $student = FamilyMembers::select('name', 'age')->where('id', $request->student_id)->first();
                $fromTimezone = parent_tz($request->parent_id);
                foreach ($teachers as $teacher) {
                    $teachername = $teacher->first_name . ' ' . $teacher->last_name;
                    $toTimezone = $teacher->timezone;
                    $output = '';
                    foreach ($transformedArray as $item) {
                        $timeParts = explode(':', $item["time"]);

                        if (count($timeParts) <= 1) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return back()->withInput();
                        }

                        $currentDate = $this->getCurrentTimeInTimezone($fromTimezone); // Current date and time
                        $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                        // Convert the time to the desired timezone
                        $convertedTime = $currentDate->addHours($this->getTimezoneDiff($fromTimezone, $toTimezone));
                        if ($convertedTime->isSameDay()) {
                            $day = day_name(day_code($item["value"]));
                        } else if ($convertedTime->isNextDay()) {
                            $day = day_name((day_code($item["value"]) == 6) ? 0 : day_code($item["value"]) + 1);
                        } else {
                            $day = day_name(day_code($item["value"]) - 1);
                        }

                        $time = $convertedTime->format('h:i A');
                        $duration = $item["duration"] . " min";
                        $output .= "*Day* : $day\n*Time* : $time\n*Duration* : $duration\n\n";
                    }

                    $message = "Asslam Alikum T. *$teachername*\n*Regular Class Request*\n\nStudent name: *" . $student->name . "*\nAge: *" . $student->age . "*\n\n" . $output . "*Course* :" . course_name($request->course_id) . "\n\n*If you are available at this time, please click on this link*\n" . route('teacher.enroll_session_request', base64_encode($insert->id)) . "\n\n*" . system_details()->company_name . " Support team*";

                    $data = $this->whatsappSender(["$teacher->group_id", "$teacher->phone"], "$message");
                }
                DB::commit();
                session()->flash('success', "Request sent successfully");
                return redirect()->back();
            }

            if ($request->request_type == '2') {
                //  is trial request
                #1->classes ## 2->trial
                $request->validate([
                    'course_id' => 'required|numeric',
                    'duration' => 'required',
                    'accounting_statement' => 'required',
                    'date' => 'required|date',
                    'time' => 'required',
                    'teachers' => 'required|array|min:1',
                ]);
                $insert = Schedule_request::create([
                    "student_id" => $request->student_id,
                    "parent_id" => $request->parent_id,
                    "members" => $request->teachers,
                    "course_id" => $request->course_id,
                    "duration" => $request->duration,
                    "date" => $request->date,
                    "time" => $request->time,
                    // "start_date" => $request->type,
                    // "total_hours" => $request->type,
                    // "schedule" => $request->type,
                    "accountant_statment" => $request->accounting_statement,
                    "type" => $request->request_type
                ]);
                $teachers = Teacher::select('id', 'first_name', 'last_name', 'group_id', 'phone', 'timezone')->whereIn('id', $request->teachers)->get();
                $student = FamilyMembers::select('name', 'age')->where('id', $request->student_id)->first();
                $datetime = date('Y-m-d H:i:s', strtotime("$request->date $request->time"));
                $fromTimezone = parent_tz($request->parent_id);
                foreach ($teachers as $teacher) {
                    $teachername = $teacher->first_name . ' ' . $teacher->last_name;
                    $toTimezone = $teacher->timezone;
                    $teacherDateTime = convertTimezone($datetime, $fromTimezone, $toTimezone);
                    $message = "Asslam Alikum *$teachername*\n*Trial Class Request*\n\nStudent name: *" . $student->name . "*\nAge: *" . $student->age . "*\n\nDate: *" . date('Y-m-d', strtotime($teacherDateTime)) . "*\nTime: *" . date('h:i A', strtotime($teacherDateTime)) . "*\nCourse:" . course_name($request->course_id) . "\n\n\n*If you are available at this time, please click on this link*\n" . route('teacher.enroll_session_request', base64_encode($insert->id)) . "\n\n*" . system_details()->company_name . " Support team*";

                    $data = $this->whatsappSender(["$teacher->group_id", "$teacher->phone"], "$message");
                }
                DB::commit();
                session()->flash('success', "Request sent successfully");
                return redirect()->back();
            }
        } catch (Exception $e) {
            DB::rollBack();
        }
    }

    public function show_memebrs_request()
    {
        #1->classes ## 2->trial
        $data = Schedule_request::select('id', 'student_id', 'parent_id', 'members', 'members_accepted', 'message', 'course_id', 'duration', 'date', 'time', 'start_date', 'total_hours', 'schedule', 'accountant_statment', 'status', 'type')->where('type', '2')->get();

        return view('management.views.searchschedule.request_response_trial', compact('data'));
    }

    public function show_memebrs_request_sessions()
    {
        #1->classes ## 2->trial
        $data = Schedule_request::select('id', 'student_id', 'parent_id', 'members', 'members_accepted', 'message', 'course_id', 'duration', 'date', 'time', 'start_date', 'total_hours', 'schedule', 'accountant_statment', 'status', 'type')->where('type', '1')->get();

        return view('management.views.searchschedule.request_response_classes', compact('data'));
    }

    public function get_request_members(Request $request)
    {
        // return $request;
        $request_ID = $request->id;
        if ($request->type == "1") {
            // is want to show members
            $memebrs = Schedule_request::select('members')->find($request_ID);
            $arr = '';

            // return $memebr;

            $teachers = Teacher::select('id', 'first_name', 'last_name')->whereIn('id', $memebrs->members)->get();
            $counter = 1;
            foreach ($teachers as $teacher) {
                $arr .= "<tr><td>" . $counter++ . "</td><td>" . $teacher->first_name . ' ' . $teacher->last_name . "</td></tr>";
            }

            return response()->json([
                "status" => '1',
                "msg" => $arr
            ]);
        } else if ($request->type == "2") {
            $memebrs = Schedule_request::select('status', 'members_accepted')->find($request_ID);
            $counter = 1;
            $arr = '';
            if ($memebrs->status == '1') {
                $status = true;
            } else {
                $status = false;
            }
            // return $memebrs->members_accepted;
            if ($memebrs->members_accepted) {
                foreach ($memebrs->members_accepted as $member) {
                    foreach ($member as $id => $message) {
                        $teacher = Teacher::select('id', 'first_name', 'last_name')->where('id', $id)->first();
                        $arr .= "<tr><td>" . $counter++ . "</td><td>" . $teacher->first_name . ' ' . $teacher->last_name . "</td><td>" . $message . "</td><td>";
                        if ($status) {
                            $arr .= "<a href='" . route('management.' . ($request->mode == 1 ? 'trial_request.approve' : 'schedule_request.approve'), ["teacher_id" => $id, "request_id" => $request_ID]) . "' class='btn btn-label-primary'" . '><i class="me-1 fa-regular fa-user"></i> Approve</a>';
                        } else {
                            $arr .= "<span class='badge bg-label-danger'>Closed</span>";
                        }


                        $arr .= "</td></tr>";
                    }
                }
            }

            return response()->json([
                "status" => '1',
                "msg" => $arr
            ]);
        }
    }

    public function approveTeacherTrial(Request $request)
    {
        $request_id = $request->request_id;
        $schedule_request = Schedule_request::findOrFail($request->request_id);
        $parent_id = $schedule_request->parent_id; # this child id not parent
        $student = $schedule_request->student;
        $resource = $this->resource;
        $resource['action'] = 'Approve Trial Request';
        $resource['route'] = 'management.trials';
        $resource['view'] = 'trials';
        $familyMembers = FamilyMembers::where('parent_id', $parent_id)->select('name', 'id', 'parent_id')->get();
        $student_id = $schedule_request->student_id;
        $start_date = $schedule_request->start_date;
        $time = $schedule_request->time;
        $teacher_id = $request->teacher_id;
        $course_id = $schedule_request->course_id;
        $request_duration = $schedule_request->duration;
        $accountant_statment = $schedule_request->accountant_statment;
        $teachers = Teacher::select("first_name", 'last_name', 'id')->where('status', 'Active')->get();
        $courses = Course::select('name', 'id')->get();
        $previousTrial = MemberCourseDetails::where([['student_id', $student_id], ['type', '2']])->count();
        return view('management.views.trials.create', compact('courses', 'resource', 'teachers', 'familyMembers', 'parent_id', 'previousTrial', 'start_date', 'teacher_id', 'course_id', 'accountant_statment', 'request_duration', 'time', 'request_id', 'student', 'student_id'));
    }

    public function approveTeacherSchedule(Request $request)
    {
        $request_id = $request->request_id;
        $schedule_request = Schedule_request::findOrFail($request_id);
        $data_schedule = json_decode($schedule_request->schedule, true);
        $parent = $schedule_request->parent;
        $item = $schedule_request->student;
        $parent_id = $parent->id;
        $conflict = null;
        $resource = $this->resource;
        $resource['route'] = 'management.members.member_courses';
        $resource['view'] = 'member_courses';
        $languages = Language::select('id', 'code', 'name', 'name_native')->get();
        $courses = Course::all();
        $start_date = $schedule_request->start_date;
        $teachers = Teacher::where('status', "Active")->get();
        $teacher_id = $request->teacher_id;
        $course_id = $schedule_request->course_id;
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
        $resource['action'] = 'Approve Schedule Request';
        $total_courses_hour_count = $parent->member_course()->whereIn('status', [0, 1, 2])->sum('total_hours');
        return view('management.views.member_courses.edit', compact('resource', 'parent_id', 'hours_average', 'parent', 'languages', 'courses', 'teachers', 'item', 'available_hours_count', 'data_schedule', 'total_courses_hour_count', 'conflict', 'start_date', 'teacher_id', 'course_id', 'request_id'));
    }

    public function close($id)
    {
        Schedule_request::findOrFail($id)->update(["status" => 2]);
        session("success", "Request Closed Successfully");
        return back();
    }

    public function destroy($id)
    {
        Schedule_request::findOrFail($id)->forceDelete();
        session("success", "Request Deleted Successfully");
        return back();
    }
}
