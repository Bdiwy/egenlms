<?php

namespace App\Http\Controllers\Teacher;

use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Libirary;
use App\Models\Shortcut;
use Carbon\CarbonPeriod;
use App\Models\MemberCourse;
use Illuminate\Http\Request;
use App\Models\FamilyMembers;
use App\Models\GroupSessions;
use App\Models\TeacherSalary;
use App\Models\Cancel_request;
use App\Models\Whatsapp_sender;
use App\Models\Schedule_request;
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
        return $this->timezone = Auth::guard('teacher')->user()->timezone;
    }

    public function index(Request $request)
    {

        $teacher_id = $this->id();
        $st_timezone = $this->timezone();
        $today_search = Carbon::parse(now(), $st_timezone)->format('Y-m-d');
        $teacher_data = $this->salaryCoursesData();

        if (!empty($request->input('date'))) {
            if (str_contains($request->input('date'), 'to')) {
                $newDate = explode(' to ', $request->input('date'));
                $date1 = $newDate[0];
                $date2 = $newDate[1];
                $data = MemberCourseDetails::whereIn('class_status', ['1', '2', '5'])
                    ->where('teacher_id', $teacher_id)
                    ->where('teacher_date', '>=', $date1)
                    ->where('teacher_date', '<=', $date2)->get();
                $today = "['$date1' , '$date2']";
            } else {
                $date1 = $request->input('date');
                $data = MemberCourseDetails::whereIn('class_status', ['1', '2', '5'])->where([
                    ['teacher_id', $teacher_id],
                    ['teacher_date', $date1]
                ])->get();

                $today = "['$date1']";
            }
            $de = '';
            foreach ($data as $item) {
                $teacher_link = route('teacher.session.classRoom',[base64_decode($item->id),'2']);
                $startTime = Carbon::parse(now($this->timezone()))->addMinutes(5)->timestamp;
                $finishTime = Carbon::parse($item->teacher_time)->timestamp;

                $totalDuration = $finishTime - $startTime;
                $newTime = $totalDuration * 1000;
                if ($newTime > 1000) {
                    $de .= "
            <script>
            var ss_" . $item->id . " =  setInterval(() => {
                 $('.actions" . $item->id . "').prepend(`
                    <a type='button' class='btn btn-label-info' target='_blank' data-session_id='" . $item->id . "' href='" . $teacher_link . "'><i class='bx bx-door-open me-1'></i> Enter</a>
                 `);

                    clearInterval(ss_" . $item->id . ");
                    }, " . $newTime . ")";

                    $de .= "
            </script>
            ";
                }
            }
            return view('teacher.home', compact('data', 'today', 'today_search', 'de', 'teacher_data'));
        }
        $today = "'" . Carbon::parse(now(), $st_timezone)->format('Y-m-d') . "'";
        $data = MemberCourseDetails::whereIn('class_status', ['1', '2', '5'])->where([
            ['teacher_id', $teacher_id],
            ['teacher_date', $today_search]
        ])->get();
        $de = '';
        foreach ($data as $item) {
            $teacher_link = route('teacher.session.classRoom', [base64_decode($item->id), '2']);
            $startTime = Carbon::parse(now($this->timezone()))->addMinutes(5)->timestamp;
            $finishTime = Carbon::parse($item->teacher_time)->timestamp;

            $totalDuration = $finishTime - $startTime;
            $newTime = $totalDuration * 1000;
            if ($newTime > 1000) {
                $de .= "
            <script>
            var ss_" . $item->id . " =  setInterval(() => {
                 $('.actions" . $item->id . "').prepend(`
                    <a type='button' class='btn btn-label-info' target='_blank' data-session_id='" . $item->id . "' href='" . $teacher_link . "'><i class='bx bx-door-open me-1'></i> Enter</a>
                 `);

                    clearInterval(ss_" . $item->id . ");
                    }, " . $newTime . ")";

                $de .= "
            </script>
            ";
            }
        }
        return view('teacher.home', compact('data', 'today', 'today_search', 'de', 'teacher_data'));
    }

    private function salaryCoursesData()
    {
        $month_sessions = MemberCourseDetails::where('member_course_details.teacher_id', $this->id)
            ->whereIn('class_status', [1, 2])
            ->whereMonth('teacher_date', Carbon::parse(now($this->timezone))->month)
            ->leftJoin('groups', 'member_course_details.group_id', '=', 'groups.id')
            ->select('member_course_details.*', 'groups.t_hour_rate as hour_rate')
            ->get();
        $estimated_salary = 0;
        $salary_til_now = 0;
        $fines = 0;

        $t_hour_rate = Auth::guard('teacher')->user()->hour_rate;

        $total_hours = 0;
        $remaining_hours = 0;
        $taken_hours = 0;


        foreach ($month_sessions as $session) {
            $duration = $session->duration / 60;
            $total_hours += $duration;
            if (in_array($session->status, [4, 8])) {
                if (!is_null($session->group_id)) {
                    $hour_rate = $session->hour_rate;
                } else {
                    $hour_rate = $t_hour_rate;
                }
                $taken_hours += $duration;
                $salary_til_now += $hour_rate * $duration;
            } else if (in_array($session->status, [1, 2, 10])) {
                if (!is_null($session->group_id)) {
                    $hour_rate = $session->hour_rate;
                } else {
                    $hour_rate = $t_hour_rate;
                }
                $remaining_hours += $duration;
                $estimated_salary += $hour_rate * $duration;
            } else if ($session->status == 3) {
                if (!is_null($session->group_id)) {
                    $hour_rate = $session->hour_rate;
                } else {
                    $hour_rate = $t_hour_rate;
                }
                $fines += $hour_rate * $duration;
            }
        }
        return [$estimated_salary, $salary_til_now, $fines, $total_hours, $remaining_hours, $taken_hours];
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
                if (in_array($member_course->status, ['0', '1', '2', '3'])) {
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
    public function library(Request $request)
    {
        $query = $request->query('query');
        $selectedCategory = $request->query('filter');

        if (!is_null($query) && is_null($selectedCategory)) {
            $posts = Libirary::where('category_id', '!=', null)
                ->when(!is_null($query), function ($queryBuilder) use ($query) {
                    return $queryBuilder->where('name', 'LIKE', "%$query%");
                })
                ->paginate(100);
        } else if (is_null($query) && !is_null($selectedCategory)) {
            $category = Libirary::select('kind', 'id')->where([['category_id', '=', null], ['name', '=', $selectedCategory]])->first();
            $posts = Libirary::where([['kind', '=', $category->id], ['category_id', '!=', null]])->paginate(100);
        } else if (!is_null($query) && !is_null($selectedCategory)) {
            $category = Libirary::select('kind', 'id')->where([['category_id', '=', null], ['name', '=', $selectedCategory]])->first();
            $posts = Libirary::where([['kind', '=', $category->id], ['category_id', '!=', null], ['name', 'LIKE', "%$query%"]])->paginate(100);
        } else {
            $posts = Libirary::where('category_id', '!=', null)->paginate(100);
        }

        $categories = Libirary::where('type', 'category')->get();

        return view('teacher.views.library', compact('posts', 'categories', 'query', 'selectedCategory'));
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
            $class_duration = MemberCourseDetails::select('duration')->find($request->class_id);

            $parent_tz = $this->timezone(); # get parent tz from DB
            $system_tz = system_tz(); # get system tz from DB

            $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
            $duration = $class_duration->duration;
            $checkTeacher = checkAvailablitiyTeacher($this->id(), $teacher_time, $duration);
            if ($checkTeacher[0]) {
                Cancel_request::create([
                    "class_id" => $request->class_id,
                    "user_id" => $this->id(),
                    "to_user" => $request->parent_id,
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
            $session = MemberCourseDetails::select('type', 'parent_id')->find($request->class_id);
            if ($session->type == "2") {
                return response()->json([
                    'msg'   => "Can't makeup for Trial session ",
                    'status' => 0
                ]);
            }
            Cancel_request::create([
                "class_id" => $request->class_id,
                "user_id" => $this->id(),
                "to_user" => $session->parent_id,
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
        $today = Carbon::parse(now(system_tz()))->format('Y-m-d h:i');

        $class_duration = MemberCourseDetails::find($request->class_id);
        if ($class_duration->status == '1' and is_null($class_duration->t_start_at)) {
            MemberCourseDetails::find($request->class_id)->update([
                "status"    => '2',
                "t_start_at"    => $today,
            ]);
            return response()->json([
                'status' => '2',
                'link_class'  => meating_link_from_session($request->class_id)

            ]);
        }

        if ($class_duration->status == '2' and is_null($class_duration->t_start_at)) {
            MemberCourseDetails::find($request->class_id)->update([
                "status"    => '10',
                "t_start_at"    => $today,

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
                $filename .= $this->uploadFile($file, 'homework');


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
        $member_course_id = MemberCourseDetails::select('group_id', 'type', 'member_course_id', 'student_id', 'active_course_id', 'parent_id')->where('id', $request->class_id)->first();
        if ($member_course_id->group_id != null && $member_course_id->type == 3) {
            //sth
        } else {
            if ($member_course_id->type != "2") {
                $total_course__sessions = MemberCourseDetails::where('member_course_id', $member_course_id->member_course_id)->orderBy('student_date', 'ASC')->get();
                $last_session = $total_course__sessions->last();
                if ($last_session->id == $request->class_id) {
                    $this->renew_course($request->class_id);
                }
            }
        }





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
            'video' => 'nullable|mimetypes:video/mp4|max:10480',
        ], [
            // 'video.required' => 'Please upload a video file.',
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
        $data = $this->whatsappSender("$sendToGroup", "$message");

        $member_course_id = MemberCourseDetails::select('member_course_id')->where('id', $request->class_id)->first()->member_course_id;
        $total_course__sessions = MemberCourseDetails::where('member_course_id', $member_course_id)->orderBy('student_date', 'ASC')->get();
        $last_session = $total_course__sessions->last();
        if ($last_session->id == $request->class_id && $last_session->type != "2") {
            $this->renew_course($request->class_id);
        }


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
        $course_memebr_id = MemberCourseDetails::select('day', 'student_id', 'student_date', 'member_course_id', 'parent_id')->where('id', $class_id)->first();
        MemberCourse::find($course_memebr_id->member_course_id)->update([
            'status' => '5',
        ]);
        MemberCourseDetails::where('member_course_id', $course_memebr_id->member_course_id)->update([
            'class_status' => '5',
        ]);
        # 1-> Non-Recurring ## 2-> Recurring
        $get_parent_details = Student::select('id', 'invoice_type', 'currency', 'payment_method', 'timezone', 'invoice_payment_type')->where('id', $course_memebr_id->parent_id)->first();
        if ($get_parent_details->invoice_type == '2') {
            // is recurring
            $prfix = substr(system_details()->company_name, 0, 2);
            $serialNumber__course = $prfix . random_int(10000, 99999);
            while (MemberCourse::where('serial', $serialNumber__course)->exists()) {
                $serialNumber__course = $prfix . random_int(10000, 99999);
            }
            $new_course = MemberCourse::find($course_memebr_id->member_course_id)->replicate();
            $new_course->serial = $serialNumber__course;
            // $new_course->start_date = 'j';
            $new_course->status = '2';
            $new_course->has_invoice = '0';
            $new_course->save();

            $last_session = $course_memebr_id;  # last session in previous course
            $last_session__day = day_name($last_session->day, 'short'); # short day name of last session
            $last_session__date = $last_session->student_date; # date of last session
            $his__schedual = MemberCourse::select('course_id', 'total_hours', 'schedule')->where('id', $course_memebr_id->member_course_id)->first();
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

                if (
                    $item['value'] === $searchValue
                ) {
                    $found = true;
                }
            }
            if ($nextValue !== null) {
                // return "Next value after '$searchValue' is: $nextValue";
                $next_schedual__day = day_code($nextValue);
                $specificDate = Carbon::create($last_session__date)->copy()->addDay(1); // Replace with your desired date
                $targetDay = $next_schedual__day;
                $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;
                $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);
                $new_date_of_makup = $firstSundayAfter->toDateString();
                $new_course_will_started_at = date('Y-m-d', strtotime("$new_date_of_makup"));
                $new_course->start_date = $new_course_will_started_at;
            } else {
                // return "No value found after '$searchValue' ". end($collection)['value'];
                $next_schedual__day = day_code(reset($collection)['value']);
                $specificDate = Carbon::create($last_session__date)->copy()->addDays(2); // Replace with your desired date
                $targetDay = $next_schedual__day;
                $daysToAdd = ($targetDay - $specificDate->dayOfWeek + 6) % 7;
                $firstSundayAfter = $specificDate->copy()->addDays($daysToAdd);
                $new_date_of_makup = $firstSundayAfter->toDateString();
                $new_course_will_started_at = date('Y-m-d', strtotime("$new_date_of_makup"));
                $new_course->start_date = $new_course_will_started_at;
            }

            $startDate = Carbon::createFromFormat('Y-m-d', $new_course_will_started_at); # start date of course getting from user
            $dateRange = CarbonPeriod::create($startDate->format('Y-m-d'), $startDate->addMonth(1)->format('Y-m-d')); # add one month on date given
            $dates = array_map(fn ($date) => $date->format('Y-m-d r'), iterator_to_array($dateRange)); # return 3dd al 2yam by dates in period
            $arry_of_dates = [];
            $final_schedual = [];
            $total_member_course_duration = 0;
            $total_member_course_price = 0;
            foreach ($dates as $index => $date) {
                $first_section = explode(
                    ',',
                    $date
                );
                $date = explode(' ', $first_section[0]);
                $arry_of_dates[$index]['date'] = $date[0]; # get all dates in this period like 2023-07-30,2023-07-31
                $arry_of_dates[$index]['name'] = $date[1]; # get all day name in this period like Sun,Mon

            }
            foreach ($arry_of_dates as $index1 => $arry_of_date) {
                foreach ($collection as $index2 => $sched) {
                    // return $sched['value'];
                    $contains = str_contains($sched['value'], $arry_of_date['name']);
                    if ($contains == true) {
                        if (($his__schedual->total_hours * 60) > $total_member_course_duration) {
                            $final_schedual[$index1]['date'] = $arry_of_date['date'];
                            $final_schedual[$index1]['name'] = $arry_of_date['name'];
                            $final_schedual[$index1]['time'] = $sched['time'];
                            $final_schedual[$index1]['duration'] = $sched['duration'];
                            $total_member_course_duration += $sched['duration'];
                        }
                    }
                }
            }
            $teacher_tz = $this->timezone(); # get tz from DB
            $parent_tz  = $get_parent_details->timezone; # get parent tz from DB
            $system_tz  = system_tz(); # get system tz from DB
            foreach ($final_schedual as $schedual_item) {

                $date =  date("Y-m-d", strtotime($schedual_item['date']));
                $time =  date("H:i", strtotime($schedual_item['time']));

                $student_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
                $teacher_time = convertTimezone($student_time, $parent_tz, $teacher_tz); # get teacher time from student time (helper function in  public_helper.php)
                $system_time = convertTimezone($student_time, $parent_tz, $system_tz); # get teacher time from student time (helper function in  public_helper.php)

                $duration = $schedual_item['duration'];
                $teacher_id = $this->id();
                $checkTeacher = checkAvailablitiyTeacher($teacher_id, $teacher_time, $duration);


                if ($checkTeacher[0]) {
                    # this is mean no classes found in this date and time according to teacher
                    $classesinputs['parent_id']             = $get_parent_details->id;
                    $classesinputs['student_id']            = $course_memebr_id->student_id;
                    $classesinputs['teacher_id']            = $teacher_id;
                    $classesinputs['admin_date']            = date('Y-m-d', strtotime($system_time));
                    $classesinputs['student_date']          = $student_time;
                    $classesinputs['teacher_date']          = date('Y-m-d', strtotime($teacher_time));
                    $classesinputs['admin_time']            = date('H:i', strtotime($system_time));
                    $classesinputs['student_time']          = $student_time;
                    $classesinputs['teacher_time']          = date('H:i', strtotime($teacher_time));
                    $classesinputs['day']                   = day_code($schedual_item['name']);
                    $classesinputs['duration']              = $duration;
                    $classesinputs['status']                = 1; # stauts of class and trial from 1 to 11
                    $classesinputs['type']                  = 1; # 1 => Class || 2 => Trial
                    $classesinputs['class_status']          = 2; # Status of payment (course status)
                    $classesinputs['accounting_statement']  = 1; # 1 => paid || 2 => paid if continue || 3 => free (According teacher)
                    $classesinputs['active_course_id']      = $his__schedual->course_id;
                    $classesinputs['member_course_id']      = $new_course->id;
                    MemberCourseDetails::create($classesinputs);
                } else {
                    # this is mean classes found in this date and time according to teacher
                    session()->flash('danger', "$checkTeacher[1]");
                    // return redirect()->route('management.members.show', $student_id)->withInput();
                    return redirect()->back()->withInput();
                }
            }

            if ($get_parent_details->invoice_payment_type == '1') {
                //For Every Student

                $prfix = substr(system_details()->company_name, 0, 2);
                $serialNumber = $prfix . random_int(10000, 99999);
                while (Invoice::where('serial', $serialNumber)->exists()) {
                    $serialNumber = $prfix . random_int(10000, 99999);
                }
                $invoice = new Invoice();
                $invoice->serial = $serialNumber;
                $invoice->price = $new_course->price;
                $invoice->currency = $get_parent_details->currency;
                $invoice->status = 0;
                $invoice->due_date = date('Y-m-d', time());
                $invoice->getway = $get_parent_details->payment_method;
                $invoice->parent_id = $get_parent_details->id;
                $invoice->member_course_id = ["$new_course->id"];
                $invoice->save();

                $new_course->has_invoice = $invoice->id;
                $new_course->save();
            } else {
                // is 2 => Combined

            }
        }
    }

    public function enroll_session_request($id)
    {
        $id = base64_decode($id);
        // return $id;
        $data = Schedule_request::where('id', $id)->first();
        $teacher = $this->id();
        $student = FamilyMembers::select('name', 'age')->where('id', $data->student_id)->first();
        $fromTimezone = parent_tz($data->parent_id);
        $toTimezone = $this->timezone();
        if (!in_array($teacher, $data->members)) {
            return view('404');
        }
        if ($data->type == '2') {
            // is trial
            $datetime = date('Y-m-d H:i:s', strtotime("$data->date $data->time"));

            $teacherDateTime = convertTimezone($datetime, $fromTimezone, $toTimezone);

            return view('teacher.views.enroll_session_request', compact('data', 'student', 'teacherDateTime'));
        } else {
            // is classes
            return view('teacher.views.enroll_session_request', compact('data', 'student', 'fromTimezone', 'toTimezone'));
        }
    }

    public function enroll_session_request_store(Request $request)
    {
        // return $request;
        $request->validate([
            "item_id" => "required|numeric",
            "note" => "nullable|string",
        ]);
        $record = Schedule_request::where('id', $request->item_id);
        $members_accept = $record->first()->members_accepted;
        $accept = [];
        $teacherID = $this->id();
        if (is_null($members_accept)) {
            // echo "Key '2' does not exist in the array.";
            $accept = array([$teacherID => $request->note]);
            // array_push($members_accept, $accept);
            $data = $record->update([
                'members_accepted' => $accept
            ]);
            if ($data) {
                session()->flash('success', 'Your acceptance is submitted');
                return redirect()->back();
            } else {
                session()->flash('danger', 'Your acceptance is submitted');
                return redirect()->back();
            }
        } else {
            $dataobject = $members_accept;


            /*
            foreach ($dataobject as $item) {
                $result = collect($item)->contains(function ($value, $key) use ($teacherID) {
                    return $key === $teacherID;
                });
            if ($result) {
                // Key '2' exists in the collection
                // return 'teacher '.$teacherID.' exists in the collection.';
                    $accept = [$teacherID => $request->note];
                    array_push($members_accept, $accept);
                    $data = $record->update([
                        'members_accepted' => $members_accept
                    ]);
                    if ($data) {
                        session()->flash('success', 'Your acceptance is submitted');
                        return redirect()->back();
                    } else {
                        session()->flash('danger', 'Error, try again later');
                        return redirect()->back();
                    }
                } else {
                    session()->flash('danger', 'Your acceptance is submitted before');
                    return redirect()->back();
                }
        }
            */

            // Loop through the array and check if "2" exists as a key in each object
            foreach ($dataobject as $item) {
                if (array_key_exists($teacherID, $item)) {
                    // echo "Key '2' exist in the array.";
                    session()->flash('danger', 'Your acceptance is submitted before');
                    return redirect()->back();
                }
            }

            $accept = [$teacherID => $request->note];
            array_push($members_accept, $accept);
            $data = $record->update([
                'members_accepted' => $members_accept
            ]);
            if ($data) {
                session()->flash('success', 'Your acceptance is submitted');
                return redirect()->back();
            } else {
                session()->flash('danger', 'Error, try again later');
                return redirect()->back();
            }
        }
    }
}
