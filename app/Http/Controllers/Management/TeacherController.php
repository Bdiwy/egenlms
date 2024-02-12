<?php

namespace App\Http\Controllers\Management;

use Validator;
use Carbon\Carbon;
use App\Models\Group;
use App\Models\Trial;
use App\Models\Course;
use App\Models\Invoice;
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
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;


class TeacherController extends Controller
{

    // private $teacher_schedule;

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
        $data['Active'] = Teacher::where('status', 'Active')->orderBy('id')->paginate(150);
        $resource = $this->resource;
        $titleOfTable = "Active Teachers";

        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function getRequests()
    {
        $teachers = Teacher::where('status', 'Unconfirmed')->get();
        $resource = $this->resource;
        return view('management.views.teachers.requests', compact('teachers', 'resource'));
    }

    public function updateScheduleForm($teacher_id)
    {
        $teacher_courses = MemberCourse::with(['family_member' => function ($query) {
            $query->select('id', 'name');
        }, 'parent' => function ($query) {
            $query->select('id', 'first_name', 'last_name');
        }])->select('parent_id', 'family_member_id')->where('teacher_id', $teacher_id)->get();

        $parents_children_data = [];

        foreach ($teacher_courses as $teacher_course) {
            $parents_children_data["$teacher_course->parent_id"]["{$teacher_course->parent->first_name} {$teacher_course->parent->last_name}"][] = $teacher_course->family_member->name;
        }

        return view('management.views.teachers.update_schedule', compact('parents_children_data'));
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

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'user_name' => 'required',

            'email' => 'required|email|unique:users|unique:teachers',
            'password' => 'min:6',
            'phone' => 'required',

            'status' => 'required',

            'country' => 'required',
            'city' => 'required',
            'timezone' => 'required',

            'currency' => 'required',
            'hour_rate' => 'required',
            'group_id' => 'nullable',

            'zoom_email' => 'nullable',
            'zoom_password' => 'nullable',
            'zoom_meeting_link' => 'nullable',
        ]);


        $inputs = $request->only(['group_id', 'first_name', 'last_name', 'user_name', 'email', 'timezone', 'password', 'phone', 'status', 'country', 'city', 'currency', 'hour_rate', 'zoom_email', 'gender', 'age', 'zoom_password', 'zoom_meeting_link', 'fine_per_hour', 'fixed_salary']);

        $inputs['image'] = "https://ui-avatars.com/api/?name=" . $request->first_name . "+" . $request->last_name . "&background=random&rounded=true&bold=true&uppercase=true";

        $newTz = new CarbonTimeZone($request->timezone);
        $selectTz = $newTz->toOffsetName();

        $inputs['timezone_diff'] = $selectTz;


        $teacher = Teacher::create($inputs);

        passwordsUpdate::updateOrCreate([
            'user_id' => $teacher->id,
            'user_type' => '2'
        ], [
            'password' => $inputs['password']
        ]);

        session()->flash('success', "Create new teacher successfully");
        return redirect()->route($this->resource['route'] . '.show', $teacher->id);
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

    public function restore($id)
    {
        $student = Teacher::withTrashed()->find($id)->restore();
        session()->flash('success', "Restore successfully");
        return redirect()->back();
    }

    public function activate($id)
    {
        $data = Teacher::findOrFail($id);
        $data->update(['status' => 'Active']);
        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $rules = [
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
            'zoom_email' => 'nullable',
            'zoomPassword' => 'nullable',
            'zoom_meeting_link' => 'nullable',
            'group_id' => 'nullable',

        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            session()->flash('danger', $validator->errors()->all()[0]);
            return redirect()->back();
        }
        try {


            DB::beginTransaction();

            $teacher = Teacher::find($id);

            $teacher->update(['first_name' => 'zalabya']);
            $inputs = $request->all();

            // if ($request->image) {
            //     if (strpos($teacher->image, '/uploads/') !== false) {
            //         $image = str_replace(asset('') . 'storage/', '', $teacher->image);
            //         Storage::disk('public')->delete($image);
            //     }
            //     $inputs['image'] = $this->uploadFile($request->image, 'users');
            // }
            if ($request->has('password') && !empty($request->password)) {
                passwordsUpdate::updateOrCreate(
                    ['user_id' => $id, 'user_type' => '2'],
                    ['password' => $inputs['password']]
                );
            }
            $this->updateTimezone($id, $request->country, $request->city, $request->timezone, $request->timezone_diff, 'teacher');

            $teacher->update($inputs);
            DB::commit();
            session()->flash('success', "Update successfully");
            return redirect()->route($this->resource['route'] . '.show', $id);

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('danger', "Something is wrong");
            return redirect()->back()->withInput();
        }
    }

    public function deactivate($id)
    {
        $data = Teacher::findOrFail($id);
        $class = MemberCourseDetails::where('teacher_id', $id)->count();
        if ($class > 0) {
            session()->flash("danger", "Can't <b>Deactivate</b> teacher, still have sessions");
            return redirect()->back();
        }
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
        $timeline = Activity::where([['subject_id', $id], ['log_name', 'Teacher']])->orderBy('id', 'DESC')->paginate(150);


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

        return view('management.views.' . $this->resources . '.show_schedule', compact(
            'data',
            'resource',
            'total_teaching_hours',
            'count_of_teacher_students',
            'list_of_teacher_students',
            'teacher_schedule'
        ));
    }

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
                            if (day_name_fun($sched->value) == day_name_fun($index)) {

                                $new_data_v1 = ['student_name' => $member_course->family_member->name, 'duration' => $sched->duration, 'student_id' => $member_course->family_member_id, 'course_id' => $member_course->id, 'course_status' => $member_course->status];


                                // $new_data_v1 = day_name_fun($sched->value) == day_name_fun($index)"

                                // $new_data_v1 = "<a target='_blank' class='btn btn-label-warning' href='" .  . "'>" . $member_course->family_member->name . " </a>";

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
                                } else if ($convertedTime->isNextDay()) {
                                    $newindex = (day_name_fun($index) + 8) % 7;
                                    $arry[$newindex][$formattedTime] = $new_data_v1;
                                } else {
                                    $newindex = (day_name_fun($index) + 6) % 7;
                                    $arry[$newindex][$formattedTime] = $new_data_v1;
                                }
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

    public function monthly_classes($id)
    {
        $data = Teacher::findOrFail($id);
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
        $currentMonth = Carbon::now()->month;
        $monthly_classes = MemberCourseDetails::whereMonth('teacher_date', $currentMonth)->where('teacher_id', $id)->get();

        $resource = $this->resource;


        return view('management.views.' . $this->resources . '.monthly_class', compact('resource', 'data', 'total_teaching_hours', 'count_of_teacher_students', 'monthly_classes'));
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

    public function on_vacation()
    {
        return view('management.views.teachers.onvacation');
    }

    public function teacher_on_vacation_store(Request $request)
    {
        // return $request;
        // return $request;
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date',
            'teacher_id' => 'required',
            // 'teachermessage' => 'nullable|string',
            // 'studentmessage' => 'nullable|string',
        ]);
        try {
            DB::beginTransaction();

            $sesions = MemberCourseDetails::select('active_course_id', 'id', 'student_id', 'teacher_id', 'parent_id', 'member_course_id')
                ->where([['teacher_id', $request->teacher_id], ['teacher_date', '>=', $request->from], ['teacher_date', '<=', $request->to]])->get();


            foreach ($sesions as $session) {
                MemberCourseDetails::find($session->id)->update(['status' => '5']);
                $this->automakup_classes($session);
            }

            // if (!is_null($request->teachermessage)) {
            //     // Whatsapp_sender::create([
            //     //     'is_private' => '0',
            //     //     'group_id' => $sendToGroupTeacher,
            //     //     'number' => $sendTonumberTeacher,
            //     //     'alt_group' => system_details()->group_id,
            //     //     'message' => $messageTeacher
            //     // ]);
            // }
            // if (!is_null($request->studentmessage)) {
            //     // Whatsapp_sender::create([
            //     //     'is_private' => '0',
            //     //     'group_id' => $sendToGroupParent,
            //     //     'number' => $sendTonumberParent,
            //     //     'alt_group' => system_details()->group_id,
            //     //     'message' => $messageParent
            //     // ]);
            // }
            DB::commit();
            session()->flash('success', "Successfully");
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('danger', 'Error');
            // session()->flash('danger', "Try again later");
            return redirect()->back();
        }
    }

    public function automakup_classes($session)
    {
        // auto make-up will applay
        $sourse__id_session = $session;
        $memebr_course__id = $sourse__id_session->member_course_id; # get course id to select all courses
        $total_course__sessions = MemberCourseDetails::select('id', 'admin_date', 'student_date', 'teacher_date', 'admin_time', 'student_time', 'teacher_time', 'day', 'active_course_id')->where('member_course_id', $memebr_course__id)->get();

        $parentData = Student::select('id', 'timezone', 'phone', 'group_id')->where('id', $sourse__id_session->parent_id)->first();
        $sendToGroupParent = $parentData->group_id;
        $sendTonumberParent = $parentData->phone;
        $messageParent = "auto makup student";

        $teacherDate = Teacher::select('id', 'timezone', 'phone', 'group_id')->where('id', $sourse__id_session->teacher_id)->first();
        $sendToGroupTeacher = $teacherDate->group_id;
        $sendTonumberTeacher = $teacherDate->phone;
        $messageTeacher = 'auto makup teacher';

        $last_session = $total_course__sessions->last();
        $last_session__day = day_name($last_session->day, 'short'); # short day name of last session
        $last_session__date = $last_session->student_date; # date of last session

        $his__schedual = MemberCourse::select('schedule')->where('id', $memebr_course__id)->first();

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

            $parent_tz = parent_tz($parentData->id); # get parent tz from DB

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

            $system_tz = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)


            $checkTeacher = checkAvailablitiyTeacher($sourse__id_session->teacher_id, $teacher_time, $next_schedual__duration);

            if ($checkTeacher[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id'] = $sourse__id_session->parent_id;
                $classesinputs['student_id'] = $sourse__id_session->student_id;
                $classesinputs['teacher_id'] = $sourse__id_session->teacher_id;
                $classesinputs['user_id'] = Auth::user()->id;
                $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date'] = $student_time;
                $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                $classesinputs['student_time'] = $student_time;
                $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                $classesinputs['day'] = $targetDay;
                $classesinputs['duration'] = $next_schedual__duration;
                $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                $classesinputs['reschedual_from'] = $sourse__id_session->id; # Status of payment (course status)
                $classesinputs['re_status'] = 11; # Status of payment (course status)
                $classesinputs['class_status'] = $sourse__id_session->class_status;
                $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id'] = $sourse__id_session->active_course_id;
                $classesinputs['member_course_id'] = $memebr_course__id;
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

            $parent_tz = parent_tz($parentData->id); # get parent tz from DB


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
            $system_tz = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)


            $checkTeacher = checkAvailablitiyTeacher($sourse__id_session->teacher_id, $teacher_time, $next_schedual__duration);

            if ($checkTeacher[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id'] = $sourse__id_session->parent_id;
                $classesinputs['student_id'] = $sourse__id_session->student_id;
                $classesinputs['teacher_id'] = $sourse__id_session->teacher_id;
                $classesinputs['user_id'] = Auth::user()->id;
                $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date'] = $student_time;
                $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                $classesinputs['student_time'] = $student_time;
                $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                $classesinputs['day'] = $targetDay;
                $classesinputs['duration'] = $next_schedual__duration;
                $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                $classesinputs['reschedual_from'] = $sourse__id_session->id; # Status of payment (course status)
                $classesinputs['re_status'] = 11; # Status of payment (course status)
                $classesinputs['class_status'] = $sourse__id_session->class_status;
                $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id'] = $sourse__id_session->active_course_id;
                $classesinputs['member_course_id'] = $memebr_course__id;
                MemberCourseDetails::create($classesinputs);
            } else {
                return response()->json([
                    'msg' => "Teacher has session in this time",
                    'status' => 0
                ], 200);
            }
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
            $bb = $val['attributes'][$attribute];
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
            "status" => '1',
            "msg" => $de
        ]);
    }

    // add schedual from his profile
    public function getFamilyDetails(Request $request)
    {
        // return $request;

        $childs = FamilyMembers::select('id', 'name')->where([['parent_id', $request->id], ['status', 'Active']])->get();
        $parent = Student::find($request->id);
        $parent_total_hours = $parent->total_hour;

        $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2', '3'])->sum('total_hours');
        $available_hours_count = $parent_total_hours - $parent_member_courses;

        $children = '';
        foreach ($childs as $child) {
            $children .= "<option value='" . $child->id . "'>" . $child->name . "</option>";
        }
        // must return no child if childs less than zero
        if (Auth::check()) {

            return response()->json([
                'status' => 1,
                'msg' => [
                    'children' => $children,
                    'available_hours_count' => $available_hours_count
                ]
            ]);
        } else {
            return redirect()->url('/login');
        }
    }

    public function store_schedual(Request $request, $teacher_id)
    {
//         return $request;
        $request->validate([
            'start_date' => 'required',
            'suggested_total_hours' => 'required|numeric',
            'parent_id' => 'required|numeric',
            'student_id' => 'required|numeric',
            'course_id' => 'required|numeric',
            'schedule' => 'required|array',
            // 'value.*' => 'required',
        ]);
        try {
            DB::beginTransaction();
            $parent = Student::find($request->parent_id);
            $student_id = $request['student_id'];
            $parent_id = $request['parent_id'];
            $parent_total_hours = $parent->total_hour; # total parent hours
            $parent_hour_rate = $parent->hour_rate; # total parent hours
            $course_type = $parent->course_type;

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            switch ($course_type) {
                case "0":  // monthly
                    $invoice_date = Carbon::now()->setDay($parent->invoice_day)->subDay(1);
                    while ($startDate->diffInDays($invoice_date, false) <= 0) {  // check if invoice date is before start date; if so, get the next invoice date
                        $invoice_date->addMonth(1);
                    }
                    $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $invoice_date->format('Y-m-d'));
                    break;
                case "1":  // hourse per course
                    $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d')); # add one month on date given
                    break;
                case "2":  // subcription
                    break;
            }
            $dates = array_map(fn($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
            $arry_of_dates = [];
            $final_schedual = [];
            $total_member_course_duration = 0;
            $total_member_course_price = 0;
            foreach ($dates as $index => $date) {
                $first_section = explode(',', $date);
                $date = explode(' ', $first_section[0]);
                $arry_of_dates[$index]['date'] = $date[0]; # get all dates in this period like 2023-07-30,2023-07-31
                $arry_of_dates[$index]['name'] = $date[1]; # get all day name in this period like Sun,Mon

            }

            // return $request->schedule;

            foreach ($arry_of_dates as $index1 => $arry_of_date) {
                foreach ($request->schedule as $index2 => $sched) {
                    $oldTime = $sched['time'];
                    $teacher_tz = teacher_tz($teacher_id); # get tz from DB
                    $system_tz = system_tz();
                    $new_sched_time = convertTimeByTimezone($sched['time'], $teacher_tz, $parent->timezone);
                    // return $sched['value'];
                    $sched['time'] = $new_sched_time;
                    $newindex = '';
                    if (isset($sched['value'])) {
                        $timeParts = explode(':', $oldTime);
                        $currentDate = Carbon::now($teacher_tz); // Current date and time
                        $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                        $convertedTime = $currentDate->setTimezone($parent->timezone);
                        if ($convertedTime->isSameDay()) {
                            $sched['value'] = $sched['value'];
                        } else if ($convertedTime->isNextDay()) {
                            $newindex = (day_name_fun($sched['value']) + 8) % 7;
                            $sched['value'] = day_name($newindex, 'short');
                        } else {
                            $newindex = (day_name_fun($sched['value']) + 6) % 7;
                            $sched['value'] = day_name($newindex, 'short');
                        }

                        if (!$sched['time']) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return back()->withInput();
                        }

                        if (!$sched['duration']) {
                            session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                            return back()->withInput();
                        }

                        $contains = str_contains($sched['value'], $arry_of_date['name']);
                        if ($contains) {
                            if (($course_type == '1' && $request->suggested_total_hours != null && ($request->suggested_total_hours * 60 > $total_member_course_duration)) || $course_type == '0') {

                                $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                $final_schedual[$index1]['time'] = $sched['time'];
                                $final_schedual[$index1]['duration'] = $sched['duration'];
                                $total_member_course_duration += $sched['duration'];
                                // $filteredArr=[];
                            }
                        }
                    }
                }
            }
            if (count($final_schedual) <= 0) {
                session()->flash('danger', 'something went wrong you must select at least one day from schedule');
                return back()->withInput();
                // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
            }

            $total_member_course_hours = ($total_member_course_duration / 60);

            // validation for total_member_course_hours

            $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2', '3'])->get(); # get another courses in members_course table
            $total_used_hours_of_parent_member_courses = 0;
            foreach ($parent_member_courses as $parent_member_course) {
                $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours; # get total of hours
            }
            $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses;
            if (($total_member_course_hours > $total_unused_hours_of_parent_member_courses)) # check if selected hours is equal to total parent hours or not
            {
                session()->flash('danger', 'number of hours of this course is greater than hours allocated to parent');
                return back()->withInput();
            }

            $total_member_course_price = $parent_hour_rate * $total_member_course_hours; # price of course

            $prfix = substr(system_details()->company_name, 0, 2);
            $serialNumber__course = $prfix . random_int(10000, 99999);
            while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                $serialNumber__course = $prfix . random_int(10000, 99999);
            }
            // create member course
            $inputs = $request->only(['duration', 'course_id']);
            $inputs['serial'] = $serialNumber__course;
            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['family_member_id'] = $request['student_id'];
            $inputs['teacher_id'] = $teacher_id;
            $inputs['course_id'] = $request['course_id'];
            $inputs['parent_id'] = $parent->id;
            $inputs['status'] = 0;
            $member_course = MemberCourse::create($inputs);

            $originalArray = $request['schedule'];
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            $filteredArray_new = [];
            foreach ($filteredArray as $filteredArr) {

                $teacher_tz = teacher_tz($teacher_id); # get tz from DB
                $new_filter_arr_time = convertTimeByTimezone($filteredArr['time'], $teacher_tz, $parent->timezone);

                $timeParts = explode(':', $filteredArr['time']); // time according to teacher timezone
                $currentDate = Carbon::now($teacher_tz); // Current date and time
                $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                $convertedTime = $currentDate->setTimezone($parent->timezone);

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
            $filteredArray_new;
            // Now, $filteredArray will only contain the items with the "value" key
            $member_course->schedule = $filteredArray_new;
            $member_course->save();
            // create sessions in member course details
            // return $final_schedual;
            foreach ($final_schedual as $schedual_item) {

                $date = date("Y-m-d", strtotime($schedual_item['date']));
                $time = date("H:i", strtotime($schedual_item['time']));

                $teacher_tz = teacher_tz($inputs['teacher_id']); # get tz from DB
                $parent_tz = $parent->timezone; # get parent tz from DB
                $system_tz = system_tz(); # get system tz from DB

                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                // $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)


                $duration = $schedual_item['duration'];
                $teacher_id = $inputs['teacher_id'];
                $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);

                if ($checkTeacher[0]) {
                    # this is mean no classes found in this date and time according to teacher
                    $classesinputs['parent_id'] = $parent_id;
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
                    $classesinputs['class_status'] = 0; # Status of payment (course status)
                    $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id'] = $inputs['course_id'];
                    $classesinputs['member_course_id'] = $member_course->id;
                    MemberCourseDetails::create($classesinputs);
                } else {
                    // return $checkTeacher[0];
                    # this is mean classes found in this date and time according to teacher
                    session()->flash('danger', "$checkTeacher[1]");
                    return back()->withInput();
                    // return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
                }
            }

            if ($request->createInvoice == 1) {
                // add invoice
                $prfix = substr(system_details()->company_name, 0, 2);
                $serialNumber = $prfix . random_int(10000, 99999);
                while (Invoice::where('serial', $serialNumber)->exists()) {
                    $serialNumber = $prfix . random_int(10000, 99999);
                }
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
                // $this->createInvoice($parent->id, $total_member_course_price, $student_id, $request['course_id'], $member_course->id);
            }

            DB::commit();
            session()->flash('success', "Create successfully");
            return back();
            // return redirect()->route('management.members.show', $student_id);
        } catch (\Exception $e) {

            DB::rollBack();
            session()->flash('danger', "Something is error try again later");
            return back()->withInput();
            // return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
        }
    }

    public function edit_schedual($id)
    {
        $resource = $this->resource;
        $memberCourse = MemberCourse::findOrFail($id);
        $parent_id = $memberCourse->parent_id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($memberCourse->family_member_id);
        // $languages = Language::select('id','code','name','name_native')->get();
        $courses = Course::all();
        $teachers = Teacher::where('status', 'Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count = $parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count);
        $hours_average = $parent_total_hours / $parent_family_member_count;
        $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2'])->get();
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
        $memberCourse->schedule;
        $scheduals = json_decode($memberCourse->schedule, true);
        $filteredArray_new = [];
        $filteredArr = [];
        foreach ($scheduals as $schedual) {
            $timeParts = explode(':', $schedual['time']);

            // Create a Carbon instance for the current date and set the time
            $currentDate = Carbon::now($parent->timezone); // Current date and time
            $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time

            // Convert the time to the desired timezone
            $convertedTime = $currentDate->setTimezone(teacher_tz($memberCourse->teacher_id));

            // Format the converted time as 'h:i a'
            $formattedTime = $convertedTime->format('H:i:00');

            if ($convertedTime->isSameDay()) {
                $new_filter_arr_value = $schedual['value'];
            } else if ($convertedTime->isNextDay()) {
                $newindex = day_name_fun($schedual['value']) + 1;
                $new_filter_arr_value = day_name($newindex, 'short');
            } else {
                $newindex = day_name_fun($schedual['value']) - 1;
                $new_filter_arr_value = day_name($newindex, 'short');
            }


            $filteredArr['value'] = $new_filter_arr_value;
            $filteredArr['time'] = $formattedTime;
            $filteredArr['duration'] = $schedual['duration'];
            $filteredArray_new[] = $filteredArr;
        }


        return view('management.views.teachers.editSchedual', compact('resource', 'parent_id', 'hours_average', 'parent', 'courses', 'teachers', 'item', 'available_hours_count', 'memberCourse', 'array_of_days', 'filteredArray_new'));
    }


    public function update_schedual(Request $request, $id, $student_id, $member_course_id)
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
            $course_member = MemberCourse::find($member_course_id);
            MemberCourseDetails::where([['member_course_id', $member_course_id], ['status', '1']])->forceDelete();
            $usedHours = MemberCourseDetails::whereIn('status', ['4', '8'])->where('member_course_id', $member_course_id)->sum('duration');
            $courseHourse = ($request->suggested_total_hours * 60) - $usedHours;
            $parent = Student::find($id);
            $parent_total_hours = $parent->total_hour; # total parent hours
            $parent_hour_rate = $parent->hour_rate; # total parent hours

            $parent_tz = $parent->timezone; # timezone of parent
            $teacher_tz = teacher_tz($request->teacher_id); # get tz from DB
            $system_tz = system_tz();

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d')); # add one month on date given
            $dates = array_map(fn($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
            $arry_of_dates = [];
            $final_schedual = [];
            $total_member_course_duration = 0;
            $total_member_course_price = 0;
            foreach ($dates as $index => $date) {
                $first_section = explode(',', $date);
                $date = explode(' ', $first_section[0]);
                $arry_of_dates[$index]['date'] = $date[0]; # get all dates in this period like 2023-07-30,2023-07-31
                $arry_of_dates[$index]['name'] = $date[1]; # get all day name in this period like Sun,Mon

            }

            // return $request->schedule;
            foreach ($arry_of_dates as $index1 => $arry_of_date) {
                foreach ($request->schedule as $index2 => $sched) {
                    $oldTime = $sched['time'];


                    $new_sched_time = convertTimeByTimezone($sched['time'], $teacher_tz, $parent_tz);
                    // return $sched['value'];
                    $sched['time'] = $new_sched_time;
                    $newindex = '';
                    if (isset($sched['value'])) {
                        $timeParts = explode(':', $oldTime);
                        $currentDate = Carbon::now($teacher_tz); // Current date and time
                        $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                        $convertedTime = $currentDate->setTimezone($parent->timezone);

                        if ($convertedTime->isSameDay()) {
                            $sched['value'] = $sched['value'];
                        } else if ($convertedTime->isNextDay()) {
                            $newindex = day_name_fun($sched['value']) + 1;
                            $sched['value'] = day_name($newindex, 'short');
                        } else {
                            $newindex = day_name_fun($sched['value']) - 1;
                            $sched['value'] = day_name($newindex, 'short');
                        }

                        if (!$sched['time']) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return redirect()->back()->withInput();

                            // return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                        }

                        if (!$sched['duration']) {
                            session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                            return redirect()->back()->withInput();
                            // return back()->withErrors('somting went wrong some duration field on schedual is missing')->withInput();
                        }
                        $contains = str_contains($sched['value'], $arry_of_date['name']);
                        if ($contains == true) {
                            if ($courseHourse != '0' && $courseHourse > $total_member_course_duration) {

                                $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                $final_schedual[$index1]['time'] = $sched['time'];
                                $final_schedual[$index1]['duration'] = $sched['duration'];
                                $total_member_course_duration += $sched['duration'];
                            }
                        }
                    }
                }
            }
            if (count($final_schedual) <= 0) {
                session()->flash('danger', 'something went wrong you must select at least one day from schedule');
                return redirect()->back()->withInput();
                // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
            }

            // return $total_member_course_hours = ($request->suggested_total_hours  * 60);
            // return $courseHourse/60;
            // return $total_member_course_duration/60;

            $total_member_course_hours = (($total_member_course_duration + $usedHours) / 60);

            // validation for total_member_course_hours

            $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2', '3'])->whereNotIn('id', [$member_course_id])->get(); # get another courses in members_course table
            $total_used_hours_of_parent_member_courses = 0;
            foreach ($parent_member_courses as $parent_member_course) {
                $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours; # get total of hours
            }
            $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses;
            if (($total_member_course_hours > $total_unused_hours_of_parent_member_courses)) # check if selected hours is equal to total parent hours or not
            {
                session()->flash('danger', 'number of hours of this course is greater than hours allocated to parent');
                return back()->withInput();
            }

            $total_member_course_price = $parent_hour_rate * $total_member_course_hours; # price of course

            // create member course
            $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['teacher_id'] = $request['teacher_id'];
            $inputs['course_id'] = $request['course_id'];
            $course_member->update($inputs);

            $originalArray = $request['schedule'];
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            $filteredArray_new = [];
            foreach ($filteredArray as $filteredArr) {

                $new_filter_arr_time = convertTimeByTimezone($filteredArr['time'], $teacher_tz, $parent_tz);

                $timeParts = explode(':', $filteredArr['time']); // time according to teacher timezone
                $currentDate = Carbon::now($teacher_tz); // Current date and time
                $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                $convertedTime = $currentDate->setTimezone($parent_tz);

                if ($convertedTime->isSameDay()) {
                    $new_filter_arr_value = $filteredArr['value'];
                } else if ($convertedTime->isNextDay()) {
                    $newindex = day_name_fun($filteredArr['value']) + 1;
                    $new_filter_arr_value = day_name($newindex, 'short');
                } else {
                    $newindex = day_name_fun($filteredArr['value']) - 1;
                    $new_filter_arr_value = day_name($newindex, 'short');
                }
                $filteredArr['time'] = $new_filter_arr_time;
                $filteredArr['value'] = $new_filter_arr_value;
                $filteredArray_new[] = $filteredArr;
            }
            $filteredArray_new;
            // Now, $filteredArray will only contain the items with the "value" key
            $course_member->schedule = $filteredArray_new;
            $course_member->save();
            // create sessions in member course details
            foreach ($final_schedual as $schedual_item) {

                $date = date("Y-m-d", strtotime($schedual_item['date']));
                $time = date("H:i", strtotime($schedual_item['time']));

                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $schedual_item['duration'];
                $teacher_id = $inputs['teacher_id'];
                $checkTeacher = checkAvailablitiyTeacherOnUpdate($teacher_id, $teacher_time, $duration, $student_id);


                if ($checkTeacher[0]) {
                    # this is mean no classes found in this date and time according to teacher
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
                    $classesinputs['class_status'] = $course_member->status; # Status of payment (course status)
                    $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id'] = $inputs['course_id'];
                    $classesinputs['member_course_id'] = $course_member->id;
                    MemberCourseDetails::create($classesinputs);
                } else {
                    # this is mean classes found in this date and time according to teacher
                    session()->flash('danger', "$checkTeacher[1]");
                    // return redirect()->route('management.members.show', $student_id)->withInput();
                    return redirect()->back()->withInput();
                }
            }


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


    // End schedual from his profile


    public function destroy($id)
    {
        $classes = MemberCourseDetails::where('teacher_id', $id)->count();
        if ($classes > 0) {
            session()->flash('danger', "Can't delete this teacher. Instead <b>Deactivate</b>");
            return redirect()->back();
        }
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
        return redirect()->back();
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
}
