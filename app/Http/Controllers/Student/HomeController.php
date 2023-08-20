<?php

namespace App\Http\Controllers\Student;
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Libirary;
use App\Models\MemberCourse;

use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\Cancel_request;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    private $id ;
    private $timezone ;
    public function id()
    {
        return $this->id = Auth::guard('student')->user()->id;
    }
    public function timezone()
    {
        return $this->id = Auth::guard('student')->user()->timezone;
    }
    public function home(Request $request)
    {
        $parentid =$this->id();
        $st_timezone = Auth::guard('student')->user()->timezone;
        $today_search = Carbon::parse(now(), $st_timezone)->format('Y-m-d');


        if (!empty($request->input('date'))) { 
            if (str_contains($request->input('date'), 'to')) {
                $newDate = explode(' to ',$request->input('date'));
                $date1 = $newDate[0];
                $date2 = $newDate[1];
                $sname = MemberCourseDetails::whereIn('class_status', ['1', '2', '3'])
                ->where('parent_id', $parentid)
                ->where('student_date', '>=', $date1)
                ->where('student_date', '<=', $date2)
                ->get();
                $today = "['$date1' , '$date2']";
            } else {
                $date1 = $request->input('date');
                $sname = MemberCourseDetails::whereIn('class_status', ['1', '2', '3'])->where([['parent_id', $parentid], ['student_date', $date1]])->get();

                $today = "['$date1']";
            }
            return view('student.home', compact('sname', 'today', 'today_search'));
            
        }
        $today = "'".Carbon::parse(now(), $st_timezone)->format('Y-m-d')."'";
        $sname = MemberCourseDetails::whereIn('class_status', ['1', '2', '3'])->where([['parent_id', $parentid], ['student_date', $today_search]])->get();

        return view('student.home', compact('sname', 'today', 'today_search'));
    }
    public function timetable()
    {
        $student = Auth::guard('student')->user();
        $arry_of_days = collect(['Sat' => null, 'Sun' => null, 'Mon' => null, 'Tue' => null, 'Wed' => null, 'Thu' => null, 'Fri' => null]);
        $arry = array('Sat' => null, 'Sun' => null, 'Mon' => null, 'Tue' => null, 'Wed' => null, 'Thu' => null, 'Fri' => null);
        // return $arry_of_days;
        if ($student->member_course) {
            $member_courses = $student->member_course;
            foreach ($member_courses as $member_course) {
                $schedule = $member_course->schedule;
                $schedule = json_decode($schedule);
                if ($schedule) {
                    foreach ($schedule as $sched) {
                        foreach ($arry_of_days->keys() as $index => $arry_of_day) {
                            // return $arry_of_day;
                            if ($sched->value == $arry_of_day) {
                                $new_data = array(
                                    'Course name' => $member_course->course->name,
                                    'Student name' => student_name($member_course->family_member_id),
                                    'Teacher name' => teacher_name($member_course->teacher_id),
                                    'Class time'=>$sched->time,
                                    'Class duration'=>$sched->duration,
                                );
                                $arry[$arry_of_day][] = $new_data;
                                // $arry[$arry_of_day]['data']['ourse_name'] = $member_course->course->name;
                            } else {
                            }
                        }
                    }
                }
            }
            $member_courses = $arry;

            // $member_courses = MemberCourseResource::collection($member_courses);

        } else {
            $member_courses = null;
        }
        // return $arry;

        //  $data = array('courses' => $member_courses);
        $data = array_filter($member_courses, function ($value) {
            return $value !== null;
        });
        // return response()->json($data, 200);
        return view('student.views.timetable',compact('data'));
    }
    public function studentslist()
    {
        $data = FamilyMembers::where('parent_id',$this->id())->get();
        return view('student.views.studentslist', compact('data'));
    }
    public function library()
    {
        $posts = Libirary::where('category_id', '!=', null)->paginate(100);
        return view('student.views.library',compact('posts'));
    }
    public function billing()
    {
        $parentid = Auth::guard('student')->user()->id;

        $total_invoice =Invoice::where('parent_id', $parentid)->get();
        return view('student.views.billing', compact('total_invoice'));
    }

    public function history($id)
    {
        $sname = student_name($id);
        $data = MemberCourseDetails::select('student_date', 'student_time', 'active_course_id','student_id', 'teacher_id', 'duration','summary','homework', 'note')->where('student_id', $id)->orderBy('student_date','DESC')->paginate(30);

        return view('student.views.history', compact('data', 'sname'));
    }
    public function course_details($id)
    {
        // $sname = student_name($id);
        $data = MemberCourseDetails::select('student_date', 'student_time', 'active_course_id','student_id', 'teacher_id', 'duration','summary','homework', 'note','files','status')->where('member_course_id', $id)->paginate(30);

        return view('student.views.history_course', compact('data'));
    }
    public function privacyPolicy()
    {
        return view('student.views.privacy');
    }


    public function Cancel_request (Request $request) {
        
        if ($request->type == '0') {
            // is reschedual
            $request->validate([
                "class_id"      => "required|numeric",
                "teacher_id"      => "required|numeric",
                "date"          => "required|required|date|after_or_equal:today",
                "time"          => "required|date_format:H:i",
                "type"          => "required",
            ]);
            $date =  date("Y-m-d", strtotime($request->date));
            $time =  date("H:i", strtotime($request->time));
            $teacherDate = Teacher::select('timezone')->where('id', $request->teacher_id)->first();
            $class_duration = MemberCourseDetails::select('duration')->where('id', $request->class_id)->first();


            $teacher_tz = $teacherDate->timezone; # get tz from DB
            $parent_tz  = $this->timezone(); # get parent tz from DB
            $system_tz  = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $duration = $class_duration->duration;
            $checkTeacher = checkAvailablitiyTeacher($request->teacher_id, $teacher_time, $duration);
            if ($checkTeacher[0]) {
                Cancel_request::create([
                    "class_id"  => $request->class_id,
                    "user_id"   => $this->id(),
                    "status"    => '0',
                    "type"  => '2', # 2->is reschedual ## 1-> makup
                    "date"  => $request->date,
                    "time"  => $request->time,
                    "timezone"  => $this->timezone(),
                    "user_type" => '1',  # 1-> student # 2-> teacher
                ]);
                return response()->json([
                    'msg'   => "Sent request successfully",
                    'status' => 1
                ]);

            } else {
                return response()->json([
                    'msg' => "Teacher has session in this time",
                    'status' => 0
                ], 200);
            }

            
        }

        if ($request->type == '1') {
            // is makup
            $request->validate([
                "class_id"      => "required|numeric",
                "type"          => "required",
            ]);
            Cancel_request::create([
                "class_id"  => $request->class_id,
                "user_id"   => $this->id(),
                "status"    => '0',
                "type"  => '1', # 2->is reschedual ## 1-> makup
                "timezone"  => $this->timezone(),
                "user_type" => '1',  # 1-> student # 2-> teacher
            ]);

            return response()->json([
                'msg'   => "Sent request successfully",
                'status' => 1
            ]);

        }
        return response()->json([
            'msg'   => "Bad entries",
            'status' => 0
        ]);
        
    }

    public function pay_invoice (Request $request)
    {
        $invoice = $request->id;
        $data = Invoice::with('parent')->where('id', $invoice)->first();
        $courses = MemberCourse::whereIn('id', $data->member_course_id)->get();
        return view('student.views.payinvoice',compact('data', 'courses'));
    }




    public function success(Request $request)
    {
        if ($request->orderStatus == 'COMPLETED') {

            $request->validate([
                'amount'            => ["required"],
                'currency'          => ["required"],
                'orderStatus'       => ["required"],
                'payee_address'     => ["required"],
                'payerEmail'        => ["required"],
                'time'              => ["required"],
                'transactionId'     => ["required"],
                'payerName'         => ["required"],
            ]);

            $startDate = Carbon::parse($request->time)->format('Y-m-d');

            if ($request->item == '1') {
                $endDate = Carbon::parse($request->time)->addDays(7)->format('Y-m-d');
            } else if ($request->item == '2') {
                $endDate = Carbon::parse($request->time)->addMonth()->format('Y-m-d');
            } else if ($request->item == '3') {
                $endDate = Carbon::parse($request->time)->addYear()->format('Y-m-d');
            } else {
                return response()->json([
                    "status"    => '0',
                    "msg"       => 'Something is wrong please refresh page and try again'
                ]);
            }

            DB::beginTransaction();
            $depart = Subscription::create([
                "start_date"    => $startDate,
                "end_date"      => $endDate,
                "user_id"       => Auth::id(),
                "transactionId" => $request->transactionId,
                "time"          => $request->time,
                "payerName"     => $request->payerName,
                "payerEmail"    => $request->payerEmail,
                "payee_address" => $request->payee_address,
                "orderStatus"   => $request->orderStatus,
                "currency"      => $request->currency,
                "amount"        => $request->amount,
            ]);

            if ($depart) {

                DB::commit();
                return response()->json([
                    "status"    => '1',
                    "msg"       => 'Payment and Subscription Successfully',
                ]);
            } else {
                DB::rollBack();
                return response()->json([
                    "status"    => '0',
                    "msg"       => 'Something is wrong please refresh page and try again'
                ]);
            }
        } else {
            return response()->json([
                "status"    => '0',
                "msg"       => "Payment uncompleted"
            ]);
        }
    }

    public function error()
    {
        return 'User declined the payment!';
    }

    public function payment($id)
    {
        $data = [];

        if ($id == '1') {
            $tax = 10.6 * (4.5 / 100);
            $number = 10.6 + $tax;
            $data = [
                'item'  => '1',
                'price' => '10.6',
                'type'  => 'weekly',
                'name'  => 'Basic Plan',
                'tax'   => number_format((float)$tax, 2, '.', ''),
                'total' => number_format((float)$number, 2, '.', '')

            ];
        } else if ($id == '2') {
            $tax = 31.9 * (4.5 / 100);
            $number = 31.9 + $tax;
            $data = [
                'item'  => '2',
                'price' => '31.9',
                'type'  => 'weekly',
                'name'  => 'Basic Plan',
                'tax'   => number_format((float)$tax, 2, '.', ''),
                'total' => number_format((float)$number, 2, '.', '')
            ];
        } else if ($id == '3') {
            $tax = 186.1 * (4.5 / 100);
            $number = 186.1 + $tax;
            $data = [
                'item'  => '3',
                'price' => '186.1',
                'type'  => 'weekly',
                'name'  => 'Basic Plan',
                'tax'   => number_format((float)$tax, 2, '.', ''),
                'total' => number_format((float)$number, 2, '.', '')

            ];
        } else {
            return "Something is wrong, Please try again later";
        }
        return view('system.clients.payment', ['data' => $data]);
    }

    























    public function logout()
    {
        return view('student.views.logout');
    }   
}
