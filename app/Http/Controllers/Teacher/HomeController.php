<?php

namespace App\Http\Controllers\Teacher;

use Illuminate\Support\Facades\Auth;
use App\Models\MemberCourseDetails;
use App\Models\FamilyMembers;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Cancel_request;


class HomeController extends Controller
{
    private $id;
    private $timezone;
    public function id()
    {
        return $this->id = Auth::guard('teacher')->user()->id;
    }
    public function timezone()
    {
        return $this->id = Auth::guard('teacher')->user()->timezone;
    }
    public function index(Request $request)
    {

        $teacher_id = $this->id();
        $st_timezone = $this->timezone();
        $today_search = Carbon::parse(now(), $st_timezone)->format('Y-m-d');


        if (!empty($request->input('date'))) {
            if (str_contains($request->input('date'), 'to')) {
                $newDate = explode(' to ', $request->input('date'));
                $date1 = $newDate[0];
                $date2 = $newDate[1];
                $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])
                    ->where('teacher_id', $teacher_id)
                    ->where('teacher_date', '>=', $date1)
                    ->where('teacher_date', '<=', $date2)->get();
                $today = "['$date1' , '$date2']";
            } else {
                $date1 = $request->input('date');
                $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([
                    ['teacher_id', $teacher_id],
                    ['teacher_date', $date1]
                ])->get();

                $today = "['$date1']";
            }
            $de ='';
            foreach ($data as $item) {
                $teacher_link = meating_link($item->teacher_id);
                $startTime = Carbon::parse(now($this->timezone()))->timestamp;
                $finishTime = Carbon::parse($item->teacher_time)->timestamp;

                $totalDuration = $finishTime - $startTime;
                $newTime = $totalDuration * 1000;
                if ($newTime > 1000) {
                    $de .= "
            <script>
            var ss_" . $item->id . " =  setInterval(() => {
                 $('.actions" . $item->id . "').prepend(`
                    <a type='button' class='btn btn-label-success' target='_blank' data-session_id='" . $item->id . "' href='" . $teacher_link . "'><i class='bx bx-door-open me-1'></i> Enter</a>
                 `);

                    clearInterval(ss_" . $item->id . ");
                    }, " . $newTime . ")";

                    $de .= "
            </script>
            ";
                }
            }
            return view('teacher.home', compact('data', 'today', 'today_search', 'de'));
        }
        $today = "'" . Carbon::parse(now(), $st_timezone)->format('Y-m-d') . "'";
        $data = MemberCourseDetails::whereIn('class_status', ['1', '2'])->where([
            ['teacher_id', $teacher_id],
            ['teacher_date', $today_search]
        ])->get();
        $de='';
        foreach ($data as $item) {
            $teacher_link = meating_link($item->teacher_id);
            $startTime = Carbon::parse(now($this->timezone()))->timestamp;
            $finishTime = Carbon::parse($item->teacher_time)->timestamp;

            $totalDuration = $finishTime - $startTime;
            $newTime = $totalDuration * 1000;
            if ($newTime > 1000) {
                $de .= "
            <script>
            var ss_" . $item->id . " =  setInterval(() => {
                 $('.actions" . $item->id . "').prepend(`
                    <a type='button' class='btn btn-label-success' target='_blank' data-session_id='" . $item->id . "' href='" . $teacher_link . "'><i class='bx bx-door-open me-1'></i> Enter</a>
                 `);

                    clearInterval(ss_" . $item->id . ");
                    }, " . $newTime . ")";

                $de .= "
            </script>
            ";
            }
        }
        return view('teacher.home', compact('data', 'today', 'today_search', 'de'));
    }

    public function timetable()
    {
        $teacher = Auth::guard('teacher')->user();
        $arry_of_days = collect(['Sat' => null, 'Sun' => null, 'Mon' => null, 'Tue' => null, 'Wed' => null, 'Thu' => null, 'Fri' => null]);
        $arry = array('Sat' => null, 'Sun' => null, 'Mon' => null, 'Tue' => null, 'Wed' => null, 'Thu' => null, 'Fri' => null);
        // return $arry_of_days;
        // return $teacher->member_courses;
        if ($teacher->member_courses) {
            $member_courses = $teacher->member_courses;
            foreach ($member_courses as $member_course) {
                $schedule = $member_course->schedule;
                $schedule = json_decode($schedule);
                if ($schedule) {
                    foreach ($schedule as $sched) {
                        foreach ($arry_of_days->keys() as $index => $arry_of_day) {
                            // return $arry_of_day;
                            if ($sched->value == $arry_of_day) {
                                $new_data = array(
                                    'Student name' => student_name($member_course->family_member_id),
                                    'Course name' => $member_course->course->name,

                                    'Class time' => $sched->time,
                                    'Class duration' => $sched->duration,
                                );
                                $arry[$arry_of_day][] = $new_data;
                                // $arry[$arry_of_day]['data']['ourse_name'] = $member_course->course->name;
                            } else {
                            }
                        }
                    }
                }
            }
            $member_courses = $arry;

            // $member_courses = MemberCourseResource::collection($member_courses);

        } else {
            $member_courses = null;
        }
        // return $arry;

        $data = array_filter($member_courses, function ($value) {
            return $value !== null;
        });
        return view('teacher.views.timetable', compact('data'));
    }
    public function studentslist()
    {
        $data = FamilyMembers::select('id', 'name')->get();


        return view('teacher.views.studentslist', compact('data'));
    }
    public function salary()
    {
        return view('teacher.views.salary');
    }
    public function library()
    {
        return view('teacher.views.library');
    }

    public function report()
    {

        return view('teacher.views.report');
    }

    public function history($id)
    {
        $sname = student_name($id);

        $data = MemberCourseDetails::select('teacher_date', 'teacher_time', 'active_course_id', 'student_id', 'teacher_id', 'duration', 'summary', 'homework', 'note')->where('student_id', $id)->paginate(30);

        return view('teacher.views.history', compact('data', 'sname'));
    }

    public function Cancel_request(Request $request)
    {

        if ($request->type == '0') {
            // is reschedual
            $request->validate([
                "class_id" => "required|numeric",
                "parent_id" => "required|numeric",
                "date" => "required|required|date|after_or_equal:today",
                "time" => "required|date_format:H:i",
                "type" => "required",
            ]);
            $date = date("Y-m-d", strtotime($request->date));
            $time = date("H:i", strtotime($request->time));
            $class_duration = MemberCourseDetails::select('duration')->where('id', $request->class_id)->first();

            $parent_tz = $this->timezone(); # get parent tz from DB
            $system_tz = system_tz(); # get system tz from DB

            $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
            $duration = $class_duration->duration;
            $checkTeacher = checkAvailablitiyTeacher($this->id(), $teacher_time, $duration);
            if ($checkTeacher[0]) {
                Cancel_request::create([
                    "class_id" => $request->class_id,
                    "user_id" => $this->id(),
                    "status" => '0',
                    "type" => '2', # 2->is reschedual ## 1-> makup
                    "date" => $request->date,
                    "time" => $request->time,
                    "timezone" => $this->timezone(),
                    "user_type" => '2', # 1-> student # 2-> teacher
                ]);
                return response()->json([
                    'msg' => "Sent request successfully",
                    'status' => 1
                ]);
            } else {
                return response()->json([
                    'msg' => "You have another session in this time",
                    'status' => 0
                ], 200);
            }
        }

        if ($request->type == '1') {
            // is makup
            $request->validate([
                "class_id" => "required|numeric",
                "type" => "required",
            ]);
            Cancel_request::create([
                "class_id" => $request->class_id,
                "user_id" => $this->id(),
                "status" => '0',
                "type" => '1', # 2->is reschedual ## 1-> makup
                "timezone" => $this->timezone(),
                "user_type" => '1', # 1-> student # 2-> teacher
            ]);

            return response()->json([
                'msg' => "Sent request successfully",
                'status' => 1
            ]);
        }
        return response()->json([
            'msg' => "Bad entries",
            'status' => 0
        ]);
    }


    public function change_class_status (Request $request)
    {
        $class_duration = MemberCourseDetails::where('id',$request->class_id)->first();
        if($class_duration->status == '1') {
            MemberCourseDetails::find($request->class_id)->update([
                "status"    => '2'
            ]);
            return response()->json([
                'status' => '2'
            ]);
        }
        if($class_duration->status == '2') {
            MemberCourseDetails::find($request->class_id)->update([
                "status"    => '10'
            ]);
            return response()->json([
                'status' => '10'
            ]);
        }


    }
}
