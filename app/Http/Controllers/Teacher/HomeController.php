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
    // public function homePage()
    // {
    //     return view('teacher.views.homePage');
    // }
    // public function weekly()
    // {
    //     return view('teacher.views.weekly');
    // }
    // public function listStudent()
    // {
    //     return view('teacher.views.listStudent');
    // }
    // public function course()
    // {
    //     return view('teacher.views.course');
    // }
    // public function salaryDetails()
    // {
    //     return view('teacher.views.salaryDetails');
    // }
    // public function classDetails()
    // {
    //     return view('teacher.views.classDetails');
    // }
    // New Funcs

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

}
