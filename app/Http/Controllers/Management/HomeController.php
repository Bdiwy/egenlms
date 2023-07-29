<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Trial;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use PHPUnit\Framework\Constraint\Count;

class HomeController extends Controller
{
    private $resource = [
        'route' => 'management.home',
        'icon' => "home",
        'title' => "DASHBOARD",
        'action' => "",
        'header' => "home"
    ];
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d');

        $statistics = [
            'admins'            => Admin::count(),
            // regular classes
            'totalClasses' => MemberCourseDetails::where([['admin_date',$today],['status','1']])->count(),
            'remainingClasses' => MemberCourseDetails::where([['admin_date',$today],['status','1']])->count(),
            'attendClasses' => MemberCourseDetails::where([['admin_date',$today],['status','1']])->count(),
            'sCancelClasses' => MemberCourseDetails::where([['admin_date',$today],['status','1']])->count(),
            'tCancelClasses' => MemberCourseDetails::where([['admin_date',$today],['status','1']])->count(),
            'aCancelClasses' => MemberCourseDetails::where([['admin_date',$today],['status','1']])->count(),
            'sAbsentClasses' => MemberCourseDetails::where([['admin_date',$today],['status','1']])->count(),
            'tAbsentClasses' => MemberCourseDetails::where([['admin_date',$today],['status','1']])->count(),
            'reschedualClasses' => MemberCourseDetails::where([['admin_date',$today],['status','1']])->count(),
            // trial classes
            'totalTrial' => Trial::where([['admin_date',$today],['status','1']])->count(),
            'remainingTrial' => Trial::where([['admin_date',$today],['status','1']])->count(),
            'attendTrial' => Trial::where([['admin_date',$today],['status','1']])->count(),
            'sCancelTrial' => Trial::where([['admin_date',$today],['status','1']])->count(),
            'tCancelTrial' => Trial::where([['admin_date',$today],['status','1']])->count(),
            'aCancelTrial' => Trial::where([['admin_date',$today],['status','1']])->count(),
            'sAbsentTrial' => Trial::where([['admin_date',$today],['status','1']])->count(),
            'tAbsentTrial' => Trial::where([['admin_date',$today],['status','1']])->count(),
            // 'Trial' => Trial::where([['admin_date',$today],['status','1']])->count(), # returned today form suspended

        ];
        $resource = $this->resource;

/*
        $events = [];
 
         $member_courses = MemberCourseDetails::where('status',1)->with(['member_course'])->get();
 
        foreach ($member_courses as $member_course) {

            // return $member_course->member_course->teacher;
            $date = $member_course->date;
            $time = $member_course->time;
            $start_date_time = date('Y-m-d H:i:s', strtotime("$date $time"));
             $start_date_time = $this->convertTimeToUTCzone($start_date_time, 'UTC');
             $start_date_time = Carbon::createFromFormat('Y-m-d H:i', $start_date_time, 'UTC');
            $end_date_time = Carbon::parse($date.'T'.$time, 'UTC')->addMinutes($member_course->duration);
            $end_date_time = explode('0000Z', $end_date_time);
             $end_date_time = str_replace(' ', 'T', $end_date_time[0]);
            $events[] = [
                'title' => $member_course->member_course->course->name . ' with mr/'.$member_course->member_course->teacher->first_name.' '. $member_course->member_course->teacher->last_name,
                // 'start' => $start_date_time->format('Y-m-dTH:i:s'),
                // 'end' => $end_date_time->format('Y-m-dTH:i:s'),
                'start' => $date.'T'.$time ,
                'end' => $end_date_time,
            ];
            // return $events;
        }

*/  
        // return $events;


//        dd($data);
        return view('management.home',compact('resource'));
    }

    public function statistics(){
        $statistics = [
            'admins'            => Admin::count(),
        ];
        $resource = $this->resource;
        return view('management.statistics',compact('resource'));


    }
}
