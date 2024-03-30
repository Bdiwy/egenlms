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
        $is_status = $request->input('status');
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $teachers = Teacher::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $today = "['$today']";
        $filter = '';
        return view('management.views.salary_class_report.index', compact('resource', 'filter', 'teachers', 'today'));
    }


    public function filterResult(Request $request)
    {
        $request->validate([
            'date_range' => [
                'required', function ($attribute, $value, $fail) {
                    if (!str_contains($value, 'to')) {
                        $fail("The $attribute must contain the word 'to'.");
                    }
                }
            ],
            "teacher_id" => "required",
            "filter" => "required|numeric|in:1,2,3"
        ]);

        $array_of_dates = explode(' to ', $request->date_range);
        $from_date = $array_of_dates[0];
        $to_date = $array_of_dates[1];

        $today = "['$from_date' , '$to_date']";

        $resource = $this->resource;
        $filter = $request->filter;
        $teachers = Teacher::where('status', 'Active')->get();
        $teacher = Teacher::select('hour_rate', 'currency')->find($request->teacher_id);


        if ($request->filter == 1) {
            // filter by student
            $data = MemberCourseDetails::where('teacher_id', $request->teacher_id)->whereBetween('teacher_date',
                [$from_date, $to_date])->select(DB::raw("count(*)"), 'student_id')->groupBy('student_id')->get();

        }
        if ($request->filter == 2) {
            // filter by date
            $data = MemberCourseDetails::where('teacher_id', $request->teacher_id)->whereBetween('teacher_date',
                [$from_date, $to_date])->select(DB::raw("count(*)"), 'teacher_date')->groupBy('teacher_date')->orderBy('teacher_date', 'ASC')->get();
        }

        if ($request->filter == 3) {
            // filter by date
            $data = MemberCourseDetails::where('teacher_id', $request->teacher_id)
                ->whereBetween('teacher_date', [$from_date, $to_date])
                ->select(DB::raw("count(*) as count, parent_id"))
                ->groupBy('parent_id')
                ->get();
        }
        return view('management.views.salary_class_report.index', compact('resource', 'teachers', 'today', 'data', 'filter', 'from_date', 'to_date', 'teacher'));


    }

    public function show(Request $request)
    {
    }
}
