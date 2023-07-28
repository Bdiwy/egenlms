<?php

namespace App\Http\Controllers\Management;
use App\Http\Controllers\Controller;
class SearchScheduleController extends Controller
{

    public function index()
    {
        return view('management.views.searchschedule.index');
    }

    public function request_schedule()
    {
        return view('management.views.searchschedule.reqsched');
    }

}
