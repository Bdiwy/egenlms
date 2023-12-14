<?php

namespace App\Http\Controllers\Management;

use DateTime;
use Validator;
use Carbon\Carbon;
use App\Models\Trial;
use App\Models\Course;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\fmcToken;
use App\Models\Language;
use Carbon\CarbonPeriod;
use App\Mail\InvoiceEmail;
use App\Models\Stopstudent;
use App\Models\UserNotifay;
use App\Models\UserSetting;

use Illuminate\Support\Str;

use App\Models\MemberCourse;
use App\Models\SystemNotify;
use App\Traits\CheckInvoice;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class MemberCourseController extends Controller
{

    use CheckInvoice;


    private $resources = 'member_courses';
    private $resource = [
        'route' => 'management.members.member_courses',
        'view' => "member_courses",
        'icon' => "user-secret",
        'title' => "Families Members Courses",
        'action' => "",
        'header' => "Families Members Courses"
    ];

    public function index($user, $id)
    {
        // return $user ;
        //        return $data = MemberCourse::orderBy('id', 'DESC')->with('parent:first_name,last_name')->paginate(100);
        $data = MemberCourse::where('family_member_id', $id)->orderBy('id', 'DESC')->with(
            ['course' => function ($query) {
                $query->get('name');
            }, 'teacher' => function ($query) {
                $query->get('first_name');
            }, 'family_member' => function ($query) {
                $query->get('name');
            }]
        )->paginate(100);
        $resource = $this->resource;
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'resource'));
    }


    public function indexFamilyMemberCourses()
    {
        // return $user ;
        //        return $data = MemberCourse::orderBy('id', 'DESC')->with('parent:first_name,last_name')->paginate(100);
        $data = MemberCourse::orderBy('id', 'DESC')->with(
            ['course' => function ($query) {
                $query->get('name');
            }, 'teacher' => function ($query) {
                $query->get('first_name');
            }, 'family_member' => function ($query) {
                $query->get('name');
            }]
        )->paginate(100);
        $resource = $this->resource;
        return view('management.views.' . $this->resource['view'] . '.index', compact('data', 'resource'));
    }


    // FamilyMemberCoursesByParent
    public function FamilyMemberCoursesByParent(Request $request)
    {
        if ($request->student_id) {
            $student_id = $request->student_id;
            $currency = Student::whereIn('id', $student_id)->first()->currency;
            $data = MemberCourse::whereIn('parent_id', $student_id)->get();
        } else {
            $data = MemberCourse::all();
            $currency = null;
        }

        foreach ($data as $item) {
            $item->name = $item->course->name . ' ( for student : ' . $item->family_member->name . ' )';
        }
        return response()->json(['currency' => $currency, 'data' => $data]);
    }

    // CalculateFamilyMemberCoursesTotalPrice
    public function CalculateFamilyMemberCoursesTotalPrice(Request $request)
    {
        if ($request->member_courses_id) {
            $member_courses_id = $request->member_courses_id;
            $data = MemberCourse::whereIn('id', $member_courses_id)->get()->sum('price');
        } else {
            $data = 0;
        }
        return response()->json($data);
    }


    public function getCourseSchedule($id)
    {
        $member_course = MemberCourse::find($id);
        // $member_course->schedule ;
        $schedule = json_decode($member_course->schedule);
        // $answers = OrderImportantInfoResource::collection($order->important_questions);
        return  response()->json($schedule);
    }


    public function create(Request $request, $id, $family_member_id)
    {


        $resource = $this->resource;
        $parent_id = $id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($family_member_id);
        $languages = Language::select('id', 'code', 'name', 'name_native')->get();
        $courses = Course::all();
        $teachers = Teacher::where('status', 'Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count = $parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count);
        $hours_average = $parent_total_hours / $parent_family_member_count;
        $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2', '3'])->where('has_invoice','!=','-1')->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {

            $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
        }
        $available_hours_count = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        // return$hours_average;
        return view('management.views.' . $this->resource['view'] . '.create', compact('resource', 'parent_id', 'hours_average', 'parent', 'languages', 'courses', 'teachers', 'item', 'available_hours_count'));
    }


    public function store(Request $request, $id, $student_id)
    {
        $student = FamilyMembers::find($student_id);
        $request->validate([
            'start_date' => 'required|after:yesterday',
            'suggested_total_hours' => 'required|numeric',
            'teacher_id' => 'required|numeric',
            'course_id' => 'required|numeric',
            'schedule' => 'required|array',
            // 'value.*' => 'required',
        ]);
        try {
            DB::beginTransaction();
            $parent = Student::find($id);
            $parent_total_hours = $parent->total_hour; # total parent hours
            $parent_hour_rate = $parent->hour_rate; # total parent hours

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d')); # add one month on date given
            $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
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
                    // return $sched['value'];
                    if (isset($sched['value'])) {
                        if (!$sched['time']) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return back()->withInput();

                            // return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                        }

                        if (!$sched['duration']) {
                            session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                            return back()->withInput();
                            // return back()->withErrors('somting went wrong some duration field on schedual is missing')->withInput();
                        }
                        $contains = str_contains($sched['value'], $arry_of_date['name']);
                        if ($contains == true) {
                            if ($request->suggested_total_hours != null && ($request->suggested_total_hours * 60) > $total_member_course_duration) {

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
                return back()->withInput();
                // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
            }

            $total_member_course_hours = ($total_member_course_duration / 60);

            // validation for total_member_course_hours

            $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2', '3'])->where('has_invoice','!=','-1')->get(); # get another courses in members_course table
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
            $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
            $inputs['serial'] = $serialNumber__course;
            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['family_member_id'] = $student_id;
            $inputs['teacher_id'] = $request['teacher_id'];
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
            // Now, $filteredArray will only contain the items with the "value" key
            $member_course->schedule = $filteredArray;
            $member_course->save();
            // create sessions in member course details
            foreach ($final_schedual as $schedual_item) {

                $date =  date("Y-m-d", strtotime($schedual_item['date']));
                $time =  date("H:i", strtotime($schedual_item['time']));

                $teacher_tz = teacher_tz($inputs['teacher_id']); # get tz from DB
                $parent_tz  = $parent->timezone; # get parent tz from DB
                $system_tz  = system_tz(); # get system tz from DB

                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $schedual_item['duration'];
                $teacher_id = $inputs['teacher_id'];
                $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);


                if ($checkTeacher[0]) {
                    # this is mean no classes found in this date and time according to teacher
                    $classesinputs['parent_id']             = $id;
                    $classesinputs['student_id']            = $student_id;
                    $classesinputs['teacher_id']            = $teacher_id;
                    $classesinputs['user_id']              = Auth::user()->id;
                    $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                    $classesinputs['student_date']          = $student_time;
                    $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                    $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                    $classesinputs['student_time']          = $student_time;
                    $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                    $classesinputs['day']                   = day_code($schedual_item['name']);
                    $classesinputs['duration']              = $duration;
                    $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                    $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                    $classesinputs['class_status']          = 0; # Status of payment (course status)
                    $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id']      = $inputs['course_id'];
                    $classesinputs['member_course_id']      = $member_course->id;
                    MemberCourseDetails::create($classesinputs);
                } else {
                    # this is mean classes found in this date and time according to teacher
                    session()->flash('danger', "$checkTeacher[1]");
                    // return redirect()->route('management.members.show', $student_id)->withInput();
                    return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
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
                $invoice->getway = $parent->payment_method;
                $invoice->parent_id = $parent->id;
                $invoice->member_course_id = ["$member_course->id"];
                $invoice->save();

                $member_course->has_invoice = $invoice->id;
                $member_course->save();
                
                $parentEmail = $parent->email;
                $sendToGroup = $parent->group_id;
$currency = $parent->currency;
                $parentName = $parent->first_name . ' ' . $parent->last_name;
                $persinta = $request->price * ($request->fees / 100);
                $feesR = !is_null($request->fees) ? "*Fees:* ($request->fees %) $persinta $currency\n" : "";
                $additional = !is_null($request->additional) ? "*Additional Fees:* $request->additional $currency\n" :
                "";

            $message = "*Monthly Payment Request*\n\nAssalam Aliakum *$parentName*!\n\n*Invoice Direct Payment
            Link*\n\n*Billing Details:*\n\n*Amount:* $request->price $currency\n$feesR" . "$additional" . "*Total:* " .
            $request->price + $request->fees + $request->additional . " $currency\n*Due Date:* " . date('jS F, Y',
            strtotime($request->due_date)) . "\n\nKindly pay your invoice by clicking on the link below.\n" .
            route('student.pay_invoices', base64_encode($invoice->serial)) . "\n\n" . system_details()->company_name . "
            Support team";

                $emailData = [
                "link" => route('student.pay_invoices', base64_encode($invoice->serial)),
                "parent_name" => $parent->first_name.' '.$parent->last_name,
                "persinta" => $invoice->price * ($invoice->fees / 100),
                "price" => $invoice->price ." ".$currency,
                "feesR" => !is_null($invoice->fees) ? "($invoice->fees %) $persinta $parent->currency\n" : "0",
                "additional" => !is_null($invoice->additional)? "$invoice->additional $parent->currency\n":"0",
                "total" => $invoice->price+$invoice->fees+$invoice->additional. " ".$parent->currency,
                "dueDate" => date('jS F, Y',strtotime($invoice->due_date))
                ];

                $invoicey = SystemNotify::select('invoice', 'appnotifiy')->first();
                if ($invoicey->appnotifiy == '1') {
                // is push notification
                # 1=>student {||} 2=>teacher
                $fcmToken = fmcToken::select('token')->where([['user_id',
                $parent->id],['user_type','1']])->first();
                if (!is_null($fcmToken)) {
                $this->sendNotification("Invoice", "Unpaid Invoice", [$fcmToken->token]);
                }
                UserNotifay::create([
                "user_id" => $parent->id ,
                "user_type" => 1 ,
                "type" => 1,
                "seen" => "0",
                "text" => route('student.pay_invoices', base64_encode($invoice->serial)),
                ]);
                }

                if ($invoicey->invoice == '1') {
                // as parent profile
                $settingsOFUser = UserSetting::where([['user_type', 'App\Models\Student'],['user_id',
                $parent->id]])->get();
                foreach ($settingsOFUser as $userSetting) {
                if ($userSetting->key == 'invoice_by_whatsapp' && $userSetting->value =='1' ) {
                // parent want invoice to whatsapp
                $datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

                if ($datainvoice === '505') {
                session()->flash('danger', 'There is error with send notification on whatsapp <b>Set it off</b> and try
                again');
                return redirect()->back();
                }

                if ($datainvoice === '404') {
                $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
                }
                }

                if ($userSetting->key == 'invoice_by_email' && $userSetting->value == '1') {
                // parent want invoice to email
                Mail:: to($parentEmail)->send(new InvoiceEmail($emailData));

                }
                }

                } elseif ($invoicey->invoice == '2') {
                // system chat
                } elseif ($invoicey->invoice == '3') {
                // whatsapp
                $datainvoice = $this->whatsappSender("send-group-message", "POST", "$sendToGroup", "$message");

                if ($datainvoice === '505') {
                session()->flash('danger', 'There is error with send notification on whatsapp <b>Set it off</b> and try
                again');
                return redirect()->back();
                }

                if ($datainvoice === '404') {
                $this->whatsappSenderManagement("send-group-message", "POST", "$sendToGroup", "$message");
                }
                } elseif ($invoicey->invoice == '4') {
                // email
                Mail::to($parentEmail)->send(new InvoiceEmail($emailData));

                }



            }

            DB::commit();
            session()->flash('success', __('dashboard.created'));
            return redirect()->route('management.members.show', $student_id);
        } catch (\Exception $e) {

            DB::rollBack();
            // session()->flash('danger',$e);
            return $e;
            // session()->flash('danger', "Something is error try again later");
            // return redirect()->route('management.members.show', $student_id)->withInput();
            return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
        }
    }
    public function store_free_course(Request $request, $id, $student_id)
    {
        // return $request;
        $student = FamilyMembers::find($student_id);
        $request->validate([
            'start_date' => 'required|after:yesterday',
            'suggested_total_hours' => 'required|numeric',
            'teacher_id' => 'required|numeric',
            'course_id' => 'required|numeric',
            'schedule' => 'required|array',
            // 'value.*' => 'required',
        ]);
        try {
            DB::beginTransaction();
            $parent = Student::find($id);
            $parent_total_hours = $parent->total_hour; # total parent hours
            $parent_hour_rate = $parent->hour_rate; # total parent hours

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d')); # add one month on date given
            $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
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
                    // return $sched['value'];
                    if (isset($sched['value'])) {
                        if (!$sched['time']) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return redirect()->back()->withInput();
                        }

                        if (!$sched['duration']) {
                            session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                            return redirect()->back()->withInput();
                        }
                        $contains = str_contains($sched['value'], $arry_of_date['name']);
                        if ($contains == true) {
                            if ($request->suggested_total_hours != null && ($request->suggested_total_hours * 60) > $total_member_course_duration) {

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
                return back()->withInput();
                // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
            }

            $total_member_course_hours = ($total_member_course_duration / 60);

            $total_member_course_price = $parent_hour_rate * $total_member_course_hours; # price of course

            $prfix = substr(system_details()->company_name, 0, 2);
            $serialNumber__course = $prfix . random_int(10000, 99999);
            while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                $serialNumber__course = $prfix . random_int(10000, 99999);
            }
            // create member course
            $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
            $inputs['serial'] = $serialNumber__course;
            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['family_member_id'] = $student_id;
            $inputs['teacher_id'] = $request['teacher_id'];
            $inputs['course_id'] = $request['course_id'];
            $inputs['parent_id'] = $parent->id;
            $inputs['status'] = 1;
            $member_course = MemberCourse::create($inputs);

            $originalArray = $request['schedule'];
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            // Now, $filteredArray will only contain the items with the "value" key
            $member_course->schedule = $filteredArray;
            $member_course->has_invoice = '-1';
            $member_course->save();
            // create sessions in member course details
            foreach ($final_schedual as $schedual_item) {

                $date =  date("Y-m-d", strtotime($schedual_item['date']));
                $time =  date("H:i", strtotime($schedual_item['time']));

                $teacher_tz = teacher_tz($inputs['teacher_id']); # get tz from DB
                $parent_tz  = $parent->timezone; # get parent tz from DB
                $system_tz  = system_tz(); # get system tz from DB

                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $schedual_item['duration'];
                $teacher_id = $inputs['teacher_id'];
                $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);


                if ($checkTeacher[0]) {
                    # this is mean no classes found in this date and time according to teacher
                    $classesinputs['parent_id']             = $id;
                    $classesinputs['student_id']            = $student_id;
                    $classesinputs['teacher_id']            = $teacher_id;
                    $classesinputs['user_id']              = Auth::user()->id;
                    $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                    $classesinputs['student_date']          = $student_time;
                    $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                    $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                    $classesinputs['student_time']          = $student_time;
                    $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                    $classesinputs['day']                   = day_code($schedual_item['name']);
                    $classesinputs['duration']              = $duration;
                    $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                    $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                    $classesinputs['class_status']          = 1; # Status of payment (course status)
                    $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id']      = $inputs['course_id'];
                    $classesinputs['member_course_id']      = $member_course->id;
                    MemberCourseDetails::create($classesinputs);
                } else {
                    # this is mean classes found in this date and time according to teacher
                    session()->flash('danger', "$checkTeacher[1]");
                    // return redirect()->route('management.members.show', $student_id)->withInput();
                    return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
                }
            }


            DB::commit();
            session()->flash('success', __('dashboard.created'));
            return redirect()->route('management.members.show', $student_id);
        } catch (\Exception $e) {

            DB::rollBack();
            session()->flash('danger', "Something is error try again later");
            // return redirect()->route('management.members.show', $student_id)->withInput();
            return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
        }
    }


    public function show($user_id, $student_id, $course_member_id)
    {
        $UserInfo = FamilyMembers::findOrFail($student_id);
        $CourseInfo = MemberCourse::findOrFail($course_member_id);
        $data['UserInfo'] = $UserInfo;
        $data['CourseInfo'] = $CourseInfo;
        $data['UserCourseDetails'] = $CourseInfo->member_course_details;
        $resource = $this->resource;
        $resource['action'] = 'Show';
        // return $data['UserInfo']->parent;
        return view('management.views.' . $this->resources . '.show', compact('data', 'resource'));
    }


    public function member_courses($id)
    {
        $UserInfo = MemberCourse::findOrFail($id);
        // $familyMembers = MemberCourse::where( 'parent_id', $UserInfo->parent_id)->get()->except($id);
        $data['UserInfo'] = $UserInfo;
        $resource = $this->resource;
        $resource['action'] = 'Show ';
        // return $data['UserInfo']->parent;
        return view('management.views.' . $this->resources . '.courses', compact('data', 'resource'));
    }

    public function edit($user_id, $student_id, $course_member_id)
    {
        $resource = $this->resource;
        $parent_id = $user_id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($student_id);
        $memberCourse = MemberCourse::findOrFail($course_member_id);
        // $languages = Language::select('id','code','name','name_native')->get();
        $courses = Course::all();
        $teachers = Teacher::where('status', 'Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count = $parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count);
        $hours_average = $parent_total_hours / $parent_family_member_count;
        $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2'])->where('has_invoice','!=','-1')->get();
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
        return view('management.views.' . $this->resource['view'] . '.edit', compact('resource', 'parent_id', 'hours_average', 'parent', 'courses', 'teachers', 'item', 'available_hours_count', 'memberCourse', 'array_of_days'));
    }

    public function activateCourse($user_id, $student_id, $course_member_id)
    {
        $resource = $this->resource;
        $parent_id = $user_id;
        $resource['action'] = 'Create Member Course';
        $item = FamilyMembers::find($student_id);
        $memberCourse = MemberCourse::findOrFail($course_member_id);
        // $languages = Language::select('id','code','name','name_native')->get();
        $courses = Course::all();
        $teachers = Teacher::where('status', 'Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count = $parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count);
        $hours_average = $parent_total_hours / $parent_family_member_count;
        $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2'])->where('has_invoice','!=','-1')->get();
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
        return view('management.views.' . $this->resource['view'] . '.activatecourse', compact('resource', 'parent_id', 'hours_average', 'parent', 'courses', 'teachers', 'item', 'available_hours_count', 'memberCourse', 'array_of_days'));
    }

    public function updateActivatecourse(Request $request, $id, $student_id, $member_course_id)
    {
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
            // MemberCourseDetails::where([['member_course_id', $member_course_id], ['status', '1']])->forceDelete();
            $usedHours = MemberCourseDetails::whereIn('status', ['4', '8'])->where('member_course_id', $member_course_id)->sum('duration');
            $courseHourse = ($request->suggested_total_hours * 60) - $usedHours;
            $parent = Student::find($id);
            $parent_total_hours = $parent->total_hour; # total parent hours
            $parent_hour_rate = $parent->hour_rate; # total parent hours

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d')); # add one month on date given
            $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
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
                    // return $sched['value'];
                    if (isset($sched['value'])) {
                        if (!$sched['time']) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return back()->withInput();

                            // return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                        }

                        if (!$sched['duration']) {
                            session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                            return back()->withInput();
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
                return back()->withInput();
                // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
            }

            // return $total_member_course_hours = ($request->suggested_total_hours  * 60);
            // return $courseHourse/60;
            // return $total_member_course_duration/60;

            $total_member_course_hours = (($total_member_course_duration + $usedHours) / 60);

            // validation for total_member_course_hours

            $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2', '3'])->where('has_invoice','!=','-1')->whereNotIn('id', [$member_course_id])->get(); # get another courses in members_course table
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
            $stopCourses = Stopstudent::where('student_id', $student_id)->get();
            $old__status = '';
            foreach ($stopCourses as $stopcourse) {
                $collection =  collect($stopcourse->courses_status);
                foreach ($collection as $item) {
                    if (array_key_exists($member_course_id, $item)) {
                        $value = $item[$member_course_id];
                        $old__status = $value;
                    }
                }
            }
            // create member course
            $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['teacher_id'] = $request['teacher_id'];
            $inputs['course_id'] = $request['course_id'];
            $inputs['status'] = $old__status;
            $inputs['stop_at'] = null;
            $course_member->update($inputs);

            $originalArray = $request['schedule'];
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            // Now, $filteredArray will only contain the items with the "value" key
            $course_member->schedule = $filteredArray;
            $course_member->save();
            // create sessions in member course details
            foreach ($final_schedual as $schedual_item) {

                $date =  date("Y-m-d", strtotime($schedual_item['date']));
                $time =  date("H:i", strtotime($schedual_item['time']));

                $teacher_tz = teacher_tz($inputs['teacher_id']); # get tz from DB
                $parent_tz  = $parent->timezone; # get parent tz from DB
                $system_tz  = system_tz(); # get system tz from DB

                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $schedual_item['duration'];
                $teacher_id = $inputs['teacher_id'];
                $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);


                if ($checkTeacher[0]) {
                    # this is mean no classes found in this date and time according to teacher
                    $classesinputs['parent_id']             = $id;
                    $classesinputs['student_id']            = $student_id;
                    $classesinputs['teacher_id']            = $teacher_id;
                    $classesinputs['user_id']              = Auth::user()->id;
                    $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                    $classesinputs['student_date']          = $student_time;
                    $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                    $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                    $classesinputs['student_time']          = $student_time;
                    $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                    $classesinputs['day']                   = day_code($schedual_item['name']);
                    $classesinputs['duration']              = $duration;
                    $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                    $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                    $classesinputs['class_status']          = $course_member->status; # Status of payment (course status)
                    $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id']      = $inputs['course_id'];
                    $classesinputs['member_course_id']      = $course_member->id;
                    MemberCourseDetails::create($classesinputs);
                } else {
                    # this is mean classes found in this date and time according to teacher
                    session()->flash('danger', "$checkTeacher[1]");
                    // return redirect()->route('management.members.show', $student_id)->withInput();
                    return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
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
    /*
    public function updateActivatecourse(Request $request, $id, $student_id, $member_course_id)
    {
        try {
            DB::beginTransaction();
            $request->validate([
                'start_date' => 'required',
                'suggested_total_hours' => 'required|numeric',
                'teacher_id' => 'required|numeric',
                'course_id' => 'required|numeric',
                'schedule' => 'required|array',
            ]);
            $member_course = MemberCourse::find($member_course_id);
            $memberCourseSchedule = json_decode($member_course->schedule, true);
            $stopCourses = Stopstudent::where('student_id', $student_id)->get();
            $old__status = '';
            foreach ($stopCourses as $stopcourse) {
                $collection =  collect($stopcourse->courses_status);
                foreach ($collection as $item) {
                    if (array_key_exists($member_course_id, $item)) {
                        $value = $item[$member_course_id];
                        $old__status = $value;
                    }
                }
            }
            foreach ($memberCourseSchedule as $member_course_index => $member_course_schedule) {
                foreach ($request->schedule as $request_index => $request_schedule) {
                    if ($member_course_index == $request_index) {
                        // return $request_index;
                        if (isset($member_course_schedule['value']) && isset($request_schedule['value'])) {
                            // return 'true 1';
                            // there is a value in two cases
                            if (str_contains($member_course_schedule['value'], $request_schedule['value'])) {
                                if ($member_course_schedule['duration'] == $request_schedule['duration']) {
                                    if ($member_course_schedule['time'] == $request_schedule['time']) {
                                    } else {
                                        $this->updateIfChanges($request, $id, $student_id, $member_course_id, $old__status);
                                        // return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                    }
                                } else {
                                    $this->updateIfChanges($request, $id, $student_id, $member_course_id, $old__status);
                                    // return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                }
                            } else {
                                $this->updateIfChanges($request, $id, $student_id, $member_course_id, $old__status);
                                // return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                            }
                        } elseif (!isset($member_course_schedule['value']) && !isset($request_schedule['value'])) {
                            // return 'true 2';
                            // there is now value in two cases

                            if ($member_course_schedule['duration'] == $request_schedule['duration']) {

                                if ($member_course_schedule['time'] == $request_schedule['time']) {
                                } else {
                                    $this->updateIfChanges($request, $id, $student_id, $member_course_id, $old__status);
                                    // return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                }
                            } else {
                                $this->updateIfChanges($request, $id, $student_id, $member_course_id, $old__status);
                                // return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                            }
                        } else {
                            // return 'false 1';
                            $this->updateIfChanges($request, $id, $student_id, $member_course_id, $old__status);
                            // return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                        }
                    } else {
                    }
                }
            }

            // return 'here 1';

            // chech if there is changes

            if ($member_course->total_hours != $request->suggested_total_hours) {
                // true
                // return 'here 1';
                $this->updateIfChanges($request, $id, $student_id, $member_course_id, $old__status);
            } elseif (($member_course->start_date != $request->start_date)) {
                // true
                // return 'here 2';
                $this->updateIfChanges($request, $id, $student_id, $member_course_id, $old__status);
            } else {
                $inputs['family_member_id'] = $student_id;
                $inputs['teacher_id'] = $request['teacher_id'];
                $inputs['course_id'] = $request['course_id'];
                $inputs['parent_id'] = $id;
                $inputs['status'] = $old__status;
            }
            // return redirect()->route('management.members.member_courses.index', [$id, $student_id]);
            $inputs['stop_at'] = null;
            $member_course->update($inputs);
            DB::commit();
            session()->flash('success', "Edit Successfully");
            return redirect()->route('management.members.show', $student_id);
        } catch (\Exception $e) {
            DB::rollBack();
            // session()->flash('danger', $e);
            session()->flash('danger', 'Error, try again');
            return redirect()->route('management.members.show', $student_id);
        }
    }
*/

    public function mark_as_active_unpaid($id)
    {

        $data = MemberCourse::find($id)->update([
            'status' => '2'
        ]);
        if ($data) {
            MemberCourseDetails::where('member_course_id', $id)->update([
                'class_status' => '2'
            ]);
            session()->flash('success', "Updated successfully");
            return redirect()->back();
        }
        session()->flash('danger', "Error");
        return redirect()->back();
    }

    public function mark_as_active($id)
    {

        $data = MemberCourse::find($id)->update([
            'status' => '1'
        ]);
        if ($data) {
            MemberCourseDetails::where('member_course_id', $id)->update([
                'class_status' => '1'
            ]);
            session()->flash('success', "Updated successfully");
            return redirect()->back();
        }
        session()->flash('danger', "Error");
        return redirect()->back();
    }


    public function mark_as_completed($id)
    {

        $data = MemberCourse::find($id)->update([
            'status' => '5'
        ]);
        if ($data) {
            MemberCourseDetails::where('member_course_id', $id)->update([
                'class_status' => '5'
            ]);
            session()->flash('success', "Updated successfully");
            return redirect()->back();
        }
        session()->flash('danger', "Error");
        return redirect()->back();
    }

    // create_new_copy

    public function create_new_copy($user_id, $student_id, $course_member_id)
    {
        $resource = $this->resource;
        $parent_id = $user_id;
        $resource['new_action'] = 'Create New Copy';
        $item = FamilyMembers::find($student_id);
        $memberCourse = MemberCourse::findOrFail($course_member_id);
        $memberCourse->start_date = null;
        $languages = Language::select('id', 'code', 'name', 'name_native')->get();
        $courses = Course::all();
        $teachers = Teacher::where('status', 'Active')->get();
        $parent = Student::find($parent_id);
        $parent_total_hours = $parent->total_hour;
        $parent_family_member_count = $parent->familyMembers;
        $parent_family_member_count = count($parent_family_member_count);
        $hours_average = $parent_total_hours / $parent_family_member_count;
        $parent_member_courses = $parent->member_course()->where('status', 1)->get();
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
        return view('management.views.' . $this->resource['view'] . '.edit', compact('resource', 'parent_id', 'hours_average', 'parent', 'languages', 'courses', 'teachers', 'item', 'available_hours_count', 'memberCourse', 'array_of_days'));
    }

    public function update(Request $request, $id, $student_id, $member_course_id)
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

            $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']); # start date of course getting from user
            $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d')); # add one month on date given
            $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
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
                    // return $sched['value'];
                    if (isset($sched['value'])) {
                        if (!$sched['time']) {
                            session()->flash('danger', 'someting went wrong times field on schedual is missing');
                            return back()->withInput();

                            // return back()->withErrors('somting went wrong some times field on schedual is missing')->withInput();
                        }

                        if (!$sched['duration']) {
                            session()->flash('danger', 'someting went wrong duration field on schedual is missing');
                            return back()->withInput();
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
                return back()->withInput();
                // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
            }

            // return $total_member_course_hours = ($request->suggested_total_hours  * 60);
            // return $courseHourse/60;
            // return $total_member_course_duration/60;

            $total_member_course_hours = (($total_member_course_duration + $usedHours) / 60);

            // validation for total_member_course_hours

            $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2', '3'])->where('has_invoice','!=','-1')->whereNotIn('id', [$member_course_id])->get(); # get another courses in members_course table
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
            // Now, $filteredArray will only contain the items with the "value" key
            $course_member->schedule = $filteredArray;
            $course_member->save();
            // create sessions in member course details
            foreach ($final_schedual as $schedual_item) {

                $date =  date("Y-m-d", strtotime($schedual_item['date']));
                $time =  date("H:i", strtotime($schedual_item['time']));

                $teacher_tz = teacher_tz($inputs['teacher_id']); # get tz from DB
                $parent_tz  = $parent->timezone; # get parent tz from DB
                $system_tz  = system_tz(); # get system tz from DB

                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $schedual_item['duration'];
                $teacher_id = $inputs['teacher_id'];
                $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);


                if ($checkTeacher[0]) {
                    # this is mean no classes found in this date and time according to teacher
                    $classesinputs['parent_id']             = $id;
                    $classesinputs['student_id']            = $student_id;
                    $classesinputs['teacher_id']            = $teacher_id;
                    $classesinputs['user_id']              = Auth::user()->id;
                    $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                    $classesinputs['student_date']          = $student_time;
                    $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                    $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                    $classesinputs['student_time']          = $student_time;
                    $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                    $classesinputs['day']                   = day_code($schedual_item['name']);
                    $classesinputs['duration']              = $duration;
                    $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                    $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                    $classesinputs['class_status']          = $course_member->status; # Status of payment (course status)
                    $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id']      = $inputs['course_id'];
                    $classesinputs['member_course_id']      = $course_member->id;
                    MemberCourseDetails::create($classesinputs);
                } else {
                    # this is mean classes found in this date and time according to teacher
                    session()->flash('danger', "$checkTeacher[1]");
                    // return redirect()->route('management.members.show', $student_id)->withInput();
                    return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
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
    /*
    public function update(Request $request, $id, $student_id, $member_course_id)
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
            $member_course = MemberCourse::find($member_course_id);
            $memberCourseSchedule = json_decode($member_course->schedule, true);
            //   $request->all();
            // return $memberCourseSchedule;
            foreach ($memberCourseSchedule as $member_course_index => $member_course_schedule) {
                foreach ($request->schedule as $request_index => $request_schedule) {
                    if ($member_course_index == $request_index) {
                        // return $request_index;
                        if (isset($member_course_schedule['value']) && isset($request_schedule['value'])) {
                            // return 'true 1';
                            // there is a value in two cases
                            if (str_contains($member_course_schedule['value'], $request_schedule['value'])) {
                                if ($member_course_schedule['duration'] == $request_schedule['duration']) {
                                    if ($member_course_schedule['time'] == $request_schedule['time']) {
                                    } else {
                                        // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                        return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                        // return '1';
                                    }
                                } else {
                                    // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                    return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                    // return '2';
                                }
                            } else {
                                // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                // return '3';
                            }
                        } elseif (!isset($member_course_schedule['value']) && !isset($request_schedule['value'])) {
                            // return 'true 2';
                            // there is now value in two cases

                            if ($member_course_schedule['duration'] == $request_schedule['duration']) {

                                if ($member_course_schedule['time'] == $request_schedule['time']) {
                                } else {
                                    // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                    return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                    // return '4';
                                }
                            } else {
                                // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                                // return '5';
                            }
                        } 
                        // else {
                        //     // return 'false 1';
                        //     // $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                        //     // return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                        //     return '6';
                        // }
                    } else {
                    }
                }
            }

            // return 'here 1';

            // chech if there is changes

            if ($member_course->total_hours != $request->suggested_total_hours) {
                // true
                // return 'here 1';
                return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
            } elseif ($member_course->start_date != $request->start_date) {
                // true
                // return 'here 2';
                return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
            } elseif ($member_course->teacher_id != $request->teacher_id) {
                return $this->updateIfChanges($request, $id, $student_id, $member_course_id);
                
            } else {
                $inputs['family_member_id'] = $student_id;
                $inputs['teacher_id'] = $request['teacher_id'];
                $inputs['course_id'] = $request['course_id'];
                $inputs['parent_id'] = $id;
                $member_course->update($inputs);
            }
            // return redirect()->route('management.members.member_courses.index', [$id, $student_id]);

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
    

    public function updateIfChanges($request, $id, $student_id, $member_course_id, $old__status = null)
    {
        $student = FamilyMembers::find($student_id);
        $parent = Student::find($id);
        $member_course = MemberCourse::find($member_course_id);
        $parent_total_hours = $parent->total_hour;
        $parent_hour_rate = $parent->hour_rate;
        $startDate = Carbon::createFromFormat('Y-m-d', $request['start_date']);
        $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d'));
        $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange));
        $arry_of_dates = [];
        $final_schedual = [];
        $total_member_course_duration = 0;
        $total_old_member_course_duration = 0;
        $total_member_course_price = 0;


        $today = Carbon::now()->format('Y-m-d');
        foreach ($member_course->member_course_details as $member_course_detail) {
            if ($member_course_detail->status == '4' || $member_course_detail->status == '8') {
                $total_member_course_duration += $member_course_detail->duration;
            }
        }
        foreach ($dates as $index => $date) {
            $first_section = explode(',', $date);
            $date = explode(' ', $first_section[0]);
            $arry_of_dates[$index]['date'] = $date[0];
            $arry_of_dates[$index]['name'] = $date[1];
        }

        $request_suggested_total_hours = $request->suggested_total_hours;

        $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) - $total_old_member_course_duration;
        // return $dates ;
        foreach ($arry_of_dates as $index1 => $arry_of_date) {
            foreach ($request->schedule as $index2 => $sched) {
                if (isset($sched['value'])) {
                    if (!$sched['time']) {
                        session()->flash('danger', 'something went wrong times field on schedual is missing');
                        return back()->withInput();
                    }
                    if (!$sched['duration']) {
                        session()->flash('danger', 'something went wrong duration field on schedual is missing');
                        return back()->withInput();
                    }
                    $contains = str_contains($sched['value'], $arry_of_date['name']);
                    if ($contains == true) {
                        if ($request->suggested_total_hours != null) {
                            // $request_suggested_total_hours=$request->suggested_total_hours;
                            // $total_suggested_total_hours_after_edits = ($request_suggested_total_hours * 60) -$total_member_course_duration;
                            $total_member_course_duration;
                            // if(($request->suggested_total_hours * 60) >$total_member_course_duration){
                            if ($total_suggested_total_hours_after_edits > $total_member_course_duration) {
                                $final_schedual[$index1]['date'] = $arry_of_date['date'];
                                $final_schedual[$index1]['name'] = $arry_of_date['name'];
                                $final_schedual[$index1]['time'] = $sched['time'];
                                $final_schedual[$index1]['duration'] = $sched['duration'];
                                $total_member_course_duration += $sched['duration'];
                            }
                        } else {
                            $final_schedual[$index1]['date'] = $arry_of_date['date'];
                            $final_schedual[$index1]['name'] = $arry_of_date['name'];
                            $final_schedual[$index1]['time'] = $sched['time'];
                            $final_schedual[$index1]['duration'] = $sched['duration'];
                            $total_member_course_duration += $sched['duration'];
                        }
                    }
                } else {
                }
            }
        }

        $total_member_course_duration;

        if (count($final_schedual) <= 0) {
            session()->flash('danger', 'something went wrong you must select at least one day from schedule');
            return back()->withInput();
            // return back()->withErrors('something went wrong you must select at least one day from schedule ')->withInput();
        }
        // return $total_old_member_course_duration;
        $total_member_course_hours = (($total_member_course_duration + $total_old_member_course_duration) / 60);

        // validation for total_member_course_hours

        $parent_member_courses = $parent->member_course()->whereIn('status', ['0', '1', '2'])->get();
        $total_used_hours_of_parent_member_courses = 0;
        foreach ($parent_member_courses as $parent_member_course) {
            if ($parent_member_course->id != $member_course->id) {
                $total_used_hours_of_parent_member_courses += $parent_member_course->total_hours;
            }
        }
        // return $total_used_hours_of_parent_member_courses;
        $total_unused_hours_of_parent_member_courses = $parent_total_hours - $total_used_hours_of_parent_member_courses;
        if (($total_member_course_hours > $total_unused_hours_of_parent_member_courses)) {
            session()->flash('danger', 'number of hourses of this course is greater than hourses allocated to parent');
            return back()->withInput();
        }

        $total_member_course_price = $parent_hour_rate * $total_member_course_hours;
        $inputs = $request->only(['duration', 'teacher_id', 'course_id']);
        foreach ($final_schedual as $schedual_item) {
            $date =  date("Y-m-d", strtotime($schedual_item['date']));
            $time =  date("H:i", strtotime($schedual_item['time']));

            $teacher_tz = teacher_tz($request['teacher_id']); # get tz from DB
            $parent_tz  = $parent->timezone; # get parent tz from DB
            $system_tz  = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)
            $duration = $schedual_item['duration'];
            $teacher_id = $request['teacher_id'];

            $today = Carbon::now()->format('Y-m-d');
            foreach ($member_course->member_course_details as $member_course_detail) {
                // $member_course_detail_date = Carbon::createFromFormat('Y-m-d', $member_course_detail->student_date)->format('Y-m-d');
                // $member_course_detail_date = Carbon::parse($member_course_detail_date);
                if ($member_course_detail->status != '4' or $member_course_detail->status != '8') {
                    // $member_course_detail->forceDelete();
                }
            }

            $checkTeacher = checkAvailablitiyTeacherOnUpdate($teacher_id, $teacher_time, $duration, $student_id);
            if ($checkTeacher[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id']             = $id;
                $classesinputs['student_id']            = $student_id;
                $classesinputs['teacher_id']            = $teacher_id;
                $classesinputs['user_id']              = Auth::user()->id;
                $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date']          = $student_time;
                $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                $classesinputs['student_time']          = $student_time;
                $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                $classesinputs['day']                   = day_code($schedual_item['name']);
                $classesinputs['duration']              = $duration;
                $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                $classesinputs['class_status']          = $member_course->status; # Status of payment (course status)
                $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id']      = $inputs['course_id'];
                $classesinputs['member_course_id']      = $member_course->id;
                MemberCourseDetails::create($classesinputs);
            } else {
                # this is mean classes found in this date and time according to teacher
                session()->flash('danger', "$checkTeacher[1]");
                // return redirect()->route('management.members.show', $student_id)->withInput();
                return redirect()->route('management.members.member_courses.create', [$parent->id, $student_id])->withInput();
            }

            $inputs['total_hours'] = $total_member_course_hours;
            $inputs['price'] = $total_member_course_price;
            $inputs['start_date'] = $request['start_date'];
            $inputs['family_member_id'] = $student_id;
            $inputs['teacher_id'] = $request['teacher_id'];
            $inputs['course_id'] = $request['course_id'];
            // $inputs['parent_id'] = $parent->id;

            $member_course->update($inputs);
            // $member_course = MemberCourse::create($inputs);

            $originalArray = $request['schedule'];
            // Filter the array to keep only the items with the "value" key
            $filteredArray = array_filter($originalArray, function ($item) {
                return isset($item['value']);
            });

            // If you need the filtered array to be re-indexed with consecutive numeric keys
            $filteredArray = array_values($filteredArray);
            // Now, $filteredArray will only contain the items with the "value" key
            $member_course->schedule = $filteredArray;

            $member_course->save();
        }
        session()->flash('success', "Edit Successfully");
        return redirect()->back();
    }
*/

    public function destroy($id, $student_id, $member_course_id)
    {
        $member_course = MemberCourse::find($member_course_id);
        foreach ($member_course->member_course_details as $member_course_detail) {
            $member_course_detail->delete();
        }
        $member_course->delete();
        // if (is_null($student->deleted_at)) {
        //     $student->delete();

        //     session()->flash('success', "Deleted successfully");
        // } else {
        //     $student->forceDelete();
        //     session()->flash('success', "Force delete successfully");
        // }
        session()->flash('success', "Deleted successfully");
        return back();
    }

    public function free_course($id)
    {
        // $member_course = MemberCourse::find($id);
        $item = FamilyMembers::find($id);
        $courses = Course::select('id', 'name')->get();
        $teachers = Teacher::where('status', 'Active')->get();
        $resource = $this->resource;
        return view('management.views.' . $this->resource['view'] . '.free_course', compact('item', 'courses', 'teachers', 'resource'));
    }
}
