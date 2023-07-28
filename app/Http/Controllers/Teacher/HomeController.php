<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){

        return view('teacher.home');
    }

    public function timetable()
    {
        return view('teacher.views.timetable');
    }
    public function studentslist()
    {
        return view('teacher.views.studentslist');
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

}
