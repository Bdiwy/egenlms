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
    public function schedule()
    {
        return view('teacher.schedule');
    }
    public function studentslist()
    {
        return view('teacher.studentslist');
    }
    public function salary()
    {
        return view('teacher.salary');
    }
    public function library()
    {
        return view('teacher.library');
    }
}
