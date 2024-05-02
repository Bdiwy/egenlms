<?php

namespace App\Http\Controllers\Management;

use App\Models\DefaultMemberCourse;
use App\Models\Schedule_request;
use Auth;
use Exception;
use Validator;
use Carbon\Carbon;
use App\Models\Trial;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TrialStatus;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use PhpParser\Node\Stmt\TryCatch;

class TrialController extends Controller
{
    private $resources = 'trials';
    private $resource = [
        'route' => 'management.trials',
        'view' => "trials",
        'icon' => "user-secret",
        'title' => "TRIALS",
        'action' => "",
        'header' => "trials"
    ];

    public function getTrialRequests()
    {
        $requests = MemberCourseDetails::where([['class_status', '0'], ['type', '2']])->get();
        return view('management.views.trials.index', compact('requests'));
    }

    public function editTrialRequest(Request $request)
    {
        $requests = MemberCourseDetails::where('class_status', '0')->get();
        return view('management.views.trials.edit', compact('requests'));
    }

    public function checkTrialAvailability(Request $request)
    {
//        return $request;
        if (is_null($request->date) or is_null($request->time)) {
            return response()->json([
                "msg" => "Please provide a date and time",
                "status" => -1
            ]);
        }

        if (is_null($request->teacher_id)) {
            return response()->json([
                "msg" => "Please choose a teacher",
                "status" => -1
            ]);
        }

        $parent_tz = FamilyMembers::select('id', 'parent_id')->find($request->student_id)->parent->timezone;
        $teacher_tz = teacher_tz($request->teacher_id);

        $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
            ->where('teacher_id', $request->teacher_id)
            ->whereHas('member_course', function ($query) {
                $query->whereIn('status', ['0', '1', '2', '3']);
            })
            ->get();

        if (is_null($request->type)) { // create
            $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                ->where('teacher_id', $request->teacher_id)
                ->whereIn('class_status', ['0', '1', '2', '3'])
                ->get();
        } else {
            $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                ->where([['teacher_id', $request->teacher_id], ['id', '!=', $request->session_id]])
                ->whereIn('class_status', ['0', '1', '2', '3'])
                ->get();
        }

        $teacher_datetime = Carbon::createFromFormat('Y-m-d H:i', "$request->date $request->time", $parent_tz);

        $teacher_datetime->addHours($this->getTimezoneDiff($parent_tz, $teacher_tz));

        $final_result = ["status" => 1, "sessions" => ["conflict_number" => 0, "conflicted_sessions" => []], "courses" => ["conflict_number" => 0, "conflicted_courses" => []]];

        $result = checkAvailablitiyTeacher($teacher_datetime->format("Y-m-d H:i"), $request->duration, $default_courses, $check_sessions);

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

        $msg = "Teacher " . teacher_name($request->teacher_id) . " with student " . student_name($request->student_id) . " has " . ($final_result["sessions"]["conflict_number"] != 0 ? "<b>" . $final_result["sessions"]["conflict_number"] . " session" . ($final_result["sessions"]["conflict_number"] > 1 ? "s" : null) . "</b>" : null) . ($final_result["courses"]["conflict_number"] != 0 ? ($final_result["sessions"]["conflict_number"] != 0 ? " and " : null) . "<b>" . $final_result["courses"]["conflict_number"] . " default course" . ($final_result["courses"]["conflict_number"] > 1 ? "s" : null) . "</b>" : null) . " conflicting with this date and time";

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

    public function store(Request $request, $id)
    {
        // return $request;
        try {
            DB::beginTransaction();

            $request->validate([
                'date' => 'required|date',
                'time' => 'required',
                'teacher_id' => 'required|numeric',
                'student_id' => 'required|numeric',
                'duration' => 'required|numeric',
                'active_course_id' => 'required|numeric',
                'accounting_statement' => 'required|numeric', # 1-> paid ** 2-> paid if contaunio ** 3-> free
            ]);

            $date = date("Y-m-d", strtotime($request['date'])); # student date
            $start_time = date("H:i", strtotime($request['time'])); # student time
            $parent_details = FamilyMembers::select('parent_id')->where('id', $id)->first();

            $teacher_tz = teacher_tz($request['teacher_id']); # get tz from DB
            $parent_tz = parent_tz($parent_details->parent_id); # get parent tz from DB
            $system_tz = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$date $start_time")); # date time to run in the function to get teacher time when equal student time
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

            $teacher_id = $request['teacher_id'];
            $duration = $request['duration'];
            # this is mean no classes found in this date and time according to teacher
            $trailinputs['parent_id'] = $parent_details->parent_id;
            $trailinputs['student_id'] = $id;
            $trailinputs['teacher_id'] = $teacher_id;
            $trailinputs['user_id'] = Auth::user()->id;
            $trailinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
            $trailinputs['student_date'] = $date;
            $trailinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
            $trailinputs['admin_time'] = date('H:i', strtotime($system_time));
            $trailinputs['student_time'] = $start_time;
            $trailinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
            $trailinputs['duration'] = $duration;
            $trailinputs['active_course_id'] = $request->active_course_id;
            $trailinputs['status'] = 1;
            $trailinputs['type'] = 2; # 1 => Class || 2 => Trial
            $trailinputs['class_status'] = 1; # Status of payment (course status)
            $trailinputs['accounting_statement'] = $request->accounting_statement; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
            MemberCourseDetails::create($trailinputs);

            if ($request->has('schedule_request_id')) {
                $schedule_request = Schedule_request::find($request->schedule_request_id);
                if (!is_null($schedule_request)) {
                    $schedule_request->update([
                        "status" => 2
                    ]);
                }
            }

            DB::commit();
            session()->flash('success', "Added successfully");
            // return redirect()->route('management.families.showy', $$parent_details->parent_id);
            return redirect()->route('management.members.show', $id);
        } catch (Exception $e) {

            DB::rollBack();
            session()->flash('danger', "$e");
//            session()->flash('danger', "Something is wrong try again");
            return redirect()->back();
            // return redirect()->route('management.families.showy', $$parent_details->parent_id);
        }
    }

    public function create($id)
    {
        $parent_id = $id; # this child id not parent
        $resource['action'] = 'Create';
        $resource = $this->resource;
        $familyMembers = FamilyMembers::where('id', $parent_id)->select('name', 'id', 'parent_id')->get();
        $teachers = Teacher::select("first_name", 'last_name', 'id')->where('status', 'Active')->get();
        $courses = Course::select('name', 'id')->get();
        $previousTrial = MemberCourseDetails::where([['student_id', $id], ['type', '2']])->count();
        return view('management.views.' . $this->resources . '.create', compact('courses', 'resource', 'teachers', 'familyMembers', 'parent_id', 'previousTrial'));
    }

    public function show($id)
    {

        $admin = Auth::user();
        $tz = $admin['timeZone'];
        $trial = Trial::findOrFail($id);
        $date = Carbon::createFromFormat('Y-m-d H:i:s', $trial['Date_Time'], 'UTC');
        if (str_contains($tz, "+")) {
            $trial['Date_Time'] = $date->addHours(ltrim($tz, $tz[0]))->format('Y-m-d H:i');
        } else {
            $trial['Date_Time'] = $date->subHours(ltrim($tz, $tz[0]))->format('Y-m-d H:i');
        }
        $end_date_time = $date->addMinutes($trial['duration']);
        $trial['End_Date'] = $end_date_time;

        //        $dateStudent = Carbon::createFromFormat('Y-m-d H:i:s', $trial['Date_Time'], 'UTC');
        //        $sTz = $trial['student_id']['tz'];
        //        if(str_contains($sTz,"+")){
        //            $trial['StudentTime'] = $dateStudent->addHours(ltrim($sTz,$sTz[0]))->format('Y-m-d H:i');
        //        }else{
        //            $trial['StudentTime'] = $dateStudent->subHours(ltrim($sTz,$sTz[0]))->format('Y-m-d H:i');
        //        }
        //
        //        $dateTeacher = Carbon::createFromFormat('Y-m-d H:i:s', $trial['Date_Time'], 'UTC');
        //        $tTz = $trial['teacher_id']['tz'];
        //        if(str_contains($tTz,"+")){
        //            $trial['TeacherTime'] = $dateTeacher->addHours(ltrim($tTz,$tTz[0]))->format('Y-m-d H:i');
        //        }else{
        //            $trial['TeacherTime'] = $dateTeacher->subHours(ltrim($tTz,$tTz[0]))->format('Y-m-d H:i');
        //        }

        $data = $trial;

        $resource = $this->resource;
        $resource['action'] = 'Show';
        //        return $data;
        return view('management.views.' . $this->resources . '.show', compact('data', 'resource'));
    }

    public function edit($parent_id, $id, Request $request)
    {
        $item = MemberCourseDetails::find($id);
        $familyMembers = FamilyMembers::where('parent_id', $parent_id)->get();
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $teachers = Teacher::select("first_name", 'last_name', 'id')->where('status', 'Active')->get();
        $courses = Course::select('name', 'id')->get();

        return view('management.views.' . $this->resources . '.edit', compact('resource', 'item', 'parent_id', 'teachers', 'familyMembers', 'courses'));
    }

    public function update(Request $request, $parent_id, $id)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required|String',
            'teacher_id' => 'required|numeric',
            'student_id' => 'required|numeric',
            'duration' => 'required|numeric',
            'active_course_id' => 'required|numeric',
            'accounting_statement' => 'required|numeric', # 1-> paid ** 2-> paid if contaunio ** 3-> free
        ]);

        $date = date("Y-m-d", strtotime($request->date)); # student date
        $start_time = date("H:i", strtotime($request->time)); # student time

        $teacher_tz = teacher_tz($request['teacher_id']); # get tz from DB
        $parent_tz = parent_tz($parent_id); # get parent tz from DB
        $system_tz = system_tz(); # get system tz from DB

        $student_time = date('Y-m-d H:i:s', strtotime("$date $start_time")); # date time to run in the function to get teacher time when equal student time
        $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
        $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

        $inputs = [];
        $inputs['student_id'] = $request->student_id;
        $inputs['teacher_id'] = $request->teacher_id;
        $inputs['user_id'] = Auth::user()->id;
        $inputs['admin_date'] = date('Y-m-d', strtotime($system_time));
        $inputs['student_date'] = $date;
        $inputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
        $inputs['admin_time'] = date('H:i', strtotime($system_time));
        $inputs['student_time'] = $start_time;
        $inputs['teacher_time'] = date('H:i', strtotime($teacher_time));
        $inputs['duration'] = $request->duration;
        $inputs['active_course_id'] = $request->active_course_id;
        $inputs['class_status'] = 1;
        $inputs['accounting_statement'] = $request->accounting_statement; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)

        $item = MemberCourseDetails::find($id);

        $item->update($inputs);

        session()->flash('success', 'Trial Updated Successfully');
        return redirect()->route('management.members.show', $request->student_id);
    }

    public function showAllTrials()
    {
        $admin = Auth::user();
        $tz = $admin['timeZone'];
        $trials = Trial::all();
        if (Count($trials) > 0) {
            foreach ($trials as $trial) {
                $date = Carbon::createFromFormat('Y-m-d H:i:s', $trial['Date_Time'], 'UTC');

                if (str_contains($tz, "+")) {
                    $trial['AdminTime'] = $date->addHours(ltrim($tz, $tz[0]))->format('Y-m-d H:i');
                } else {
                    $trial['AdminTime'] = $date->subHours(ltrim($tz, $tz[0]))->format('Y-m-d H:i');
                }

                $dateStudent = Carbon::createFromFormat('Y-m-d H:i:s', $trial['Date_Time'], 'UTC');
                $sTz = $trial['student_id']['tz'];
                //                dd($sTz);
                if (str_contains($sTz, "+")) {
                    $trial['StudentTime'] = $dateStudent->addHours(ltrim($sTz, $sTz[0]))->format('Y-m-d H:i');
                } else {
                    $trial['StudentTime'] = $dateStudent->subHours(ltrim($sTz, $sTz[0]))->format('Y-m-d H:i');
                }

                $dateTeacher = Carbon::createFromFormat('Y-m-d H:i:s', $trial['Date_Time'], 'UTC');
                $tTz = $trial['teacher_id']['tz'];
                if (str_contains($tTz, "+")) {
                    $trial['TeacherTime'] = $dateTeacher->addHours(ltrim($tTz, $tTz[0]))->format('Y-m-d H:i');
                } else {
                    $trial['TeacherTime'] = $dateTeacher->subHours(ltrim($tTz, $tTz[0]))->format('Y-m-d H:i');
                }
            }
        }
        $data = $trials;
        return $data;
    }

    public function restore(Request $request, $id, $trial_id)
    {
        MemberCourseDetails::withTrashed()->find($trial_id)->restore();
        session()->flash('success', 'Restored Successfully');
        return redirect()->back();
    }

    public function delete(Request $request, $id, $trial_id)
    {
        //  $trial_id;
        $trial = MemberCourseDetails::withTrashed()->find($trial_id);
        if ($trial->status === "4" or $trial->status === "8" or $trial->status === "3") {
            session()->flash('danger', "Can't delete trial");
            return redirect()->back();
        } else {
            if (!is_null($trial->deleted_at)) {
                $trial->forceDelete();
                session()->flash('success', 'Force Deleted Successfuly');
            } else {
                $trial->delete();
                session()->flash('success', 'Deleted Successfuly');
            }
            return redirect()->back();
        }
    }
}
