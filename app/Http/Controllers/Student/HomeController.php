<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('student.home');
    }
    public function homePage()
    {
        return view('student.views.homePage');
    }
    public function students()
    {
        return view('student.views.students');
    }
    public function history_course()
    {
        return view('student.views.history_course');
    }
    public function history_details()
    {
        return view('student.views.history-details');
    }
    public function reports()
    {
        return view('student.views.reports');
    }
    public function student_schedule()
    {
        return view('student.views.student_schedule');
    }
    public function course_material()
    {
        return view('student.views.course_material');
    }
    public function course_material_lesson()
    {
        return view('student.views.course_material_lesson');
    }
    public function lesson_page()
    {
        return view('student.views.lesson_page');
    }
    public function complaint()
    {
        return view('student.views.complaint');
    }
    public function new_complaint()
    {
        return view('student.views.new_complaint');
    }
    public function new_complaint_other()
    {
        return view('student.views.new_complaint_other');
    }
    public function complaint_pending()
    {
        return view('student.views.complaint_pending');
    }
    public function ind_details()
    {
        return view('student.views.ind_details');
    }
    public function refer_friend()
    {
        return view('student.views.refer_friend');
    }
}
