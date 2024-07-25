<?php

namespace App\Http\Controllers\Management;

use App\Exports\CourseDetailsExport;
use App\Models\DefaultMemberCourse;
use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Group;
use App\Models\Trial;
use App\Models\Invoice;
use App\Models\Advertis;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Shortcut;
use App\Models\Class_queue;
use App\Models\Stopstudent;
use App\Models\MemberCourse;
use App\Models\UserCategory;
use Exception;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\Whatsapp_sender;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use PHPUnit\Framework\Constraint\Count;
use Validator;

class HomeController extends Controller
{
    private $stathomePage;

    private array $resource = [
        'route' => 'management.home',
        'icon' => "home",
        'title' => "DASHBOARD",
        'action' => "",
        'header' => "home"
    ];

    public function public_advertisement()
    {
        $teachercategory = UserCategory::where([['status', 'Active'], ['type', '1']])->get();
        $studentcategory = UserCategory::where([['status', 'Active'], ['type', '2']])->get();
        // return $teachercategory;
        return view('management.views.publicAdvertisement.create', compact('teachercategory', 'studentcategory'));
    }

    public function export()
    {

    }

    public function public_advertisement_store(Request $request)
    {

        $request->validate([
            'type' => 'required',
            'message' => 'required',
            'teachers' => 'nullable|array',
            'students' => 'nullable|array',

        ]);
        $jsonTeacherIds = json_encode($request->teachers);
        $jsonStudentIds = json_encode($request->students);

        try {
            DB::beginTransaction();
            $advertis = Advertis::create([
                'type' => $request->type,
                'message' => $request->message,
                'teachers' => $jsonTeacherIds,
                'students' => $jsonStudentIds,
            ]);
            // return $advertis;
            DB::commit();
            session()->flash('success', "Sent successfully");
            return back();
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', 'Error');
            // session()->flash('danger', "Try again later");
            return back();
        }
    }

    public function index(Request $request)
    {

        $resource = $this->resource;
        $is_status = $request->input('status');
        $is_trial = $request->input('trial');
        $is_helper = $request->input('helper');
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $teachers = Teacher::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $families = Student::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $flatpicker = "['" . $today . "']";

        $parameter = '';
        $type = '';
        $filter = '';
        $isfilter = false;

        if ($request->has('date_range')) {
            $isfilter = true;
            $array_of_dates = explode(' to ', $request->date_range);
            $count_of_array_of_dates = count($array_of_dates);
            if ($count_of_array_of_dates == 1) {
                $from_date = $array_of_dates[0];
                $to_date = $from_date;
            } else {
                $from_date = $array_of_dates[0];
                $to_date = $array_of_dates[1];
            }
            $flatpicker = "['" . $from_date . "','" . $to_date . "']";
            $dateViews = $from_date . " : " . $to_date;
            $filter = "&date_range=$from_date+to+$to_date&from_time={$request->from_time}&to_time={$request->to_time}&teacher_id={$request->teacher_id}&student_id={$request->student_id}";

            $const_data = MemberCourseDetails::when($request->filled('date_range'), function ($query) use ($from_date, $to_date) {
                return $query->whereBetween('admin_date', [$from_date, $to_date]);
            })
                ->when($request->filled('from_time') && $request->filled('to_time'), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when($request->filled('from_time') && !$request->filled('to_time'), function ($query) use ($request) {
                    return $query->where('admin_time', '>=', $request->from_time);
                })
                ->when($request->filled('student_id'), function ($query) use ($request) {
                    return $query->where('parent_id', $request->student_id);
                })
                ->when($request->filled('teacher_id'), function ($query) use ($request) {
                    return $query->where('teacher_id', $request->teacher_id);
                })
                ->with('teacher', 'student', 'course_material')
                ->orderBy('admin_date');
        } else {
            $const_data = MemberCourseDetails::with('teacher', 'student', 'course_material')->where([['admin_date', $today]]);
            $dateViews = $today;
        }

        $final_data = $const_data->whereIn('class_status', ['1', '2', '5'])->orderBy('admin_time', 'ASC')->get();

        if (is_null($is_status) && is_null($is_trial) && is_null($is_helper)) {
            $data = $const_data->whereIn('class_status', ['1', '2', '5'])->orderBy('admin_time', 'ASC')->get();
            // return $data;
        } else if (!is_null($is_trial)) {
            $parameter = $is_trial;
            $type = 'trial';
            if ($is_trial == 0) {
                $data = $const_data->whereIn('class_status', ['1', '2', '5'])
                    ->where('type', '2')->orderBy('admin_time', 'ASC')->get();

            } else {
                $data = $const_data->whereIn('class_status', ['1', '2', '5'])
                    ->where([['status', $is_trial]])->where('type', '2')->orderBy('admin_time', 'ASC')->get();

            }
        } elseif (!is_null($is_status)) {
            $parameter = $is_status;
            $type = 'status';
            switch ($is_status) {
                case 0:
                    $sessions = $const_data->orderBy('admin_time', 'ASC')->whereIn('class_status', ['1', '2', '5'])
                        ->where([['type', '1']])->get();
                    $data = [];
                    foreach ($sessions as $session) {
                        $stop = Stopstudent::where([['parent_id', $session->parent_id], ['student_id', $session->student_id]])->whereDate('returned_at', $session->admin_date)->first();
                        if ($stop) {
                            $data[] = $session;
                        }
                    }
                    break;
                case 12:
                    $data = $const_data->where('class_status', '2')->orderBy('admin_time', 'ASC')->get();
                    break;
                case 9:
                    $data = $const_data->whereIn('class_status', ['1', '2', '5'])->whereIn('status', ['5', '6', '7'])->orderBy('admin_time', 'ASC')->get();
                    break;
                case 11:
                    $data = $const_data->whereIn('class_status', ['1', '2', '5'])->where([['re_status', '11']])->orderBy('admin_time', 'ASC')->get();
                    break;
                default:
                    $data = $const_data->whereIn('class_status', ['1', '2', '5'])->where([['status', $is_status]])->orderBy('admin_time', 'ASC')->get();
            }

        } elseif (!is_null($is_helper)) {
            $data = [];

            $parameter = $is_helper;
            $type = 'helper';
            switch ($is_helper) {
                case 1:

                    foreach ($const_data as $session) {
                        $last_session = MemberCourseDetails::with('teacher')->select('id')->where('member_course_id', $session->member_course_id)->orderBy('admin_date', 'desc')->first();
                        if ($session->id == $last_session->id) {
                            $data[] = $session;
                        }
                    }
                    break;
                case 2:

                    $currentHour = Carbon::now();
                    foreach ($const_data as $session) {
                        $session_time = Carbon::parse($session->admin_time);
                        if ($session_time->format('H') === $currentHour->format('H')) {
                            $data[] = $session;
                        }
                    }
                    break;
            }
        }


        $totalClasses = 0;
        $pendingClasses = 0;
        $waitingClasses = 0;
        $tAbsentClasses = 0;
        $sAbsentClasses = 0;
        $tCancelClasses = 0;
        $sCancelClasses = 0;
        $aCancelClasses = 0;
        $attendClasses = 0;
        $reschedualClasses = 0;
        $runningClasses = 0;
        $makupClasses = 0;
        $totalTrial = 0;
        $pendingTrial = 0;
        $tAbsentTrial = 0;
        $sAbsentTrial = 0;
        $tCancelTrial = 0;
        $sCancelTrial = 0;
        $aCancelTrial = 0;
        $attendTrial = 0;
        $reschedualTrial = 0;
        $runningTrial = 0;
        $makupTrial = 0;
        $unpaidClasses = 0;

        foreach ($final_data as $item) {
            if ($item->status == 10) {
                $runningClasses += 1;
            }

            if ($item->status == "2") {
                $waitingClasses += 1;
            }

            if ($item->type == '1' or $item->type == '3') {
                // is session
                $totalClasses += 1;
                if ($item->class_status == '2') {
                    $unpaidClasses += 1;
                }
                if ($item->re_status == "11") {
                    $makupClasses += 1;
                }
                if (in_array($item->status, ['5', '6', '7'])) {
                    $reschedualClasses += 1;
                }

                if ($item->status == "1") {
                    $pendingClasses += 1;
                } elseif ($item->status == "3") {
                    $tAbsentClasses += 1;
                } elseif ($item->status == "4") {
                    $sAbsentClasses += 1;
                } elseif ($item->status == "5") {
                    $tCancelClasses += 1;
                } elseif ($item->status == "6") {
                    $sCancelClasses += 1;
                } elseif ($item->status == "7") {
                    $aCancelClasses += 1;
                } elseif ($item->status == "8") {
                    $attendClasses += 1;
                }
            }

            if ($item->type == '2') {
                // is trial
                $totalTrial += 1;

                if (in_array($item->re_status, ['5', '6', '7'])) {
                    $reschedualTrial += 1;
                }

                if ($item->status == "1") {
                    $pendingTrial += 1;
                } elseif ($item->status == "3") {
                    $tAbsentTrial += 1;
                } elseif ($item->status == "4") {
                    $sAbsentTrial += 1;
                } elseif ($item->status == "5") {
                    $tCancelTrial += 1;
                } elseif ($item->status == "6") {
                    $sCancelTrial += 1;
                } elseif ($item->status == "7") {
                    $aCancelTrial += 1;
                } elseif ($item->status == "8") {
                    $attendTrial += 1;
                } elseif ($item->status == "10") {
                    $runningTrial += 1;
                } elseif ($item->status == "11") {
                    $makupTrial += 1;
                }
            }
        }

        $stat = $this->stathomePage = [
            "totalClasses" => $totalClasses,
            "attendClasses" => $attendClasses,
            "pendingClasses" => $pendingClasses,
            "sCancelClasses" => $sCancelClasses,
            "sAbsentClasses" => $sAbsentClasses,
            "reschedualClasses" => $reschedualClasses,
            "tCancelClasses" => $tCancelClasses,
            "tAbsentClasses" => $tAbsentClasses,
            "makupClasses" => $makupClasses,
            "aCancelClasses" => $aCancelClasses,
            "unpaidClasses" => $unpaidClasses,


            "totalTrial" => $totalTrial,
            "attendTrial" => $attendTrial,
            "sCancelTrial" => $sCancelTrial,
            "pendingTrial" => $pendingTrial,
            "tCancelTrial" => $tCancelTrial,
            "sAbsentTrial" => $sAbsentTrial,
            "aCancelTrial" => $aCancelTrial,
            "tAbsentTrial" => $tAbsentTrial,
            "reschedualTrial" => $reschedualTrial,
            // "runningTrial"=>$runningTrial,
            // "makupTrial"=>$makupTrial,

            "currentHour" => "0",
            "runningClasses" => $runningClasses,
            "waitingClasses" => $waitingClasses,
        ];

        $returning = $this->getReturningStundents();
        return view('management.home', compact('isfilter', 'flatpicker', 'resource', 'teachers', 'families', 'today', 'stat', 'data', 'returning', 'parameter', 'type', 'filter', 'dateViews'));

    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $parents = [];
        $students = [];
        $teachers = [];
        $groups = [];
        $courses = [];
        $invoices = [];
        if ($query) {
            $parents = Student::select('id', 'first_name', 'last_name', 'user_name', 'email', 'phone', 'alt_phone', 'timezone', 'currency', 'group_id', 'image')
                ->where('first_name', 'like', "%$query%")
                ->orWhere('last_name', 'like', "%$query%")
                ->orWhere(function ($innerQuery) use ($query) {
                    $innerQuery->where(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', "%$query%")
                        ->orWhere(DB::raw("CONCAT(first_name, last_name)"), 'like', "%$query%");
                })
                ->orWhere('user_name', 'like', "%$query%")
                ->orWhere('email', 'like', "%$query%")
                ->orWhere('phone', 'like', "%$query%")
                ->orWhere('alt_phone', 'like', "%$query%")
                ->orWhere('timezone', 'like', "%$query%")
                ->orWhere('currency', 'like', "%$query%")
                ->orWhere('group_name', 'like', "%$query%")->get();

            $students = FamilyMembers::select('id', 'name', 'age', 'gender', 'status', 'parent_id')
                ->whereHas('parent', function ($innerquery) use ($query) {
                    $innerquery->where('phone', 'like', "%$query%")->where('group_name', 'like', "%$query%");
                })
                ->orWhere('name', 'like', "%$query%")
                ->orWhere('gender', 'like', "%$query%")
                ->orWhere('status', 'like', "%$query%")
                ->get();


            $teachers = Teacher::select('id', 'first_name', 'last_name', 'user_name', 'email', 'phone', 'alt_phone', 'timezone', 'currency', 'group_id', 'image')
                ->where('first_name', 'like', "%$query%")
                ->orWhere(function ($innerQuery) use ($query) {
                    $innerQuery->where(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', "%$query%")
                        ->orWhere(DB::raw("CONCAT(first_name, last_name)"), 'like', "%$query%");
                })
                ->orWhere('last_name', 'like', "%$query%")
                ->orWhere('user_name', 'like', "%$query%")
                ->orWhere('email', 'like', "%$query%")
                ->orWhere('phone', 'like', "%$query%")
                ->orWhere('alt_phone', 'like', "%$query%")
                ->orWhere('timezone', 'like', "%$query%")
                ->orWhere('currency', 'like', "%$query%")
                ->orWhere('group_name', 'like', "%$query%")
                ->get();
            $groups = Group::select('serial', 'name', 'status', 'teacher_id', 't_hour_rate')
                ->with(['teacher' => function ($query) {
                    $query->select('id', 'first_name', 'last_name', 'currency');
                }])
                ->where('serial', 'like', "%$query%")
                ->orWhere('name', 'like', "%$query%")
                ->get();
            $courses = MemberCourse::select('member_courses.id', 'member_courses.teacher_id', 'member_courses.family_member_id', 'member_courses.serial', 'member_courses.start_date', 'member_courses.status', 'member_courses.course_id')
                ->with(['teacher' => function ($query) {
                    $query->select('id', 'first_name', 'last_name', 'hour_rate');
                }, 'family_member' => function ($query) {
                    $query->select('id', 'name');
                }])
                ->leftJoin('family_members', 'family_members.id', '=', 'member_courses.family_member_id')
                ->leftJoin('teachers', 'teachers.id', '=', 'member_courses.teacher_id')
                ->where('member_courses.serial', 'like', "%$query%")
                ->orWhere('family_members.name', 'like', "%$query%")
                ->orWhere(function ($innerQuery) use ($query) {
                    $innerQuery->where(DB::raw("CONCAT(teachers.first_name, ' ', teachers.last_name)"), 'like', "%$query%")
                        ->orWhere(DB::raw("CONCAT(teachers.first_name, teachers.last_name)"), 'like', "%$query%");
                })
                ->get();


            $invoices = Invoice::select('invoices.serial', 'invoices.status', 'invoices.due_date', 'invoices.parent_id', 'invoices.price', 'invoices.currency', 'invoices.group_id', 'invoices.member_course_id')
                ->with(['parent' => function ($query) {
                    $query->select('id', 'first_name', 'last_name');
                }, 'manual_invoices'])
                ->join('students', 'invoices.parent_id', '=', 'students.id')
                ->where(function ($innerQuery) use ($query) {
                    $innerQuery->where('invoices.serial', 'like', "%$query%")
                        ->orWhere('students.first_name', 'like', "%$query%")
                        ->orWhere(function ($innerInnerQuery) use ($query) {
                            $innerInnerQuery->where(DB::raw("CONCAT(students.first_name, ' ', students.last_name)"), 'like', "%$query%")
                                ->orWhere(DB::raw("CONCAT(students.first_name, students.last_name)"), 'like', "%$query%");
                        })
                        ->orWhere('students.last_name', 'like', "%$query%");
                })
                ->whereNotNull('invoices.serial')
                ->get();
        }
        $resource = $this->resource;

        return view('management.search', compact('resource', 'parents', 'students', 'teachers', 'groups', 'courses', 'invoices'));
    }

    public function getdata(Request $request)
    {
        // 1 => current hours
        // 2 => waiting classes
        // 3 => running classes
        // 4 => returning today
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');

        if ($request->type == "1") {
            // current hours
            $timeGet = Carbon::parse(now(system_tz()))->format('H');
            $start_time = $timeGet . ':00' . ':00';
            $end_time = $timeGet . ':59' . ':59';
            return response()->json([
                "status" => 1,
                "data" => MemberCourseDetails::where('admin_date', $today)->whereBetween('admin_time', [$start_time, $end_time])->count()
            ]);
        }
        if ($request->type == "2") {
            // waiting classes
            return response()->json([
                "status" => 1,
                "data" => MemberCourseDetails::where([['admin_date', $today], ['status', '2']])->count()
            ]);
        }
        if ($request->type == "3") {
            // running classes
            return response()->json([
                "status" => 1,
                "data" => MemberCourseDetails::where([['admin_date', $today], ['status', '10']])->count()
            ]);
        }
        if ($request->type == "4") {
            // Returned classes
            $count = 0;
            $data = MemberCourseDetails::select('student_id', 'parent_id', 'admin_date', 'status')->whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1']])->get();
            foreach ($data as $session) {
                $stop = Stopstudent::where([['parent_id', $session->parent_id], ['student_id', $session->student_id]])->whereDate('returned_at', $session->admin_date)->first();
                if ($stop) {
                    $count += 1;
                }
            }

            return response()->json([
                "status" => 1,
                "count" => $count,
            ]);
        }
    }

    public function getHelpersData(Request $request)
    {
        // $request->type [1 => last_session, 2 => current_hour]
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $const_data = MemberCourseDetails::select('id', 'teacher_id', 'student_id', 'parent_id', 'admin_time', 'student_time', 'teacher_time', 'duration', 'status', 'active_course_id', 'member_course_id', 'type', 'class_status', 're_status', 'reschedual_from')->with('teacher', 'student', 'course_material')->whereIn('class_status', ['1', '2'])->where([['admin_date', $today]])->orderBy('admin_time', 'ASC')->get();
        $count = 0;
        switch ($request->type) {
            case 1:
                foreach ($const_data as $session) {
                    $last_session = MemberCourseDetails::select('id')->where('member_course_id', $session->member_course_id)->orderBy('admin_date', 'desc')->first();
                    if ($session->id == $last_session->id) {
                        $count++;
                    }
                }
                break;
            case 2:
                $currentHour = Carbon::now();
                foreach ($const_data as $session) {
                    $session_time = Carbon::parse($session->admin_time);
                    if ($session_time->format('H') == $currentHour->format('H')) {
                        $count++;
                    }
                }
                break;
            default:
                break;
        }
        return response()->json([
            "status" => 1,
            "count" => $count,
        ]);
    }

    public function filterResult(Request $request)
    {
//        return $request;
        //    return \Carbon\Carbon::parse($request->to_time)->format('h:i:s');
        $array_of_dates = explode(' to ', $request->date_range);
        $count_of_array_of_dates = count($array_of_dates);
        if ($count_of_array_of_dates == 1) {
            $from_date = $array_of_dates[0];
            $to_date = $from_date;
        } else {
            $from_date = $array_of_dates[0];
            $to_date = $array_of_dates[1];
        }
        $flatpicker = "['" . $from_date . "','" . $to_date . "']";

        $resource = $this->resource;
        $is_status = $request->input('status');
        $is_trial = $request->input('trial');
        $is_helper = $request->input('helper');
        $parameter = '';
        $type = '';
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $teachers = Teacher::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $families = Student::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $const_data = MemberCourseDetails::when($request->filled('date_range'), function ($query) use ($from_date, $to_date) {
            return $query->whereBetween('admin_date', [$from_date, $to_date]);
        })
            ->when($request->filled('from_time') && $request->filled('to_time'), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
            })
            ->when($request->filled('from_time') && !$request->filled('to_time'), function ($query) use ($request) {
                return $query->where('admin_time', '>=', $request->from_time);
            })
            ->when($request->filled('student_id'), function ($query) use ($request) {
                return $query->where('parent_id', $request->student_id);
            })
            ->when($request->filled('teacher_id'), function ($query) use ($request) {
                return $query->where('teacher_id', $request->teacher_id);
            })
            ->select('id', 'teacher_id', 'student_id', 'admin_time', 'admin_date', 'student_time', 'teacher_time', 'duration', 'status', 'active_course_id', 'member_course_id', 'type', 'class_status', 're_status', 'reschedual_from')
            ->with('teacher', 'student', 'course_material')
            ->orderBy('admin_date')->orderBy('admin_time');

        if (is_null($is_status) && is_null($is_trial) && is_null($is_helper)) {
            $data = $const_data->whereIn('class_status', ['1', '2'])->get();
        } else if (!is_null($is_trial)) {
            $parameter = $is_trial;
            $type = 'trial';
            if ($is_trial == 0) {
                $data = $const_data->whereIn('class_status', ['1', '2'])
                    ->where('type', '2')->orderBy('admin_time', 'ASC')->get();
            } else {
                $data = $const_data->whereIn('class_status', ['1', '2'])
                    ->where([['status', $is_trial]])->where('type', '2')->orderBy('admin_time', 'ASC')->get();
            }
        } elseif (!is_null($is_status)) {
            $parameter = $is_status;
            $type = 'status';
            switch ($is_status) {
                case 0:
                    $sessions = $const_data->whereIn('class_status', ['1', '2'])
                        ->where([['type', '1']])->get();
                    $data = [];
                    foreach ($sessions as $session) {
                        $stop = Stopstudent::where([['parent_id', $session->parent_id], ['student_id', $session->student_id]])->whereDate('returned_at', $session->admin_date)->first();
                        if ($stop) {
                            $data[] = $session;
                        }
                    }
                    break;
                case 5:
                    $data = $const_data->where('class_status', '2')->where([['admin_date', $today]])->orderBy('admin_time', 'ASC')->get();
                    break;
                case 9:
                    $data = $const_data->whereIn('class_status', ['1', '2'])->where([['re_status', '9']])->orderBy('admin_time', 'ASC')->get();
                    break;
                case 11:
                    $data = $const_data->whereIn('class_status', ['1', '2'])->where([['re_status', '11']])->orderBy('admin_time', 'ASC')->get();
                    break;
                default:
                    $data = $const_data->whereIn('class_status', ['1', '2'])->where([['status', $is_status]])->orderBy('admin_time', 'ASC')->get();
            }
        } elseif (!is_null($is_helper)) {
            $data = [];
            $parameter = $is_helper;
            $type = 'helper';
            switch ($is_helper) {
                case 1:
                    foreach ($const_data as $session) {
                        $last_session = MemberCourseDetails::select('id')->where('member_course_id', $session->member_course_id)->orderBy('admin_date', 'desc')->first();
                        if ($session->id == $last_session->id) {
                            $data[] = $session;
                        }
                    }
                    break;
                case 2:
                    $currentHour = Carbon::now();
                    foreach ($const_data as $session) {
                        $session_time = Carbon::parse($session->admin_time);
                        if ($session_time->format('H') === $currentHour->format('H')) {
                            $data[] = $session;
                        }
                    }
                    break;
            }
        }

        $totalClasses = 0;
        $pendingClasses = 0;
        $waitingClasses = 0;
        $tAbsentClasses = 0;
        $sAbsentClasses = 0;
        $tCancelClasses = 0;
        $sCancelClasses = 0;
        $aCancelClasses = 0;
        $attendClasses = 0;
        $reschedualClasses = 0;
        $runningClasses = 0;
        $makupClasses = 0;
        $totalTrial = 0;
        $pendingTrial = 0;
        $tAbsentTrial = 0;
        $sAbsentTrial = 0;
        $tCancelTrial = 0;
        $sCancelTrial = 0;
        $aCancelTrial = 0;
        $attendTrial = 0;
        $reschedualTrial = 0;
        $runningTrial = 0;
        $makupTrial = 0;
        $unpaidClasses = 0;
        foreach ($const_data->get() as $item) {
            if ($item->status == "10") {
                $runningClasses += 1;
            }
            if (
                $item->status == "2"
            ) {
                $waitingClasses += 1;
            }
            if (
                $item->type == '1'
            ) {
                // is session
                $totalClasses += 1;
                if ($item->class_status == '2') {
                    $unpaidClasses += 1;
                }
                if ($item->re_status == "11") {
                    $makupClasses += 1;
                }

                if ($item->status == "1") {
                    $pendingClasses += 1;
                } elseif (
                    $item->status == "3"
                ) {
                    $tAbsentClasses += 1;
                } elseif ($item->status == "4") {
                    $sAbsentClasses += 1;
                } elseif ($item->status == "5") {
                    $tCancelClasses += 1;
                } elseif ($item->status == "6") {
                    $sCancelClasses += 1;
                } elseif ($item->status == "7") {
                    $aCancelClasses += 1;
                } elseif ($item->status == "8") {
                    $attendClasses += 1;
                }
            } else {
                // is trial
                $totalTrial += 1;
                if ($item->status == "1") {
                    $pendingTrial += 1;
                } elseif (
                    $item->status == "3"
                ) {
                    $tAbsentTrial += 1;
                } elseif ($item->status == "4") {
                    $sAbsentTrial += 1;
                } elseif ($item->status == "5") {
                    $tCancelTrial += 1;
                } elseif ($item->status == "6") {
                    $sCancelTrial += 1;
                } elseif ($item->status == "7") {
                    $aCancelTrial += 1;
                } elseif ($item->status == "8") {
                    $attendTrial += 1;
                } elseif ($item->status == "9") {
                    $reschedualTrial += 1;
                } elseif ($item->status == "10") {
                    $runningTrial += 1;
                } elseif ($item->status == "11") {
                    $makupTrial += 1;
                }
            }
        }

        $stat = $this->stathomePage = [
            "totalClasses" => $totalClasses,
            "attendClasses" => $attendClasses,
            "pendingClasses" => $pendingClasses,
            "sCancelClasses" => $sCancelClasses,
            "sAbsentClasses" => $sAbsentClasses,
            "reschedualClasses" => $tCancelClasses + $sCancelClasses + $aCancelClasses,
            "tCancelClasses" => $tCancelClasses,
            "tAbsentClasses" => $tAbsentClasses,
            "makupClasses" => $makupClasses,
            "aCancelClasses" => $aCancelClasses,
            "unpaidClasses" => $unpaidClasses,


            "totalTrial" => $totalTrial,
            "attendTrial" => $attendTrial,
            "sCancelTrial" => $sCancelTrial,
            "pendingTrial" => $pendingTrial,
            "tCancelTrial" => $tCancelTrial,
            "sAbsentTrial" => $sAbsentTrial,
            "aCancelTrial" => $aCancelTrial,
            "tAbsentTrial" => $tAbsentTrial,

            // "reschedualTrial"=>$reschedualTrial,
            // "runningTrial"=>$runningTrial,
            // "makupTrial"=>$makupTrial,

            "currentHour" => "0",
            "runningClasses" => $runningClasses,
            "waitingClasses" => $waitingClasses,
        ];
        $isfilter = true;
        return view('management.filters_result', compact('isfilter', 'flatpicker', 'resource', 'teachers', 'families', 'stat', 'data', 'parameter', 'type'));
    }

    public function sendWhatsappMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'class_id' => "required|numeric",
            'wa_message' => "required|string"
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => 0,
                "msg" => "Failed, Check for missing inputs!"
            ]);
        }
        try {

            $session = MemberCourseDetails::with('parent', 'teacher')->select('id', 'teacher_id', 'parent_id', 'type', 'group_id')->find($request->class_id);
            if (is_null($session)) {
                return response()->json([
                    "status" => 0,
                    "msg" => "Invalid Session Id, try again later"
                ]);
            }
            if (is_null($request->send_student) and is_null($request->send_teacher)) {
                return response()->json([
                    "status" => 0,
                    "msg" => "Select at least 1 reciever (Student, Teacher or both)"
                ]);
            }
            $data = null;
            if ($request->send_student == 'on') {
                if (is_null($session->parent->group_id) || is_null($session->parent->group_name || is_null($session->parent->phone))) {
                    return response()->json([
                        'msg' => "Group name or Phone number may be missing",
                        'status' => 0
                    ]);
                }
                if ($session->type == 3) {
                    $group_sessions = $session->groupSessions;
                    foreach ($group_sessions as $group_session) {
                        $data = $this->whatsappSender([$group_session->parent->group_id, $group_session->parent->phone],
                            "$request->wa_message", "veryhigh");
                    }
                } else {
                    $data = $this->whatsappSender([$session->parent->group_id, $session->parent->phone],
                        "$request->wa_message", "veryhigh");
                }
            }
            if ($request->send_teacher == 'on') {
                if (is_null($session->teacher->group_id) || is_null($session->teacher->group_name) || is_null($session->teacher->phone)) {
                    return response()->json([
                        'msg' => "Group name or Phone number may be missing",
                        'status' => 0
                    ]);
                }
                $data = $this->whatsappSender([$session->teacher->group_id, $session->teacher->phone],
                    "$request->wa_message",
                    "veryhigh");

            }

            if (!is_null($data)) {
                return response()->json([
                    'msg' => "Sent successfully",
                    'status' => 1
                ], 200);
            }
        } catch (Exception $e) {
            return response()->json([
                'msg' => $e->getMessage(),
                'status' => 0
            ]);
        }

    }

    public function trial(Request $request)
    {
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $is_status = $request->input('trial');

        $teachers = Teacher::select('first_name', 'last_name')->where('status', 'Active')->get();
        $families = Student::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();


        if (is_null($is_status)) {
            $data = MemberCourseDetails::where([['admin_date', $today], ['type', '2']])->orderBy('admin_time', 'ASC')->get();
        } else {
            $data = MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', $is_status]])->orderBy('admin_time', 'ASC')->get();
        }
        $resource = $this->resource;
        $stat = $this->stathomePage;


        return view('management.home', compact('resource', 'teachers', 'stat', 'data', 'families'));
    }

    public function shortcuts(Request $request)
    {
        $request->validate([
            "shortcut_title" => "required|string",
            "shortcut_link" => "required|string",
        ]);
        $short = Shortcut::create([
            "title" => $request->shortcut_title,
            "link" => $request->shortcut_link,
            "type" => "1",
            "user_id" => Auth::user()->id, # 1-> student # 2-> teacher
        ]);
        if ($short) {
            session()->flash('success', 'successfully');
            return redirect()->back();
        } else {

            session()->flash('danger', 'Error, try again');
            return redirect()->back();
        }
    }

    public function public_holiday()
    {
        $teachercategory = UserCategory::where([['status', 'Active'], ['type', '1']])->get();
        return view('management.views.publicHoliday.create', compact('teachercategory'));
    }

    public function public_holiday_store(Request $request)
    {
//         return $request;
        $request->validate([
            'date' => 'required',
            'teachers' => 'required|array|min:1',
            // 'teachermessage' => 'nullable|string',
            // 'studentmessage' => 'nullable|string',
        ]);
        try {
            DB::beginTransaction();

            if (str_contains($request->date, 'to')) {
                $newDate = explode(' to ', $request->input('date'));
                $date1 = $newDate[0];
                $date2 = $newDate[1];
                $sesions = MemberCourseDetails::select('active_course_id', 'id', 'student_id', 'teacher_id', 'parent_id', 'member_course_id')->where('teacher_date', '>=', $date1)->where('teacher_date', '<=', $date2)->get();
            } else {
                $date1 = $request->date;
                $sesions = MemberCourseDetails::select('active_course_id', 'id', 'student_id', 'teacher_id', 'parent_id', 'member_course_id')->where('teacher_date', $date1)->get();
            }

            foreach ($sesions as $session) {
                MemberCourseDetails::find($session->id)->update(['status' => '7']);
                if ($session->parent->course_type != "0") {
                    $this->automakup_classes($session);
                }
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
            session()->flash('success', "Sent successfully");
            return back();
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', $e->getLine());
            // session()->flash('danger', "Try again later");
            return back();
        }
    }


    public function automakup_classes($session)
    {
        // auto make-up will applay
//        return $session;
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
        $default__schedual = DefaultMemberCourse::select('schedule')->where('id', $memebr_course__id)->get();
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


            $checkTeacher = checkAvailablitiyTeacher($teacher_time, $next_schedual__duration, $default__schedual, $total_course__sessions, null);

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


            $checkTeacher = checkAvailablitiyTeacher($teacher_time, $next_schedual__duration, $default__schedual, $total_course__sessions, null);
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

    public function sendWhatsappTest(Request $request)
    {
        $main_validator = Validator::make($request->all(), [
            'type' => 'required|numeric|min:1|max:2'
        ]);

        if ($main_validator->fails()) {
            return response()->json([
                "msg" => "Type is required",
                "status" => 0
            ], 200);
        }

        if ($request->type == 1) {
            $result = $this->whatsappSender(null, "This is a test from " . system_details()->company_name, 'high', mustManagementGroup: true);
        }

        if ($request->type == 2) {
            $request->validate([
                "phone" => "required|numeric"
            ]);
            $result = $this->whatsappSender($request->phone . "@c.us", "This is a test from " . system_details()->company_name, 'high', mustPrivate: true);
        }

        if (!$result) {
            return response()->json([
                "msg" => "Something Went Wrong, try again later",
                "status" => 0
            ], 200);
        } else {
            return response()->json([
                "msg" => "Message Sent Successfully",
                "status" => 1
            ], 200);
        }
    }
}
