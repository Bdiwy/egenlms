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
use App\Models\Stopstudent;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class ReportsController extends Controller
{
    private $stathomePage;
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

        
        // dd($today);
        // dd($this->statistics['classQueue']);
    }

    public function index(Request $request)
    {

        $is_status = $request->input('status');
        $is_trial = $request->input('trial');
        $is_helper = $request->input('helper');
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d');
        $type = '';
        $filter = '';
        $isfilter = false;
        $flatpicker = "['" . $today . "']";
        $stopstudents=Stopstudent::where('status','1')->count();
        $array_of_dates = explode(' to ', $request->date_range);
        $count_of_array_of_dates = count($array_of_dates);
        if ($count_of_array_of_dates == 1) {
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = $from_date;
        } else {
            $from_date = explode(' to ', $request->date_range)[0];
            $to_date = explode(' to ', $request->date_range)[1];
            $flatpicker = "['$from_date','$to_date']";

        }
        if ($request->has('date_range')) {
            $isfilter = true;
            $filter = "&date_range=$from_date+to+$to_date&from_time={$request->from_time}&to_time={$request->to_time}&teacher_id={$request->teacher_id}&student_id={$request->student_id}";        
            
            
            
            $const_data = MemberCourseDetails::when($request->filled('date_range'), function ($query) use ($from_date, $to_date) {
                return $query->whereBetween('admin_date', [$from_date, $to_date]);
                })
                ->when($request->filled('from_time') && $request->filled('to_time'), function ($query) use ($request) {
                    return $query->whereBetween('admin_time', [$request->from_time, $request->to_time]);
                })
                ->when($request->filled('from_time') && !$request->filled('to_time'), function ($query) use ($request) {
                    return $query->where('admin_time', '>=', $request->from_time);
                })
                ->when($request->filled('student_id'), function ($query) use ($request) {
                    return $query->where('parent_id', $request->student_id);
                })
                ->when($request->filled('teacher_id'), function ($query) use ($request) {
                    return $query->where('teacher_id', $request->teacher_id);
                })
                ->select('id', 'teacher_id', 'student_id', 'admin_time', 'admin_date', 'student_time', 'student_date', 'teacher_time', 'teacher_date', 'duration', 'status', 'active_course_id', 'member_course_id', 'type', 'class_status', 're_status', 'reschedual_from')
                ->with('teacher', 'student', 'course_material')
                ->orderBy('admin_date');





        }else {
            $const_data = MemberCourseDetails::select('id', 'teacher_id', 'student_id', 'parent_id', 'admin_time', 'student_time', 'teacher_time', 'duration', 'status', 'active_course_id', 'member_course_id', 'type', 'class_status', 're_status', 'reschedual_from')->with('teacher', 'student', 'course_material')->where([['admin_date', $today]]);
        }
        $final_data = $const_data->whereIn('class_status', ['1', '2', '5'])->orderBy('admin_time', 'ASC')->get();

        
        if (is_null($is_status) && is_null($is_trial) && is_null($is_helper)) {
        } else if (!is_null($is_trial)) {
            $type = 'trial';
        } elseif (!is_null($is_status)) {
            $type = 'status';
        } elseif (!is_null($is_helper)) {
            $type = 'helper';
        }
        
        $stat = $this->statistics;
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

        foreach ($final_data as $item) {
            if ($item->status == 10) {
                $runningClasses += 1;
            }

            if ($item->status == "2") {
                $waitingClasses += 1;
            }

            if ($item->type == '1' or $item->type == '3') {
                // is session
                $totalClasses += 1;
                if ($item->class_status == '2') {
                    $unpaidClasses += 1;
                }
                if ($item->re_status == "11") {
                    $makupClasses += 1;
                }
                if (in_array($item->status, ['5', '6', '7'])) {
                    $reschedualClasses += 1;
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
            }

            if ($item->type == '2') {
                // is trial
                $totalTrial += 1;

                if (in_array($item->re_status, ['5', '6', '7'])) {
                    $reschedualTrial += 1;
                }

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
            "reschedualClasses" => $reschedualClasses,
            "tCancelClasses" => $tCancelClasses,
            "tAbsentClasses" => $tAbsentClasses,
            "makupClasses" => $makupClasses,
            "aCancelClasses" => $aCancelClasses,
            "unpaidClasses" => $unpaidClasses,






            'totalActiveFamilies'     => Student::where('status', 'Active')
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
            'totalSuspendedFamilies'     => Student::where('status', 'Suspended')
            ->count(),
            'Stopstudent' => FamilyMembers::where('status','stop')
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                return $query->whereBetween('created_at', [$from_date , $to_date]);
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
            'totalreturnedStudents'     => Stopstudent::where('status', 2)
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                return $query->whereBetween('created_at', [$from_date , $to_date]);
            })->count(),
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
            'EURTransactions'     => Transaction::where('currancy', 'EUR')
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
            'GBPTransactions'     => Transaction::where('currancy', 'GBP')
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
            
            'CADTransactions'     => Transaction::where('currancy', 'CAD')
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
            'Stopstudent' => FamilyMembers::where('status','stop')
            ->when($request->has('date_range')&&$request->date_range!=null, function ($query) use ($from_date , $to_date) {
                return $query->whereBetween('created_at', [$from_date , $to_date]);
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



            "totalTrial" => $totalTrial,
            "attendTrial" => $attendTrial,
            "sCancelTrial" => $sCancelTrial,
            "pendingTrial" => $pendingTrial,
            "tCancelTrial" => $tCancelTrial,
            "sAbsentTrial" => $sAbsentTrial,
            "aCancelTrial" => $aCancelTrial,
            "tAbsentTrial" => $tAbsentTrial,
            "reschedualTrial" => $reschedualTrial,
            // "runningTrial"=>$runningTrial,
            // "makupTrial"=>$makupTrial,

            "runningClasses" => $runningClasses,
            "waitingClasses" => $waitingClasses,
        ];
        $this->stathomePage['currentHour'] = $this->stathomePage['currentHour'] / 60 ;


        return view('management.views.reports.owner', compact('stat','stopstudents','flatpicker', 'filter', 'isfilter'));
    }

    public function new_request(){
        return view('management.new_request');
    }

}






