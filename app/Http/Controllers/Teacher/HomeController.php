<?php

namespace App\Http\Controllers\Teacher;
use Illuminate\Support\Facades\Auth;
use App\Models\MemberCourseDetails;
use App\Models\FamilyMembers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;


class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        $id = Auth::guard('teacher')->user()->id;
        $data = MemberCourseDetails::where('teacher_id', $id)->get();

        return view('teacher.home', compact('data'));
    }

    public function timetable()
    {
        return view('teacher.views.timetable');
    }
    public function studentslist()
    {
        $data = FamilyMembers::select('id', 'name')->get();
        

        return view('teacher.views.studentslist', compact('data'));
    }
    public function salary()
    {
        return view('teacher.views.salary');
    }
    public function library()
    {
        return view('teacher.views.library');
    }

    public function report()
    {

        return view('teacher.views.report');
    }

    public function history($id)
    {
        $sname = student_name($id);

        $data = MemberCourseDetails::select('teacher_date', 'teacher_time', 'active_course_id','student_id', 'teacher_id', 'duration','summary','homework', 'note')->where('student_id', $id)->paginate(30);;

        return view('teacher.views.history', compact('data', 'sname'));

    }

}
