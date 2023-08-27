<?php

namespace App\Http\Controllers\Management;

use Validator;
use Carbon\Carbon;
use App\Models\Trial;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Currency;
use Carbon\CarbonPeriod;
use Carbon\CarbonTimeZone;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\passwordsUpdate;
use App\Models\FamilyOwnerStatus;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;

class TeacherController extends Controller
{

    // private $teacher_schedule;

    public function getTeacherSchadule($teacher_id)
    {
        $data = Teacher::find($teacher_id);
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
        if ($data->member_courses) {
            $member_courses = $data->member_courses;
            foreach ($member_courses as $member_course) {
                $schedule = $member_course->schedule;
                $schedule = json_decode($schedule);
                if ($schedule) {
                    foreach ($schedule as $sched) {
                        foreach ($arry_of_days as $index => $arry_of_day) {
                            // return $index;
                            // return $arry_of_day;
                            // $new_sched_value= day_name_fun($sched->value);
                            if (day_name_fun($sched->value) == day_name_fun($index)) {
                                // $new_data = array(
                                //     'course_id'=>$member_course->course_id,
                                //     'course_name'=>$member_course->course->name,
                                //     'student_id'=>$member_course->family_member_id,
                                //     'student_name'=>$member_course->family_member->name,
                                //     'teacher_id'=>$member_course->teacher_id,
                                //     'teacher_name'=>$member_course->teacher->name,
                                // );
                                $new_data_v1 = "<a target='_blank' class='btn btn-label-primary' href='".route('management.members.show', $member_course->family_member_id)."'>". $member_course->family_member->name . " <span class='badge ms-1 bg-label-info'> (" . $sched->duration . " min)</span></a>";

                                $timeParts = explode(':', $sched->time);

                                // Create a Carbon instance for the current date and set the time
                                $currentDate = Carbon::now(parent_tz($member_course->parent_id)); // Current date and time
                                $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time

                                // Convert the time to the desired timezone
                                $convertedTime = $currentDate->setTimezone(teacher_tz($member_course->teacher_id));

                                // Format the converted time as 'h:i a'
                                $formattedTime = $convertedTime->format('H:i');
                                
                                if ($convertedTime->isSameDay()) {
                                    $arry[day_name_fun($index)][$formattedTime] = $new_data_v1;
                                }else if ($convertedTime->isNextDay()) {
                                    $newindex = day_name_fun($index)+1;
                                    $arry[$newindex][$formattedTime] = $new_data_v1;
                                } else {
                                    $newindex = day_name_fun($index)-1;
                                    $arry[$newindex][$formattedTime] = $new_data_v1;
                                }


                                // $arry[day_name_fun($index)][$sched->time] = $new_data_v1;
                            } else {
                            }
                        }
                    }
                }
            }
            // return $member_courses =$arry;
            return   $arry;
        } else {
            $member_courses = null;
        }
    }

    private $resources = 'teachers';
    private $resource = [
        'route' => 'management.teachers',
        'view' => "teachers",
        'icon' => "book",
        'title' => "TEACHERS",
        'action' => "",
        'header' => "Teachers"
    ];

    public function index()
    {
        $data['Active'] = Teacher::orderBy('id', 'DESC')->paginate(150);
        $resource = $this->resource;
        $titleOfTable =  "Active Teachers";

        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function teacherScope($id)
    {
        if ($id == 'SoftDelete') {
            $data['Active'] = Teacher::onlyTrashed()->orderBy('id')->paginate(50);
            $titleOfTable = "Deleted Teachers";
        } else {
            $titleOfTable = $id . " Teachers";
            $data['Active'] = Teacher::where('status', $id)->orderBy('id')->paginate(50);
        }
        $resource = $this->resource;

        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function create()
    {

        $resource = $this->resource;
        $resource['action'] = 'Create';
        $countries = DB::table('countries')->select('id', 'name')->get();
        //        $date = Teacher::count();
        $currency = Currency::orderBy('id')->get();

        return view('management.views.' . $this->resources . '.create', compact('resource', 'currency', 'countries'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'user_name' => 'required',

            'email' => 'required|email|unique:admins|unique:teachers',
            'password' => 'min:6',
            'phone' => 'required',

            'status' => 'required',

            'country' => 'required',
            'city' => 'required',
            'timezone' => 'required',

            'currency' => 'required',
            'hour_rate' => 'required',
            'group_id' => 'required',

            'zoom_email' => 'required',
            'zoom_password' => 'required',
            'zoom_meeting_link' => 'required',
        ]);


        $inputs = $request->only(['group_id', 'first_name', 'last_name', 'user_name', 'email', 'timezone', 'password', 'phone', 'status', 'country', 'city', 'currency', 'hour_rate', 'zoom_email', 'zoom_password', 'zoom_meeting_link', 'fine_per_hour', 'fixed_salary']);

        $inputs['image'] = "https://ui-avatars.com/api/?name=" . $request->first_name . "+" . $request->last_name . "&background=random&rounded=true&bold=true&uppercase=true";

        $newTz = new CarbonTimeZone($request->timezone);
        $selectTz = $newTz->toOffsetName();

        $inputs['timezone_diff'] = $selectTz;


        $teacher = Teacher::create($inputs);

        passwordsUpdate::updateOrCreate([
            'user_id'     => $teacher->id,
            'user_type'     => '2'
        ], [
            'password'          => $inputs['password']
        ]);

        session()->flash('success', "Create new teacher successfully");
        return redirect()->route($this->resource['route'] . '.index');
    }

    public function activate($id)
    {
        $data = Teacher::findOrFail($id);
        $data->update(['status' => 'Active']);
        return redirect()->back();
    }

    public function deactivate($id)
    {
        $data = Teacher::findOrFail($id);
        $data->update(['status' => 'Deactive']);
        return redirect()->back();
    }


    public function show($id)
    {
        $data = Teacher::findOrFail($id);
        $resource = $this->resource;
        $resource['action'] = 'Show';
        $total_teaching_hours_in_minutes = $data->member_course_datails()
            ->where(function ($query) {
                $query->where([['status', '=', 4]])
                    ->orWhere([['status', '=', 8]]);
            })
            ->sum('duration');
        $total_teaching_hours = $total_teaching_hours_in_minutes / 60;
        $array_of_teacher_students = $data->member_courses()
            ->where(function ($query) {
                $query->where([['status', '=', 0]])
                    ->orWhere([['status', '=', 1]])
                    ->orWhere([['status', '=', 2]])
                    ->orWhere([['status', '=', 3]]);
            })->pluck('family_member_id');

        $list_of_teacher_students = FamilyMembers::whereIn('id', $array_of_teacher_students)->get();
        $count_of_teacher_students = count($list_of_teacher_students);
        $timeline = Activity::where('subject_id', $id)->orderBy('id', 'DESC')->paginate(150);

        // $teacherTrials = Trial::where('teacher_id', $id)->get();
        // $teacherCourses = $data->member_courses;

        //  $tz = $data['timezone_diff'];
        /*
        if(count($teacherTrials) > 0){
            foreach ($teacherTrials as $trial){
                // return $trial;

                $trial_date =  date("Y-m-d", strtotime($trial['date']));
                $trial_time =  date("H:i", strtotime($trial['time']));
                $trial['Date_Time'] = date('Y-m-d H:i:s', strtotime("$trial_date $trial_time"));

                $date = Carbon::createFromFormat('Y-m-d H:i:s', $trial['Date_Time'], 'UTC');
                if(str_contains($tz,"+")){
                    $trial['StudentTime'] = $date->addHours(ltrim($tz,$tz[0]))->format('Y-m-d H:i');
                }else{
                    $trial['StudentTime'] = $date->subHours(ltrim($tz,$tz[0]))->format('Y-m-d H:i');

                }
            }
            $data['Trials'] = $teacherTrials;
        }

        if(count($teacherCourses) > 0){
            foreach ($teacherCourses as $course){
                // return $trial;

                $course_date =  date("Y-m-d", strtotime($course['date']));
                $course_time =  date("H:i", strtotime($course['time']));
                $course['Date_Time'] = date('Y-m-d H:i:s', strtotime("$course_date $course_time"));

                $date = Carbon::createFromFormat('Y-m-d H:i:s', $course['Date_Time'], 'UTC');
                if(str_contains($tz,"+")){
                    $course['StudentTime'] = $date->addHours(ltrim($tz,$tz[0]))->format('Y-m-d H:i');
                }else{
                    $course['StudentTime'] = $date->subHours(ltrim($tz,$tz[0]))->format('Y-m-d H:i');

                }
            }
            $data['Courses'] = $teacherCourses;
        }*/

        return view('management.views.' . $this->resources . '.show', compact(
            'data',
            'resource',
            'total_teaching_hours',
            'count_of_teacher_students',
            'list_of_teacher_students',
            'timeline'
        ));
    }
    public function show_schedule($id)
    {
        $teacher_schedule = $this->getTeacherSchadule($id);
        $data = Teacher::findOrFail($id);
        $resource = $this->resource;
        $resource['action'] = 'Show';
        $total_teaching_hours_in_minutes = $data->member_course_datails()
            ->where(function ($query) {
                $query->where([['status', '=', 4]])
                    ->orWhere([['status', '=', 8]]);
            })
            ->sum('duration');
        $total_teaching_hours = $total_teaching_hours_in_minutes / 60;
        $array_of_teacher_students = $data->member_courses()
            ->where(function ($query) {
                $query->whereIn('status', ['0', '1', '2', '3']);
            });

        $count_of_teacher_students = count($array_of_teacher_students->pluck('family_member_id'));
        $list_of_teacher_students = FamilyMembers::whereIn('id', $array_of_teacher_students->pluck('family_member_id'))->get();


        // return $arry;

        // $data = array('courses'=>$member_courses);
        // return $this->sendResponse($data , 200);






        return view('management.views.' . $this->resources . '.show_schedule', compact(
            'data',
            'resource',
            'total_teaching_hours',
            'count_of_teacher_students',
            'list_of_teacher_students',
            'teacher_schedule'
        ));
    }
    public function show_notifications($id)
    {
        $data = Teacher::findOrFail($id);
        $resource = $this->resource;
        $resource['action'] = 'Show';
        $total_teaching_hours_in_minutes = $data->member_course_datails()
            ->where(function ($query) {
                $query->where([['status', '=', 4]])
                    ->orWhere([['status', '=', 8]]);
            })
            ->sum('duration');
        $total_teaching_hours = $total_teaching_hours_in_minutes / 60;
        $array_of_teacher_students = $data->member_courses()->where(function ($query) {
            $query->where([['status', '=', 0]])
                ->orWhere([['status', '=', 1]])
                ->orWhere([['status', '=', 2]])
                ->orWhere([['status', '=', 3]]);
        })->pluck('family_member_id');
        $list_of_teacher_students = FamilyMembers::whereIn('id', $array_of_teacher_students)->get();
        $count_of_teacher_students = count($list_of_teacher_students);
        return view('management.views.' . $this->resources . '.show_notifications', compact(
            'data',
            'resource',
            'total_teaching_hours',
            'count_of_teacher_students',
            'list_of_teacher_students'
        ));
    }


    public function store_notifications(Request $request, $teacher_id)
    {
        $teacher = Teacher::find($teacher_id);
        foreach ($request->except('_token') as $key => $item) {
            if ($teacher->user_notification_settings->where('key', $key)->first()) {
                $teacher->user_notification_settings()->where('key', $key)->first()->update(['value' => $item]);
            } else {
                $teacher->user_notification_settings()->updateOrCreate(['key' => $key, 'value' => $item]);
            }
        }
        return redirect()->back();
    }

    public function show_salary($id)
    {
        $data = Teacher::findOrFail($id);
        $resource = $this->resource;
        $resource['action'] = 'Show';
        $total_teaching_hours_in_minutes = $data->member_course_datails()
            ->where(function ($query) {
                $query->where([['status', '=', 4]])
                    ->orWhere([['status', '=', 8]]);
            })
            ->sum('duration');
        $total_teaching_hours = $total_teaching_hours_in_minutes / 60;
        $array_of_teacher_students = $data->member_courses()->where(function ($query) {
            $query->where([['status', '=', 0]])
                ->orWhere([['status', '=', 1]])
                ->orWhere([['status', '=', 2]])
                ->orWhere([['status', '=', 3]]);
        })->pluck('family_member_id');
        $list_of_teacher_students = FamilyMembers::whereIn('id', $array_of_teacher_students)->get();
        $count_of_teacher_students = count($list_of_teacher_students);
        $teacher_salaries = $data->teacher_salary;
        return view('management.views.' . $this->resources . '.show_salary', compact(
            'data',
            'resource',
            'total_teaching_hours',
            'count_of_teacher_students',
            'list_of_teacher_students',
            'teacher_salaries'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = Teacher::findOrFail($id);
        $countries = DB::table('countries')->select('id', 'name')->get();
        $currency = Currency::orderBy('id')->get();
        $date = Teacher::count();
        return view('management.views.' . $this->resources . '.edit', compact('item', 'resource', 'date', 'countries', 'currency'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $rules =  [
            'first_name' => 'required',
            'last_name' => 'required',
            'user_name' => 'required',
            'email' => 'required|email|unique:teachers,email,' . $id,
            'password' => 'nullable|min:6',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif',
            'phone' => 'required',
            'city' => 'required',
            'country' => 'required',
            'timezone' => 'required',
            'status' => 'required',
            'zoom_email' => 'required',
            'zoomPassword' => 'nullable',
            'zoom_meeting_link' => 'required',
            'group_id' => 'required',

        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            session()->flash('danger', $validator->errors()->all()[0]);
            return back();
        }

        $item = Teacher::find($id);
        $inputs = $request->except('image', 'status_date');

        if ($item->status != $inputs['status']) {
            $now = Carbon::now(system_tz());
            $inputs['status_date'] = $now;
        }

        if ($request->image) {
            if (strpos($item->image, '/uploads/') !== false) {
                $image = str_replace(asset('') . 'storage/', '', $item->image);
                Storage::disk('public')->delete($image);
            }
            $inputs['image'] = $this->uploadFile($request->image, 'users');
        }
        if ($request->has('password') && !empty($request->password)) {
            passwordsUpdate::updateOrCreate(
                ['user_id'     => $id, 'user_type'     => '2'],
                ['password'          => $inputs['password']]
            );
        }
        $item->update($inputs);

        session()->flash('success', __('dashboard.updated'));
        return redirect()->route($this->resource['route'] . '.index');
    }

    public function destroy($id)
    {

        $student = Teacher::withTrashed()->find($id);

        if (is_null($student->deleted_at)) {
            $student->delete();
            session()->flash('success', "Deleted successfully");
        } else {
            if (strpos($student->image, '/uploads/') !== false) {
                $image = str_replace(asset('') . 'storage/', '', $student->image);
                Storage::disk('public')->delete($image);
            }
            $student->forceDelete();
            session()->flash('success', "Force delete successfully");
        }
        return back();
    }

    public function search(Request $request)
    {
        $resource = $this->resource;
        $data = Teacher::where('f_name', 'LIKE', '%' . $request->text . '%')
            ->orWhere('l_name', 'LIKE', '%' . $request->text . '%')
            ->orWhere('email', 'LIKE', '%' . $request->text . '%')
            ->orWhere('age', 'LIKE', '%' . $request->text . '%')
            ->orWhere('gender', 'LIKE', '%' . $request->text . '%')
            ->orWhere('phone', 'LIKE', '%' . $request->text . '%')
            ->orWhere('city', 'LIKE', '%' . $request->text . '%')
            ->orWhere('country', 'LIKE', '%' . $request->text . '%')
            ->orWhere('timezone', 'LIKE', '%' . $request->text . '%')
            ->orWhere('status', 'LIKE', '%' . $request->text . '%')
            ->paginate(10);
        return view('management.views.' . $this->resources . '.index', compact('data', 'resource'));
    }

    public function category()
    {
        return view('management.views.teachers.category');
    }
}
