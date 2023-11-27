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
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d');
        $teachers = Teacher::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $today = "['$today']";
        return view('management.views.salary_class_report.index', compact('resource', 'teachers', 'today'));
    }



    public function filterResult(Request $request)
    {
        $request->validate([
            'date_range'        => [
                'required', function ($attribute, $value, $fail) {
                    if (!str_contains($value, 'to')) {
                        $fail("The $attribute must contain the word 'to'.");
                    }
                }
            ],
        ]);

        $array_of_dates = explode(' to ', $request->date_range);
        $from_date = $array_of_dates[0];
        $to_date = $array_of_dates[1];

        $today = "['$from_date' , '$to_date']";

        $resource = $this->resource;

        return $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                return $query->whereBetween('teacher_date', [$from_date, $to_date]);
            })->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })->get();

        if ($request->filter == 1) {
            return view('management.views.salary_class_report.index_st', compact('resource', 'student_members', 'teachers', 'families', 'stat', 'today','data', 'destination', 'destination_st', 'attend', 'attend_sum', 'date_sum', 'att_sum'));
        }
        if ($request->filter == 2) {
            return view('management.views.salary_class_report.index', compact('resource', 'teachers', 'families', 'stat', 'data', 'destination', 'count', 'today', 'destination_st', 'attend', 'attend_sum', 'date_sum', 'att_sum', 'teach_sum'));
        }
        // return view('management.views.salary_class_report.index', compact('resource' ,'teachers','families','stat', 'data','destination','count','destination_st','attend','attend_sum','date_sum','att_sum'));

    }
    public function show(Request $request)
    {
    }
}
