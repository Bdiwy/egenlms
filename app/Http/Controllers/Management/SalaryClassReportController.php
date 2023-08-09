<?php

namespace App\Http\Controllers\Management;
use Carbon\Carbon;
// use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use App\Models\MemberCourseDetails;
use App\Models\Teacher;


class SalaryClassReportController extends Controller
{

    public function index()
    {
        $teachers = Teacher::select('first_name', 'last_name')->get();
        return view('management.views.salary_class_report.index', compact('teachers'));
    }

}
