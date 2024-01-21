<?php

namespace App\Http\Controllers\Management;

use Validator;
use Carbon\Carbon;
use App\Models\City;
use App\Models\Task;
use App\Models\User;
use App\Models\State;
use App\Models\Trial;
use App\Models\Country;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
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
use App\Models\GroupSessions;
use App\Exports\FamiliesExport;
use App\Models\passwordsUpdate;
use App\Models\FamilyOwnerStatus;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
use Google\Service\Dfareporting\Resource\Countries;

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
        $payment_mode = Payment_mode::select('id', 'name')->get();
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
        $payment_mode = Payment_mode::select('id', 'name')->get();
        $currency = Currency::orderBy('id')->get();
        return view('management.views.' . $this->resources . '.formnewregester', compact(
            'status',
            'item',
            'currency',
            'payment_mode',
            'countries',
            'resource'
        ));
    }

    public function getCityTimezone(Request $request)
    {
        $state = State::where('country_id', $request->id)->get();
        $timezone = Timezone::where('country_id', $request->id)->get();
        $newState = '';
        $newZone = '<option disabled selected>Choose timezone</option>';
        // $newZone='';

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
            'group_id' => 'nullable',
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
        $payment_mode = Payment_mode::select('id', 'name')->get();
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
        $payment_mode = Payment_mode::select('id', 'name')->get();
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
        $payment_mode = Payment_mode::select('id', 'name')->get();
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
        $payment_mode = Payment_mode::select('id', 'name')->get();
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
        $payment_mode = Payment_mode::select('id', 'name')->get();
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
        $payment_mode = Payment_mode::select('id', 'name')->get();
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
            'group_id' => 'nullable',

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
            FamilyMembers::withTrashed()->where('parent_id', $id)->forceDelete();
            $courses = MemberCourse::withTrashed()->where('parent_id', $id)->forceDelete();
            $classes = MemberCourseDetails::withTrashed()->where('parent_id', $id)->forceDelete();

            session()->flash('success', "Force delete successfully");
        }
        return redirect()->back();
    }

    public function category()
    {
        return view('management.views.students.category');
    }

    public function export_transaction()
    {
        return Excel::download(new FamiliesExport(), 'Families.xlsx');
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


    public function editTimeZoneParent($id)
    {
        $resource = $this->resource;
        $data = Student::FindOrFail($id);
        $countries  = Country::select('id', 'name')->get();
        return view('management.views.students.show_timezone', compact('resource', 'data', 'countries'));
    }

    public function updateTimeZoneParent(Request $request, $id)
    {
        try {

            $system_tz = system_tz();

            $updated_country = $request->country;
            $updated_city = $request->city;
            $updated_timezone = $request->timezone;
            $updated_timezone_diff = $request->timezone_diff;
            $type = $request->type;

            $now_datetime = Carbon::now()->setTimezone($updated_timezone)->format('Y-m-d');

            switch ($type) {
                case 'parent':
                    $user = Student::findOrFail($id);
                    $sessions = MemberCourseDetails::where('parent_id', $id)
                        ->whereDate('student_date', '>=', $now_datetime)
                        ->get();
                    $sessions = $sessions->merge(GroupSessions::with(['member_course_session' => function ($query) {
                        $query->select('id');
                    }])->where('parent_id', $id)->whereDate('student_date', '>=', $now_datetime)->get());
                    break;
                case 'teacher':
                    $user = Teacher::findOrFail($id);
                    $sessions = MemberCourseDetails::where('teacher_id', $id)
                        ->whereDate('teacher_date', '>=', $now_datetime)
                        ->get();
                    $sessions = $sessions->merge(GroupSessions::with(['member_course_session' => function ($query) {
                        $query->select('id');
                    }])->where('teacher_id', $id)->whereDate('teacher_date', '>=', $now_datetime)->get());
                    break;
                case 'admin':
                    $sessions = MemberCourseDetails::whereDate('admin_date', '>=', $now_datetime)
                        ->get();
                    $sessions = $sessions->merge(GroupSessions::with(['member_course_session' => function ($query) {
                        $query->select('id');
                    }])->whereDate('admin_date', '>=', $now_datetime)->get());
                default:
                    break;
            }

            DB::beginTransaction();

            if ($type == 'parent' || $type == 'teacher') {
                $user->update([
                    'country' => $updated_country,
                    'city' => $updated_city,
                    'timezone' => $updated_timezone,
                    'timezone_diff' => $updated_timezone_diff,
                ]);
            }

            foreach ($sessions as $session) {

                if ($type == 'parent') {
                    $session_datetime = $session->student_date . " " . $session->student_time;
                } else if ($type == 'teacher') {
                    $session_datetime = $session->teacher_date . " " . $session->teacher_time;
                } else {
                    $session_datetime = $session->admin_date . " " . $session->admin_time;
                }

                if (is_null($session->group_id)) {
                    $newTeacherTimeDate = convertTimeZone($session_datetime, $updated_timezone, teacher_tz($session->teacher_id));
                } else {
                    $group_session = MemberCourseDetails::find($session->member_course_session->id);
                    $newTeacherTimeDate = convertTimeZone($session_datetime, $updated_timezone, teacher_tz($group_session->teacher_id));
                }
                $newAdminTimeDate = convertTimeZone($session_datetime, $updated_timezone, $system_tz);

                if (!checkAvailablitiyTeacher($session->teacher_id, $newTeacherTimeDate, $session->duration)[0]) {
                    DB::rollback();
                    return redirect()->back()->withError('A Teacher (or more) is not available in the converted timezone');
                }

                if ($type == 'parent') {
                    if (is_null($session->teacher_id)) {
                        $updated_data = [
                            'admin_date' => date('Y-m-d', strtotime($newAdminTimeDate)),
                            'admin_time' =>  date('H:i', strtotime($newAdminTimeDate)),
                        ];
                    } else {
                        $updated_data = [
                            'admin_date' => date('Y-m-d', strtotime($newAdminTimeDate)),
                            'admin_time' =>  date('H:i', strtotime($newAdminTimeDate)),
                            'teacher_date' => date('Y-m-d', strtotime($newTeacherTimeDate)),
                            'teacher_time' => date('H:i', strtotime($newTeacherTimeDate)),
                        ];
                    }
                } else if ($type == 'teacher') {
                    $updated_data = [
                        'teacher_date' => date('Y-m-d', strtotime($newTeacherTimeDate)),
                        'teacher_time' => date('H:i', strtotime($newTeacherTimeDate)),
                    ];
                } else {
                    $updated_data = [
                        'admin_date' => date('Y-m-d', strtotime($newAdminTimeDate)),
                        'admin_time' =>  date('H:i', strtotime($newAdminTimeDate)),
                    ];
                }

                if (is_null($session->group_id)) {
                    MemberCourseDetails::find($session->id)->update($updated_data);
                } else {
                    $group_session->update($updated_data);
                }
            }

            DB::commit();
            return redirect()->route('management.editTimeZoneParent', $id)->with('success', 'Information updated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('management.editTimeZoneParent', $id)->with('danger', 'An error occurred while updating the information.');
            // return redirect()->route('management.editTimeZoneParent', $id)->with('danger', "$e");
        }
    }
}
