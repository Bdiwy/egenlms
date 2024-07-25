<?php

namespace App\Http\Controllers\Management;

use App\Models\DefaultMemberCourse;
use App\Models\OTP;
use App\Models\UserCategory;
use App\Models\WhatsappReviews;
use Exception;
use Validator;
use App\Rules\UniqueEmail;
use App\Models\Group;
use App\Models\Trial;
use App\Models\Course;
use App\Models\Invoice;
use App\Models\BounsFine;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Payment_mode;
use App\Models\Country;
use App\Models\Currency;
use Carbon\CarbonPeriod;
use App\Models\Conflicts;
use Carbon\CarbonTimeZone;
use Carbon\Carbon;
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
use PhpParser\Node\Expr\FuncCall;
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
        $data['Active'] = Teacher::where('status', 'Active')->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->paginate(150);
        $resource = $this->resource;
        $titleOfTable = "Active Teachers";

        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function editLanguageNotify(Request $request, $id)
    {
        $request->validate([
            'id' => 'required|numeric',
            'lang' => 'required',
        ]);
        $data = Teacher::FindOrFail($id);
        $data->update(['lang' => $request->lang]);
        return redirect()->back();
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
            'first_name_ar' => 'nullable',
            'l_name_ar' => 'nullable',
              'email' => 'required',
            'password' => 'min:6',
            'phone' => 'required',
            'cv_file' => 'nullable|mimes:pdf,doc,docx|min:2048',
            'cv_certificates' => 'nullable|mimes:pdf,doc,docx|min:2048',
            'status' => 'required',

            'country' => 'required',
            'city' => 'required',
            'timezone' => 'required',
            'fine_per_hour' => 'required|min:0',

            'currency' => 'required',
            'hour_rate' => 'required',
            'group_name' => 'nullable',

            'zoom_email' => 'nullable',
            'zoom_password' => 'nullable',
            'zoom_meeting_link' => 'nullable',
        ]);


        $inputs = $request->only(['group_name', 'first_name', 'first_name_ar','alt_phone', 'l_name_ar','cv_certificates','cv_file','course_id','level','age_student', 'last_name', 'user_name', 'email', 'timezone', 'password', 'phone', 'status', 'country', 'city', 'currency', 'hour_rate', 'zoom_email', 'gender', 'age', 'zoom_password', 'zoom_meeting_link', 'fine_per_hour', 'fixed_salary', 'member_id']);
        $inputs['image'] = "https://ui-avatars.com/api/?name=" . $request->first_name . "+" . $request->last_name . "&background=random&rounded=true&bold=true&uppercase=true";
        $newTz = new CarbonTimeZone($request->timezone);
        $primaryExists = DB::table('users')->where('email', $inputs['email'])->exists() ||
            DB::table('students')->where('email', $inputs['email'])->exists() ;
//            DB::table('teachers')->where('email', $inputs['email'])->exists();

        if ($primaryExists) {
            session()->flash('danger', 'This email already exists: ' . $inputs['email']);
            return redirect()->back()->withInput();
        }
        $primaryPhone = DB::table('users')->where('phone', $inputs['phone'])->exists() ||
            DB::table('students')->where('phone', $inputs['phone'])->exists() ;
//            DB::table('teachers')->where('phone', $inputs['phone'])->exists();

        if ($primaryPhone) {
            session()->flash('danger', 'This phone already exists: ' . $inputs['phone']);
            return redirect()->back()->withInput();
        }
        $cvFilePath = $request->file('cv_file') ? $request->file('cv_file')->store('cv_files') : null;
        $cvCertificatesPath = $request->file('cv_certificates') ? $request->file('cv_certificates')->store('cv_certificates') : null;
        $inputs['cv_file'] = $cvFilePath;
        $inputs['cv_certificates'] = $cvCertificatesPath;
        $inputs['course_id'] = json_encode($request->input('course_id'));
        $inputs['level'] = json_encode($request->input('level'));
        $inputs['age_student'] = json_encode($request->input('age_student'));
        $selectTz = $newTz->toOffsetName();
        $inputs['timezone_diff'] = $selectTz;
        $inputs['member_id'] = json_encode($request->member_id);
        $teacher = Teacher::create($inputs);
        if (!is_null($request->member_id)) {
            $categories = UserCategory::where('type', 1)->whereIn('id', $request->member_id)->get();
            foreach ($categories as $category) {
                // Decode the existing member IDs JSON to an array
                $existingMembers = json_decode($category->members, true) ?? [];

                // Add the new member ID to the existing array
                $existingMembers[] = (string)$teacher->id;

                // Encode the array back to JSON
                $updatedMembers = json_encode($existingMembers);

                // Update the "members" attribute of the category with the updated member IDs
                $category->update(['members' => $updatedMembers]);
            }
        }

        if ($this->isWhatsappAvailable()) {
            if (!is_null($inputs['group_name']) && !is_null($inputs['phone'])) {
                $groupID = $this->getGroupId($inputs['group_name'], $inputs['phone']);
                $data = [
                    "group_id" => $groupID,
                    "group_name" => $request->group_name,
                ];
            } else {
                $data = [
                    "group_id" => null,
                    "group_name" => null,
                ];
            }
            $teacher->update($data);
        } else {
            $review_inputs = [
                "user_id" => $teacher->id,
                "user_type" => 0,
            ];
            WhatsappReviews::create($review_inputs);
        }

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
        $categories = UserCategory::where('type', 1)->get();
        $courses = Course::get();
        //        $date = Teacher::count();
        $currency = Currency::orderBy('id')->get();
        $category = UserCategory::where('type', 1)->get();
        return view('management.views.' . $this->resources . '.create', compact('resource', 'categories', 'courses','currency', 'countries', 'category'));
    }

    public function update(Request $request, $id)
    {

        $rules = [
            'first_name' => 'required',
            'last_name' => 'required',
            'user_name' => 'required',
            'cv_file' => 'nullable|mimes:pdf,doc,docx|max:2048',
            'cv_certificates' => 'nullable|mimes:pdf,doc,docx|max:2048',
            'email' => 'required|email|unique:teachers,email,' . $id,
            'password' => 'nullable|min:6',
            'first_name_ar' => 'nullable',
            'l_name_ar' => 'nullable',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif',
            'phone' => 'required',
            //            'city' => 'required',
            //            'country' => 'required',
            //            'timezone' => 'required',
            'status' => 'required',
            'zoom_email' => 'nullable',
            'zoomPassword' => 'nullable',
            'fine_per_hour' => 'required|min:0',
            'zoom_meeting_link' => 'nullable',
            'group_name' => 'nullable',
            'alt_phone' => 'nullable',
        ];


        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            session()->flash('danger', $validator->errors()->all()[0]);
            return redirect()->back();
        }
        try {


            DB::beginTransaction();
            $teacher = Teacher::find($id);
            $inputs = $request->all();

            if ($request->hasFile('cv_file')) {
                $cvFilePath = $request->file('cv_file')->store('cv_files');
                $teacher->cv_file = $cvFilePath;
            }

            if ($request->hasFile('cv_certificates')) {
                $cvCertificatesPath = $request->file('cv_certificates')->store('cv_certificates');
                $teacher->cv_certificates = $cvCertificatesPath;
            }

            $teacher->course_id = json_encode($request->input('course_id'));
            $teacher->level = json_encode($request->input('level'));
            $teacher->age_student = json_encode($request->input('age_student'));
            $inputs['member_id'] = json_encode($request->input('member_id', []));
            $primaryExists = DB::table('users')->where('email', $inputs['email'])->where('id', '!=', $id)->exists() ||
                DB::table('students')->where('email', $inputs['email'])->where('id', '!=', $id)->exists() ||
                DB::table('teachers')->where('email', $inputs['email'])->where('id', '!=', $id)->exists();

            if ($primaryExists) {
                session()->flash('danger', 'This email already exists: ' . $inputs['email']);
                return redirect()->back()->withInput();
            }

            $primaryPhone = DB::table('users')->where('phone', $inputs['phone'])->where('id', '!=', $id)->exists() ||
                DB::table('students')->where('phone', $inputs['phone'])->where('id', '!=', $id)->exists() ||
                DB::table('teachers')->where('phone', $inputs['phone'])->where('id', '!=', $id)->exists();

            if ($primaryPhone) {
                session()->flash('danger', 'This phone already exists: ' . $inputs['phone']);
                return redirect()->back()->withInput();
            }
            // Get all UserCategories where type is 1
            $categories = UserCategory::where('type', 1)->get();

            foreach ($categories as $category) {
                // Decode the existing member IDs JSON to an array
                $existingMembers = json_decode($category->members, true) ?? [];

                // Remove all occurrences of $teacher->id from the existing array
                $existingMembers = array_diff($existingMembers, [(string)$teacher->id]);

                // Add the new member ID to the existing array


                // Encode the array back to JSON
                $updatedMembers = json_encode($existingMembers);

                // Update the "members" attribute of the category with the updated member IDs
                $category->update(['members' => $updatedMembers]);
            }
            if ($request->member_id) {
                $categories = UserCategory::where('type', 1)->whereIn('id', $request->member_id)->get();
                foreach ($categories as $category) {
                    // Decode the existing member IDs JSON to an array
                    $existingMembers = json_decode($category->members, true) ?? [];

                    // Add the new member ID to the existing array
                    $existingMembers[] = (string)$teacher->id;

                    // Encode the array back to JSON
                    $updatedMembers = json_encode($existingMembers);

                    // Update the "members" attribute of the category with the updated member IDs
                    $category->update(['members' => $updatedMembers]);
                }
            }


            $categories = UserCategory::where('type', 1)->get();
            if ($request->has('password') && !empty($request->password)) {
                passwordsUpdate::updateOrCreate(
                    ['user_id' => $id, 'user_type' => '2'],
                    ['password' => $inputs['password']]
                );
            }
            //            $this->updateTimezone($id, $request->country, $request->city, $request->timezone, $this->getTimezoneDiff("UTC", $request->timezone), 'teacher');
            if ($this->isWhatsappAvailable()) {
                if ($request->group_name != $teacher->group_name || $request->phone != $teacher->phone) {
                    if (!is_null($inputs['group_name']) && !is_null($request->phone)) {
                        $groupID = $this->getGroupId($inputs['group_name'], $request->phone);

                        $inputs['group_id'] = $groupID;
                        $inputs['group_name'] = $request->group_name;
                    } else {
                        $inputs['group_id'] = null;
                        $inputs['group_name'] = null;
                    }
                }
            } else {
                $review_inputs = [
                    "user_id" => $teacher->id,
                    "user_type" => 1,
                ];
                WhatsappReviews::updateOrCreate($review_inputs, $review_inputs);
            }
            $teacher->update($inputs);
            DB::commit();
            session()->flash('success', "Update successfully");
            return redirect()->route($this->resource['route'] . '.show', $id);
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', "Something is wrong");
            return redirect()->back()->withInput();
        }
    }

    public function editbouns($id)
    {
        $boun = BounsFine::find($id);
        return view('management.views.teachers.editbonus_fine', compact('boun'));
    }

    public function editboun_update(Request $request)
    {

        $request->validate([

            'descreption' => 'required',
            'month' => 'required',
            'type' => 'required',
            'amount' => 'required',
        ]);
        $bouns = BounsFine::find($request->id);

        try {
            DB::beginTransaction();
            $bouns->update([

                'descreption' => $request->descreption,
                'month' => $request->month,
                'type' => $request->type,
                'amount' => $request->amount,
            ]);

            DB::commit();
            session()->flash('success', "Successfully Update");
            return redirect()->route('management.teachers.bouns_fine', $bouns->teacher_id);
        } catch (Exception $e) {
            DB::rollBack();

            session()->flash('danger', 'Error Update');
            return redirect()->route('management.teachers.bouns_fine', $bouns->teacher_id);
        }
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

    public function deactivate($id)
    {
        $data = Teacher::findOrFail($id);
        $class = MemberCourseDetails::where('teacher_id', $id)->where('admin_date','>=',now(system_tz()))->whereIn('status',[1,2,10])->count();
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
                    ->orWhere([['status', '=', 2]]);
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
        $teacher_data = $this->getTeacherSchadule($id);
        $teacher_schedule = $teacher_data[0];
        $teacher_conflict = $teacher_data[1];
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
        $array_of_teacher_students = $data->member_courses()->whereIn('status', ['0', '1', '2'])->distinct('family_member_id')->get();

        $count_of_teacher_students = count($array_of_teacher_students->pluck('family_member_id'));
        $list_of_teacher_students = FamilyMembers::whereIn('id', $array_of_teacher_students->pluck('family_member_id'))->get();

        return view('management.views.' . $this->resources . '.show_schedule', compact(
            'data',
            'resource',
            'total_teaching_hours',
            'count_of_teacher_students',
            'list_of_teacher_students',
            'teacher_schedule',
            'teacher_conflict',
        ));
    }

    public function getTeacherSchadule($teacher_id)
    {
        $data = Teacher::find($teacher_id);
        $arr_of_hours = [];

        $startTime = strtotime('23:45');
        for ($i = 0; $i < 96; $i++) {

            $hour = date('H:i', $startTime = strtotime("+15 minutes", $startTime));
            $arr_of_hours[$hour] = null;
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


        $conflicts = [];
        $conflicted_ids = [];
        if ($data->member_courses) {
            $member_courses = $data->member_courses()->whereIn('status', [0, 1, 2, 6, 7])->orderBy('status', 'DESC')->get();
            foreach ($member_courses as $member_course) {
                $schedule = $member_course->schedule;
                $schedule = json_decode($schedule);

                if ($schedule) {
                    if (in_array($member_course->status, [6, 7])) {
                        $availability = $member_course->status == 6 ? true : false;
                        foreach ($schedule as $int) {
                            list($day, $time) = convertIntToDaytime($int);
                            $arry[$day][$time] = ["availability" => $availability];
                        }
                    } else {
                        foreach ($schedule as $sched) {
                            foreach ($arry_of_days as $index => $arry_of_day) {
                                if (day_name_fun($sched->value) == day_name_fun($index)) {

                                    $new_data_v1 = ['student_name' => $member_course->family_member->name, 'duration' => $sched->duration, 'student_id' => $member_course->family_member_id, 'course_id' => $member_course->id, 'course_status' => $member_course->status];

                                    $timeParts = explode(':', $sched->time);

                                    // Create a Carbon instance for the current date and set the time
                                    // $currentDate = Carbon::now(parent_tz($member_course->parent_id)); // Current date and time
                                    $currentDate = $this->getCurrentTimeInTimezone(parent_tz($member_course->parent_id)); // Current date and time

                                    $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time

                                    // Convert the time to the desired timezone
                                    $convertedTime = $currentDate->setTimezone(teacher_tz($member_course->teacher_id));

                                    // Format the converted time as 'h:i a'
                                    $formattedTime = $convertedTime->format('H:i');

                                    $newIndex = $this->convertTimeAndGetDayIndex(date("H:i", strtotime($sched->time)), day_name(day_name_fun($sched->value)), parent_tz($member_course->parent_id), teacher_tz($member_course->teacher_id));
                                    foreach ($arry[$newIndex] as $quart => $data) {
                                        if (!is_null($data) && !array_key_exists("availability", $data)) {
                                            $pair1 = [$member_course->family_member_id, $data["student_id"]];
                                            $pair2 = [$data["student_id"], $member_course->family_member_id];
                                            if (!in_array($pair1, $conflicted_ids) && !in_array($pair2, $conflicted_ids)) {

                                                $newStart = Carbon::createFromFormat("l H:i", day_name($newIndex) . " $formattedTime");

                                                $formattedTimeTimestamp = Carbon::createFromFormat("H:i", $formattedTime)->timestamp;
                                                $newEnd = Carbon::createFromFormat("l H:i", day_name($newIndex) . " " . date("H:i", strtotime("+$sched->duration minutes", $formattedTimeTimestamp)));

                                                $existingStart = Carbon::createFromFormat("l H:i", day_name($newIndex) . " $quart");

                                                $quartTimestamp = Carbon::createFromFormat("H:i", $quart)->timestamp;
                                                $existingEnd = Carbon::createFromFormat("l H:i", day_name($newIndex) . " " . date("H:i", strtotime("+" . $data['duration'] . " minutes", $quartTimestamp)));
                                                if (
                                                    ($newStart < $existingEnd && $newEnd > $existingStart)
                                                    || ($newStart >= $existingStart && $newEnd <= $existingEnd)
                                                ) {
                                                    $conflicted_ids[] = [$member_course->family_member_id, $data["student_id"]];
                                                    $conflicts[] = "There is a two  session in the same time from <b>" . $existingStart->format('l, H:i') . "</b> to <b>" . $existingEnd->format('l, H:i') . "</b> (in teacher timezone) " . "between <a target='_blank' href='" . route('management.members.show', $member_course->family_member_id) . "'>" . $member_course->family_member->name . "</a> and " . "<a target='_blank' href='" . route('management.members.show', $data["student_id"]) . "'>" . $data["student_name"] . "</a>";
                                                }
                                            }
                                        }
                                    }
                                    $arry[$newIndex][$formattedTime] = $new_data_v1;
                                }
                            }
                        }
                    }
                }
            }
        }
        return [$arry, $conflicts];
    }

    function convertTimeAndGetDayIndex($time, $day, $fromTimezone, $toTimezone)
    {

        // Create a Carbon instance for the given time, day, and timezone
        $dateTimeString = $day . ' ' . $time;
        $dateTime = Carbon::createFromFormat('l H:i', $dateTimeString, $fromTimezone);

        // Convert the time to the desired timezone
        $convertedDateTime = $dateTime->setTimezone($toTimezone);

        // Get the day of the week index (0 for Saturday, 1 for Sunday, etc.)
        $dayIndex = ($convertedDateTime->dayOfWeek + 1) % 7;

        return $dayIndex;
    }

    public function updateTeacherAvailability(Request $request, $id)
    {
        $selectedCells = json_decode($request->selectedCells);
        $status = $request->availability;

        $teacher = Teacher::find($id);

        if (is_null($teacher)) {
            return response()->json(["msg" => "Teacher Not Found", "status" => -1]);
        }

        if ($status == 8) {
            // Remove selected cells from both available and not available schedules
            $availableTeacherCourse = MemberCourse::where([["teacher_id", $id], ["status", 6]])->first();
            $notAvailableTeacherCourse = MemberCourse::where([["teacher_id", $id], ["status", 7]])->first();

            if ($availableTeacherCourse) {
                $availableTimes = json_decode($availableTeacherCourse->schedule);
                $availableTimes = array_diff($availableTimes, $selectedCells);
                $availableTeacherCourse->update([
                    "schedule" => json_encode(array_values($availableTimes)),
                ]);
            }

            if ($notAvailableTeacherCourse) {
                $notAvailableTimes = json_decode($notAvailableTeacherCourse->schedule);
                $notAvailableTimes = array_diff($notAvailableTimes, $selectedCells);
                $notAvailableTeacherCourse->update([
                    "schedule" => json_encode(array_values($notAvailableTimes)),
                ]);
            }

            return response()->json(["msg" => "Successfully Updated Availability!", "status" => 1]);
        } else {
            // Define the statuses
            $availableStatus = 6;
            $notAvailableStatus = 7;

            // Define the opposite status
            $oppositeStatus = $status == $availableStatus ? $notAvailableStatus : $availableStatus;

            // Get the existing opposite schedule
            $oppositeCourse = MemberCourse::where([["teacher_id", $id], ["status", $oppositeStatus]])->first();
            if ($oppositeCourse) {
                $oppositeSchedule = json_decode($oppositeCourse->schedule, true);
                $updatedOppositeSchedule = array_diff($oppositeSchedule, $selectedCells);
                $oppositeCourse->update([
                    "schedule" => json_encode(array_values($updatedOppositeSchedule)),
                ]);
            }


            // Handle available (status 6) and not available (status 7)
            $existingAvailabilityCourse = MemberCourse::where([["teacher_id", $id], ["status", $status]])->first();

            if (is_null($existingAvailabilityCourse)) {
                MemberCourse::create([
                    "teacher_id" => $id,
                    "schedule" => json_encode($selectedCells),
                    "status" => $status,
                ]);
            } else {
                // Merge the new selected cells with the existing schedule
                $currentSchedule = json_decode($existingAvailabilityCourse->schedule, true);
                $updatedSchedule = array_unique(array_merge($currentSchedule, $selectedCells));
                $existingAvailabilityCourse->update([
                    "schedule" => json_encode(array_values($updatedSchedule)),
                ]);
            }

            return response()->json(["msg" => "Successfully Updated Availability!", "status" => 1]);
        }
    }

    public
    function getTeacherHourRate(Request $request)
    {
        return response()->json([
            "hour_rate" => Teacher::select('hour_rate')->find($request->teacher_id)->hour_rate ?? 0,
        ]);
    }

    public
    function monthly_classes($id)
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

    public
    function show_notifications($id)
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

    public
    function store_notifications(Request $request, $teacher_id)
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

    public
    function show_salary($id)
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

    public
    function edit($id)
    {
        $members = Teacher::where('status', 'Active')->where('id', $id)->get();
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = Teacher::findOrFail($id);

        //        $categories=[];
        //         $id;
        $categories = UserCategory::where('type', 1)->get();
        //        foreach ($category as $categor) {
        //            $members = json_decode($categor->members); // Decode the JSON string to get an array of member IDs
        //            foreach ($members as $member) {
        //                if ($member == $id) {
        //                    $categories [] =$categor; // Return the member if it matches the provided ID
        //                }
        //            }
        //        }
        ////return $category;
        $courses = Course::get();
        $countries = DB::table('countries')->select('id', 'name')->get();
        $currency = Currency::orderBy('id')->get();
        $date = Teacher::count();
        return view('management.views.' . $this->resources . '.edit', compact('item', 'members', 'courses','categories', 'resource', 'date', 'countries', 'currency'));
    }

    public function login_as_teacher(Request $request)
    {
        $teacher = Teacher::find($request->id);

        if (is_null($teacher)) {
            return response()->json([
                "message" => "User Not Found",
                "status" => 0
            ]);
        }

        // Perform the login logic here
        Auth::guard("teacher")->login($teacher);

        return response()->json([
            "status" => 1,
            "redirect_url" => route('teacher.home')
        ]);
    }

    public
    function on_vacation()
    {
        return view('management.views.teachers.onvacation');
    }

    function bouns_fine()
    {

        return view('management.views.teachers.bonus_fine');
    }

    // add schedual from his profile
    public function onebouns($id)
    {

        $bouns = BounsFine::findOrFail($id);
        $bouns->delete();
        return redirect()->back();
    }

    public function teacher_bouns_fine_store(Request $request)
    {
        // return $request;
        $request->validate([
            'teacher_id' => 'required',
            'descreption' => 'required',
            'month' => 'required',
            'type' => 'required',
            'amount' => 'required',

        ]);
        try {
            DB::beginTransaction();
            $bouns = BounsFine::create([
                'teacher_id' => $request->teacher_id,
                'descreption' => $request->descreption,
                'month' => $request->month,
                'type' => $request->type,
                'amount' => $request->amount,
            ]);
            DB::commit();
            session()->flash('success', "Successfully");
            return redirect()->back();
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', 'Error');
            return redirect()->back();
        }
    }

    public function teacher_on_vacation_store(Request $request)
    {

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
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', 'Error');
            // session()->flash('danger', "Try again later");
            return redirect()->back();
        }
    }
    //////////////////////////////// store teacher  ////////////////////////
    //        return $request;
    // public function store_course_student(Request $request, $teacher_id)
    // {
    // //        return $request;
    //     $request->validate([
    //         'start_date' => 'required', //need
    //         'suggested_total_hours' => 'numeric',
    //         'parent_id' => 'required|numeric',// need
    //         'student_id' => 'required|numeric',// need
    //         'course_id' => 'required|numeric',//need
    //         'schedule' => 'required|array', //need
    //         's_hour_rate' => 'required|numeric', // need
    //         't_hour_rate' => 'required|numeric' // need
    //         // 'value.*' => 'required',
    //     ]);
    //     $startDates = Carbon::createFromFormat('Y-m-d', $request['start_date']);
    //     $currentDate = $startDates->copy();
    //     $dateAfterFourWeeks = $startDates->copy()->addWeeks(4);
    //     $parent = Student::where('id',$request->parent_id)->first();
    // if ($parent->course_type == "2") {
    //     // subscription
    //    // Add condition to check if the current date is not equal to the date after four weeks
    //  $condition = $currentDate->lt($dateAfterFourWeeks);
    // } else {
    //     session()->flash('danger', 'Unknown Course Type, please Ensure the course type from the parent profile');
    //     return redirect()->back()->withInput();
    // }


    //     $prfix = substr(system_details()->company_name, 0, 2);
    //     $serialNumber__course = $prfix . random_int(10000, 99999);
    //     while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
    //         $serialNumber__course = $prfix . random_int(10000, 99999);
    //     }
    //     // create member course
    //     $inputs = $request->only(['parent_id', 'student_id', 'course_id']);
    //     $inputs['serial'] = $serialNumber__course;
    //     $inputs['total_hours'] = $parent->total_hour;
    //     $inputs['price'] =  $parent->total_hour * $parent->hour_rate;
    //     $inputs['start_date'] = $request['start_date'];
    //     $inputs['family_member_id'] = $request['student_id'];
    //     $inputs['teacher_id'] = $teacher_id;
    //     $inputs['parent_id'] = $request['parent_id'];
    //     $inputs['status'] = 0;
    //     $inputs['parent_hour_rate'] = $request->s_hour_rate_type == 1 ? $request->s_hour_rate : null;
    //     $inputs['teacher_hour_rate'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate : null;
    //     $member_course = MemberCourse::create($inputs);
    //     $originalArray = $request['schedule'];
    //     // Filter the array to keep only the items with the "value" key
    //     $filteredArray = array_filter($originalArray, function ($item) {
    //         return isset($item['value']);
    //     });

    //     // If you need the filtered array to be re-indexed with consecutive numeric keys
    //     $filteredArray = array_values($filteredArray);
    //     // Now, $filteredArray will only contain the items with the "value" key
    //     $member_course->schedule = $filteredArray;
    //     $member_course->save();
    //     foreach ($dates as $schedual_item) {

    //         $date = date("Y-m-d", strtotime($schedual_item['date']));
    //         $time = date("H:i", strtotime($schedual_item['time']));

    //         $teacher_tz = teacher_tz($inputs['teacher_id']); # get tz from DB
    //         $parent_tz = $parent->timezone; # get parent tz from DB
    //         $system_tz = system_tz(); # get system tz from DB

    //         $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
    //         $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
    //         $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

    //         $duration = $schedual_item['duration'];
    //         $teacher_id = $inputs['teacher_id'];
    //         $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);


    //         if ($checkTeacher[0]) {
    //             # this means no classes found in this date and time according to teacher
    //             $classesinputs['parent_id'] = $id;
    //             $classesinputs['student_id'] = $student_id;
    //             $classesinputs['teacher_id'] = $teacher_id;
    //             $classesinputs['user_id'] = Auth::user()->id;
    //             $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
    //             $classesinputs['student_date'] = $student_time;
    //             $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
    //             $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
    //             $classesinputs['student_time'] = $student_time;
    //             $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
    //             $classesinputs['day'] = day_code($schedual_item['name']);
    //             $classesinputs['duration'] = $duration;
    //             $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
    //             $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
    //             $classesinputs['price'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate * $duration / 60 : null;
    //             $classesinputs['class_status'] = 0; # Status of payment (course status)
    //             $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
    //             $classesinputs['active_course_id'] = $inputs['course_id'];
    //             $classesinputs['member_course_id'] = $member_course->id;
    //             MemberCourseDetails::create($classesinputs);
    //         } else {
    //             # this is mean classes found in this date and time according to teacher
    //             session()->flash('danger', "$checkTeacher[1]");
    //             // return redirect()->route('management.members.show', $student_id)->withInput();
    //             return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
    //         }
    //     }
    //     }
    ///////////////////////////////// end store teacher ///////////////////////////////

    public
    function automakup_classes($session)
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

        $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
            ->where([['teacher_id', $teacherDate->id], ['member_course_id', '!=', $session->member_course_id]])
            ->whereHas('member_course', function ($query) {
                $query->whereIn('status', ['0', '1', '2', '3']);
            })
            ->get();
        $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
            ->where('teacher_id', $teacherDate->id)
            ->where('id', '!=', $session->id)
            ->whereIn('class_status', ['0', '1', '2', '3'])
            ->get();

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

            $checkTeacher = checkAvailablitiyTeacher($teacher_time, $session->duration, $default_courses, $check_sessions);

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

            $checkTeacher = checkAvailablitiyTeacher($teacher_time, $session->duration, $default_courses, $check_sessions);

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

    public
    function history_getdetails(Request $request)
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

    public
    function getFamilyDetails(Request $request)
    {
        // return $request;

        $childs = FamilyMembers::select('id', 'name')->where([['parent_id', $request->id], ['status', 'Active']])->get();
        $parent = Student::find($request->id);
        $parent_total_hours = $parent->total_hour;

        $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2', '3'])->sum('total_hours');
        $available_hours_count = $parent_total_hours - $parent_member_courses;


        if ($parent->course_type == '2') {
            $available_hours_count = '<h5 class="text-center">Available Hours Count<span class="badge bg-primary">' . $available_hours_count . '</span></h5>';
            $hours = true;
        } elseif ($parent->course_type == '0' or $parent->course_type == '1') {
            $available_hours_count = '<h5 class="text-center">Courses Hours Count <span class="badge bg-primary">' . $parent_member_courses . '</span></h5>';
            if ($parent->course_type == '0') {
                $hours = false;
            } else {
                $hours = true;
            }
        }


        $children = '';
        foreach ($childs as $child) {
            $children .= "<option value='" . $child->id . "'>" . $child->name . "</option>";
        }
        // must return no child if childs less than zero
        if (Auth::check()) {

            return response()->json([
                'status' => 1,
                'msg' => [
                    'hours' => $hours,
                    'children' => $children,
                    'available_hours_count' => $available_hours_count,
                ]
            ]);
        } else {
            return redirect()->url('/login');
        }
    }

    public
    function store_schedual(Request $request, $teacher_id)
    {

        $request->validate([
            'start_date' => 'required',
            'suggested_total_hours' => 'nullable|numeric',
            'parent_id' => 'required|numeric',
            'student_id' => 'required|numeric',
            'course_id' => 'required|numeric',
            'schedule' => 'required|array',
            's_hour_rate' => 'required|numeric',
            't_hour_rate' => 'required|numeric',
            'count' => 'required',
            // 'value.*' => 'required',
        ]);

        try {
            DB::beginTransaction();
            $parent = Student::find($request->parent_id);
            $student_id = $request['student_id'];
            $parent_id = $request['parent_id'];
            $course_type = $parent->course_type;
            $max_course_duration = $request->suggested_total_hours * 60;
            $total_hour_parent_duration = $parent->total_hour * 60;

            $parent_tz = $parent->timezone; # timezone of parent
            $teacher_tz = teacher_tz($teacher_id); # get tz from DB

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $total_course_duration = 0;
            $unseen_total_course_duration = 0;
            $dates = [];
            $counter = 0;
            $startDates = Carbon::createFromFormat('Y-m-d', $request['start_date']);
            $currentDate = $startDates->copy();

            if ($course_type == "0") {
                $invoice_date = Carbon::now('UTC')->setDay($parent->invoice_day);
                while ($startDate->diffInDays($invoice_date, false) <= 0) {  // check if invoice date is before start date; if so, get the next invoice date
                    $invoice_date->addMonth();
                }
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
                        $dates[$counter]['name'] = $currentDate->copy()->addHours($this->getTimezoneDiff($teacher_tz, $parent_tz))->shortEnglishDayOfWeek;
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
                    $total_member_course_price = $parent->hour_rate * $parent->total_hour; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $parent->total_hour; # price of course
                }
            } else if ($course_type == "1" or $course_type == "2") {
                if ($request->s_hour_rate_type == 0) {
                    $total_member_course_price = $parent->hour_rate * $total_member_course_hours; # price of course
                } else if ($request->s_hour_rate_type == 1) {
                    $total_member_course_price = $request->s_hour_rate * $total_member_course_hours; # price of course
                }
            }

            $prfix = substr(system_details()->company_name, 0, 2);
            $serialNumber__course = $prfix . random_int(10000, 99999);
            while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                $serialNumber__course = $prfix . random_int(10000, 99999);
            }
            // create member course
            $inputs = $request->only(['duration', 'course_id']);
            $inputs['serial'] = $serialNumber__course;
            $inputs['total_hours'] = $request->suggested_total_hours;
            $inputs['update_hours'] = $request->suggested_total_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['family_member_id'] = $request['student_id'];
            $inputs['teacher_id'] = $teacher_id;
            $inputs['course_id'] = $request['course_id'];
            $inputs['count'] = $request->count;
            $inputs['parent_id'] = $parent->id;
            $inputs['parent_hour_rate'] = $request->s_hour_rate_type == 1 ? $request->s_hour_rate : null;
            $inputs['teacher_hour_rate'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate : null;
            $inputs['status'] = 0;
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

                $teacher_tz = teacher_tz($teacher_id); # get tz from DB
                $new_filter_arr_time = convertTimeByTimezone($filteredArr['time'], $teacher_tz, $parent->timezone);

                $timeParts = explode(':', $filteredArr['time']); // time according to teacher timezone
                $currentDate = Carbon::parse("$timeParts[0]:$timeParts[1]", 'UTC'); // Current date and time
                $convertedTime = $currentDate->copy()->addHours($this->getTimezoneDiff($teacher_tz, $parent_tz));

                $newIndex = $this->convertTimeAndGetDayIndex("$timeParts[0]:$timeParts[1]", day_name(day_name_fun($filteredArr['value'])), $teacher_tz, $parent->timezone);
                $new_filter_arr_value = day_name($newIndex, 'short');
                $timestamp = strtotime($new_filter_arr_time);
                $filteredArr['time'] = date("H:i", $timestamp);
                $filteredArr['value'] = $new_filter_arr_value;
                $filteredArray_new[] = $filteredArr;
            }
            // Now, $filteredArray will only contain the items with the "value" key
            $member_course->schedule = $filteredArray_new;
            $default_course->schedule = $filteredArray_new;
            // $member_course->t_schedule = $filteredArray_new;
            $member_course->save();
            $default_course->save();
            // $member_course->t_schedule = $filteredArray;
            // create sessions in member course details
            // return $final_schedual;
            foreach ($dates as $schedual_item) {

                $date = date("Y-m-d", strtotime($schedual_item['date']));
                $time = date("H:i", strtotime($schedual_item['time']));

                $teacher_tz = teacher_tz($inputs['teacher_id']); # get tz from DB
                $parent_tz = $parent->timezone; # get parent tz from DB
                $system_tz = system_tz(); # get system tz from DB

                $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $student_time = convertTimezone($teacher_time, $teacher_tz, $parent_tz); # get teacher time from student time (helper function in  public_helper.php)
                // $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)


                $duration = $schedual_item['duration'];
                $teacher_id = $inputs['teacher_id'];

                $classesinputs['parent_id'] = $parent_id;
                $classesinputs['student_id'] = $student_id;
                $classesinputs['teacher_id'] = $teacher_id;
                $classesinputs['user_id'] = Auth::user()->id;
                $classesinputs['admin_date'] = date('Y-m-d', strtotime($system_time));
                $classesinputs['admin_time'] = date('H:i', strtotime($system_time));
                $classesinputs['student_date'] = $student_time;
                $classesinputs['student_time'] = $student_time;
                $classesinputs['teacher_date'] = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['teacher_time'] = date('H:i', strtotime($teacher_time));
                $classesinputs['day'] = day_code(date('D', strtotime($student_time)));
                $classesinputs['duration'] = $duration;
                $classesinputs['status'] = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type'] = 1; # 1 => Class || 2 => Trial
                $classesinputs['class_status'] = 0; # Status of payment (course status)
                $classesinputs['price'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate * $duration / 60 : null;
                $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id'] = $inputs['course_id'];
                $classesinputs['member_course_id'] = $member_course->id;
                MemberCourseDetails::create($classesinputs);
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

            $this->sendCourseUpdateByAllMethods($member_course->id, $member_course->satatus, courseupdate: "courseupdates_student", reciever: 0);
            $this->sendCourseUpdateByAllMethods($member_course->id, $member_course->satatus, courseupdate: "course_updates", reciever: 1);


            DB::commit();
            session()->flash('success', "Create successfully");
            //            return redirect()->back();

            return redirect()->route('management.teachers.schedule', $teacher_id);
            // return redirect()->route('management.members.show', $student_id);
        } catch (Exception $e) {

            DB::rollBack();
            session()->flash('danger', $e->getTraceAsString());
            return redirect()->back()->withInput();
            // return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
        }
    }

    public
    function edit_schedual($id)
    {
        $resource = $this->resource;
        $memberCourse = MemberCourse::findOrFail($id);
        $parent_id = $memberCourse->parent_id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($memberCourse->family_member_id);
        $conflict = Conflicts::where('existing_member_course_id', $memberCourse->id)->orWhere('conflicting_member_course_id', $memberCourse->id)->where('status', 0)->first();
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
        //  return $array_of_days;
        // return $memberCourse;
        //        $this->checkTeacherSchedule($memberCourse);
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
            $newIndex = $this->convertTimeAndGetDayIndex("$timeParts[0]:$timeParts[1]", day_name(day_name_fun($schedual['value'])), teacher_tz($memberCourse->teacher_id), $parent->timezone);
            $new_filter_arr_value = day_name($newIndex, 'short');


            $filteredArr['value'] = $new_filter_arr_value;
            $filteredArr['time'] = $formattedTime;
            $filteredArr['duration'] = $schedual['duration'];
            $filteredArray_new[] = $filteredArr;
        }


        return view('management.views.teachers.editSchedual', compact('resource', 'parent_id', 'hours_average', 'parent', 'courses', 'teachers', 'item', 'available_hours_count', 'memberCourse', 'array_of_days', 'filteredArray_new', 'conflict'));
    }

    public
    function create_schedual($id)
    {
        $resource = $this->resource;
        $data = Teacher::find($id);
        return view('management.views.teachers.createSchedual', compact('resource', 'data'));
    }


    public
    function update_schedual(Request $request, $id, $student_id, $member_course_id)
    {

        try {
            DB::beginTransaction();
            $request->validate([
                'start_date' => 'required',
                'suggested_total_hours' => 'nullable|numeric',
                'teacher_id' => 'required|numeric',
                'course_id' => 'required|numeric',
                'schedule' => 'required|array',
                's_hour_rate' => 'required|numeric',
                't_hour_rate' => 'required|numeric',
                'course_edit_type' => 'required'  // 0 => current | 1 => default
            ]);

            $course_member = MemberCourse::find($member_course_id);
            if (in_array(0, $request->course_edit_type)) {
                MemberCourseDetails::where([['member_course_id', $member_course_id], ['status', '1']])->forceDelete();
            }
            $usedHours = MemberCourseDetails::whereIn('status', ['4', '8'])->where('member_course_id', $member_course_id)->sum('duration');
            $max_course_duration = ($request->suggested_total_hours * 60) - $usedHours;
            $parent = Student::find($id);
            $course_type = $parent->course_type;
            $parent_hour_rate = $parent->hour_rate; # total parent hours
            $total_hour_parent_duration = $parent->total_hour * 60;
            $unseen_total_course_duration = 0;

            $parent_tz = $parent->timezone; # timezone of parent
            $teacher_tz = teacher_tz($request->teacher_id); # get tz from DB
            $system_tz = system_tz();

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $total_course_duration = 0;
            $currentDate = $startDate->copy();
            $dates = [];
            $counter = 0;
            if ($course_type == "0") {
                $invoice_date = Carbon::now('UTC')->setDay($parent->invoice_day);
                while ($startDate->diffInDays($invoice_date, false) <= 0) {  // check if invoice date is before start date; if so, get the next invoice date
                    $invoice_date->addMonth(1);
                }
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
                        $dates[$counter]['name'] = $currentDate->copy()->addHours($this->getTimezoneDiff($teacher_tz, $parent_tz))->shortEnglishDayOfWeek;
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
            $inputs['price'] = $total_member_course_price;
            if ($usedHours > 0) {
                $inputs['start_date'] = $request['start_date'];
            }

            // create member course
            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['teacher_id'] = $request['teacher_id'];
            $inputs['course_id'] = $request['course_id'];
            $inputs['parent_hour_rate'] = $request->s_hour_rate_type == 1 ? $request->s_hour_rate : null;
            $inputs['teacher_hour_rate'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate : null;
            if (in_array(0, $request->course_edit_type)) {
                $course_member->update($inputs);
            }

            if (in_array(1, $request->course_edit_type)) {
                $allowedColumns = ['total_hours', 'price', 'family_member_id', 'parent_id', 'teacher_id', 'teacher_hour_rate', 'parent_hour_rate', 'schedule', 'course_id'];
                $filteredInputs = array_intersect_key($inputs, array_flip($allowedColumns));
                $course_member->default_course->update($filteredInputs);
            }
            // -------

            $originalArray = $request['schedule'];
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            $filteredArray_new = [];
            foreach ($filteredArray as $filteredArr) {
                //                return $filteredArr;
                $new_filter_arr_time = convertTimeByTimezone($filteredArr['time'], $teacher_tz, $parent_tz);

                $timeParts = explode(':', $filteredArr['time']); // time according to teacher timezone
                $currentDate = $this->getCurrentTimeInTimezone(teacher_tz($request['teacher_id'])); // Current date and time
                $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                $convertedTime = $currentDate->copy()->addHours($this->getTimezoneDiff($teacher_tz, $parent_tz));
                $newIndex = $this->convertTimeAndGetDayIndex("$timeParts[0]:$timeParts[1]", day_name(day_name_fun($filteredArr['value'])), $teacher_tz, $parent_tz);
                $new_filter_arr_value = day_name($newIndex, 'short');

                $timestamp = strtotime($new_filter_arr_time);
                $filteredArr['time'] = date("H:i", $timestamp);
                $filteredArr['value'] = $new_filter_arr_value;
                $filteredArray_new[] = $filteredArr;
            }
            // $course_member->t_schedule = $filteredArray;
            if (in_array(0, $request->course_edit_type)) {
                $course_member->schedule = $filteredArray_new;
                $course_member->save();
            }
            // ------
            if (in_array(1, $request->course_edit_type)) {
                $course_member->default_course->schedule = $filteredArray;
                $course_member->default_course->save();
            }
            // ------

            if (in_array(0, $request->course_edit_type)) {
                // create sessions in member course details
                foreach ($dates as $schedual_item) {

                    $date = date("Y-m-d", strtotime($schedual_item['date']));
                    $time = date("H:i", strtotime($schedual_item['time']));

                    $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                    $student_time = convertTimezone($teacher_time, $teacher_tz, $parent_tz); # get teacher time from student time (helper function in  public_helper.php)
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
                    $classesinputs['class_status'] = $course_member->status; # Status of payment (course status)
                    $classesinputs['price'] = $request->t_hour_rate_type == 1 ? $request->t_hour_rate * $duration / 60 : null;
                    $classesinputs['accounting_statement'] = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id'] = $inputs['course_id'];
                    $classesinputs['member_course_id'] = $course_member->id;
                    MemberCourseDetails::create($classesinputs);
                }
                if ($request->edit_invoice == 1) {
                    if (!is_null($course_member->invoice) and $course_member->invoice->status == 0 and $course_type == 1 and in_array(0, $request->course_edit_type)) { // check if it has invoice and if it is unpaid and course type
                        $final_price = $course_member->invoice->price - $course_member->price + $total_member_course_price;
                        $course_member->invoice->update([
                            "price" => $final_price
                        ]);
                    }
                }
                $mesg = "update status";
                $this->sendCourseUpdateByAllMethods($course_member->id, $course_member->status, courseupdate: "courseupdates_student", customMessage: $mesg, reciever: 0);
                $this->sendCourseUpdateByAllMethods($course_member->id, $course_member->status, courseupdate: "course_updates", customMessage: $mesg, reciever: 1);
            }
            DB::commit();
            session()->flash('success', "Updated Successfully");
            return redirect()->route('management.teachers.schedule', $request->teacher_id);
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', "$e");
            // session()->flash('danger', 'Error, try again');
            return redirect()->back();
        }
    }


    // End schedual from his profile


    public
    function destroy($id)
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
            OTP::where([['user_id', $student->id], ['user_type', '2']])->forceDelete();
            $student->forceDelete();
            session()->flash('success', "Force delete successfully");
        }
        return redirect()->back();
    }

    public function updateTimeZoneTeacher(Request $request, $id)
    {
        try {
            return $this->updateTimezone($id, $request->country, $request->city, $request->timezone, $request->timezone_diff, 'teacher');
        } catch (Exception $e) {
            DB::rollback();
            // return redirect()->route('management.editTimeZoneParent', $id)->with('danger', 'An error occurred while updating the information.');
            return redirect()->route('management.editTimeZoneTeacher', $id)->with('danger', "$e");
        }
    }

    public function editTimeZoneTeacher($id)
    {
        $resource = $this->resource;
        $data = Teacher::FindOrFail($id);
        $countries = Country::select('id', 'name')->get();
        $payment_mode = Payment_mode::select('id', 'name')->get();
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
                    ->orWhere([['status', '=', 2]]);
            })->pluck('family_member_id');

        $list_of_teacher_students = FamilyMembers::whereIn('id', $array_of_teacher_students)->get();
        $count_of_teacher_students = count($list_of_teacher_students);
        $timeline = Activity::where([['subject_id', $id], ['log_name', 'Teacher']])->orderBy('id', 'DESC')->paginate(150);

        return view('management.views.teachers.show_timezone', compact(
            'resource',
            'data',
            'total_teaching_hours',
            'count_of_teacher_students',
            'list_of_teacher_students',
            'timeline',
            'countries',
            'payment_mode'
        ));
    }

    public
    function search(Request $request)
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
