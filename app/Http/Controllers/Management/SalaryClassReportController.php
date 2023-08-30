<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
// use App\Models\MemberCourseDetails;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\MemberCourseDetails;
use App\Models\Trial;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\FamilyMembers;
use App\Models\MemberCourse;
use App\Models\Class_queue;
use Illuminate\Support\Facades\Auth;
use PHPUnit\Framework\Constraint\Count;
use Illuminate\Support\Collection;

class SalaryClassReportController extends Controller
{
    private $stathomePage;

    private $resource = [
        'route' => 'management.views.salary_class_report.index',
        'icon' => "index",
        'title' => "DASHBOARD",
        'action' => "",
        'header' => "index"
    ];
    public function index(Request $request)
    {
        $resource = $this->resource;
        $stat = $this->stathomePage;
        $is_status = $request->input('status');
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d');
        $teachers = Teacher::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $families = Student::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();


        if (is_null($is_status)) {
            $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['teacher_date', $today], ['type', '1']])->orderBy('teacher_time', 'ASC')->get();
        } else {
            $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['teacher_date', $today], ['type', '1'], ['status', $is_status]])->orderBy('teacher_time', 'ASC')->get();
        }

        return view('management.views.salary_class_report.index', compact('resource', 'teachers', 'families', 'stat', 'data'));
    }



    public function filterResult(Request $request)
    {

        $array_of_dates = explode(' to ', $request->date_range);
        $count_of_array_of_dates = count($array_of_dates);
        if ($count_of_array_of_dates == 1) {
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = $from_date;
        } else {
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = explode(' to ', $request->date_range)[1];
        }

        $resource = $this->resource;
        $stat = $this->stathomePage;
        $is_status = $request->input('status');
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d');
        $teachers = Teacher::select('id', 'first_name', 'last_name', 'hour_rate', 'currency', 'fine_per_hour')->where('status', 'Active')->get();
        $families = Student::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $student_members = FamilyMembers::select('id', 'name')->where('status', 'Active')->get();


        // $families = Student::select('id','first_name','last_name')->where('status', 'Active')->get();
        if (
            $request->has('date_range') && $request->date_range != null
            ||
            $request->has('filter') && $request->filter != null
            ||
            $request->has('teacher_id') && $request->teacher_id != null
        ) {
            $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('teacher_date', [$from_date, $to_date]);
                    // })->when($request->has('filter')&&$request->filter!=null, function ($query) use ($request) {
                    //     return $query->filter;
                    // whereBetween('filter', [1 , 2]);
                })->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })->get();
        } else {
            if (is_null($is_status)) {
                $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['teacher_date', $today], ['type', '1']])->get();
            } else {
                $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['teacher_date', $today], ['type', '1'], ['status', $is_status]])->get();
            }
        }
        $count = MemberCourseDetails::select(DB::raw("count(status)"), 'teacher_date')->groupBy('teacher_date', 'status')->get();
        ////////////////////////////////////////////////
        $destination = $data->groupBy('teacher_date');
        $destination->all();

        //////////////////////////////
        $destination_st = $data->groupBy('student_id');
        $attend_sum = MemberCourseDetails::select(DB::raw("count(status) as status_sum"))->groupBy('status')
            ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                return $query->whereBetween('teacher_date', [$from_date, $to_date]);
            })->get();
        $date_sum = MemberCourseDetails::select(DB::raw("count(student_id) as student_sum"))->groupBy('student_id')
            ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                return $query->whereBetween('teacher_date', [$from_date, $to_date]);
            })->get();
        $att_sum = MemberCourseDetails::select(DB::raw("count(student_id) as att_sum"), 'student_id')->groupBy('status', 'student_id')
            ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                return $query->whereBetween('teacher_date', [$from_date, $to_date]);
            })->get();
        $attend = MemberCourseDetails::select('status')->groupBy('status')->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
            return $query->whereBetween('teacher_date', [$from_date, $to_date]);
        })->get();
        $destination_st->all();
        $teach_sum = MemberCourseDetails::select(DB::raw("count(teacher_date) as teacher_da"))->groupBy('teacher_date')
            ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                return $query->whereBetween('teacher_date', [$from_date, $to_date]);
            })->get();

        if ($request->filter == 1) {
            return view('management.views.salary_class_report.index_st', compact('resource', 'student_members', 'teachers', 'families', 'stat', 'data', 'destination', 'destination_st', 'attend', 'attend_sum', 'date_sum', 'att_sum'));
        }
        if ($request->filter == 2) {
            return view('management.views.salary_class_report.index', compact('resource', 'teachers', 'families', 'stat', 'data', 'destination', 'count', 'destination_st', 'attend', 'attend_sum', 'date_sum', 'att_sum', 'teach_sum'));
        }
        // return view('management.views.salary_class_report.index', compact('resource' ,'teachers','families','stat', 'data','destination','count','destination_st','attend','attend_sum','date_sum','att_sum'));

    }
    public function show(Request $request)
    {
    }
}
