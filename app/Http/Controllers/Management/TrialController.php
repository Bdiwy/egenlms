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
        $requests = MemberCourseDetails::where('class_status', '0')->get();
        return view('management.views.trials.trial-requests', compact('requests'));
    }

    public function editTrialRequest(Request $request)
    {
        dd($request->id);
        $requests = MemberCourseDetails::where('class_status', '0')->get();
        return view('management.views.trials.trial-requests', compact('requests'));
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
                'active_course' => 'required|numeric',
                'accounting_statement' => 'required|numeric', # 1-> paid ** 2-> paid if contaunio ** 3-> free
            ]);
            $trailinputs['active_course_id'] = $request->active_course;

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
                $trailinputs['user_id']              = Auth::user()->id;
                $trailinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                $trailinputs['student_date']          = $date;
                $trailinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                $trailinputs['admin_time']            = date('H:i', strtotime($system_time));
                $trailinputs['student_time']          = $start_time;
                $trailinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                $trailinputs['duration']              = $duration;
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

    public function edit($user, $id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';

        $item = Trial::findOrFail($id);
        $status = TrialStatus::pluck("Name", 'id');
        $teachers = Teacher::pluck("user_name", 'id');
        $parent_id = $user;
        $familyMembers  = FamilyMembers::where('parent_id', $parent_id)->pluck('user_name', 'id');

        return view('management.views.' . $this->resources . '.edit', compact('resource', 'item', 'parent_id', 'status', 'teachers', 'familyMembers'));
    }

    public function update(Request $request, $user, $id)
    {
        $admin = Auth::user();
        $tz = $admin['timeZone'];
        $rules =  [
            // 'Name' => 'required',
            // 'Subject' => 'required',
            // 'time' => 'required',
            'Date_Time' => 'required',
            'duration' => 'required',
            'student_id' => 'required',
            'teacher_id' => 'required',
        ];

        $item = Trial::find($id);
        $request['Date_Time'] = str_replace('T', ' ', $request['Date_Time']);
        $request['End_Date'] = Carbon::parse($request['Date_Time'])->addMinutes($request['duration']);

        // $request['Date_Time'] = str_replace('T', ' ', $request['Date_Time']);
        $date =  date("Y-m-d", strtotime($request['Date_Time']));
        $time =  date("H:i", strtotime($request['Date_Time']));



        $End_Date = Carbon::parse($request['Date_Time'])->addMinutes($request['duration']);

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            session()->flash('danger', $validator->errors()->all()[0]);
            return back();
        }
        $TrialStartUTC = $this->convertTimeToUTCzone($request['Date_Time'], 'UTC');
        $TrialEndUTC = $this->convertTimeToUTCzone($End_Date,  'UTC');
        // $TrialStartUTC = $this->convertTimeToUTCzone($request['Date_Time'], $tz);
        // $TrialEndUTC = $this->convertTimeToUTCzone($request['End_Date'], $tz);

        $TrialStart = Carbon::createFromFormat('Y-m-d H:i', $TrialStartUTC, 'UTC');
        $TrialEnd = Carbon::createFromFormat('Y-m-d H:i', $TrialEndUTC, 'UTC');

        $teacherTrialsTimes = Trial::where('teacher_id', $request['teacher_id'])
            ->where('status', 1)
            ->select('date', 'time', 'duration')
            ->get();

        foreach ($teacherTrialsTimes as $tecTrials) {
            // $teacherTrialsStart = $tecTrials['Date_Time'];
            $teacherTrialsStart = date('Y-m-d H:i:s', strtotime("$tecTrials->date $tecTrials->time"));
            $teacherTrialsStart = $this->convertTimeToUTCzone($teacherTrialsStart, 'UTC');
            $teacherTrialsStart = Carbon::createFromFormat('Y-m-d H:i', $teacherTrialsStart, 'UTC');
            // $teacherTrialsEnd = Carbon::parse($tecTrials['Date_Time'])->addMinutes($tecTrials['duration']);
            $teacherTrialsEnd = Carbon::parse($teacherTrialsStart)->addMinutes($tecTrials['duration']);

            $teacherTrialDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $teacherTrialsStart, 'UTC');
            $teacherTrialDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $teacherTrialsEnd, 'UTC');
            if (
                (($teacherTrialDateTimeStart->gte($TrialEnd)) && ($teacherTrialDateTimeStart->gte($TrialStart)))
                ||
                (($teacherTrialDateTimeEnd->lte($TrialEnd)) && ($teacherTrialDateTimeEnd->lte($TrialStart)))
            ) {
                continue;
            } else {
                $check['$TrialStart'] = $TrialStart;
                $check['$TrialEnd'] = $TrialEnd;
                $check['$teacherTrialDateTimeStart'] = $teacherTrialDateTimeStart;
                $check['$teacherTrialDateTimeEnd'] = $teacherTrialDateTimeEnd;
                $check['1st'] = (($teacherTrialDateTimeStart->gte($TrialEnd)) && ($teacherTrialDateTimeStart->gte($TrialStart)));
                $check['2nd'] = (($teacherTrialDateTimeEnd->lte($TrialEnd)) && ($teacherTrialDateTimeEnd->lte($TrialStart)));

                //                dd($check);
                session()->flash('danger', 'Teacher has another trial in this time');
                return redirect()->route('management.members.show', $id);
            }
        }

        $memberTrials = Trial::where('student_id', $request['student_id'])
            ->where('status', 1)
            ->select('date', 'time', 'duration')
            ->get();
        foreach ($memberTrials as $memTrial) {
            // $studentTrialsStart = $memTrial['Date_Time'];
            $studentTrialsStart = date('Y-m-d H:i:s', strtotime("$memTrial->date $memTrial->time"));
            $studentTrialsStart = $this->convertTimeToUTCzone($studentTrialsStart, 'UTC');
            $studentTrialsStart = Carbon::createFromFormat('Y-m-d H:i', $studentTrialsStart, 'UTC');
            $studentTrialsEnd = Carbon::parse($studentTrialsStart)->addMinutes($memTrial['duration']);

            $StudentTrialDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $studentTrialsStart, 'UTC');
            $StudentTrialDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $studentTrialsEnd, 'UTC');
            if (
                (($StudentTrialDateTimeStart->gte($TrialEnd)) && ($StudentTrialDateTimeStart->gte($TrialStart)))
                ||
                (($StudentTrialDateTimeEnd->lte($TrialEnd)) && ($StudentTrialDateTimeEnd->lte($TrialStart)))
            ) {
                continue;
            } else {
                $check['$TrialStart'] = $TrialStart;
                $check['$TrialEnd'] = $TrialEnd;
                $check['$StudentTrialDateTimeStart'] = $StudentTrialDateTimeStart;
                $check['$StudentTrialDateTimeEnd'] = $StudentTrialDateTimeEnd;
                $check['1st'] = (($StudentTrialDateTimeStart->gte($TrialEnd)) && ($StudentTrialDateTimeStart->gte($TrialStart)));
                $check['2nd'] = (($StudentTrialDateTimeEnd->lte($TrialEnd)) && ($StudentTrialDateTimeEnd->lte($TrialStart)));

                //                dd($check);
                session()->flash('danger', 'family member has another trial in this time');
                return redirect()->route('management.members.show', $id);
            }
        }


        $inputs = $request->except('Date_Time');
        $inputs['date'] = $date;
        $inputs['time'] = $time;
        $inputs['status'] = 1;
        // Trial::create($inputs);
        $item->update($inputs);

        session()->flash('success', __('dashboard.updated'));
        return redirect()->route('management.members.show', $user);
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

    public function delete(Request $request, $id, $trial_id)
    {
        //  $trial_id;
        $trial = MemberCourseDetails::find($trial_id);
        if ($trial->status === "4" or $trial->status === "8" or $trial->status === "3") {
            session()->flash('danger', "Can't delete trial ");
            return redirect()->back();
        } else {
            $trial->delete();
            session()->flash('success', 'Deleted Successfuly');
            return redirect()->back();
        }
    }
}
