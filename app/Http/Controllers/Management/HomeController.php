<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Trial;
use App\Models\Teacher;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use PHPUnit\Framework\Constraint\Count;

class HomeController extends Controller
{
    private $stathomePage;

    private $resource = [
        'route' => 'management.home',
        'icon' => "home",
        'title' => "DASHBOARD",
        'action' => "",
        'header' => "home"
    ];

    public function __construct(){
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d');
        
        $this->stathomePage = [
            // regular classes
            'totalClasses'      => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1']])->count(),
            'pendingClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', '1']])->count(),
            'waitingClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', '2']])->count(), # also remainning
            'tAbsentClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', '3']])->count(),
            'sAbsentClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', '4']])->count(),
            'tCancelClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', '5']])->count(),
            'sCancelClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', '6']])->count(),
            'aCancelClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', '7']])->count(),
            'attendClasses'     => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', '8']])->count(),
            'reschedualClasses' => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', '9']])->count(),
            'runningClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', '10']])->count(),
            'makupClasses'      => MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', '11']])->count(),
            'unpaidClasses'     => MemberCourseDetails::where([['admin_date', $today], ['type', '1'], ['class_status', '0']])->count(),

            // trial classes
            'totalTrial'      => MemberCourseDetails::where([['admin_date', $today], ['type', '2']])->count(),
            'pendingTrial'    => MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', '1']])->count(),
            'waitingTrial'    => MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', '2']])->count(), # also remainning
            'tAbsentTrial'    => MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', '3']])->count(),
            'sAbsentTrial'    => MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', '4']])->count(),
            'tCancelTrial'    => MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', '5']])->count(),
            'sCancelTrial'    => MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', '6']])->count(),
            'aCancelTrial'    => MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', '7']])->count(),
            'attendTrial'     => MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', '8']])->count(),
            'reschedualTrial' => MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', '9']])->count(),
            'runningTrial'    => MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', '10']])->count(),
            'makupTrial'      => MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', '11']])->count(),
        ];
    }


    public function index(Request $request)
    {
        $resource = $this->resource;
        $stat = $this->stathomePage;
        $is_status = $request->input('status');
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d');
        $teachers = Teacher::select('first_name','last_name')->where('status', 'Active')->get();
        if (is_null($is_status)) {
            $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1']])->orderBy('admin_time','ASC')->get();
        } else {
            $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', $is_status]])->orderBy('admin_time', 'ASC')->get();
        }
        return view('management.home', compact('resource', 'teachers','stat', 'data'));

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
        
    }
    
    public function trial (Request $request) 
    {
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d');
        $is_status = $request->input('trial');
        $teachers = Teacher::select('first_name','last_name')->where('status', 'Active')->get();

        if(is_null($is_status)){
            $data = MemberCourseDetails::where([['admin_date', $today], ['type', '2']])->orderBy('admin_time','ASC')->get();
        } else {
            $data = MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', $is_status]])->orderBy('admin_time','ASC')->get();
        }
        $resource = $this->resource;
        $stat = $this->stathomePage;
        
        return view('management.home',compact('resource', 'teachers','stat', 'data'));
    }

    public function statistics(){
        $statistics = [
            'admins'            => Admin::count(),
        ];
        $resource = $this->resource;
        return view('management.statistics',compact('resource'));


    }
    public function reports(){
        $reports = [
            'admins'=> Admin::count(),
        ];
        $resource = $this->resource;
        return view('management.report',compact('resource'));
    }

    public function new_request(){
        $reports = [
            'admins'=> Admin::count(),
        ];
        $resource = $this->resource;
        return view('management.new_request',compact('resource'));
    }




}
