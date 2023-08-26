<?php

namespace App\Http\Controllers\Management;

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Trial;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Shortcut;
use App\Models\Class_queue;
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

    public function __construct(Request $request)
    {
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d');
        if ($request->date_range) {
            $array_of_dates = explode(' to ', $request->date_range);
            $count_of_array_of_dates = count($array_of_dates);
            if ($count_of_array_of_dates == 1) {
                $from_date = explode(' to ', $request->date_range)[0];
                $to_date = $from_date;
            } else {
                $from_date = explode(' to ', $request->date_range)[0];
                $to_date = explode(' to ', $request->date_range)[1];
            }
        } else {
            $from_date = null;
            $to_date = null;
        }


        $this->stathomePage = [
            // regular classes
            'totalClasses'      => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where('type', '1')->count(),
                
            'pendingClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['status', '1']])->count(),
            'waitingClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['status', '2']])->count(), # also remainning
            'tAbsentClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['status', '3']])->count(),
            'sAbsentClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['status', '4']])->count(),
            'tCancelClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['status', '5']])->count(),
            'sCancelClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['status', '6']])->count(),
            'aCancelClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['status', '7']])->count(),
            'attendClasses'     => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['status', '8']])->count(),
            'reschedualClasses' => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['status', '9']])->count(),
            'runningClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['status', '10']])->count(),
            'makupClasses'      => MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['status', '11']])->count(),
            'unpaidClasses'     => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })

                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '1'], ['class_status', '0']])->count(),

            // trial classes
            'totalTrial'      => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2']])->count(),
            'pendingTrial'    => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2'], ['status', '1']])->count(),
            'waitingTrial'    => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2'], ['status', '2']])->count(), # also remainning
            'tAbsentTrial'    => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2'], ['status', '3']])->count(),
            'sAbsentTrial'    => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2'], ['status', '4']])->count(),
            'tCancelTrial'    => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2'], ['status', '5']])->count(),
            'sCancelTrial'    => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2'], ['status', '6']])->count(),
            'aCancelTrial'    => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2'], ['status', '7']])->count(),
            'attendTrial'     => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2'], ['status', '8']])->count(),
            'reschedualTrial' => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2'], ['status', '9']])->count(),
            'runningTrial'    => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2'], ['status', '10']])->count(),
            'makupTrial'      => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
                //         return $query->Where('admin_date','<=', $request->to_date);
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where([['type', '2'], ['status', '11']])->count(),


            // Class_queue
            'classQueue'      => Class_queue::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('created_at', [$from_date, $to_date]);
                })

                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('created_at', $today);
                })
                ->count(),

            // Current hour
            'currentHour'      => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })

                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                // ->where(function ($query) {
                //     $query->where([['status','=' ,4]])
                //         ->orWhere([['status','=' ,8]]);
                // })
                ->sum('duration'),


            'wattingClasses'      => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })

                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where(function ($query) {
                    $query->where([['status', '=', 2]]);
                })
                ->count(),


            'runningClasses'      => MemberCourseDetails::when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })

                ->when((!$request->has('date_range') || $request->date_range == null), function ($query) use ($today) {
                    return $query->WhereDate('admin_date', $today);
                })
                ->where(function ($query) {
                    $query->where([['status', '=', 10]]);
                })
                ->count(),

        ];
        $this->stathomePage['currentHour'] = $this->stathomePage['currentHour'] / 60;
        // dd($today);
        // dd($this->stathomePage['classQueue']);
    }


    public function index(Request $request)
    {
        $resource = $this->resource;
        $stat = $this->stathomePage;
        $is_status = $request->input('status');
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d');
        $teachers = Teacher::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $families = Student::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();


        if (is_null($is_status)) {
            $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1']])->orderBy('admin_time', 'ASC')->get();
        } else {
            $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', $is_status]])->orderBy('admin_time', 'ASC')->get();
        }

        return view('management.home', compact('resource', 'teachers', 'families', 'stat', 'data'));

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



    public function filterResult(Request $request)
    {
        // return $request->all();
        //    return \Carbon\Carbon::parse($request->to_time)->format('h:i:s');
        $array_of_dates = explode(' to ', $request->date_range);
        $count_of_array_of_dates = count($array_of_dates);
        if ($count_of_array_of_dates == 1) {
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = $from_date;
        } else {
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = explode(' to ', $request->date_range)[1];
        }

        $resource = $this->resource;
        $stat = $this->stathomePage;
        $is_status = $request->input('status');
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d');
        $teachers = Teacher::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $families = Student::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        if (
            $request->has('date_range') && $request->date_range != null
            ||
            $request->has('student_id') && $request->student_id != null
            ||
            $request->has('teacher_id') && $request->teacher_id != null
        ) {
            $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])
                ->when($request->has('date_range') && $request->date_range != null, function ($query) use ($from_date, $to_date) {
                    return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && ($request->has('to_time') && $request->to_time != null), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when(($request->has('from_time') && $request->from_time != null) && (!$request->has('to_time') && $request->to_time == null), function ($query) use ($request) {
                    return $query->whereTime('admin_time', '>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
                })
                // ->when($request->has('to_time')&&$request->to_time!=null, function ($query) use ($request) {
                //     return $query->whereTime('admin_time','<=', \Carbon\Carbon::parse($request->to_time)->format('h:i:s'));
                // })
                ->when($request->has('student_id') && $request->student_id != null, function ($query) use ($request) {
                    return $query->Where('student_id', $request->student_id);
                })
                ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                    return $query->Where('teacher_id', $request->teacher_id);
                })
                ->where('type', '1')->orderBy('admin_time', 'ASC')->get();
        } else {
            if (is_null($is_status)) {
                $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1']])->orderBy('admin_time', 'ASC')->get();
            } else {
                $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['type', '1'], ['status', $is_status]])->orderBy('admin_time', 'ASC')->get();
            }
        }

        return view('management.filters_result', compact('resource', 'teachers', 'families', 'stat', 'data'));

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

    public function trial(Request $request)
    {
        $today = Carbon::parse(now(), system_tz())->format('Y-m-d');
        $is_status = $request->input('trial');

        $teachers = Teacher::select('first_name','last_name')->where('status', 'Active')->get();
        $families = Student::select('id','first_name','last_name')->where('status', 'Active')->get();



        if (is_null($is_status)) {
            $data = MemberCourseDetails::where([['admin_date', $today], ['type', '2']])->orderBy('admin_time', 'ASC')->get();
        } else {
            $data = MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', $is_status]])->orderBy('admin_time', 'ASC')->get();
        }
        $resource = $this->resource;
        $stat = $this->stathomePage;


        return view('management.home',compact('resource', 'teachers','stat', 'data', 'families'));

    }

    public function shortcuts(Request $request)
    {
        $request->validate([
            "shortcut_title" => "required|string",
            "shortcut_link" => "required|string",
        ]);
        $short = Shortcut::create([
            "title" => $request->shortcut_title,
            "link" => $request->shortcut_link,
            "type" => "1",
            "user_id" => Auth::guard('admin')->user()->id, # 1-> student # 2-> teacher
        ]);
        if ($short) {
            session()->flash('success', 'successfully');
            return redirect()->back();
        } else {

            session()->flash('danger', 'Error, try again');
            return redirect()->back();
        }
    }
}
