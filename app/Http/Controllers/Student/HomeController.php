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
    public function home()
    {
        return view('student.home');
    }
    public function timetable()
    {
        return view('student.views.timetable');
    }
    public function studentslist()
    {
        return view('student.views.studentslist');
    }
    public function library()
    {
        return view('student.views.library');
    }
    public function billing()
    {
        return view('student.views.billing');
    }
    public function logout()
    {
        return view('student.views.logout');
    }    
}
