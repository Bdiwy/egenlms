<?php

namespace App\Http\Controllers\Teacher;

use App\Models\DefaultMemberCourse;
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Libirary;
use App\Models\Advertis;
use App\Models\Shortcut;
use Carbon\CarbonPeriod;
use App\Models\MemberCourse;
use Exception;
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
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
    private $id;
    private $timezone;

    public function deleteStudent($id)
    {
        Advertis::where('id', $id)->update([
            'close_teacher' => json_encode(array_merge(
                json_decode(Advertis::find($id)->close_teacher, true) ?? [],
                [auth('teacher')->user()->id]
            )),
        ]);

        return redirect()->back();
    }

    public function index(Request $request)
    {

        $teacher_id = $this->id();
        $st_timezone = $this->timezone();
        $setting_date = Setting::first();
        $today_search = Carbon::parse(now(), $st_timezone)->format('Y-m-d');
        $teacher_data = $this->salaryCoursesData();

        if (!empty($request->input('date'))) {
            if (str_contains($request->input('date'), 'to')) {

                $newDate = explode(' to ', $request->input('date'));
                $date1 = $newDate[0];
                $date2 = $newDate[1];
                $data = MemberCourseDetails::with('member_course')->whereIn('class_status', ['1', '2', '5'])
                    ->where('teacher_id', $teacher_id)
                    ->where('teacher_date', '>=', $date1)
                    ->where('teacher_date', '<=', $date2)
                    ->orderBy('teacher_date') // Order by teacher_date
                    ->orderBy('teacher_time') // Then order by teacher_time
                    ->get();
                $today = "['$date1' , '$date2']";
            } else {

                $date1 = $request->input('date');
                $data = MemberCourseDetails::with('member_course')->whereIn('class_status', ['1', '2', '5'])
                    ->where('teacher_id', $teacher_id)
                    ->where('teacher_date', $date1)
                    ->orderBy('teacher_time') // Order by teacher_time
                    ->get();
                $today = "['$date1']";
            }
            return view('teacher.home', compact('data', 'today', 'today_search', 'teacher_data'));
        }

        $today = "'" . Carbon::parse(now(), $st_timezone)->format('Y-m-d') . "'";
        $data = MemberCourseDetails::with('member_course')->whereIn('class_status', ['1', '2', '5'])->where([
            ['teacher_id', $teacher_id],
            ['teacher_date', $today_search]
        ])->orderBy('teacher_time')->get();
        $tomorrow_sessions = MemberCourseDetails::with('member_course')->whereIn('class_status', ['1', '2', '5'])->where([
            ['teacher_id', $teacher_id],
            ['teacher_date', Carbon::parse(now(), $st_timezone)->addDay()->format('Y-m-d')]
        ])->whereTime('teacher_time', '>=', '00:00')->whereTime('teacher_time', '<=', '01:00')->orderBy('teacher_time')->get();

        $yesterday_sessions = MemberCourseDetails::with('member_course')->whereIn('class_status', ['1', '2', '5'])->where([
            ['teacher_id', $teacher_id],
            ['teacher_date', Carbon::parse(now(), $st_timezone)->subDay()->format('Y-m-d')]
        ])->whereIn('status', [2, 10])->orderBy('teacher_time')->get();


        return view('teacher.home', compact('data', 'today', 'today_search', 'teacher_data', 'tomorrow_sessions', 'yesterday_sessions'));
    }

    public function id()
    {
        return $this->id = Auth::guard('teacher')->user()->id;
    }

    public function timezone()
    {
        return $this->timezone = Auth::guard('teacher')->user()->timezone;
    }

    private function salaryCoursesData()
    {
        $teacher = Auth::guard('teacher')->user();
        $setting = Setting::select('start_date', 'end_date')->first();
        $currentMonth = date('m');
        $currentYear = date('Y');
        if ($setting->start_date > $setting->end_date && $setting->end_date != 0) {
            $start_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $setting->start_date);
            $end_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth + 1, $setting->end_date);
        } else {
            if ($setting->end_date == '0') {
                $lastDayOfMonth = date('t');
                $start_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $setting->start_date);
                $end_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $lastDayOfMonth);
            } else {
                $start_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $setting->start_date);
                $end_date = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $setting->end_date);
            }
        }
        $month_sessions = $teacher->member_course_datails()
            ->whereIn('class_status', [1,-1,3,4, 2, 5])
            ->whereDate('teacher_date', '>=', $start_date)
            ->whereDate('teacher_date', '<=', $end_date)
            ->leftJoin('groups', 'member_course_details.group_id', '=', 'groups.id')
            ->select('member_course_details.*', 'groups.t_hour_rate as hour_rate')
            ->get();

        $estimated_salary = 0;
        $salary_til_now = 0;
        $fines = 0;

        $t_hour_rate = $teacher->hour_rate;

        $total_hours = 0;
        $remaining_hours = 0;
        $taken_hours = 0;


        foreach ($month_sessions as $session) {


            $duration = $session->duration / 60;
            $total_hours += $duration;
            if (in_array($session->status, [4, 8])) {
                if (!is_null($session->group_id)) {
                    if (is_null($session->price)) {
                        $hour_rate = $t_hour_rate;
                    }
                } else {
                    $hour_rate = $t_hour_rate;
                }
                if (is_null($session->group_id) and !is_null($session->price)) {
                    $salary_til_now += $session->price;
                    $estimated_salary += $session->price;
                } else {
                    if ($session->accounting_statement == 1) {
                        $salary_til_now += $hour_rate * $duration;
                        $estimated_salary += $hour_rate * $duration;
                    } else if ($session->accounting_statement == 2) {
                        $courses = MemberCourse::where([['parent_id', $session->parent_id], ['family_member_id', $session->student_id]])->whereIn('status', [1,-1,3,4, 2, 5]);
                        if ($courses->count() > 0) {
                            $salary_til_now += $hour_rate * $duration;
                            $estimated_salary += $hour_rate * $duration;
                        }
                    }
                }

                $taken_hours += $duration;
            } else if (in_array($session->status, [1, 2, 10])) {
                if (!is_null($session->group_id)) {
                    $hour_rate = $session->hour_rate;
                } else {
                    $hour_rate = $t_hour_rate;
                }
                $remaining_hours += $duration;
                $estimated_salary += $hour_rate * $duration;
            } else if ($session->status == 3) {
                $fines += $teacher->fine_per_hour;
                $salary_til_now -= $teacher->fine_per_hour;
                $estimated_salary -= $teacher->fine_per_hour;
            }
        }
        return [$estimated_salary, $salary_til_now, $fines, $total_hours, $remaining_hours, $taken_hours];
    }

    public function timetable()
    {
        $id = Auth::guard('teacher')->user()->id;
        $teacher_schedule = $this->getTeacherSchedule($id);
        $data = Teacher::findOrFail($id);
        $resource['action'] = 'Timetable';
        $total_teaching_hours_in_minutes = $data->member_course_datails()
            ->where(function ($query) {
                $query->where([['status', '=', 4]])
                    ->orWhere([['status', '=', 8]]);
            })
            ->sum('duration');
        $total_teaching_hours = $total_teaching_hours_in_minutes / 60;
        $array_of_teacher_students = $data->member_courses()->whereIn('status', ['1', '2'])->distinct('family_member_id')->get();

        $count_of_teacher_students = count($array_of_teacher_students->pluck('family_member_id'));
        $list_of_teacher_students = FamilyMembers::whereIn('id', $array_of_teacher_students->pluck('family_member_id'))->get();

        return view('teacher.views.timetable', compact(
            'data',
            'total_teaching_hours',
            'resource',
            'count_of_teacher_students',
            'list_of_teacher_students',
            'teacher_schedule'
        ));
    }

    public function updateTeacherAvailability(Request $request)
    {
        $selectedCells = json_decode($request->selectedCells);
        $status = $request->availability;

        $teacher = Auth::guard("teacher")->user();
        $id = $teacher->id;

        if (is_null($teacher)) {
            return response()->json(["msg" => "Teacher Not Found", "status" => -1]);
        }

        if ($status == 8) {
            // Remove selected cells from both available and not available schedules
            $availableTeacherCourse = MemberCourse::where([["teacher_id", $id], ["status", 6]])->first();
            $notAvailableTeacherCourse = MemberCourse::where([["teacher_id", $id], ["status", 7]])->first();

            if ($availableTeacherCourse) {
                $availableTimes = json_decode($availableTeacherCourse->schedule);
                $availableTimes = array_diff($availableTimes, $selectedCells);
                $availableTeacherCourse->update([
                    "schedule" => json_encode(array_values($availableTimes)),
                ]);
            }

            if ($notAvailableTeacherCourse) {
                $notAvailableTimes = json_decode($notAvailableTeacherCourse->schedule);
                $notAvailableTimes = array_diff($notAvailableTimes, $selectedCells);
                $notAvailableTeacherCourse->update([
                    "schedule" => json_encode(array_values($notAvailableTimes)),
                ]);
            }

            return response()->json(["msg" => "Successfully Updated Availability!", "status" => 1]);
        } else {
            // Define the statuses
            $availableStatus = 6;
            $notAvailableStatus = 7;

            // Define the opposite status
            $oppositeStatus = $status == $availableStatus ? $notAvailableStatus : $availableStatus;

            // Get the existing opposite schedule
            $oppositeCourse = MemberCourse::where([["teacher_id", $id], ["status", $oppositeStatus]])->first();
            if ($oppositeCourse) {
                $oppositeSchedule = json_decode($oppositeCourse->schedule, true);
                $updatedOppositeSchedule = array_diff($oppositeSchedule, $selectedCells);
                $oppositeCourse->update([
                    "schedule" => json_encode(array_values($updatedOppositeSchedule)),
                ]);
            }


            // Handle available (status 6) and not available (status 7)
            $existingAvailabilityCourse = MemberCourse::where([["teacher_id", $id], ["status", $status]])->first();

            if (is_null($existingAvailabilityCourse)) {
                MemberCourse::create([
                    "teacher_id" => $id,
                    "schedule" => json_encode($selectedCells),
                    "status" => $status,
                ]);
            } else {
                // Merge the new selected cells with the existing schedule
                $currentSchedule = json_decode($existingAvailabilityCourse->schedule, true);
                $updatedSchedule = array_unique(array_merge($currentSchedule, $selectedCells));
                $existingAvailabilityCourse->update([
                    "schedule" => json_encode(array_values($updatedSchedule)),
                ]);
            }

            return response()->json(["msg" => "Successfully Updated Availability!", "status" => 1]);
        }
    }

    public function getTeacherSchedule($teacher_id)
    {
        $data = Teacher::find($teacher_id);
        $arr_of_hours = [];

        $startTime = strtotime('23:45');
        for ($i = 0; $i < 96; $i++) {

            $hour = date('H:i', $startTime = strtotime("+15 minutes", $startTime));
            $arr_of_hours[] = $hour;
        }
        $arry_of_days = collect([
            'Sat' => $arr_of_hours, 'Sun' => $arr_of_hours, 'Mon' => $arr_of_hours,
            'Tue' => $arr_of_hours, 'Wed' => $arr_of_hours, 'Thu' => $arr_of_hours, 'Fri' => $arr_of_hours
        ]);
        // $arry_of_hours=collect(['Sat'=>null,'Sun'=>null,'Mon'=>null,'Tue'=>null,'Wed'=>null,'Thu'=>null,'Fri'=>null]);
        $arry = array(
            '0' => $arr_of_hours, '1' => $arr_of_hours, '2' => $arr_of_hours,
            '3' => $arr_of_hours, '4' => $arr_of_hours, '5' => $arr_of_hours, '6' => $arr_of_hours
        );
        $courses = $data->member_courses()->whereIn('status', [1, 2, 6, 7])->get();
        if ($courses) {
            $member_courses = $courses;
            foreach ($member_courses as $member_course) {
                $schedule = $member_course->schedule;
                $schedule = json_decode($schedule);
                if ($schedule) {
                    if (in_array($member_course->status, [6, 7])) {
                        $availability = $member_course->status == 6 ? true : false;
                        foreach ($schedule as $int) {
                            list($day, $time) = convertIntToDaytime($int);
                            $arry[$day][$time] = ["availability" => $availability];
                        }
                    } else {
                        foreach ($schedule as $sched) {
                            foreach ($arry_of_days as $index => $arry_of_day) {
                                if (day_name_fun($sched->value) == day_name_fun($index)) {

                                    $new_data_v1 = ['student_name' => $member_course->family_member->name, 'duration' => $sched->duration, 'student_id' => $member_course->family_member_id, 'course_id' => $member_course->id, 'course_status' => $member_course->status];


                                    $timeParts = explode(':', $sched->time);

                                    // Create a Carbon instance for the current date and set the time
                                    // $currentDate = Carbon::now(parent_tz($member_course->parent_id)); // Current date and time
                                    $currentDate = $this->getCurrentTimeInTimezone(parent_tz($member_course->parent_id)); // Current date and time

                                    $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time

                                    // Convert the time to the desired timezone
                                    $convertedTime = $currentDate->setTimezone(teacher_tz($member_course->teacher_id));

                                    // Format the converted time as 'h:i a'
                                    $formattedTime = $convertedTime->format('H:i');

                                    $newindex = $this->convertTimeAndGetDayIndex(date("H:i", strtotime($sched->time)), day_name(day_name_fun($sched->value)), teacher_tz($member_course->teacher_id), parent_tz($member_course->parent_id));
                                    $arry[$newindex][$formattedTime] = $new_data_v1;
                                }
                            }
                        }
                    }
                }
            }
            // return $member_courses =$arry;
            return $arry;
        } else {
            $member_courses = null;
        }
    }
    function convertTimeAndGetDayIndex($time, $day, $fromTimezone, $toTimezone)
    {

        // Create a Carbon instance for the given time, day, and timezone
        $dateTimeString = $day . ' ' . $time;
        $dateTime = Carbon::createFromFormat('l H:i', $dateTimeString, $fromTimezone);

        // Convert the time to the desired timezone
        $convertedDateTime = $dateTime->setTimezone($toTimezone);

        // Get the day of the week index (0 for Saturday, 1 for Sunday, etc.)
        $dayIndex = ($convertedDateTime->dayOfWeek + 1) % 7;

        return $dayIndex;
    }

    public function studentslist()
    {
        $data = MemberCourse::select('family_member_id', 'course_id', 'id','teacher_id')->where('teacher_id', $this->id())->whereIn('status', ['0', '1', '2', '3'])->get();
        return view('teacher.views.studentslist', compact('data'));
    }

    public function get_schedual(Request $request)
    {
        $data = MemberCourse::select('schedule', 'parent_id')->find($request->id);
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

            // Format the converted time as 'h:i a'
            $formattedTime = $currentDate->format('h:i A');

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
        $request->validate([
            'query' => 'nullable|string',
            'query' => 'nullable|string'
        ]);
        $query = $request->query('query');
        $selectedCategory = $request->query('filter');

        if ($selectedCategory == 0) {
            if (!is_null($query)) {
                $posts = Libirary::where('name', 'LIKE', "%$query%")->paginate(100);
            } else {
                $posts = Libirary::whereNotNull('category_id')->paginate(100);
            }
        } else {
            if (!is_null($query)) {
                $posts = Libirary::where([['category_id', $selectedCategory], ['name', 'LIKE', "%$query%"]])->paginate(100);
            } else {
                $posts = Libirary::where('category_id', $selectedCategory)->paginate(100);
            }
        }

        $categories = Libirary::whereNull('category_id')->get();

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

        $studentName = student_name($id);
        $data = MemberCourseDetails::select('teacher_date', 'teacher_time', 'teacher_id', 'active_course_id', 'student_id', 'duration', 'summary', 'homework', 'note', 'files', 'status')->where([['student_id', $id], ['status', '!=', '1']])->orderBy('student_date', 'DESC')->get();

        return view('teacher.views.history', compact('data', 'studentName'));
    }

    public function history_lesson($id)
    {
        $studentName = student_name($id);
        $data = MemberCourseDetails::select('teacher_date', 'teacher_time', 'teacher_id', 'active_course_id', 'student_id', 'duration', 'summary', 'homework', 'note', 'files', 'status')->where([['student_id', $id], ['status', '!=', '1']])->orderBy('student_date', 'DESC')->get();

        return view('teacher.views.history', compact('data', 'studentName'));
    }

    public function salary_details($id)
    {
        $teacher_salaries = TeacherSalary::with('teacher')->select('from_date', 'to_date', 'teacher_id')->find(base64_decode($id));

        $data = MemberCourseDetails::select('teacher_date', 'teacher_time', 'teacher_id', 'active_course_id', 'student_id', 'duration', 'summary', 'homework', 'note', 'files', 'status')
            ->where('teacher_date', '>=', $teacher_salaries->from_date)
            ->where('teacher_date', '<=', $teacher_salaries->to_date)
            ->where(function ($query) {
                $query->where([['status', '=', 4]])
                    ->orWhere([['status', '=', 3]])
                    ->orWhere([['status', '=', 8]]);
            })
            ->where('teacher_id', $teacher_salaries->teacher->id)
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
            $class_duration = MemberCourseDetails::select('id', 'duration', 'member_course_id', 'teacher_id', 'parent_id')->find($request->class_id);

            $teacher_time = date('Y-m-d H:i:s', strtotime("$date $time")); # date time to run in the function to get teacher time when equal student time
            $student_time = convertTimezone($teacher_time, $class_duration->teacher->timezone, $class_duration->parent->timezone);
            $duration = $class_duration->duration;

            $default_courses = DefaultMemberCourse::select('id', 'teacher_id', 'parent_id', 'family_member_id', 'schedule')
                ->where([['teacher_id', $request->teacher_id], ['member_course_id', '!=', $class_duration->member_course_id]])
                ->whereHas('member_course', function ($query) {
                    $query->whereIn('status', ['0', '1', '2', '3']);
                })
                ->get();
            $check_sessions = MemberCourseDetails::select('id', 'parent_id', 'student_id', 'teacher_date', 'type', 'teacher_time', 'duration')
                ->where('teacher_id', $request->teacher_id)
                ->where('id', '!=', $class_duration->id)
                ->whereIn('class_status', ['0', '1', '2', '3'])
                ->get();

            $result = checkAvailablitiyTeacher($teacher_time, $duration, $default_courses, $check_sessions);

            if ($result[0]) {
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

                $this->sendClassUpdateByAllMethods($request->class_id, "9", date('Y-m-d', strtotime($student_time)), date('H:i', strtotime($student_time)));  // student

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
                    'msg' => "Can't makeup for Trial session ",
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

            $this->sendClassUpdateByAllMethods($request->class_id, "9");  // student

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

        $session = MemberCourseDetails::select('id', 'status', 't_start_at')->find($request->class_id);
        if ($session->status == '1' and is_null($session->t_start_at)) {
            $this->sendClassUpdateByAllMethods($request->class_id, "1");

            $session->update([
                "status" => '2',
                "t_start_at" => $today,
            ]);
            return response()->json([
                'status' => '2',
                'link_class' => meating_link_from_session($request->class_id)

            ]);
        }

        if ($session->status == '2' and is_null($session->t_start_at)) {

            $session->update([
                "status" => '10',
                "t_start_at" => $today,

            ]);
            return response()->json([
                'status' => '10'
            ]);
        }
    }

    public function classes_end(Request $request)
    {
        try {

            DB::beginTransaction();
            $request->validate([
                'class_id' => 'required|numeric',
                'homework' => 'required|string|max:600',
                'summary' => 'required|string|max:600',
                'notes' => 'nullable|string|max:255',
                'attendance' => 'nullable|array|min:1',
                'images.*' => 'nullable|mimes:jpeg,png,pdf|max:2048',

                // 'images.*' => 'nullable|image|mimes:jpeg,png,pdf|max:2048',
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
            $session = MemberCourseDetails::find($request->class_id);
            $session->update([
                'status' => '8',
                'homework' => $request->homework,
                'summary' => $request->summary,
                'note' => $request->notes,
                'files' => $filename,
            ]);

            if ($session->type == 3) {
                GroupSessions::where('session_id', $session->id)
                    ->update([
                        'status' => DB::raw("CASE WHEN student_id IN (" . implode(',', $request->attendance) . ") THEN 8 ELSE 4 END")
                    ]);
            }

            $this->sendClassUpdateByAllMethods($request->class_id, "5", attendance: $request->attendance);

            $member_course_id = $session;
            if (!is_null($member_course_id)) {
                if ($member_course_id->group_id != null && $member_course_id->type == 3) {
                    $member_course_id->groupSessions()->whereIn('student_id', $request->attendance)->update(['status' => '8']);
                    $member_course_id->groupSessions()->whereNotIn('student_id', $request->attendance)->update(['status' => '4']);
                } else {
                    if ($member_course_id->type != "2") {
                        $last_session = MemberCourseDetails::where('member_course_id', $member_course_id->member_course_id)
                            ->where('status', '1')
                            ->where('student_date', '>', $member_course_id->student_date)
                            ->orderBy('student_date', 'DESC')
                            ->get()
                            ->isEmpty();
                        // $student = Student::where('course_type', 2)->first();
                        $student = $session->parent;
                        $distinct_course_ids = MemberCourse::select('id')->where('parent_id', $student->id)->where('status', '!=', '5')->pluck('id');
                        $course_member_ids = [];
                        foreach ($distinct_course_ids as $course_id) {
                            $first_id = MemberCourseDetails::where('member_course_id', $course_id)
                                ->orderBy('id')
                                ->value('id');
                            $course_member_ids[] = $first_id;
                        }

                        $total = 0;
                        $remin = 0;
                        foreach ($distinct_course_ids as $distinct_course_id) {
                            $total += $this->collect_hours($distinct_course_id);
                        }
                        $remin = $student->total_hour - $total;
                        $distinct_courses = MemberCourseDetails::where('parent_id', $student->id)->get();

                        if ($student->course_type == 2) {

                            $distinct_courses = MemberCourseDetails::where('parent_id', $student->id)->get();
                            foreach ($distinct_courses as $distinct_course) {
                                if ($distinct_course->status == 1) {
                                    if ($distinct_course->duration > $remin * 60) {
                                        $distinct_course->update([
                                            'duration' => $remin * 60,
                                        ]);
                                    }
                                }
                            }
                            if ($student->total_hour <= $total) {
                                $course_changes = [];
                                foreach ($course_member_ids as $studented) {
                                    $this->renew_courseS($studented,$course_changes);
                                }
                                if (!empty($course_changes)) {
                                    $parent = Student::select('invoice_payment_type', 'currency', 'fees', 'id')->find($member_course_id->parent_id);

                                    if ($parent->invoice_payment_type == '1') {
                                        // It is automatic invoice
                                        $prfix = substr(system_details()->company_name, 0, 2);
                                        $serialNumber = $prfix . random_int(10000, 99999);
                                        while (Invoice::where('serial', $serialNumber)->exists()) {
                                            $serialNumber = $prfix . random_int(10000, 99999);
                                        }

                                        $new_invoice = new Invoice();
                                        $new_invoice->serial = $serialNumber;
                                        $new_invoice->price = array_sum(array_map(function($id) {
                                            $course = MemberCourse::find($id);
                                            return $course->price;
                                        }, $course_changes)); // Sum the prices of all new courses
                                        $new_invoice->additional = 0;
                                        $new_invoice->discount = 0;
                                        $new_invoice->currency = $parent->currency;
                                        $new_invoice->fees = $parent->fees / 100;
                                        $new_invoice->status = 0;
                                        $new_invoice->due_date = date('Y-m-d', time());
                                        $new_invoice->parent_id = $parent->id;
                                        $new_invoice->member_course_id = $course_changes; // Assign the array of course IDs
                                        $new_invoice->save();

                                        // Update each new course with the invoice ID
                                        foreach ($course_changes as $course_id) {
                                            $new_course = MemberCourse::find($course_id);
                                            $new_course->has_invoice = $new_invoice->id;
                                            $new_course->save();
                                        }
                                    }
                                }
                                foreach ($distinct_courses as $distinct_course) {
                                    if ($distinct_course->status == 1) {
                                        $distinct_course->forceDelete();
                                    }
                                }

                            }
                        }
                        else if  ($last_session) {
                            $this->renew_course($request->class_id);
                        }
                    }
                }
            }


            DB::commit();
            session()->flash('success', 'End class successfully');
            return redirect()->route('teacher.home');
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', 'Error, please try again'.$e);
            return redirect()->route('teacher.home');
        }
    }

    public function classes_absent(Request $request)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'class_id' => 'required|numeric',
                'note' => 'nullable|string',
                'video_or_image' => 'nullable|mimetypes:image/jpeg,image/png,video/mp4|max:10480',
            ], [
                // 'video.required' => 'Please upload a video file.',
                'video.mimetypes' => 'The uploaded file must be in MP4,JPEG, or PNG formats.',
                'video.max' => 'The video file size must not exceed 10 MB.',
            ]);

            $filename = null;

            if ($request->hasFile('video')) {
                $files = $request->file('video');
                $filename = $this->uploadFile($files, 'uploads');
            }

            MemberCourseDetails::find($request->class_id)->update([
                'status' => '4',
                'note' => $request->notes,
                'files' => $filename,
            ]);

            $this->sendClassUpdateByAllMethods($request->class_id, "4");
            $session = MemberCourseDetails::find($request->class_id);
            $member_course_id = MemberCourseDetails::select('member_course_id','student_date','status')->where('id', $request->class_id)->first();
            if (!is_null($member_course_id)) {

                $last_session = MemberCourseDetails::where('member_course_id', $member_course_id->member_course_id)
                    ->where('status', '1')
                    ->where('student_date', '>', $member_course_id->student_date)
                    ->orderBy('student_date', 'DESC')
                    ->get()
                    ->isEmpty();
                $student = $session->parent;
                $distinct_course_ids = MemberCourse::select('id')->where('parent_id', $student->id)->where('status', '!=', '5')->pluck('id');
                $course_member_ids = [];
                foreach ($distinct_course_ids as $course_id) {
                    $first_id = MemberCourseDetails::where('member_course_id', $course_id)
                        ->orderBy('id')
                        ->value('id');
                    $course_member_ids[] = $first_id;
                }

                $total = 0;
                $remin = 0;
                foreach ($distinct_course_ids as $distinct_course_id) {
                    $total += $this->collect_hours($distinct_course_id);
                }
                $remin = $student->total_hour - $total;
                $distinct_courses = MemberCourseDetails::where('parent_id', $student->id)->get();

                if ($student->course_type == 2) {
                    $distinct_courses = MemberCourseDetails::where('parent_id', $student->id)->get();
                    foreach ($distinct_courses as $distinct_course) {
                        if ($distinct_course->status == 1) {
                            if ($distinct_course->duration > $remin * 60) {
                                $distinct_course->update([
                                    'duration' => $remin * 60,
                                ]);
                            }
                        }
                    }
                    if ($student->total_hour <= $total) {
                        $course_changes = [];
                        foreach ($course_member_ids as $studented) {
                            $this->renew_courseS($studented,$course_changes);
                        }
                        if (!empty($course_changes)) {
                            $parent = Student::select('invoice_payment_type', 'currency', 'fees', 'id')->find($member_course_id->parent_id);

                            if ($parent->invoice_payment_type == '1') {
                                // It is automatic invoice
                                $prfix = substr(system_details()->company_name, 0, 2);
                                $serialNumber = $prfix . random_int(10000, 99999);
                                while (Invoice::where('serial', $serialNumber)->exists()) {
                                    $serialNumber = $prfix . random_int(10000, 99999);
                                }

                                $new_invoice = new Invoice();
                                $new_invoice->serial = $serialNumber;
                                $new_invoice->price = array_sum(array_map(function($id) {
                                    $course = MemberCourse::find($id);
                                    return $course->price;
                                }, $course_changes)); // Sum the prices of all new courses
                                $new_invoice->additional = 0;
                                $new_invoice->discount = 0;
                                $new_invoice->currency = $parent->currency;
                                $new_invoice->fees = $parent->fees / 100;
                                $new_invoice->status = 0;
                                $new_invoice->due_date = date('Y-m-d', time());
                                $new_invoice->parent_id = $parent->id;
                                $new_invoice->member_course_id = $course_changes; // Assign the array of course IDs
                                $new_invoice->save();

                                // Update each new course with the invoice ID
                                foreach ($course_changes as $course_id) {
                                    $new_course = MemberCourse::find($course_id);
                                    $new_course->has_invoice = $new_invoice->id;
                                    $new_course->save();
                                }
                            }
                        }
                        foreach ($distinct_courses as $distinct_course) {
                            if ($distinct_course->status != 8 && $distinct_course->status != 4 && $distinct_course->status != 3 && $distinct_course->status != 5) {
                                $distinct_course->forceDelete();
                            }
                        }

                    }
                }
                else if  ($last_session) {
                    $this->renew_course($request->class_id);
                }
            }

            DB::commit();
            session()->flash('success', 'Class marked as absent successfully');
            return redirect()->route('teacher.home');
        } catch (Exception $e) {
            DB::rollBack();
            session()->flash('danger', 'Error marking class as absent. Please try again.'.$e->getLine());
            return redirect()->route('teacher.home');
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
