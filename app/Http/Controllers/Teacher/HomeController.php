<?php

namespace App\Http\Controllers\Teacher;

use Carbon\Carbon;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Libirary;
use App\Models\Shortcut;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\TeacherSalary;
use App\Models\Cancel_request;
use App\Models\Whatsapp_sender;
use Illuminate\Support\Facades\DB;
use App\Models\MemberCourseDetails;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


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
            $de = '';
            foreach ($data as $item) {
                $teacher_link = meating_link($item->teacher_id);
                $startTime = Carbon::parse(now($this->timezone()))->timestamp;
                $finishTime = Carbon::parse($item->teacher_time)->timestamp - 300000;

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
        $de = '';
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
                                $timeParts = explode(':', $sched->time);
                                $currentDate = Carbon::now(parent_tz($member_course->parent_id)); // Current date and time
                                $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time
                                $convertedTime = $currentDate->setTimezone($this->timezone());
                                $formattedTime = $convertedTime->format('h:i A');
                                $new_data = array(
                                    'Student name' => student_name($member_course->family_member_id),
                                    'Course name' => $member_course->course->name,
                                    'Class duration' => "<span class='badge bg-label-info'>" . $sched->duration . " (Min)</span>",
                                    'Class time' => $formattedTime,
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
        $data = MemberCourse::select('family_member_id', 'course_id', 'id')->where('teacher_id', $this->id())->whereIn('status', ['0', '1', '2', '3'])->get();
        return view('teacher.views.studentslist', compact('data'));
    }
    public function get_schedual(Request $request)
    {
        $data = MemberCourse::select('schedule', 'parent_id')->where('id', $request->id)->first();
        $schedule = json_decode($data->schedule);

        $ffe = '<table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Week Days</th>
                                <th>Time</th>
                                <th>Duration</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0" id="schedule-body">
                        ';

        // for ($i=0;$i<count($schedule);$i++)
        foreach ($schedule as $resq) {
            $ffe .= '
                            <tr>
                                <td>' . day_name(day_code($resq->value)) . '</td>  
                                <td>';
            $timeParts = explode(':', $resq->time);

            // Create a Carbon instance for the current date and set the time
            $currentDate = Carbon::now(parent_tz($data->parent_id)); // Current date and time
            $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time

            // Convert the time to the desired timezone
            $convertedTime = $currentDate->setTimezone($this->timezone());

            // Format the converted time as 'h:i a'
            $formattedTime = $convertedTime->format('h:i A');

            // Display or use the formatted time
            $ffe .= $formattedTime;
            $ffe .= '</td>  
                                <td>' . $resq->duration . ' min</td>  
                            </tr>
            ';
        }

        $ffe .= '
                          
                        </tbody>
                    </table>';

        return response()->json([
            'msg' => 1,
            'daty' => $ffe,
            'status' => '1',
        ]);
    }
    public function salary()
    {
        $teacher_salaries = TeacherSalary::where('teacher_id', $this->id())->orderBy('id', 'DESC')->get();
        $data = $teacher_salaries;
        $counter = 1;
        return view('teacher.views.salary', compact('data', 'counter'));
    }
    public function library()
    {
        $posts = Libirary::where('category_id', '!=', null)->paginate(100);
        return view('teacher.views.library', compact('posts'));
    }
    public function privacyPolicy()
    {
        return view('teacher.views.privacy');
    }

    public function report()
    {

        return view('teacher.views.report');
    }

    public function history($id)
    {

        $data = MemberCourseDetails::select('teacher_date', 'teacher_time', 'teacher_id', 'active_course_id', 'student_id', 'duration', 'summary', 'homework', 'note', 'files', 'status')->where('member_course_id', $id)->orderBy('id', 'ASC')->get();

        return view('teacher.views.history', compact('data'));
    }
    public function history_lesson($id)
    {

        $data = MemberCourseDetails::select('teacher_date', 'teacher_time', 'teacher_id', 'active_course_id', 'student_id', 'duration', 'summary', 'homework', 'note', 'files', 'status')->where('student_id', $id)->orderBy('student_date', 'ASC')->get();

        return view('teacher.views.history', compact('data'));
    }

    public function salary_details($id)
    {

        $teacher_salaries = TeacherSalary::select('from_date', 'to_date')->where('id', base64_decode($id))->first();

        $data = MemberCourseDetails::select('teacher_date', 'teacher_time', 'teacher_id', 'active_course_id', 'student_id', 'duration', 'summary', 'homework', 'note', 'files', 'status')
            ->where('teacher_date', '>=', $teacher_salaries->from_date)
            ->where('teacher_date', '<=', $teacher_salaries->to_date)
            ->orderBy('teacher_date', 'ASC')
            ->get();

        return view('teacher.views.historysalary', compact('data'));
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
            "type" => "2",
            "user_id" => $this->id(), # 1-> student # 2-> teacher
        ]);
        if ($short) {
            session()->flash('success', 'successfully');
            return redirect()->back();
        } else {

            session()->flash('danger', 'Error, try again');
            return redirect()->back();
        }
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
                    'msg' => "Sent request successfully, You still have to be in the class on time until you receive a response from Admin ",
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
                "user_type" => '2', # 1-> student # 2-> teacher
            ]);

            return response()->json([
                'msg' => "Sent request successfully, You still have to be in the class on time until you receive a response from Admin ",
                'status' => 1
            ]);
        }
        return response()->json([
            'msg' => "Bad entries",
            'status' => 0
        ]);
    }


    public function change_class_status(Request $request)
    {
        $class_duration = MemberCourseDetails::where('id', $request->class_id)->first();
        if ($class_duration->status == '1') {
            MemberCourseDetails::find($request->class_id)->update([
                "status"    => '2'
            ]);
            return response()->json([
                'status' => '2',
                'link_class'  => meating_link_from_session($request->class_id)

            ]);
        }
        if ($class_duration->status == '2') {
            MemberCourseDetails::find($request->class_id)->update([
                "status"    => '10'
            ]);
            return response()->json([
                'status' => '10'
            ]);
        }
    }

    public function classes_end(Request $request)
    {
        DB::beginTransaction();

        $request->validate([
            'class_id' => 'required|numeric',
            'homework' => 'required|string',
            'summary' => 'required|string',
            'notes' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,pdf|max:2048',
        ]);

        $filename = null;

        if ($request->hasFile('images')) {
            $files = $request->file('images');
            $lastItem = end($files);

            foreach ($files as $file) {
                $filename .= $this->uploadFile($file, 'uploads');

                if ($file !== $lastItem) {
                    $filename .= ',';
                }
            }
        }

        MemberCourseDetails::find($request->class_id)->update([
            'status' => '8',
            'homework' => $request->homework,
            'summary' => $request->summary,
            'note' => $request->notes,
            'files' => $filename,
        ]);

        DB::commit();
        session()->flash('success', 'End class successfully');
        return redirect()->route('teacher.home');

        DB::rollBack();
        session()->flash('danger', 'Error, please try again');
        return redirect()->route('teacher.home');
    }

    public function classes_absent(Request $request)
    {
        // try {
        DB::beginTransaction();

        $request->validate([
            'class_id' => 'required|numeric',
            'note' => 'nullable|string',
            'video' => 'required|mimetypes:video/mp4|max:10480',
        ], [
            'video.required' => 'Please upload a video file.',
            'video.mimetypes' => 'The uploaded file must be in MP4 format.',
            'video.max' => 'The video file size must not exceed 10 MB.',
        ]);

        $familymember = MemberCourseDetails::select('parent_id', 'student_id')->where('id', $request->class_id)->first();
        $familymemberData = FamilyMembers::select('name')->where('id', $familymember->student_id)->first();
        $student_name = $familymemberData->name;

        $parentData = Student::select('phone', 'group_id')->where('id', $familymember->parent_id)->first();
        $sendToGroup = $parentData->group_id;
        $sendTonumber = $parentData->phone;

        $message = "*CLASS NOTIFICATION*\n*Student Name: $student_name*\n\nThe teacher has Marked the class for $student_name as an ABSENT Because our Admins at " . system_details()->company_name . " did not receive any notice from your side at least 1 hour before the class time.\n\n*There will be no Make-up class or adjustment in the invoice for this class.*\n\nPLEASE CHECK OUT THE POLICY FOR MORE DETAILS ABOUT ABSENCES :" . route('student.privacy') . "\n\n*Note:* If you have already informed our Admins in advance for this leave, please chat us.";

        $filename = null;

        if ($request->hasFile('video')) {
            $files = $request->file('video');
            $filename = $this->uploadFile($files, 'uploads');
        }

        MemberCourseDetails::find($request->class_id)->update([
            'status' => '4',
            'note' => $request->note,
            'files' => $filename,
        ]);

        // edit this function to check parent notification channel and send the report via it
        Whatsapp_sender::create([
            'is_private' => '0',
            'group_id' => $sendToGroup,
            'number' => $sendTonumber,
            'alt_group' => system_details()->group_id,
            'message' => $message,
        ]);

        DB::commit();
        session()->flash('success', 'Class marked as absent successfully');
        return redirect()->route('teacher.home');
        // } catch (\Exception $e) {
        DB::rollBack();
        session()->flash('danger', 'Error marking class as absent. Please try again.');
        return redirect()->route('teacher.home');
        // }

    }

    public function renew_course($class_id)
    {
        $course_memebr_id = MemberCourseDetails::select('member_course_id', 'parent_id')->where('id', $class_id)->first();
        MemberCourse::where('id', $course_memebr_id->member_course_id)->update([
            'status' => '5',
        ]);
        MemberCourseDetails::where('member_course_id', $course_memebr_id->member_course_id)->update([
            'class_status' => '5',
        ]);
        # 1-> Non-Recurring ## 2-> Recurring
        $get_parent_details = Student::select('invoice_type', 'invoice_payment_type')->where('id', $course_memebr_id->parent_id)->first();
        if ($get_parent_details->invoice_type == '2') {
            // is recurring
            if ($get_parent_details->invoice_payment_type == '1') {
                //For Every Student
                $prfix = substr(system_details()->company_name, 0, 2);
                $serialNumber__course = $prfix . random_int(10000, 99999);
                while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                    $serialNumber__course = $prfix . random_int(10000, 99999);
                }
                $new_course = MemberCourse::find($course_memebr_id->member_course_id)->replicate();
                $new_course->serial = $serialNumber__course;
                $new_course->start_date = 'j';
                $new_course->status = '2';
                $new_course->has_invoice = '0';
            } else {
                // is 2 => Combined

            }
        }





        // auto make-up will applay
        $sourse__id_session = MemberCourseDetails::select('active_course_id', 'id', 'student_id', 'teacher_id', 'parent_id', 'member_course_id')->where('id', $class_id)->first();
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
            $classesinputs['admin_id']              = Auth::guard('admin')->user()->id;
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

        // send message two times for parent and teacher
        Whatsapp_sender::create([
            'is_private' => '0',
            'group_id' => $sendToGroupParent,
            'number' => $sendTonumberParent,
            'alt_group' => system_details()->group_id,
            'message' => $messageParent
        ]);
    }
}
