<?php

namespace App\Http\Controllers\Student;
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Libirary;
use App\Models\MemberCourse;

use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    private $id ;
    public function id()
    {
        return $this->id = Auth::guard('student')->user()->id;
    }
    public function home(Request $request)
    {
        $parentid =$this->id();
        $st_timezone = Auth::guard('student')->user()->timezone;
        $today_search = Carbon::parse(now(), $st_timezone)->format('Y-m-d');


        if (!empty($request->input('date'))) { 
            if (str_contains($request->input('date'), 'to')) {
                $newDate = explode(' to ',$request->input('date'));
                $date1 = $newDate[0];
                $date2 = $newDate[1];
                $sname = MemberCourseDetails::whereIn('class_status', ['1', '2', '3'])
                ->where('parent_id', $parentid)
                ->where('student_date', '>=', $date1)
                ->where('student_date', '<=', $date2)
                ->get();
                $today = "['$date1' , '$date2']";
            } else {
                $date1 = $request->input('date');
                $sname = MemberCourseDetails::whereIn('class_status', ['1', '2', '3'])->where([['parent_id', $parentid], ['student_date', $date1]])->get();

                $today = "['$date1']";
            }
            return view('student.home', compact('sname', 'today', 'today_search'));
            
        }
        $today = "'".Carbon::parse(now(), $st_timezone)->format('Y-m-d')."'";
        $sname = MemberCourseDetails::whereIn('class_status', ['1', '2', '3'])->where([['parent_id', $parentid], ['student_date', $today_search]])->get();

        return view('student.home', compact('sname', 'today', 'today_search'));
    }
    public function timetable()
    {
        return view('student.views.timetable');
    }
    public function studentslist()
    {
        $data = FamilyMembers::where('parent_id',$this->id())->get();
        return view('student.views.studentslist', compact('data'));
    }
    public function library()
    {
        $posts = Libirary::where('category_id', '!=', null)->paginate(100);
        return view('student.views.library',compact('posts'));
    }
    public function billing()
    {
        $parentid = Auth::guard('student')->user()->id;

        $total_invoice =Invoice::where('parent_id', $parentid)->get();
        return view('student.views.billing', compact('total_invoice'));
    }

    public function history($id)
    {
        $sname = student_name($id);
        $data = MemberCourseDetails::select('student_date', 'student_time', 'active_course_id','student_id', 'teacher_id', 'duration','summary','homework', 'note')->where('student_id', $id)->orderBy('student_date','DESC')->paginate(30);

        return view('student.views.history', compact('data', 'sname'));
    }
    public function course_details($id)
    {
        // $sname = student_name($id);
        $data = MemberCourseDetails::select('student_date', 'student_time', 'active_course_id','student_id', 'teacher_id', 'duration','summary','homework', 'note','files','status')->where('member_course_id', $id)->orderBy('student_date','DESC')->paginate(30);

        return view('student.views.history_course', compact('data'));
    }
    public function privacyPolicy()
    {
        return view('student.views.privacy');
    }
    public function logout()
    {
        return view('student.views.logout');
    }   
}
