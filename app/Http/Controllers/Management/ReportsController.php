<?php
namespace App\Http\Controllers\Management;
use Carbon\Carbon;
use App\Models\NewRequest;
use Illuminate\Http\Request;
use App\Models\MemberCourseDetails;
use App\Models\Class_queue;
use App\Models\Student;
use App\Models\FamilyMembers;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class ReportsController extends Controller
{

    private $statistics;
    public function __construct(Request $request){
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        if($request->date_range){
            $array_of_dates = explode(' to ', $request->date_range);
            $count_of_array_of_dates= count($array_of_dates);
            if($count_of_array_of_dates == 1){
                $from_date = explode(' to ', $request->date_range)[0];
                $to_date = $from_date ;
            }else{
                $from_date = explode(' to ', $request->date_range)[0];
                $to_date = explode(' to ', $request->date_range)[1];
            }
        }else{
            $from_date = null;
            $to_date = null ;
        }


        $this->statistics = [
            // regular classes
            'totalClasses'      => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where('type', '1')->count(),
            'pendingClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['status', '1']])->count(),
            'waitingClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['status', '2']])->count(), # also remainning
            'tAbsentClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['status', '3']])->count(),
            'sAbsentClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['status', '4']])->count(),
            'tCancelClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['status', '5']])->count(),
            'sCancelClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['status', '6']])->count(),
            'aCancelClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['status', '7']])->count(),
            'attendClasses'     => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['status', '8']])->count(),
            'reschedualClasses' => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['status', '9']])->count(),
            'runningClasses'    => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['status', '10']])->count(),
            'makupClasses'      => MemberCourseDetails::whereIn('class_status', ['1', '2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['status', '11']])->count(),
            'unpaidClasses'     => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })

            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '1'], ['class_status', '0']])->count(),

            // trial classes
            'totalTrial'      => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2']])->count(),
            'pendingTrial'    => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2'], ['status', '1']])->count(),
            'waitingTrial'    => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2'], ['status', '2']])->count(), # also remainning
            'tAbsentTrial'    => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2'], ['status', '3']])->count(),
            'sAbsentTrial'    => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2'], ['status', '4']])->count(),
            'tCancelTrial'    => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2'], ['status', '5']])->count(),
            'sCancelTrial'    => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2'], ['status', '6']])->count(),
            'aCancelTrial'    => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2'], ['status', '7']])->count(),
            'attendTrial'     => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2'], ['status', '8']])->count(),
            'reschedualTrial' => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2'], ['status', '9']])->count(),
            'runningTrial'    => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2'], ['status', '10']])->count(),
            'makupTrial'      => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })
            // ->when($request->has('to_date')&&$request->to_date!=null, function ($query) use ($request) {
            //         return $query->Where('admin_date','<=', $request->to_date);
            // })
            ->when($request->has('student_id')&&$request->student_id!=null, function ($query) use ($request) {
                return $query->Where('student_id', $request->student_id);
            })
            ->when($request->has('teacher_id')&&$request->teacher_id!=null, function ($query) use ($request) {
                return $query->Where('teacher_id', $request->teacher_id);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where([ ['type', '2'], ['status', '11']])->count(),


            // Class_queue
            'classQueue'      => Class_queue::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),

            // Current hour
            'currentHour'      => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            // ->where(function ($query) {
            //     $query->where([['status','=' ,4]])
            //         ->orWhere([['status','=' ,8]]);
            // })
            ->sum('duration'),


            'wattingClasses'      => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where(function ($query) {
                $query->where([['status','=' ,2]]);
            })
            ->count(),


            'runningClasses'      => MemberCourseDetails::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('admin_date', [$from_date , $to_date]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && ($request->has('to_time')&&$request->to_time!=null), function ($query) use ($request) {
                return $query->whereBetween('admin_time', [$request->from_time , $request->to_time]);
            })
            ->when(($request->has('from_time')&&$request->from_time!=null) && (!$request->has('to_time')&&$request->to_time==null) , function ($query) use ($request) {
                    return $query->whereTime('admin_time','>=', \Carbon\Carbon::parse($request->from_time)->format('h:i:s'));
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('admin_date', $today);
            })
            ->where(function ($query) {
                $query->where([['status','=' ,10]]);
            })
            ->count(),


            'totalRequests'      => NewRequest::
            when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),
            'pendingRequests'    => NewRequest::whereIn('status', ['0'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),
            'onTrialRequests'    => NewRequest::whereIn('status', ['1'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })
            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),
            'paidRequests'     => NewRequest::whereIn('status', ['2'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),
            'unpaidRequests'     => NewRequest::whereIn('status', ['3'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),

            'archiveRequests'     => NewRequest::whereIn('status', ['4'])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),


            'totalActiveFamilies'     => Student::where('status', 'Active')
            // ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
            //         return $query->whereBetween('created_at', [$from_date , $to_date]);
            // })

            // ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
            //     return $query->WhereDate('created_at', $today);
            // })
            ->count(),
            'totalDeactiveFamilies'     => Student::where('status', 'Deactive')
            // ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
            //         return $query->whereBetween('created_at', [$from_date , $to_date]);
            // })

            // ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
            //     return $query->WhereDate('created_at', $today);
            // })
            ->count(),

            'totalActiveStudents'     => FamilyMembers::where('status', 'Active')
            // ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
            //         return $query->whereBetween('created_at', [$from_date , $to_date]);
            // })

            // ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
            //     return $query->WhereDate('created_at', $today);
            // })
            ->count(),

            'totalDeactiveStudents'     => FamilyMembers::where('status', 'Deactive')
            // ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
            //         return $query->whereBetween('created_at', [$from_date , $to_date]);
            // })

            // ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
            //     return $query->WhereDate('created_at', $today);
            // })
            ->count(),


            'totalInvoices'     => Invoice::whereIn('status', [1,0])
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),

            'totalPaidInvoices'     => Invoice::where('status', 1)
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),


            'totalUnPaidInvoices'     => Invoice::where('status', 0)
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),


            'USDTransactions'     => Transaction::where('currancy', 'USD')
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),

            'AUDTransactions'     => Transaction::where('currancy', 'AUD')
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),


            'CADTransactions'     => Transaction::where('currancy', 'CAD')
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),


            'EURTransactions'     => Transaction::where('currancy', 'EUR')
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),


            'GBPTransactions'     => Transaction::where('currancy', 'GBP')
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),


            'KDTransactions'     => Transaction::where('currancy', 'KD')
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),


            'AEDTransactions'     => Transaction::where('currancy', 'AED')
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),


            'QRTransactions'     => Transaction::where('currancy', 'QR')
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),


            'EGPTransactions'     => Transaction::where('currancy', 'EGP')
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                    return $query->whereBetween('created_at', [$from_date , $to_date]);
            })

            ->when((!$request->has('date_range')||$request->date_range==null) , function ($query) use ($today) {
                return $query->WhereDate('created_at', $today);
            })
            ->count(),





        ];
        $this->statistics['currentHour'] = $this->statistics['currentHour'] / 60 ;
        // dd($today);
        // dd($this->statistics['classQueue']);
    }

    public function index(Request $request)
    {
        $is_status = $request->input('status');
        $is_trial = $request->input('trial');
        $is_helper = $request->input('helper');

        $type = '';
        $filter = '';
        $isfilter = false;

        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $array_of_dates = explode(' to ', $request->date_range);
        $count_of_array_of_dates = count($array_of_dates);
        if ($count_of_array_of_dates == 1) {
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = $from_date;
        } else {
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = explode(' to ', $request->date_range)[1];
        }
        if ($request->has('date_range')) {
            $isfilter = true;
            $filter = "&date_range=$from_date+to+$to_date&from_time={$request->from_time}&to_time={$request->to_time}&teacher_id={$request->teacher_id}&student_id={$request->student_id}";
        }
        if (is_null($is_status) && is_null($is_trial) && is_null($is_helper)) {
        } else if (!is_null($is_trial)) {
            $type = 'trial';
        } elseif (!is_null($is_status)) {
            $type = 'status';
        } elseif (!is_null($is_helper)) {
            $type = 'helper';
        }
        $stat = $this->statistics;
        return view('management.views.reports.owner', compact('stat', 'filter', 'isfilter'));
    }

    public function new_request(){
        return view('management.new_request');
    }

}
