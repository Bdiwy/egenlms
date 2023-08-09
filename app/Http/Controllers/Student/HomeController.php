<?php

namespace App\Http\Controllers\Student;
use App\Models\FamilyMembers;
use Carbon\Carbon;
use App\Models\MemberCourseDetails;
use Illuminate\Support\Facades\Auth;
use App\Models\Invoice;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function home()
    {
        $parentid = Auth::guard('student')->user()->id;
        $st_timezone = Auth::guard('student')->user()->timezone;
        $today = Carbon::parse(now(), $st_timezone)->format('Y-m-d');
        $sname = MemberCourseDetails::where([['parent_id', $parentid],['student_date', $today]])->get();

        return view('student.home', compact('sname'));
    }
    public function timetable()
    {
        return view('student.views.timetable');
    }
    public function studentslist()
    {
        $data = FamilyMembers::select('id', 'name')->get();
        return view('student.views.studentslist', compact('data'));
    }
    public function library()
    {
        return view('student.views.library');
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
        $data = MemberCourseDetails::select('student_date', 'student_time', 'active_course_id','student_id', 'teacher_id', 'duration','summary','homework', 'note')->where('student_id', $id)->paginate(30);;


        return view('student.views.history', compact('data', 'sname'));
    }
    public function logout()
    {
        return view('student.views.logout');
    }   
}
