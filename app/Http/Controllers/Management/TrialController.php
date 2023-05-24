<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\FamilyMembers;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Trial;
use App\Models\TrialStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator;
use Auth;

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
        $parent_id = $id;
        $resource['action'] = 'Create';
        $resource = $this->resource;
        $familyMembers = FamilyMembers::where('parent_id', $parent_id)->pluck('user_name', 'id');
        $teachers = Teacher::pluck("user_name", 'id');
        return view('management.views.' . $this->resources . '.create', compact('resource', 'teachers', 'familyMembers', 'parent_id'));
    }

    public function store(Request $request, $id)
    {
        $admin = Auth::guard('admin')->user();
        $tz = $admin['timeZone'];
        $rules =  [
            'Name' => 'required',
            'Subject' => 'required',
            'Description' => 'required',
            'Date_Time' => 'required',
            'duration' => 'required',
            'student_id' => 'required',
            'teacher_id' => 'required',
        ];
        $request['Date_Time'] = str_replace('T', ' ', $request['Date_Time']);
        $End_Date = Carbon::parse($request['Date_Time'])->addMinutes($request['duration']);

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            session()->flash('danger', $validator->errors()->all()[0]);
            return back();
        }


        $TrialStartUTC = $this->convertTimeToUTCzone($request['Date_Time'], $tz);
        $TrialEndUTC = $this->convertTimeToUTCzone($End_Date, $tz);
        //

        $TrialStart = Carbon::createFromFormat('Y-m-d H:i', $TrialStartUTC, 'UTC');
        $TrialEnd = Carbon::createFromFormat('Y-m-d H:i', $TrialEndUTC, 'UTC');

        //        $TrialEnd->addHour();
        // check teacher doesn't have any active trial same time
        $teacherTrialsTimes = Trial::where('teacher_id', $request['teacher_id'])
            ->where('Status', 'Active')
            ->select('Date_Time', 'duration')
            ->get();

        foreach ($teacherTrialsTimes as $tecTrials) {
            $teacherTrialsStart = $tecTrials['Date_Time'];
            $teacherTrialsEnd = Carbon::parse($tecTrials['Date_Time'])->addMinutes($tecTrials['duration']);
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
                return redirect()->route('management.students.show', $id);
            }
        }

        $memberTrials = Trial::where('student_id', $request['student_id'])
            ->where('Status', 'Active')
            ->select('Date_Time', 'duration')
            ->get();
        foreach ($memberTrials as $memTrial) {
            $studentTrialsStart = $memTrial['Date_Time'];
            $studentTrialsEnd = Carbon::parse($memTrial['Date_Time'])->addMinutes($memTrial['duration']);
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
                return redirect()->route('management.students.show', $id);
            }
        }


        $inputs = $request->except('Date_Time');
        $inputs['Date_Time'] = $TrialStart;
        $inputs['Status'] = "Active";

        Trial::create($inputs);

        session()->flash('success', __('dashboard.created'));
        return redirect()->route('management.students.show', $id);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $admin = Auth::guard('admin')->user();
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
        $admin = Auth::guard('admin')->user();
        $tz = $admin['timeZone'];
        $rules =  [
            'Name' => 'required',
            'Subject' => 'required',
            'Description' => 'required',
            'Date_Time' => 'nullable',
            'duration' => 'nullable',
            'student_id' => 'required',
            'teacher_id' => 'required',
        ];

        $item = Trial::find($id);
        $request['Date_Time'] = str_replace('T', ' ', $request['Date_Time']);
        $request['End_Date'] = Carbon::parse($request['Date_Time'])->addMinutes($request['duration']);

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            session()->flash('danger', $validator->errors()->all()[0]);
            return back();
        }

        $TrialStartUTC = $this->convertTimeToUTCzone($request['Date_Time'], $tz);
        $TrialEndUTC = $this->convertTimeToUTCzone($request['End_Date'], $tz);

        $TrialStart = Carbon::createFromFormat('Y-m-d H:i', $TrialStartUTC, 'UTC');
        $TrialEnd = Carbon::createFromFormat('Y-m-d H:i', $TrialEndUTC, 'UTC');

        $teacherTrialsTimes = Trial::where('teacher_id', $request['teacher_id'])
            ->where('Status', 'Active')->where('id', '!=', $id)
            ->select('Date_Time', 'duration')
            ->get();

        foreach ($teacherTrialsTimes as $tecTrials) {
            $teacherTrialsStart = $tecTrials['Date_Time'];
            $teacherTrialsEnd = Carbon::parse($tecTrials['Date_Time'])->addMinutes($tecTrials['duration']);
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
                return redirect()->route('management.students.show', $user);
            }
        }

        $memberTrials = Trial::where('student_id', $request['student_id'])
            ->where('Status', 'Active')->where('id', '!=', $id)
            ->select('Date_Time', 'duration')
            ->get();
        foreach ($memberTrials as $memTrial) {
            $studentTrialsStart = $memTrial['Date_Time'];
            $studentTrialsEnd = Carbon::parse($memTrial['Date_Time'])->addMinutes($memTrial['duration']);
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
                return redirect()->route('management.students.show', $user);
            }
        }

        $inputs = $request->except('Date_Time', 'End_Date');
        $inputs['Date_Time'] = $TrialStart;
        $inputs['Status'] = "Active";
        $item->update($inputs);

        session()->flash('success', __('dashboard.updated'));
        return redirect()->route('management.students.show', $user);
    }

    public function showAllTrials()
    {
        $admin = Auth::guard('admin')->user();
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
}
