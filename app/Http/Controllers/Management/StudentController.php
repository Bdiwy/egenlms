<?php

namespace App\Http\Controllers\Management;

use App\Models\OTP;
use App\Models\WhatsappReviews;
use App\Rules\UserExists;
use Exception;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Student;
use Carbon\CarbonTimeZone;

use Carbon\Carbon;
use App\Models\City;
use App\Models\Task;
use App\Models\User;
use App\Models\State;
use App\Models\Trial;
use App\Models\Country;
use App\Models\Invoice;
use App\Models\Teacher;
use App\Models\Currency;
use App\Models\Timezone;
use Carbon\CarbonPeriod;
use App\Models\NewRequest;
use App\Models\Stopstudent;
use App\Models\MemberCourse;

use App\Models\Payment_mode;
use App\Models\FamilyMembers;
use App\Models\GroupSessions;
use App\Exports\FamiliesExport;
use App\Models\passwordsUpdate;
use App\Models\FamilyOwnerStatus;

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
        $data['Active'] = Student::where('status', 'Active')->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->paginate(50);
        $resource = $this->resource;
        $titleOfTable = "Active Families";
        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }
    public function search_teacher()
    {

        return view('management.views.students.search_teacher');
    }
    public function oneScope($id)
    {

        if ($id == 'SoftDelete') {
            $data['Active'] = Student::onlyTrashed()->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->paginate(50);
            $titleOfTable = "Deleted Families";
        } else {
            $titleOfTable = $id . " Families";
            $data['Active'] = Student::where('status', $id)->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->paginate(50);
        }
        $resource = $this->resource;
        return view('management.views.' . $this->resources . '.index', compact('data', 'titleOfTable', 'resource'));
    }
    public function FilterbyHourse(Request $request, $name)
    {
        $count = $request->sons;
        $Hour = $request->hours;
        $data_son = Student::with('familyMembers')->where('status', 'Active')->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->get();
        $familyMembersCounts = [];
        foreach ($data_son as $value) {
            $familyMembersCounts[] = $value->familyMembers->count();
        }
        $familyMembersCounts = array_unique($familyMembersCounts);
        $comparison = $request->comparison;
        $number = $request->number;
        switch ($comparison) {
            case 'lessThan':
                $operator = '<';
                break;
            case 'greaterThan':
                $operator = '>';
                break;
            case 'equalTo':
                $operator = '=';
                break;
            default:
                // Default to '=' operator if comparison is not provided or invalid
                $operator = '=';
        }
        $comparison_son = $request->comparison_son;
        $number_son = $request->number_son;
        switch ($comparison_son) {
            case 'lessThan':
                $operators = '<';
                break;
            case 'greaterThan':
                $operators = '>';
                break;
            case 'equalTo':
                $operators = '==';
                break;
            default:
                $operators = '==';
        }

        $code = $request->country;
        if ($name == 'Hourse') {
            if (!is_null($Hour) && $Hour != "all") {
                $data['Active'] = Student::where('status', 'Active')->where('hour_rate', $Hour)->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->paginate(50);
            } elseif ($Hour == "all" || is_null($Hour)) {
                $data['Active'] = Student::where('status', 'Active')->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->paginate(50);
            }
            if (!is_null($comparison) && !is_null($number)) {
                $data['Active'] = Student::where('status', 'Active')->where('hour_rate', "$operator", "$number")->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->paginate(50);
            }
            $titleOfTable = "Hourse Families";
        } elseif ($name == 'Country') {
            if (!is_null($code) && $code != "all") {
                $data['Active'] = Student::where('status', 'Active')->where('country', $code)->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->distinct()->paginate(50);
            } else {
                $data['Active'] = Student::where('status', 'Active')->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->paginate(50);
            }
            $titleOfTable = "Country Families";
        } elseif ($name == 'Sons') {
            $data['Active'] = [];
            if (!is_null($count) && $count != "all") {
                $dat = Student::with('familyMembers')->where('status', 'Active')->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->get();
                foreach ($dat as $datum) {
                    if ($datum->familyMembers->count() == $count) {
                        $data['Active'][] = $datum;
                    }
                }
                $collection = collect($data['Active']);
                $perPage = 50;
                $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage();
                $pagedData = $collection->slice(($currentPage - 1) * $perPage, $perPage)->all();
                $data['Active'] = new \Illuminate\Pagination\LengthAwarePaginator($pagedData, count($collection), $perPage);
            }

            if (!is_null($comparison_son) && !is_null($number_son)) {
                $dat = Student::with('familyMembers')->where('status', 'Active')->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->get();
                foreach ($dat as $datum) {
                    // Perform the comparison using the provided operator and number
                    if ($operators == '==') {
                        if ($datum->familyMembers->count() == $number_son) {
                            $data['Active'][] = $datum;
                        }
                    } elseif ($operators == '>') {
                        if ($datum->familyMembers->count() > $number_son) {
                            $data['Active'][] = $datum;
                        }
                    } elseif ($operators == '<') {
                        if ($datum->familyMembers->count() < $number_son) {
                            $data['Active'][] = $datum;
                        }
                    }
                }
                // Convert the result into a collection
                $collection = collect($data['Active']);

                // Paginate the collection
                $perPage = 50;
                $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage();
                $pagedData = $collection->slice(($currentPage - 1) * $perPage, $perPage)->all();
                $data['Active'] = new \Illuminate\Pagination\LengthAwarePaginator($pagedData, count($collection), $perPage);
            } else {
                // If comparison_son or number_son is null, paginate all active students
                $data['Active'] = Student::where('status', 'Active')->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->paginate(50);
            }
            $titleOfTable = "Sons Families";
        } else {
            $titleOfTable = "All Families";
            $data['Active'] = Student::orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->orderBy('id')->paginate(50);
        }
        $datas['Active'] = Student::select('students.*')
            ->join(DB::raw('(SELECT MIN(id) as id FROM students WHERE status = "Active" GROUP BY country) as grouped'), 'students.id', '=', 'grouped.id')
            ->where('students.status', 'Active')
            ->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')
            ->orderBy('students.id')
            ->paginate(50);
        $datase['Active'] = Student::select('students.*')
            ->join(DB::raw('(SELECT MIN(id) as id FROM students WHERE status = "Active" GROUP BY hour_rate) as grouped'), 'students.id', '=', 'grouped.id')
            ->where('students.status', 'Active')
            ->orderBy('first_name', 'asc')->orderBy('last_name', 'asc')
            ->orderBy('students.id')
            ->paginate(50);

        $resource = $this->resource;
        return view('management.views.' . $this->resources . '.filterby', compact('data', 'familyMembersCounts', 'datase', 'count', 'Hour', 'name', 'datas', 'code', 'titleOfTable', 'resource'));
    }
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
            "status" => '1',
            "msg" => [$newState, $newZone]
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

    public function combiendInvoice($user_id)
    {
        // $parent_id= $user_id;
        $UserInfo = Student::find($user_id);
        // $UserInfo = FamilyMembers::findOrFail($student_id);
        $data['UserInfo'] = $UserInfo;
        $data['Date'] = Carbon::now()->format('Y-m-d');
        $data['MemberCourses'] = $UserInfo->member_course;
        $data['TotalAmount'] = $UserInfo->member_course()->get()->sum('price');
        $data['Currency'] = $UserInfo->currency;
        // $data['UserCourses'] = $UserInfo->courses()->where('status',1)->get();
        $resource = $this->resource;
        $resource['action'] = 'combiendInvoice';
        return view('management.views.invoice.combined', compact('data', 'resource'));
    }

    // combiendInvoice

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
        $data['Currency'] = $UserInfo->currency;
        // $data['UserCourses'] = $UserInfo->courses()->where('status',1)->get();
        $resource = $this->resource;
        $resource['action'] = 'detailedInvoice';
        return view('management.views.invoice.detailed', compact('data', 'resource'));
    }


    // detailedInvoice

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


    // suspend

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
            $this->sendFamilyStatusByAllMethods($parent_id, status: 'Suspended', flag: 1);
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

                    $this->sendCourseUpdateByAllMethods($courseObject->id, $courseObject->satatus, courseupdate: "courseupdates_student", reciever: 0);
                    $this->sendCourseUpdateByAllMethods($courseObject->id, $courseObject->satatus, courseupdate: "course_updates", reciever: 1);
                }

                if (is_null($request->date)) {
                    $return_date = null;
                } else {
                    $return_date = Carbon::parse($request->date, parent_tz($parent_id))->setTimezone(system_tz());
                }

                Stopstudent::create([
                    'parent_id' => $parent_id,
                    'student_id' => $student->id,
                    'user_id' => Auth::user()->id,
                    'courses_status' => $course_status,
                    'returned_at' => $return_date,
                    'note' => $request->note,
                ]);
            }
            DB::commit();
            session()->flash('success', "Stop successfully");
            return redirect()->back();
        } catch (Exception $e) {
            DB::rollBack();
            // session()->flash('danger', "Error, try again");
            session()->flash('danger', "$e");
            return redirect()->back();
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'first_name_ar' => 'nullable',
            'l_name_ar' => 'nullable',
            'user_name' => 'required|unique:students,user_name,' . $id,
            'email' => 'required|unique:teachers',
            'password' => 'nullable|min:6',
            'phone' => 'required',
            'status' => 'required',
            // 'country' => 'required',
            // 'timezone' => 'required',
            'payment_method' => 'required',
            'group_name' => 'nullable',
            'fees' => 'required|numeric|min:0'
        ]);
        if ($request->course_type == 0 && is_null($request->invoice_day)) {
            session()->flash("danger","invoice day is required");
            return redirect()->back()->withInput();
        }
        try {

            $item = Student::find($id);
            $email = $request['email'];
            $emailArray = json_decode($email, true);
            $firstEmail = array_shift($emailArray);
            $emailrequest = $firstEmail['value']; /// 1
            $otherEmails = $emailArray;
            $other = [];
            foreach ($otherEmails as $otherEmail) {
                $other[] = $otherEmail['value'];
            }
            $else = implode(',', $other); ////// 2

            //////////////////////////// phone .///////////////////////
            $phone = $request['phone'];
            $phoneArray = json_decode($phone, true);
            $firstPhone = array_shift($phoneArray);
            $phonerequest = $firstPhone['value']; /// 1
            $otherphons = $phoneArray;

            $otherphone = [];
            foreach ($otherphons as $otherphon) {
                $otherphone[] = $otherphon['value'];
            }
            $elsephone = implode(',', $otherphone); ////// 2
            $inputs = $request->all();

            if ($inputs['course_type'] != "0") {
                $inputs['invoice_day'] = null;
            }

            if ($request->has('password') && !empty($request->password)) {
                passwordsUpdate::updateOrCreate(
                    ['user_id' => $id, 'user_type' => '1'],
                    ['password' => $request->password]
                );
            }

            if ($this->isWhatsappAvailable()) {
                if ($request->group_name != $item->group_name || $request->phone != $item->phone) {
                    if (!is_null($inputs['group_name'] && !is_null($request->phone))) {
                        $groupID = $this->getGroupId($inputs['group_name'], json_decode($request->phone)[0]->value);
                        $inputs['group_id'] = $groupID;
                        $inputs['group_name'] = $request->group_name;
                    } else {
                        $inputs['group_id'] = null;
                        $inputs['group_name'] = null;
                    }
                }
            } else {
                $review_inputs = [
                    "user_id" => $item->id,
                    "user_type" => 0,
                ];
                WhatsappReviews::updateOrCreate($review_inputs, $review_inputs);
            }

            $inputs['email'] = $emailrequest;
            $inputs['emails'] = $else;
            $inputs['phone'] = $phonerequest;
            $inputs['alt_phone'] = $elsephone;
            $item->update($inputs);
            $familystatus = FamilyMembers::where('parent_id', $id)->get();
            foreach ($familystatus as $familystatu) {
                $familystatu->update(['status' => $request->status]);
            }

            DB::commit();
            session()->flash('success', "Updated successfully");
            return redirect()->route($this->resource['route'] . '.show', $id);
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('Error', $e->getMessage());
            return back();
        }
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

    public function store(Request $request)
    {


        $validated = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'first_name_ar' => 'nullable',
            'l_name_ar' => 'nullable',
            'user_name' => 'required|unique:students|unique:teachers',
            'email.*.value' => 'required|email',
            'password' => 'min:6',
            'phone' => 'required|unique:students|unique:users|unique:teachers',
            'city' => 'required',
            'country' => 'required',
            'timezone' => 'required',
            'status' => 'required',
            'group_name' => 'nullable',
            'course_type' => 'required',
            'payment_method' => 'required',
            'hour_rate' => 'required|numeric',
            'total_hour' => 'required|numeric',
            'fees' => 'required|min:0',
        ]);

        try {
            if ($request->course_type == 0 && is_null($request->invoice_day)) {
                session()->flash("danger", "Invoice day is required");
                return redirect()->back()->withInput();
            }
            // Process emails
            $email = $request->input('email');
            $emailArray = json_decode($email, true);
            $firstEmail = array_shift($emailArray);
            $emailrequest = $firstEmail['value']; // 1
            $otherEmails = $emailArray;
            $other = [];
            foreach ($otherEmails as $otherEmail) {
                $other[] = $otherEmail['value'];
            }
            $else = implode(',', $other); // 2


            // Check if the primary email exists in any of the tables
            $primaryExists = DB::table('users')->where('email', $emailrequest)->exists() ||
                DB::table('students')->where('email', $emailrequest)->exists() ||
                DB::table('teachers')->where('email', $emailrequest)->exists();

            if ($primaryExists) {
                session()->flash('danger', 'This email already exists: ' . $emailrequest);
                return redirect()->back()->withInput();
            }

            // Check if any of the other emails exist in any of the tables
            $othersExist = DB::table('users')->whereIn('email', $otherEmails)->exists() ||
                DB::table('students')->whereIn('email', $otherEmails)->exists() ||
                DB::table('teachers')->whereIn('email', $otherEmails)->exists();

            if ($othersExist) {
                session()->flash('danger', 'One of the provided emails already exists.');
                return redirect()->back()->withInput();
            }
            // Process phones
            $phone = $request['phone'];
            $phoneArray = json_decode($phone, true);
            $firstPhone = array_shift($phoneArray);
            $phonerequest = $firstPhone['value']; // 1
            $otherphons = $phoneArray;
            $otherphone = [];
            foreach ($otherphons as $otherphon) {
                $otherphone[] = $otherphon['value'];
            }
            $elsephone = implode(',', $otherphone); // 2
            $primaryPhone = DB::table('users')->where('phone', $phonerequest)->exists() ||
                DB::table('students')->where('phone', $phonerequest)->exists() ||
                DB::table('teachers')->where('phone', $phonerequest)->exists();

            if ($primaryPhone) {
                session()->flash('danger', 'This phone already exists: ' . $phonerequest);
                return redirect()->back()->withInput();
            }

            // Check if any of the other phone exist in any of the tables
            $othersPhone = DB::table('users')->whereIn('phone', $otherphons)->exists() ||
                DB::table('students')->whereIn('phone', $otherphons)->exists() ||
                DB::table('teachers')->whereIn('phone', $otherphons)->exists();

            if ($othersPhone) {
                session()->flash('danger', 'One of the provided phone already exists.');
                return redirect()->back()->withInput();
            }
            // Prepare inputs
            $inputs = $request->except('timezone_diff');
            $inputs['image'] = "https://ui-avatars.com/api/?name=" . $request->first_name . "+" . $request->last_name . "&background=random&rounded=true&bold=true&uppercase=true";
            $newTz = new CarbonTimeZone($request->timezone);
            $selectTz = $newTz->toOffsetName();
            $inputs['timezone_diff'] = $selectTz;
            $inputs['first_name_ar'] = $request->first_name_ar;
            $inputs['l_name_ar'] = $request->l_name_ar;
            $inputs['email'] = $emailrequest;
            $inputs['emails'] = $else;
            $inputs['phone'] = $phonerequest;
            $inputs['alt_phone'] = $elsephone;

            // Create new student
            $newUser = Student::create($inputs);

            // Default notification settings
            $notifications_default_arr = [
                "invoice_by_whatsapp" => 1,
                "class_reminders_by_whatsapp" => 1,
                "class_updates_by_whatsapp" => 1,
                "course_updates_by_whatsapp" => 1,
                "certificate_by_whatsapp" => 1,
                "family_status_by_whatsapp" => 1
            ];

            foreach ($notifications_default_arr as $key => $item) {
                $newUser->user_notification_settings()->updateOrCreate(['key' => $key, 'value' => $item]);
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
                $newUser->update($data);
            } else {
                $review_inputs = [
                    "user_id" => $newUser->id,
                    "user_type" => 0,
                ];
                WhatsappReviews::create($review_inputs);
            }
            $this->sendFamilyStatusByAllMethods($newUser->id, $newUser->status, flag: 0);
            passwordsUpdate::updateOrCreate(
                [
                    'user_id' => $newUser->id,
                    'user_type' => '1'
                ],
                ['password' => $request->password]
            );

            DB::commit();
            session()->flash('success', 'New Family added');
            return redirect()->route($this->resource['route'] . '.show', $newUser->id);
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('Error', $e->getMessage());
            return back();
        }
    }
    public function send_report_again($id)
    {

        $this->sendClassUpdateByAllMethods($id, "5");
        return redirect()->back();
    }


    public function activate($id)
    {
        $data = Student::findOrFail($id);
        $data->update(['status' => 'Active']);
        $this->sendFamilyStatusByAllMethods($id, status: 'Active', flag: 1);
        Stopstudent::where('parent_id', $id)->update(['status' => false]);
        return redirect()->back();
    }

    public function deactivate($id)
    {
        $data = Student::findOrFail($id);
        $data->update(['status' => 'Deactive']);
        $this->sendFamilyStatusByAllMethods($id, status: 'Deactive', flag: 1);
        return redirect()->back();
    }

    public function show($id)
    {
        $data = Student::withTrashed()->with('familyMembers')->find($id);
        $total_hours = 0;
        if ($data->course_type == 2) {
            $total_hours = $data->member_course()->whereIn('status', [0, 1, 2])->sum('total_hours');
        }
        $resource = $this->resource;
        $payment_mode = Payment_mode::select('id', 'name')->get();
        $resource['action'] = 'Show';
        //    $children = FamilyMembers::where('parent_id', $id)->get();
        $timeline = Activity::where([['subject_id', $id], ['log_name', 'Parent']])->orderBy('id', 'DESC')->paginate(150);


        return view('management.views.' . $this->resources . '.show', compact('data', 'timeline', 'resource', 'payment_mode', 'total_hours'));
    }

    public function show_billing($id)
    {
        $UserData = Student::where('id', $id)->first();
        $resource = $this->resource;
        $payment_mode = Payment_mode::select('id', 'name')->get();
        $resource['action'] = 'Show';

        $total_hours = 0;
        if ($UserData->course_type == 2) {
            $total_hours = $UserData->member_course()->whereIn('status', [0, 1, 2])->sum('total_hours');
        }

        //  --- << Code below is from Fareed >> ---
        // $total_invoice = DB::table('invoices')->where('parent_id', $id)->get();
        $total_invoice = Invoice::with('manual_invoices')->where([['parent_id', $id], ['belong_to', null]])->get();
        $deleted_invoices = Invoice::with('manual_invoices')->onlyTrashed()->where('parent_id', $id)->get();

        $data = $UserData;

        return view('management.views.' . $this->resources . '.billing_show', compact(
            'data',
            'payment_mode',
            'resource',
            'total_invoice',
            'deleted_invoices',
            'total_hours'
        ));
    }

    public function show_task_notes($id)
    {
        $UserData = Student::with('familyMembers')->where('id', $id)->first();
        $resource = $this->resource;
        $payment_mode = Payment_mode::select('id', 'name')->get();
        $staff_members = User::select('id', 'name')->get();
        $tasks = $UserData->tasks();
        $notes = $UserData->notes();
        $resource['action'] = 'Show';

        $total_hours = 0;
        if ($UserData->course_type == 2) {
            $total_hours = $UserData->member_course()->whereIn('status', [0, 1, 2])->sum('total_hours');
        }

        $data = $UserData;


        return view('management.views.' . $this->resources . '.show_task_notes', compact(
            'data',
            'resource',
            'payment_mode',
            'staff_members',
            'tasks',
            'notes',
            'total_hours'
        ));
    }

    public function show_notifications($id)
    {
        $UserData = Student::with('familyMembers')->where('id', $id)->first();
        $resource = $this->resource;
        $payment_mode = Payment_mode::select('id', 'name')->get();
        $resource['action'] = 'Show';

        $total_hours = 0;
        if ($UserData->course_type == 2) {
            $total_hours = $UserData->member_course()->whereIn('status', [0, 1, 2])->sum('total_hours');
        }

        $data = $UserData;


        return view('management.views.' . $this->resources . '.show_notifications', compact(
            'data',
            'resource',
            'payment_mode',
            'total_hours'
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
        session()->flash('success', 'Notification settings updated successfully');
        return redirect()->back();
    }

    public function show_settings($id)
    {
        $UserData = Student::with('familyMembers')->where('id', $id)->first();

        $resource = $this->resource;
        $payment_mode = Payment_mode::select('id', 'name')->get();
        $resource['action'] = 'Show';

        $total_hours = 0;
        if ($UserData->course_type == 2) {
            $total_hours = $UserData->member_course()->whereIn('status', [0, 1, 2])->sum('total_hours');
        }

        $data = $UserData;


        return view('management.views.' . $this->resources . '.show_settings   ', compact(
            'data',
            'resource',
            'payment_mode',
            'total_hours'
        ));
    }

    public function edit($id)
    {
        $countries = DB::table('countries')->select('id', 'name')->get();
        $resource = $this->resource;
        $resource['action'] = 'Edit';
        $item = Student::findOrFail($id);
        if ($item->status == "Active") {
            $status = FamilyOwnerStatus::where('name', "Trial")->get();
        } else if ($item->status == "Trial") {
            $status = FamilyOwnerStatus::where('name', "Active")->get();
        } else {
            $status = null;
        }
        //        $date = User::count();
        //        $students = Student::where('id', '!=', $id)->select('id', 'first_name', 'last_name')->get();
        $payment_mode = Payment_mode::select('id', 'name')->get();
        $currency = Currency::orderBy('id')->get();
        return view('management.views.' . $this->resources . '.edit', compact('status', 'item', 'currency', 'payment_mode', 'countries', 'resource'));
    }

    public function login_as_student(Request $request)
    {
        $student = Student::find($request->id);

        if (is_null($student)) {
            return response()->json([
                "message" => "User Not Found",
                "status" => 0
            ]);
        }

        // Perform the login logic here
        Auth::guard("student")->login($student);

        return response()->json([
            "status" => 1,
            "redirect_url" => route('student.home')
        ]);
    }

    public function add_missing_data(Request $request, $id)
    {
        $request->validate([
            "age" => 'nullable|numeric',
            "alt_phone" => 'nullable|numeric',
            "gender" => 'nullable|string',
            "hour_rate" => 'nullable|numeric',
            "total_hour" => 'nullable|numeric',
            "payment_method" => 'nullable|numeric',
        ]);

        $item = Student::find($id);
        $inputs = $request->all();


        $item->update($inputs);

        session()->flash('success', "Updated successfully");
        return redirect()->route($this->resource['route'] . '.show', $id);
    }

    public function returning(Request $request)
    {
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $returning = $this->getReturningStundents($from_date, $to_date)->with(['parent' => fn ($query) => $query->select('id', 'first_name', 'last_name'), 'student' => fn ($query) => $query->select('id', 'name')])->get();
        return view('management.views.' . $this->resources . '.returning', compact('returning'));
    }

    public function update_returning(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
            'returned_at' => 'required|date',
            'note' => 'nullable',
        ]);
        Stopstudent::findOrFail($request->id)->update($request->except('id'));
        session()->flash('success', 'Updated Successfully');
        return redirect()->back();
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

    public function delete_note(Request $request, $id, $note_id)
    {
        $student = Student::find($id);
        $student->notes()->where('id', $note_id)->first()->forceDelete();

        session()->flash('success', "Deleted Successfully");
        return redirect()->route($this->resource['route'] . '.show_task_notes', $id);
    }

    public function edit_note(Request $request, $id, $note_id)
    {
        //        return $request;
        $request->validate([
            "to_whom"   => 'required',
            "description" => 'required|string',
        ]);

        $student = Student::find($id);
        $student->notes()->where('id', $note_id)->update([
            'to_whom' => $request->to_whom,
            'description' => $request->description
        ]);

        session()->flash('success', "Updated successfully");
        return redirect()->route($this->resource['route'] . '.show_task_notes', $id);
    }

    public function restore($id)
    {
        $student = Student::withTrashed()->find($id)->restore();
        session()->flash('success', "Restored successfully");
        return redirect()->back();
    }

    public function destroy($id)
    {
        $student = Student::withTrashed()->find($id);
        try {
            DB::beginTransaction();
            if (is_null($student->deleted_at)) {
                $student->delete();
                FamilyMembers::where('parent_id', $id)->delete();
                $courses = MemberCourse::where('parent_id', $id)->delete();
                $classes = MemberCourseDetails::where('parent_id', $id)->delete();
                session()->flash('success', "Deleted successfully");
            } else {

                OTP::where([['user_id', $student->id], ['user_type', '1']])->forceDelete();
                $parentdelete = Stopstudent::where('parent_id', $id)->forceDelete();

                FamilyMembers::withTrashed()->where('parent_id', $id)->forceDelete();
                $courses = MemberCourse::withTrashed()->where('parent_id', $id)->forceDelete();
                $classes = MemberCourseDetails::withTrashed()->where('parent_id', $id)->forceDelete();
                $student->forceDelete();
                session()->flash('success', "Force delete successfully");
            }
            DB::commit();

            return redirect()->back();
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('error', "An error occurred: " . $e->getMessage());
            return redirect()->back();
        }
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
            "status" => '1',
            "msg" => $de
        ]);
    }

    public function getParentHourRate(Request $request)
    {
        return response()->json([
            "hour_rate" => Student::select('hour_rate')->find($request->parent_id)->hour_rate ?? 0,
        ]);
    }
    public function editLanguageNotify(Request $request, $id)
    {
        $request->validate([
            'id' => 'required|numeric',
            'lang' => 'required',
        ]);
        $data = Student::FindOrFail($id);
        $data->update(['lang' => $request->lang]);
        return redirect()->back();
    }
    public function editTimeZoneParent($id)
    {
        $resource = $this->resource;
        $data = Student::FindOrFail($id);
        $countries = Country::select('id', 'name')->get();
        $payment_mode = Payment_mode::select('id', 'name')->get();

        $total_hours = 0;
        if ($data->course_type == 2) {
            $total_hours = $data->member_course()->whereIn('status', [0, 1, 2])->sum('total_hours');
        }

        return view('management.views.students.show_timezone', compact('resource', 'data', 'countries', 'payment_mode', 'total_hours'));
    }

    public function updateTimeZoneParent(Request $request, $id)
    {
        try {
            return $this->updateTimezone($id, $request->country, $request->city, $request->timezone, $request->timezone_diff, 'parent');
        } catch (Exception $e) {
            DB::rollback();
            // return redirect()->route('management.editTimeZoneParent', $id)->with('danger', 'An error occurred while updating the information.');
            return redirect()->route('management.editTimeZoneParent', $id)->with('danger', "$e");
        }
    }
}
