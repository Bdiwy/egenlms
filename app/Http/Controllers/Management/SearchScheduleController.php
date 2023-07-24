<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use Carbon\CarbonTimeZone;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\passwordsUpdate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class SearchScheduleController extends Controller
{

    public function index()
    {
        return view('management.views.searchschedule.index');
    }

}
