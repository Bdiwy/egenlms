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
use App\Models\UserCategory;
use Illuminate\Http\Request;
use App\Models\Whatsapp_sender;
use Illuminate\Support\Facades\DB;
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
    /*
    public function __construct(Request $request)
    {
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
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

        // MemberCourseDetails::whereIn('class_status', ['1', '2']) = MemberCourseDetails::whereIn('class_status', ['1', '2']);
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
            'currentHour'      => MemberCourseDetails::where('admin_date', Carbon::parse(now(system_tz()))->format('Y-m-d'))->count(),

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
        // $this->stathomePage['currentHour'] = $this->stathomePage['currentHour'] / 60;
        // dd($today);
        // dd($this->stathomePage['classQueue']);
    }
*/
    public function index(Request $request)
    {
        $resource = $this->resource;
        $is_status = $request->input('status');
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $teachers = Teacher::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $families = Student::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $flatpicker = "['" . $today . "']";


        if (is_null($is_status)) {
            $data = MemberCourseDetails::select('id', 'teacher_id', 'student_id', 'parent_id', 'admin_time', 'student_time', 'teacher_time', 'duration', 'status', 'active_course_id', 'member_course_id', 'type', 'class_status', 're_status', 'reschedual_from')->with('teacher', 'student', 'course_material')->whereIn('class_status', ['1', '2'])->where([['admin_date', $today]])->orderBy('admin_time', 'ASC')->get();
        } else {
            $data = MemberCourseDetails::select('id', 'teacher_id', 'parent_id', 'student_id', 'admin_time', 'student_time', 'teacher_time', 'duration', 'status', 'active_course_id', 'member_course_id', 'type', 'class_status', 're_status', 'reschedual_from')->with('teacher', 'student', 'course_material')->whereIn('class_status', ['1', '2'])->where([['admin_date', $today], ['status', $is_status]])->orderBy('admin_time', 'ASC')->get();
        }
        $totalClasses = 0;
        $pendingClasses = 0;
        $waitingClasses = 0;
        $tAbsentClasses = 0;
        $sAbsentClasses = 0;
        $tCancelClasses = 0;
        $sCancelClasses = 0;
        $aCancelClasses = 0;
        $attendClasses = 0;
        $reschedualClasses = 0;
        $runningClasses = 0;
        $makupClasses = 0;
        $totalTrial = 0;
        $pendingTrial = 0;
        $tAbsentTrial = 0;
        $sAbsentTrial = 0;
        $tCancelTrial = 0;
        $sCancelTrial = 0;
        $aCancelTrial = 0;
        $attendTrial = 0;
        $reschedualTrial = 0;
        $runningTrial = 0;
        $makupTrial = 0;
        $unpaidClasses = 0;
        foreach ($data as $item) {
            if ($item->status == "10") {
                $runningClasses += 1;
            }
            if ($item->status == "2") {
                $waitingClasses += 1;
            }
            if ($item->type == '1') {
                // is session
                $totalClasses += 1;
                if ($item->class_status == '2') {
                    $unpaidClasses += 1;
                }
                if ($item->re_status == "11") {
                    $makupClasses += 1;
                }

                if ($item->status == "1") {
                    $pendingClasses += 1;
                } elseif ($item->status == "3") {
                    $tAbsentClasses += 1;
                } elseif ($item->status == "4") {
                    $sAbsentClasses += 1;
                } elseif ($item->status == "5") {
                    $tCancelClasses += 1;
                } elseif ($item->status == "6") {
                    $sCancelClasses += 1;
                } elseif ($item->status == "7") {
                    $aCancelClasses += 1;
                } elseif ($item->status == "8") {
                    $attendClasses += 1;
                }
            } else {
                // is trial
                $totalTrial += 1;
                if ($item->status == "1") {
                    $pendingTrial += 1;
                } elseif ($item->status == "3") {
                    $tAbsentTrial += 1;
                } elseif ($item->status == "4") {
                    $sAbsentTrial += 1;
                } elseif ($item->status == "5") {
                    $tCancelTrial += 1;
                } elseif ($item->status == "6") {
                    $sCancelTrial += 1;
                } elseif ($item->status == "7") {
                    $aCancelTrial += 1;
                } elseif ($item->status == "8") {
                    $attendTrial += 1;
                } elseif ($item->status == "9") {
                    $reschedualTrial += 1;
                } elseif ($item->status == "10") {
                    $runningTrial += 1;
                } elseif ($item->status == "11") {
                    $makupTrial += 1;
                }
            }
        }

        $stat = $this->stathomePage = [
            "totalClasses" => $totalClasses,
            "attendClasses" => $attendClasses,
            "pendingClasses" => $pendingClasses,
            "sCancelClasses" => $sCancelClasses,
            "sAbsentClasses" => $sAbsentClasses,
            "reschedualClasses" => $tCancelClasses + $sCancelClasses + $aCancelClasses,
            "tCancelClasses" => $tCancelClasses,
            "tAbsentClasses" => $tAbsentClasses,
            "makupClasses" => $makupClasses,
            "aCancelClasses" => $aCancelClasses,
            "unpaidClasses" => $unpaidClasses,



            "totalTrial" => $totalTrial,
            "attendTrial" => $attendTrial,
            "sCancelTrial" => $sCancelTrial,
            "pendingTrial" => $pendingTrial,
            "tCancelTrial" => $tCancelTrial,
            "sAbsentTrial" => $sAbsentTrial,
            "aCancelTrial" => $aCancelTrial,
            "tAbsentTrial" => $tAbsentTrial,

            // "reschedualTrial"=>$reschedualTrial,
            // "runningTrial"=>$runningTrial,
            // "makupTrial"=>$makupTrial,

            "currentHour" => "0",
            "runningClasses" => $runningClasses,
            "waitingClasses" => $waitingClasses,
        ];


        // return view('management.home', compact('resource', 'teachers', 'families', 'data'));
        return view('management.home', compact('flatpicker', 'resource', 'teachers', 'families', 'stat', 'data'));
    }

    public function getdata(Request $request)
    {
        // 1 => current hours
        // 2 => waiting classes
        // 3 => running classes
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');

        if ($request->type == "1") {
            // current hours
            $timeGet = Carbon::parse(now(system_tz()))->format('H');
            $start_time = $timeGet . ':00' . ':00';
            $end_time = $timeGet . ':59' . ':59';
            return response()->json([
                "status" => 1,
                "data" => MemberCourseDetails::where('admin_date', $today)->whereBetween('admin_time', [$start_time, $end_time])->count()
            ]);
        }
        if ($request->type == "2") {
            // waiting classes
            return response()->json([
                "status" => 1,
                "data" => MemberCourseDetails::where([['admin_date', $today], ['status', '2']])->count()
            ]);
        }
        if ($request->type == "3") {
            // running classes
            return response()->json([
                "status" => 1,
                "data" => MemberCourseDetails::where([['admin_date', $today], ['status', '10']])->count()
            ]);
        }
    }

    public function filterResult(Request $request)
    {
        // return $request->all();
        //    return \Carbon\Carbon::parse($request->to_time)->format('h:i:s');
        $array_of_dates = explode(' to ', $request->date_range);
        $count_of_array_of_dates = count($array_of_dates);
        if ($count_of_array_of_dates == 1) {
            $from_date = $array_of_dates[0];
            $to_date = $from_date;
        } else {
            $from_date = $array_of_dates[0];
            $to_date = $array_of_dates[1];
        }
        $flatpicker = "['" . $from_date . "','" . $to_date . "']";

        $resource = $this->resource;
        $is_status = $request->input('status');
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $teachers = Teacher::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
        $families = Student::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();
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
                return $query->Where('parent_id', $request->student_id);
            })
            ->when($request->has('teacher_id') && $request->teacher_id != null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })->select('id', 'teacher_id', 'student_id', 'admin_time', 'admin_date', 'student_time', 'teacher_time', 'duration', 'status', 'active_course_id', 'member_course_id', 'type', 'class_status', 're_status', 'reschedual_from')->with('teacher', 'student', 'course_material')
            ->orderBy('admin_date', 'ASC')->orderBy('admin_time', 'ASC')->get();

        $totalClasses = 0;
        $pendingClasses = 0;
        $waitingClasses = 0;
        $tAbsentClasses = 0;
        $sAbsentClasses = 0;
        $tCancelClasses = 0;
        $sCancelClasses = 0;
        $aCancelClasses = 0;
        $attendClasses = 0;
        $reschedualClasses = 0;
        $runningClasses = 0;
        $makupClasses = 0;
        $totalTrial = 0;
        $pendingTrial = 0;
        $tAbsentTrial = 0;
        $sAbsentTrial = 0;
        $tCancelTrial = 0;
        $sCancelTrial = 0;
        $aCancelTrial = 0;
        $attendTrial = 0;
        $reschedualTrial = 0;
        $runningTrial = 0;
        $makupTrial = 0;
        $unpaidClasses = 0;
        foreach ($data as $item) {
            if ($item->status == "10") {
                $runningClasses += 1;
            }
            if (
                $item->status == "2"
            ) {
                $waitingClasses += 1;
            }
            if (
                $item->type == '1'
            ) {
                // is session
                $totalClasses += 1;
                if ($item->class_status == '2') {
                    $unpaidClasses += 1;
                }
                if ($item->re_status == "11") {
                    $makupClasses += 1;
                }

                if ($item->status == "1") {
                    $pendingClasses += 1;
                } elseif (
                    $item->status == "3"
                ) {
                    $tAbsentClasses += 1;
                } elseif ($item->status == "4") {
                    $sAbsentClasses += 1;
                } elseif ($item->status == "5") {
                    $tCancelClasses += 1;
                } elseif ($item->status == "6") {
                    $sCancelClasses += 1;
                } elseif ($item->status == "7") {
                    $aCancelClasses += 1;
                } elseif ($item->status == "8") {
                    $attendClasses += 1;
                }
            } else {
                // is trial
                $totalTrial += 1;
                if ($item->status == "1") {
                    $pendingTrial += 1;
                } elseif (
                    $item->status == "3"
                ) {
                    $tAbsentTrial += 1;
                } elseif ($item->status == "4") {
                    $sAbsentTrial += 1;
                } elseif ($item->status == "5") {
                    $tCancelTrial += 1;
                } elseif ($item->status == "6") {
                    $sCancelTrial += 1;
                } elseif ($item->status == "7") {
                    $aCancelTrial += 1;
                } elseif ($item->status == "8") {
                    $attendTrial += 1;
                } elseif ($item->status == "9") {
                    $reschedualTrial += 1;
                } elseif ($item->status == "10") {
                    $runningTrial += 1;
                } elseif ($item->status == "11") {
                    $makupTrial += 1;
                }
            }
        }

        $stat = $this->stathomePage = [
            "totalClasses" => $totalClasses,
            "attendClasses" => $attendClasses,
            "pendingClasses" => $pendingClasses,
            "sCancelClasses" => $sCancelClasses,
            "sAbsentClasses" => $sAbsentClasses,
            "reschedualClasses" => $tCancelClasses + $sCancelClasses + $aCancelClasses,
            "tCancelClasses" => $tCancelClasses,
            "tAbsentClasses" => $tAbsentClasses,
            "makupClasses" => $makupClasses,
            "aCancelClasses" => $aCancelClasses,
            "unpaidClasses" => $unpaidClasses,



            "totalTrial" => $totalTrial,
            "attendTrial" => $attendTrial,
            "sCancelTrial" => $sCancelTrial,
            "pendingTrial" => $pendingTrial,
            "tCancelTrial" => $tCancelTrial,
            "sAbsentTrial" => $sAbsentTrial,
            "aCancelTrial" => $aCancelTrial,
            "tAbsentTrial" => $tAbsentTrial,

            // "reschedualTrial"=>$reschedualTrial,
            // "runningTrial"=>$runningTrial,
            // "makupTrial"=>$makupTrial,

            "currentHour" => "0",
            "runningClasses" => $runningClasses,
            "waitingClasses" => $waitingClasses,
        ];
        $isfilter=true;
        return view('management.filters_result', compact('isfilter','flatpicker', 'resource', 'teachers', 'families', 'stat', 'data'));
    }

    public function trial(Request $request)
    {
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $is_status = $request->input('trial');

        $teachers = Teacher::select('first_name', 'last_name')->where('status', 'Active')->get();
        $families = Student::select('id', 'first_name', 'last_name')->where('status', 'Active')->get();



        if (is_null($is_status)) {
            $data = MemberCourseDetails::where([['admin_date', $today], ['type', '2']])->orderBy('admin_time', 'ASC')->get();
        } else {
            $data = MemberCourseDetails::where([['admin_date', $today], ['type', '2'], ['status', $is_status]])->orderBy('admin_time', 'ASC')->get();
        }
        $resource = $this->resource;
        $stat = $this->stathomePage;


        return view('management.home', compact('resource', 'teachers', 'stat', 'data', 'families'));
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
            "user_id" => Auth::user()->id, # 1-> student # 2-> teacher
        ]);
        if ($short) {
            session()->flash('success', 'successfully');
            return redirect()->back();
        } else {

            session()->flash('danger', 'Error, try again');
            return redirect()->back();
        }
    }

    public function public_holiday()
    {
        $teachercategory = UserCategory::where([['status', 'Active'], ['type', '1']])->get();
        return view('management.views.publicHoliday.create', compact('teachercategory'));
    }
    public function public_holiday_store(Request $request)
    {
        // return $request;
        $request->validate([
            'date' => 'required',
            'teachers' => 'required|array|min:1',
            // 'teachermessage' => 'nullable|string',
            // 'studentmessage' => 'nullable|string',
        ]);
        try {
            DB::beginTransaction();

            if (str_contains($request->date, 'to')) {
                $newDate = explode(' to ', $request->input('date'));
                $date1 = $newDate[0];
                $date2 = $newDate[1];
                $sesions = MemberCourseDetails::select('active_course_id', 'id', 'student_id', 'teacher_id', 'parent_id', 'member_course_id')->where('teacher_date', '>=', $date1)->where('teacher_date', '<=', $date2)->get();
            } else {
                $date1 = $request->date;
                $sesions = MemberCourseDetails::select('active_course_id', 'id', 'student_id', 'teacher_id', 'parent_id', 'member_course_id')->where('teacher_date', $date1)->get();
            }

            foreach ($sesions as $session) {
                MemberCourseDetails::find($session->id)->update(['status' => '7']);
                $this->automakup_classes($session);
            }

            // if (!is_null($request->teachermessage)) {
            //     // Whatsapp_sender::create([
            //     //     'is_private' => '0',
            //     //     'group_id' => $sendToGroupTeacher,
            //     //     'number' => $sendTonumberTeacher,
            //     //     'alt_group' => system_details()->group_id,
            //     //     'message' => $messageTeacher
            //     // ]);
            // }
            // if (!is_null($request->studentmessage)) {
            //     // Whatsapp_sender::create([
            //     //     'is_private' => '0',
            //     //     'group_id' => $sendToGroupParent,
            //     //     'number' => $sendTonumberParent,
            //     //     'alt_group' => system_details()->group_id,
            //     //     'message' => $messageParent
            //     // ]);
            // }
            DB::commit();
            session()->flash('success', "Sent successfully");
            return back();
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('danger', 'Error');
            // session()->flash('danger', "Try again later");
            return back();
        }
    }



    public function automakup_classes($session)
    {
        // auto make-up will applay
        $sourse__id_session = $session;
        $memebr_course__id = $sourse__id_session->member_course_id; # get course id to select all courses
        $total_course__sessions = MemberCourseDetails::select('id', 'admin_date', 'student_date', 'teacher_date', 'admin_time', 'student_time', 'teacher_time', 'day', 'active_course_id')->where('member_course_id', $memebr_course__id)->get();

        $parentData = Student::select('id', 'timezone', 'phone', 'group_id')->where('id', $sourse__id_session->parent_id)->first();
        $sendToGroupParent = $parentData->group_id;
        $sendTonumberParent = $parentData->phone;
        $messageParent = "auto makup student";

        $teacherDate = Teacher::select('id', 'timezone', 'phone', 'group_id')->where('id', $sourse__id_session->teacher_id)->first();
        $sendToGroupTeacher = $teacherDate->group_id;
        $sendTonumberTeacher = $teacherDate->phone;
        $messageTeacher = 'auto makup teacher';

        $last_session = $total_course__sessions->last();
        $last_session__day = day_name($last_session->day, 'short'); # short day name of last session
        $last_session__date = $last_session->student_date; # date of last session

        $his__schedual = MemberCourse::select('schedule')->where('id', $memebr_course__id)->first();

        $searchValue = $last_session__day;
        $collection = json_decode($his__schedual->schedule, true);

        $nextValue = null;
        $found = false;
        $nextTime = '';
        $nextDuration = '';
        foreach ($collection as $item) {
            if ($found) {
                $nextValue = $item['value'];
                $nextTime = $item['time'];
                $nextDuration = $item['duration'];
                break;
            }

            if ($item['value'] === $searchValue) {
                $found = true;
            }
        }

        if ($nextValue !== null) {
            // return "Next value after '$searchValue' is: $nextValue";
            $next_schedual__day = day_code($nextValue);
            $next_schedual__time = $nextTime;
            $next_schedual__duration = $nextDuration;

            $parent_tz  = parent_tz($parentData->id); # get parent tz from DB

            $specificDate = Carbon::create($last_session__date)->copy()->addDay(1); // Replace with your desired date

            // Day of the week you want to find (0 for Sunday)
            $targetDay = $next_schedual__day;

            // Calculate the number of days to the target day
            $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;

            // Calculate the date of the first Sunday after the specific date
            $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);

            // Output the result
            $new_date_of_makup = $firstSundayAfter->toDateString();

            $teacher_tz = teacher_tz($teacherDate->id); # get tz from DB

            $system_tz  = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)


            $checkTeacher = checkAvailablitiyTeacher($sourse__id_session->teacher_id, $teacher_time, $next_schedual__duration);

            if ($checkTeacher[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id']             = $sourse__id_session->parent_id;
                $classesinputs['student_id']            = $sourse__id_session->student_id;
                $classesinputs['teacher_id']            = $sourse__id_session->teacher_id;
                $classesinputs['user_id']              = Auth::user()->id;
                $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date']          = $student_time;
                $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                $classesinputs['student_time']          = $student_time;
                $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                $classesinputs['day']                   = $targetDay;
                $classesinputs['duration']              = $next_schedual__duration;
                $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                $classesinputs['reschedual_from']       = $sourse__id_session->id; # Status of payment (course status)
                $classesinputs['re_status']             = 11; # Status of payment (course status)
                $classesinputs['class_status']          = $sourse__id_session->class_status;
                $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id']      = $sourse__id_session->active_course_id;
                $classesinputs['member_course_id']      = $memebr_course__id;
                MemberCourseDetails::create($classesinputs);
            } else {
                return response()->json([
                    'msg' => "Teacher has session in this time",
                    'status' => 0
                ], 200);
            }
        } else {
            // return "No value found after '$searchValue' ". end($collection)['value'];
            $next_schedual__day = day_code(reset($collection)['value']);
            $next_schedual__time = reset($collection)['time'];
            $next_schedual__duration = reset($collection)['duration'];

            $parent_tz  = parent_tz($parentData->id); # get parent tz from DB


            $specificDate = Carbon::create($last_session__date)->copy()->addDays(2); // Replace with your desired date


            // Day of the week you want to find (0 for Sunday)
            $targetDay = $next_schedual__day;

            // Calculate the number of days to the target day
            $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;

            // Calculate the date of the first Sunday after the specific date
            $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);

            // Output the result
            $new_date_of_makup = $firstSundayAfter->toDateString();

            $teacher_tz = teacher_tz($teacherDate->id); # get tz from DB
            $system_tz  = system_tz(); # get system tz from DB

            $student_time = date('Y-m-d H:i:s', strtotime("$new_date_of_makup $next_schedual__time"));
            $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
            $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get system time from student time (helper function in  public_helper.php)


            $checkTeacher = checkAvailablitiyTeacher($sourse__id_session->teacher_id, $teacher_time, $next_schedual__duration);

            if ($checkTeacher[0]) {
                # this is mean no classes found in this date and time according to teacher
                $classesinputs['parent_id']             = $sourse__id_session->parent_id;
                $classesinputs['student_id']            = $sourse__id_session->student_id;
                $classesinputs['teacher_id']            = $sourse__id_session->teacher_id;
                $classesinputs['user_id']              = Auth::user()->id;
                $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                $classesinputs['student_date']          = $student_time;
                $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                $classesinputs['student_time']          = $student_time;
                $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                $classesinputs['day']                   = $targetDay;
                $classesinputs['duration']              = $next_schedual__duration;
                $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                $classesinputs['reschedual_from']       = $sourse__id_session->id; # Status of payment (course status)
                $classesinputs['re_status']             = 11; # Status of payment (course status)
                $classesinputs['class_status']          = $sourse__id_session->class_status;
                $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                $classesinputs['active_course_id']      = $sourse__id_session->active_course_id;
                $classesinputs['member_course_id']      = $memebr_course__id;
                MemberCourseDetails::create($classesinputs);
            } else {
                return response()->json([
                    'msg' => "Teacher has session in this time",
                    'status' => 0
                ], 200);
            }
        }
    }
}
