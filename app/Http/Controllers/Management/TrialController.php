<?php

namespace App\Http\Controllers\Management;

use Auth;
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

    public function store(Request $request, $id)
    {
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

            $date =  date("Y-m-d", strtotime($request['date'])); # student date
            $start_time =  date("H:i", strtotime($request['time'])); # student time
            $parent_details = FamilyMembers::select('parent_id')->where('id', $id)->first();

            $teacher_tz = teacher_tz($request['teacher_id']); # get tz from DB
            $parent_tz = parent_tz($parent_details->parent_id); # get parent tz from DB
            $system_tz  = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$date $start_time")); # date time to run in the function to get teacher time when equal student time
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

            $teacher_id = $request['teacher_id'];
            $duration = $request['duration'];
            $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);
            if ($checkTeacher[0]) {
                # this is mean no classes found in this date and time according to teacher
                $trailinputs['parent_id']             = $parent_details->parent_id;
                $trailinputs['student_id']            = $id;
                $trailinputs['teacher_id']            = $teacher_id;
                $trailinputs['user_id']               = Auth::user()->id;
                $trailinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                $trailinputs['student_date']          = $date;
                $trailinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                $trailinputs['admin_time']            = date('H:i', strtotime($system_time));
                $trailinputs['student_time']          = $start_time;
                $trailinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                $trailinputs['duration']              = $duration;
                $trailinputs['active_course_id']      = $request->active_course_id;
                $trailinputs['status']                = 1;
                $trailinputs['type']                  = 2; # 1 => Class || 2 => Trial
                $trailinputs['class_status']          = 1; # Status of payment (course status)
                $trailinputs['accounting_statement']  = $request->accounting_statement; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                MemberCourseDetails::create($trailinputs);
            } else {
                # this is mean classes found in this date and time according to teacher
                session()->flash('danger', "$checkTeacher[1]");
                return redirect()->route('management.trials.create', $id)->withInput();
            }


            DB::commit();
            session()->flash('success', "Added successfully");
            // return redirect()->route('management.families.showy', $$parent_details->parent_id);
            return redirect()->back();
        } catch (\Exception $e) {

            DB::rollBack();
            session()->flash('danger', "$e");
            // session()->flash('danger', "Something is wrong try again");
            return redirect()->back();
            // return redirect()->route('management.families.showy', $$parent_details->parent_id);
        }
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
        $parent_id = $parent_id;
        $familyMembers  = FamilyMembers::where('parent_id', $parent_id)->get();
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

        if (!checkAvailablitiyTeacher($request->teacher_id, $request->date . $request->time, $request->duration)) {
            session()->flash('danger', __('dashboard.not_available'));
            return redirect()->back()->withInputs();
        }

        $date =  date("Y-m-d", strtotime($request->date)); # student date
        $start_time =  date("H:i", strtotime($request->time)); # student time

        $teacher_tz = teacher_tz($request['teacher_id']); # get tz from DB
        $parent_tz = parent_tz($parent_id); # get parent tz from DB
        $system_tz  = system_tz(); # get system tz from DB

        $student_time = date('Y-m-d H:i:s', strtotime("$date $start_time")); # date time to run in the function to get teacher time when equal student time
        $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
        $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

        $inputs = [];
        $inputs['student_id']            = $request->student_id;
        $inputs['teacher_id']            = $request->teacher_id;
        $inputs['user_id']               = Auth::user()->id;
        $inputs['admin_date']            = date('Y-m-d', strtotime($system_time));
        $inputs['student_date']          = $date;
        $inputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
        $inputs['admin_time']            = date('H:i', strtotime($system_time));
        $inputs['student_time']          = $start_time;
        $inputs['teacher_time']          = date('H:i', strtotime($teacher_time));
        $inputs['duration']              = $request->duration;
        $inputs['active_course_id']      = $request->active_course_id;
        $inputs['class_status']          = 1;
        $inputs['accounting_statement']  = $request->accounting_statement; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)

        $item = MemberCourseDetails::find($id);

        $item->update($inputs);

        session()->flash('success', __('dashboard.updated'));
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
