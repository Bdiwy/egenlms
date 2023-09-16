<?php

namespace App\Http\Controllers\Management;

use Validator;
use Carbon\Carbon;
use App\Models\Task;
use App\Models\User;
use App\Models\State;
use App\Models\Trial;
use App\Models\Country;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Currency;
use App\Models\Timezone;
use Carbon\CarbonPeriod;
use App\Models\NewRequest;
use Carbon\CarbonTimeZone;
use App\Models\Stopstudent;
use App\Models\MemberCourse;
use App\Models\Payment_mode;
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

class StudentController extends Controller
{

    private $resources = 'students';

    private $resource = [
        'route' => 'management.families',
        'view' => "students",
        'icon' => "user-secret",
        'title' => "Students",
        'action' => "",
        'header' => "Families"
    ];

    public function index()
    {
        $data['Active'] = Student::where('status', 'Active')->orderBy('id')->paginate(50);
        $resource = $this->resource;
        $titleOfTable =  "Active Families";
        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function search_teacher()
    {

        return view('management.views.students.search_teacher');
    }

    public function oneScope($id)
    {
        if ($id == 'SoftDelete') {
            $data['Active'] = Student::onlyTrashed()->orderBy('id')->paginate(50);
            $titleOfTable = "Deleted Families";
        } else {
            $titleOfTable = $id . " Families";
            $data['Active'] = Student::where('status', $id)->orderBy('id')->paginate(50);
        }
        $resource = $this->resource;

        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }

    public function create()
    {
        $countries = DB::table('countries')->select('id', 'name')->get();
        $resource = $this->resource;
        $resource['action'] = 'Create Family';
        $status = FamilyOwnerStatus::all();
        $payment_mode = Payment_mode::select('code', 'name')->get();
        $currency = Currency::orderBy('id')->get();
        return view('management.views.' . $this->resources . '.create', compact('currency', 'payment_mode', 'resource', 'countries', 'status'));
    }


    // public function createStudentFromRequest($request_id)
    // {
    //     $countries = DB::table('countries')->select('id', 'name')->get();
    //     $resource = $this->resource;
    //     $resource['action'] = 'Create Family';
    //     $status = FamilyOwnerStatus::all();
    //     $payment_mode = Payment_mode::select('code', 'name')->get();
    //     $currency = Currency::orderBy('id')->get();
    //     return view('management.views.' . $this->resources . '.create', compact('currency', 'payment_mode', 'resource', 'countries', 'status'));
    // }


    public function createStudentFromRequest($id)
    {
        $countries = DB::table('countries')->select('id', 'name')->get();
        $resource = $this->resource;
        $resource['new_action'] = 'Create Student From Request';
        $item = NewRequest::findOrFail($id);
        $status = FamilyOwnerStatus::all();
        //        $date = User::count();
        //        $students = Student::where('id', '!=', $id)->select('id', 'first_name', 'last_name')->get();
        $payment_mode = Payment_mode::select('code', 'name')->get();
        $currency = Currency::orderBy('id')->get();
        return view('management.views.' . $this->resources . '.edit', compact('status', 'item', 'currency', 'payment_mode', 'countries', 'resource'));
    }

    public function getCityTimezone(Request $request)
    {
        $state = State::where('country_id', $request->id)->get();
        $timezone = Timezone::where('country_id', $request->id)->get();
        $newState = '';
        $newZone = '<option disabled selected>Choose timezone</option>';

        foreach ($state as $on) {
            $newState .= "<option value='" . $on->id . "'>" . $on->name . "</option>";
        }

        foreach ($timezone as $zon) {
            $newTz = new CarbonTimeZone($zon->name);
            $selectTz = $newTz->toOffsetName();
            $newZone .= "<option value='" . $zon->name . "'>" . $zon->name . ' (' . $selectTz . ")</option>";
        }


        return response()->json([
            "status"    => '1',
            "msg"       => [$newState, $newZone]
        ]);
    }

    public function getTimeDifference(Request $request)
    {

        $datetime1 = Carbon::now($request->id);
        $datetime2 = Carbon::now(system_tz());

        // Calculate timezone offsets
        $offset1 = $datetime1->offset / 3600; // Convert seconds to hours
        $offset2 = $datetime2->offset / 3600; // Convert seconds to hours

        // Calculate the difference in hours, considering the timezone offsets
        $diff = ($datetime1->timestamp - $datetime2->timestamp) / 3600;

        // Add the timezone offsets to the difference
        $diff += ($offset1 - $offset2);

        // Output the difference
        return $diff;
    }

    // combiendInvoice
    public function combiendInvoice($user_id)
    {
        // $parent_id= $user_id;
        $UserInfo = Student::find($user_id);
        // $UserInfo = FamilyMembers::findOrFail($student_id);
        $data['UserInfo'] = $UserInfo;
        $data['Date'] = Carbon::now()->format('Y-m-d');
        $data['MemberCourses'] = $UserInfo->member_course;
        $data['TotalAmount'] = $UserInfo->member_course()->get()->sum('price');
        $data['Currency'] =  $UserInfo->currency;
        // $data['UserCourses'] = $UserInfo->courses()->where('status',1)->get();
        $resource = $this->resource;
        $resource['action'] = 'combiendInvoice';
        return view('management.views.invoice.combined', compact('data', 'resource'));
    }


    // detailedInvoice
    public function detailedInvoice($user_id, $student_id)
    {
        // $parent_id= $user_id;
        $UserInfo = Student::find($user_id);
        $StudentInfo = FamilyMembers::find($student_id);
        $data['UserInfo'] = $UserInfo;
        $data['StudentInfo'] = $StudentInfo;
        $data['Date'] = Carbon::now()->format('Y-m-d');
        $data['MemberCourses'] = $UserInfo->member_course()->where('family_member_id', $student_id)->get();
        $data['TotalAmount'] = $UserInfo->member_course()->where('family_member_id', $student_id)->get()->sum('price');
        $data['Currency'] =  $UserInfo->currency;
        // $data['UserCourses'] = $UserInfo->courses()->where('status',1)->get();
        $resource = $this->resource;
        $resource['action'] = 'detailedInvoice';
        return view('management.views.invoice.detailed', compact('data', 'resource'));
    }



    // suspend
    public function suspend($user_id)
    {
        // $parent_id= $user_id;
        $UserInfo = Student::find($user_id);
        // $UserInfo = FamilyMembers::findOrFail($student_id);
        $data['UserInfo'] = $UserInfo;
        // $data['UserCourses'] = $UserInfo->courses()->where('status',1)->get();
        $resource = $this->resource;
        $resource['action'] = 'Suspend';
        return view('management.views.' . $this->resources . '.suspend', compact('data', 'resource'));
    }

    public function store_stop(Request $request, $parent_id)
    {
        // return $request;
        try {
            DB::beginTransaction();
            $request->validate([
                'note' => 'required|string',
                'date' => 'nullable|date',
            ]);

            $user = Student::find($parent_id);
            $user->update(['status' => 'Suspended']);
            foreach ($user->familyMembers as $student) {
                $data = FamilyMembers::findOrFail($student->id);
                $data->update(['status' => 'Stop']);
                $courses = MemberCourse::whereIn('status', ['0', '1', '2'])->where('family_member_id', $student->id)->get();
                $course_status = [];
                $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
                foreach ($courses as $course) {
                    array_push($course_status, [$course->id => $course->status]);
                    MemberCourseDetails::where([['status', '1'], ['member_course_id', $course->id]])->forceDelete();

                    $courseObject = MemberCourse::find($course->id);
                    if ($course->status == '0') {
                        $courseObject->update(['status' => '3', 'stop_at' => $today]);
                    } else if ($course->status == '1') {
                        $courseObject->update(['status' => '3', 'stop_at' => $today]);
                    } else {
                        $courseObject->update(['status' => '4', 'stop_at' => $today]);
                    }
                }

                Stopstudent::create([
                    'parent_id'         => $parent_id,
                    'student_id'        => $student->id,
                    'user_id'           => Auth::user()->id,
                    'courses_status'    => $course_status,
                    'returned_at'       => $request->date,
                    'note'              => $request->note
                ]);
            }
            DB::commit();
            session()->flash('success', "Stop successfully");
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            // session()->flash('danger', "Error, try again");
            session()->flash('danger', "$e");
            return redirect()->back();
        }
    }

    // applySuspend
    /*
    public function applySuspend(Request $request, $user_id)
    {


        try {

            $user = Student::find($user_id);
            foreach ($user->familyMembers as $student) {
                $student_id = $student->id;
                $student = FamilyMembers::find($student_id);
                if (count($student->courses) != 0) {
                    foreach ($student->courses as $student_course) {
                        $array_of_days = [];
                        // return $student_course->member_course_details;
                        // start here
                        $member_course = MemberCourse::find($student_course->id);
                        $parent = Student::find($student_course->parent_id);
                        $parent_total_hours = $parent->total_hour;
                        $parent_hour_rate = $parent->hour_rate;
                        $returnDate = Carbon::createFromFormat('Y-m-d', $request['return_date']);
                        $dateRange = CarbonPeriod::create($returnDate->format('Y-m-d'), $returnDate->addMonth(1)->format('Y-m-d'));
                        $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange));
                        $arry_of_dates = [];
                        $new_array = [];
                        $final_schedual = [];
                        $total_member_course_duration = 0;
                        $total_old_member_course_duration = 0;
                        $total_member_course_price = 0;
                        // $schedule=$student_course->schedule;
                        $schedule = json_decode($student_course->schedule, true);
                        $today = Carbon::now()->format('Y-m-d');
                        foreach ($member_course->member_course_details as $index0 => $member_course_detail) {
                            $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->date)->format('Y-m-d');
                            $member_course_detail_date = Carbon::parse($member_course_detail_date);
                            if ($member_course_detail_date->lessThanOrEqualTo($today)) {
                                // $total_member_course_duration +=$member_course_detail->duration;
                                $total_old_member_course_duration += $member_course_detail->duration;
                            } else {
                            }
                        }
                        // return $schedule;
                        $request->schedule = $schedule;
                        $request->suggested_total_hours = $member_course->total_hours;
                        foreach ($dates as $index => $date) {
                            $first_section = explode(',', $date);
                            $date = explode(' ', $first_section[0]);
                            $arry_of_dates[$index]['date'] = $date[0];
                            $arry_of_dates[$index]['name'] = $date[1];
                        }

                        $request_suggested_total_hours = $request->suggested_total_hours;
                        // return $total_member_course_duration;
                        $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) - $total_old_member_course_duration;
                        foreach ($arry_of_dates as $index1 => $arry_of_date) {
                            foreach ($request->schedule as $index2 => $sched) {
                                if (isset($sched['value'])) {
                                    if (!$sched['time']) {
                                        return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                                    }
                                    if (!$sched['duration']) {
                                        return back()->withErrors('somting went wrong some duration field on schedual is missing')->withInput();
                                    }
                                    $contains = str_contains($sched['value'], $arry_of_date['name']);
                                    if ($contains == true) {
                                        // return 'true';
                                        if ($request->suggested_total_hours != null) {
                                            // return 'true';

                                            if ($total_suggested_total_hours_after_edits > $total_member_course_duration) {
                                                // return 'true';
                                                // return $total_suggested_total_hours_after_edits;
                                                // $new_array[]=$arry_of_date['date'];
                                                $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                                $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                                $final_schedual[$index1]['time'] = $sched['time'];
                                                $final_schedual[$index1]['duration'] = $sched['duration'];
                                                $total_member_course_duration += $sched['duration'];
                                            } else {
                                                // return $index2;
                                                // return $total_member_course_duration;
                                            }
                                        } else {
                                        }
                                    } elseif ($contains == false) {
                                    }
                                } else {

                                    // return 'false';

                                }
                            }
                        }
                        // return $new_array;
                        // return  $total_member_course_duration;
                        $final_schedual;
                        if (count($final_schedual) <= 0) {
                            return back()->withErrors('somting went wrong you must select at least one day from Schedule ')->withInput();
                        }
                        // return $total_old_member_course_duration;
                        $total_member_course_hours = (($total_member_course_duration + $total_old_member_course_duration) / 60);
                        // validation for total_member_course_hours
                        $parent_member_courses = $parent->member_course()->where('status', 1)->get();
                        $total_used_hours_of_parent_member_courses = 0;
                        foreach ($parent_member_courses as $parent_member_course) {
                            if ($parent_member_course->id != $member_course->id) {
                                $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
                            }
                        }
                        //  $total_used_hours_of_parent_member_courses;
                        $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses;
                        //  $total_unused_hours_of_parent_member_courses;

                        if (($total_member_course_hours > $total_unused_hours_of_parent_member_courses)) {
                            // validation false
                            // return 'here';
                            session()->flash('danger', 'number of hourses of this course is greater than hourses allocated to parent');
                            return back()->withInput();
                        }

                        $total_member_course_price = $parent_hour_rate * $total_member_course_hours;
                        $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
                        foreach ($final_schedual as $schedual_item) {
                            $schedual_item;
                            $schedual_item['date'] = str_replace('T', ' ', $schedual_item['date']);
                            $date =  date("Y-m-d", strtotime($schedual_item['date']));
                            $time =  date("H:i", strtotime($schedual_item['time']));
                            $date_time = date('Y-m-d H:i:s', strtotime("$date $time"));
                            $End_Date = Carbon::parse($date_time, 'UTC')->addMinutes($schedual_item['duration']);
                            $MemberCourseStartUTC = date('Y-m-d H:i:s', strtotime("$date $time"));
                            $MemberCourseStartUTC = $this->convertTimeToUTCzone($MemberCourseStartUTC, 'UTC');
                            $MemberCourseEndUTC = $this->convertTimeToUTCzone($End_Date,  'UTC');
                            $MemberCourseStart = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseStartUTC, 'UTC');
                            $MemberCourseEnd = Carbon::createFromFormat('Y-m-d H:i', $MemberCourseEndUTC, 'UTC');
                            // check teacher doesn't have any active trial same time
                            $teacherMemberCourses = MemberCourse::where('teacher_id', $request['teacher_id'])
                                ->where('family_member_id', '!=', $student_id)
                                ->where('status', 1)
                                ->get();
                            foreach ($teacherMemberCourses as $teacherMemberCourse) {
                                foreach ($teacherMemberCourse->member_course_details as $tecMemberCourses) {
                                    $teacherMemberCoursesStart = date('Y-m-d H:i:s', strtotime("$tecMemberCourses->date $tecMemberCourses->time"));
                                    $teacherMemberCoursesStart = $this->convertTimeToUTCzone($teacherMemberCoursesStart, 'UTC');
                                    $teacherMemberCoursesStart = Carbon::createFromFormat('Y-m-d H:i', $teacherMemberCoursesStart, 'UTC');
                                    $teacherMemberCoursesEnd = Carbon::parse($teacherMemberCoursesStart)->addMinutes($tecMemberCourses['duration']);
                                    $teacherMemberCourseDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $teacherMemberCoursesStart, 'UTC');
                                    $teacherMemberCourseDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $teacherMemberCoursesEnd, 'UTC');
                                    if (
                                        (($teacherMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeStart->gte($MemberCourseStart)))
                                        ||
                                        (($teacherMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeEnd->lte($MemberCourseStart)))
                                    ) {
                                        continue;
                                    } else {
                                        $check['$MemberCourseStart'] = $MemberCourseStart;
                                        $check['$MemberCourseEnd'] = $MemberCourseEnd;
                                        $check['$teacherMemberCourseDateTimeStart'] = $teacherMemberCourseDateTimeStart;
                                        $check['$teacherMemberCourseDateTimeEnd'] = $teacherMemberCourseDateTimeEnd;
                                        $check['1st'] = (($teacherMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeStart->gte($MemberCourseStart)));
                                        $check['2nd'] = (($teacherMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($teacherMemberCourseDateTimeEnd->lte($MemberCourseStart)));
                                        session()->flash('danger', 'Teacher has another session in this time');
                                        return back()->withInput();
                                    }
                                }
                            }

                            $memberMemberCourses = MemberCourse::where('family_member_id', $student_id)
                                ->where('course_id', '!=', $request['course_id'])
                                ->where('status', 1)
                                ->get();
                            foreach ($memberMemberCourses as $memberMemberCourse) {
                                foreach ($memberMemberCourse->member_course_details as $memMemberCourse) {
                                    $studentMemberCoursesStart = date('Y-m-d H:i:s', strtotime("$memMemberCourse->date $memMemberCourse->time"));
                                    $studentMemberCoursesStart = $this->convertTimeToUTCzone($studentMemberCoursesStart, 'UTC');
                                    $studentMemberCoursesStart = Carbon::createFromFormat('Y-m-d H:i', $studentMemberCoursesStart, 'UTC');
                                    $studentMemberCoursesEnd = Carbon::parse($studentMemberCoursesStart)->addMinutes($memMemberCourse['duration']);
                                    $StudentMemberCourseDateTimeStart = Carbon::createFromFormat('Y-m-d H:i:s', $studentMemberCoursesStart, 'UTC');
                                    $StudentMemberCourseDateTimeEnd = Carbon::createFromFormat('Y-m-d H:i:s', $studentMemberCoursesEnd, 'UTC');
                                    if (
                                        (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)))
                                        ||
                                        (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)))
                                    ) {
                                        continue;
                                    } else {
                                        // return $memMemberCourse;
                                        $check['$MemberCourseStart'] = $MemberCourseStart;
                                        $check['$MemberCourseEnd'] = $MemberCourseEnd;
                                        $check['$StudentMemberCourseDateTimeStart'] = $StudentMemberCourseDateTimeStart;
                                        $check['$StudentMemberCourseDateTimeEnd'] = $StudentMemberCourseDateTimeEnd;
                                        $check['1st'] = (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)));
                                        $check['2nd'] = (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)));
                                        session()->flash('danger', 'family member has another session in this time');
                                        return back()->withInput();
                                    }
                                }
                            }
                        }

                        $today = Carbon::now()->format('Y-m-d');
                        foreach ($member_course->member_course_details as $member_course_detail) {
                            $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->date)->format('Y-m-d');
                            $member_course_detail_date = Carbon::parse($member_course_detail_date);
                            if ($member_course_detail_date->lessThanOrEqualTo($today)) {
                                // return 'here 1';
                            } else {
                                // $member_course_detail->forceDelete();
                                $member_course_detail->delete();
                            }
                        }

                        foreach ($final_schedual as $item) {
                            MemberCourseDetails::create(
                                [
                                    'member_course_id' => $member_course->id,
                                    'day' => $item['name'],
                                    'date' => $item['date'],
                                    'time' => $item['time'],
                                    'duration' => $item['duration'],
                                    'status' => '1',
                                    'type' => '1'
                                ]
                            );
                        }


                        // session()->flash('success', __('dashboard.updated'));
                        // return redirect()->route('management.members.show', $user_id);


                        // end here
                    }
                } else {
                    // session()->flash('success', "there is no courses for student ". $student->name ." to suspend ");
                    // return redirect()->route('management.members.index', $user_id);

                }
            }
            // return $request->all();

            session()->flash('success', __('dashboard.updated'));
            return redirect()->route('management.families.show', $user_id);
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
*/


    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'user_name' => 'required|unique:students|unique:teachers',
            'email' => 'required|email|unique:students|unique:users|unique:teachers',
            'password' => 'min:6',
            'phone' => 'required|unique:students|unique:users|unique:teachers',
            'city' => 'required',
            'country' => 'required',
            'timezone' => 'required',
            'status' => 'required',
            'group_id' => 'required',
        ]);

        $inputs = $request->except('timezone_diff');

        $inputs['image'] = "https://ui-avatars.com/api/?name=" . $request->first_name . "+" . $request->last_name . "&background=random&rounded=true&bold=true&uppercase=true";


        $newTz = new CarbonTimeZone($request->timezone);
        $selectTz = $newTz->toOffsetName();

        $inputs['timezone_diff'] = $selectTz;

        $newUser = Student::create($inputs);


        passwordsUpdate::updateOrCreate(
            [
                'user_id'     => $newUser->id,
                'user_type'     => '1'
            ],
            ['password'          => $inputs['password']]
        );

        session()->flash('success', 'New Family added');
        return redirect()->route($this->resource['route'] . '.show', $newUser->id);
    }

    public function activate($id)
    {
        $data = Student::findOrFail($id);
        $data->update(['status' => 'Active']);
        return redirect()->back();
    }

    public function deactivate($id)
    {
        $data = Student::findOrFail($id);
        $data->update(['status' => 'Deactive']);
        return redirect()->back();
    }

    public function show($id)
    {
        $UserData = Student::with('familyMembers')->where('id', $id)->first();
        $resource = $this->resource;
        $payment_mode = Payment_mode::select('code', 'name')->get();
        $resource['action'] = 'Show';
        //    $children = FamilyMembers::where('parent_id', $id)->get();

        $data = $UserData;
        $timeline = Activity::where([['subject_id', $id], ['log_name', 'Parent']])->orderBy('id', 'DESC')->paginate(150);


        return view('management.views.' . $this->resources . '.show', compact('data', 'timeline', 'resource', 'payment_mode'));
    }

    public function show_billing($id)
    {
        $UserData = Student::where('id', $id)->first();
        $resource = $this->resource;
        $payment_mode = Payment_mode::select('code', 'name')->get();
        $resource['action'] = 'Show';
        //  --- << Code below is from Fareed >> ---
        // $total_invoice = DB::table('invoices')->where('parent_id', $id)->get();
        $total_invoice = Invoice::where('parent_id', $id)->get();

        $data = $UserData;

        return view('management.views.' . $this->resources . '.billing_show', compact(
            'data',
            'payment_mode',
            'resource',
            'total_invoice'
        ));
    }
    public function show_task_notes($id)
    {
        $UserData = Student::with('familyMembers')->where('id', $id)->first();
        $resource = $this->resource;
        $payment_mode = Payment_mode::select('code', 'name')->get();
        $staff_members = User::select('id', 'name')->get();
        $tasks = $UserData->tasks;
        $notes = $UserData->notes;
        $resource['action'] = 'Show';


        $data = $UserData;


        return view('management.views.' . $this->resources . '.show_task_notes', compact(
            'data',
            'resource',
            'payment_mode',
            'staff_members',
            'tasks',
            'notes'
        ));
    }
    public function show_notifications($id)
    {
        $UserData = Student::with('familyMembers')->where('id', $id)->first();
        $resource = $this->resource;
        $payment_mode = Payment_mode::select('code', 'name')->get();
        $resource['action'] = 'Show';


        $data = $UserData;


        return view('management.views.' . $this->resources . '.show_notifications', compact(
            'data',
            'resource',
            'payment_mode'
        ));
    }

    public function store_notifications(Request $request, $parent_id)
    {
        $student = Student::find($parent_id);
        foreach ($request->except('_token') as $key => $item) {
            if ($student->user_notification_settings->where('key', $key)->first()) {
                $student->user_notification_settings()->where('key', $key)->first()->update(['value' => $item]);
            } else {
                $student->user_notification_settings()->updateOrCreate(['key' => $key, 'value' => $item]);
            }
        }
        return redirect()->back();
    }
    public function show_settings($id)
    {
        $UserData = Student::with('familyMembers')->where('id', $id)->first();

        $resource = $this->resource;
        $payment_mode = Payment_mode::select('code', 'name')->get();
        $resource['action'] = 'Show';


        $data = $UserData;


        return view('management.views.' . $this->resources . '.show_settings   ', compact(
            'data',
            'resource',
            'payment_mode'
        ));
    }

    public function edit($id)
    {
        $countries = DB::table('countries')->select('id', 'name')->get();
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = Student::findOrFail($id);
        $status = FamilyOwnerStatus::all();
        //        $date = User::count();
        //        $students = Student::where('id', '!=', $id)->select('id', 'first_name', 'last_name')->get();
        $payment_mode = Payment_mode::select('code', 'name')->get();
        $currency = Currency::orderBy('id')->get();
        return view('management.views.' . $this->resources . '.edit', compact('status', 'item', 'currency', 'payment_mode', 'countries', 'resource'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'user_name' => 'required|unique:students,user_name,' . $id,
            'email' => 'required|email|unique:teachers,email,' . $id,
            'password' => 'nullable|min:6',
            'phone' => 'required',
            // 'city' => 'required',
            // 'country' => 'required',
            // 'timezone' => 'required',
            'group_id' => 'required',

        ]);

        $item = Student::find($id);
        $inputs = $request->all();

        if ($request->has('password') && !empty($request->password)) {
            passwordsUpdate::updateOrCreate(
                ['user_id'     => $id, 'user_type'     => '1'],
                ['password'          => $inputs['password']]
            );
        }
        $item->update($inputs);

        session()->flash('success', "Updated successfully");
        return redirect()->route($this->resource['route'] . '.show', $id);
    }

    public function add_missing_data(Request $request, $id)
    {
        $request->validate([
            "age"   => 'nullable|numeric',
            "alt_phone" => 'nullable|numeric',
            "gender"    => 'nullable|string',
            "hour_rate" => 'nullable|numeric',
            "total_hour"    => 'nullable|numeric',
            "payment_method"    => 'nullable|numeric',
        ]);

        $item = Student::find($id);
        $inputs = $request->all();


        $item->update($inputs);

        session()->flash('success', "Updated successfully");
        return redirect()->route($this->resource['route'] . '.show', $id);
    }


    public function add_task_data(Request $request, $id)
    {
        // $request->validate([
        //     "title"   => 'required|string',
        //     "description" => 'required|string',
        //     "staff_member_id"    => 'required|exist:users,id',
        // ]);
        $student = Student::find($id);
        $student->tasks()->create([
            'title' => $request->title,
            'description' => $request->description,
            'created_by' => Auth::user()->id,
            'created_for' => $request->staff_member_id,
        ]);

        session()->flash('success', "Updated successfully");
        return redirect()->route($this->resource['route'] . '.show_task_notes', $id);
    }



    public function add_note_data(Request $request, $id)
    {
        // $request->validate([
        //     "title"   => 'required|string',
        //     "description" => 'required|string',
        //     "staff_member_id"    => 'required|exist:users,id',
        // ]);

        $student = Student::find($id);
        $student->notes()->create([
            'to_whom' => $request->to_whom,
            'description' => $request->description,
            'created_by' => Auth::user()->id,
        ]);

        session()->flash('success', "Updated successfully");
        return redirect()->route($this->resource['route'] . '.show_task_notes', $id);
    }

    public function restore($id)
    {
        $student = Student::withTrashed()->find($id)->restore();
        session()->flash('success', "Restore successfully");
        return redirect()->back();
    }

    public function destroy($id)
    {
        $student = Student::withTrashed()->find($id);

        if (is_null($student->deleted_at)) {
            $student->delete();
            FamilyMembers::where('parent_id', $id)->delete();
            $courses = MemberCourse::where('parent_id', $id)->delete();
            $classes = MemberCourseDetails::where('parent_id', $id)->delete();

            session()->flash('success', "Deleted successfully");
        } else {
            $student->forceDelete();
            FamilyMembers::where('parent_id', $id)->forceDelete();
            $courses = MemberCourse::where('parent_id', $id)->forceDelete();
            $classes = MemberCourseDetails::where('parent_id', $id)->forceDelete();

            session()->flash('success', "Force delete successfully");
        }
        return redirect()->back();
    }

    public function category()
    {
        return view('management.views.students.category');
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
                "status"    => '1',
                "msg"       => $de
            ]);
    }
}
