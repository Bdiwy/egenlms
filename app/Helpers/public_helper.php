<?php

use App\Models\City;
use App\Models\GroupSessions;
use App\Models\NewRequest;
use Carbon\Carbon;

use App\Models\State;
use App\Models\Course;
use App\Models\Country;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Libirary;
use App\Models\MemberCourse;
use App\Models\FamilyMembers;
use App\Models\Invoice;
use App\Models\MemberCourseDetails;
use App\Models\User;

// function to add active class in active route by passing $var
function active_route($var, $type = false)
{
    if (strpos(Request::path(), $var)) {
        return (!$type) ? 'active' : 'active open';
    }
    return '';
}

function course_name($id)
{
    // return $id;
    $course_name = Course::select('name')->where('id', $id)->first();

    if (is_null($course_name)) {
        return "Deleted Course";
    } else {
        return $course_name->name;
    }
}

function teacher_name($id)
{
    // return $id;
    if (is_null($id)) {
        return "Unknown Teacher";
    }
    $teacher_name = Teacher::select('first_name', 'last_name')->where('id', $id)->first();
    if (is_null($teacher_name)) {
        return "Deleted Teacher";
    } else {
        return $teacher_name->first_name . ' ' . $teacher_name->last_name;
    }
}

function staff_name($id)
{
    // return $id;
    if (is_null($id)) {
        return "Unknown Staff";
    }
    $staff_member = User::select('name')->where('id', $id)->first();
    if (is_null($staff_member)) {
        return "Deleted Staff";
    } else {
        return $staff_member->name;
    }
}

function teacher_tz($id)
{
    // return $id;
    $teacher_name = Teacher::select('timezone')->where('id', $id)->first();
    return $teacher_name->timezone;
}

function parent_tz($id)
{
    // return $id;
    $student_name = Student::select('timezone')->where('id', $id)->first();
    return $student_name->timezone;
}

function system_tz()
{
    // return $id;
    $Setting_name = Setting::select('timezone')->first();
    return $Setting_name->timezone;
}

function system_details()
{
    return Setting::first();
}

function admin_name($id)
{
    $admin_name = User::select('name')->where('id', $id)->first();
    if (is_null($admin_name)) {
        return "Deleted user";
    } else {
        return $admin_name->name;
    }
}

function student_name($id)
{

    $admin_name = FamilyMembers::select('name')->find($id);
    if (is_null($admin_name)) {
        return "Deleted student";
    } else {
        return $admin_name->name;
    }
}

function parent_name($id)
{
    $teacher_name = Student::select('first_name', 'last_name')->where('id', $id)->first();

    if (is_null($teacher_name)) {
        return "Deleted Parent";
    } else {
        return $teacher_name->first_name . ' ' . $teacher_name->last_name;
    }
}

function reCAPTCHA_secret_key()
{
    return env('RECAPTCHA_SECRET_KEY');
}

function full_address($city, $country, $state = null)
{
    $state = State::select('name')->find($city);
    $address = (!is_null($state) ? $state->name : "Unknown") . ' , ' . Country::select('name')->find($country)->name;
    return $address;
}

function day_name_fun($shortDayName)
{
    if ($shortDayName == 'Sat') {
        return 0;
    } elseif ($shortDayName == 'Sun') {
        return 1;
    } elseif ($shortDayName == 'Mon') {
        return 2;
    } elseif ($shortDayName == 'Tue') {
        return 3;
    } elseif ($shortDayName == 'Wed') {
        return 4;
    } elseif ($shortDayName == 'Thu') {
        return 5;
    } elseif ($shortDayName == 'Fri') {
        return 6;
    } else {
        return 7;
    }
}
function day_name_fr($shortDayName)
{
    if ($shortDayName == 'Sat') {
        return "Dimanche";
    } elseif ($shortDayName == 'Sun') {
        return"Lundi";
    } elseif ($shortDayName == 'Mon') {
        return "Mardi";
    } elseif ($shortDayName == 'Tue') {
        return "Mercredi";
    } elseif ($shortDayName == 'Wed') {
        return "Jeudi";
    } elseif ($shortDayName == 'Thu') {
        return "Vendredi";
    } elseif ($shortDayName == 'Fri') {
        return "Samedi";
    } else {
        return 7;
    }
}
function day_name_ar($shortDayName)
{
    if ($shortDayName == 'Sat') {
        return "السبت";
    } elseif ($shortDayName == 'Sun') {
        return"الاحد";
    } elseif ($shortDayName == 'Mon') {
        return "الاثنين";
    } elseif ($shortDayName == 'Tue') {
        return "الثلاثاء";
    } elseif ($shortDayName == 'Wed') {
        return "الاربعاء";
    } elseif ($shortDayName == 'Thu') {
        return "الخميس";
    } elseif ($shortDayName == 'Fri') {
        return "الجمعة";
    } else {
        return 7;
    }
}

function day_name($shortDayName, $type = null)
{
    // Carbon::setWeekStartsAt(Carbon::SATURDAY);
    if (!is_null($type)) {
        $dayCodes = [
            "0" => 'Sat', "1" => 'Sun', "2" => 'Mon',
            "3" => 'Tue', "4" => 'Wed', "5" => 'Thu', "6" => 'Fri',
        ];

        // Check if the short day name is valid and return the day code
        if (array_key_exists($shortDayName, $dayCodes)) {
            return $dayCodes[$shortDayName];
        } else {
            return 0;
        }
    } else {
        $dayCodes = [
            "0" => 'Saturday', "1" => 'Sunday', "2" => 'Monday',
            "3" => 'Tuesday', "4" => 'Wednesday', "5" => 'Thursday', "6" => 'Friday',
        ];

        // Check if the short day name is valid and return the day code
        if (array_key_exists($shortDayName, $dayCodes)) {
            return $dayCodes[$shortDayName];
        } else {
            return 0;
        }
    }


    // return Carbon::now()->startOfWeek(Carbon::SATURDAY)->addDays($id)->format('D');
}

function day_code($shortDayName)
{
    // Create a Carbon instance representing the current date

    // Map the short day names to their respective day codes
    $dayCodes = [
        'Sat' => 0,
        'Sun' => 1,
        'Mon' => 2,
        'Tue' => 3,
        'Wed' => 4,
        'Thu' => 5,
        'Fri' => 6,
    ];

    // Check if the short day name is valid and return the day code
    if (array_key_exists($shortDayName, $dayCodes)) {
        return $dayCodes[$shortDayName];
    } else {
        return 0;
    }
}

function getDayNameChecked($i, $data)
{
    foreach ($data as $key => $item) {
        $value = $item['value'];
        $time = $item['time'];
        $duration = $item['duration'];
        if (day_name($i, 'short') == $value) {
            $day = "checked";
            $newtime = $time;
            $newduration = $duration;
            return 'checked';
        }
    }
}

function getTimeChecked($i, $data)
{
    foreach ($data as $key => $item) {
        $value = $item['value'];
        $time = $item['time'];
        $duration = $item['duration'];
        if (day_name($i, 'short') == $value) {
            $newtime = $time;
            return $time;
        }
    }
}

function getDurationChecked($i, $data)
{
    foreach ($data as $key => $item) {
        $value = $item['value'];
        $time = $item['time'];
        $duration = $item['duration'];
        if (day_name($i, 'short') == $value) {
            $newduration = $duration;
            return $newduration;
        }
    }
}

function getCourseDefailsOfStudent($id)
{
    return MemberCourse::select('id', 'teacher_id', 'total_hours', 'course_id')->whereIn('status', ['0', '1', '2'])->where('family_member_id', $id)->get();
    // return $courses = MemberCourse::whereIn('status',['0','1','2','3'])->where('family_member_id',$id)->distinct()->pluck('teacher_id');
}

function getCourseDefailsOfStudent__parent_dashboard($id)
{
    return MemberCourse::select('id', 'teacher_id', 'total_hours', 'course_id', 'status')->where('family_member_id', $id)->get();
    // return $courses = MemberCourse::whereIn('status',['0','1','2','3'])->where('family_member_id',$id)->distinct()->pluck('teacher_id');
}

function findNextDay($inputDay, $schedule)
{
    $daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    $inputDayIndex = array_search($inputDay, $daysOfWeek);
    $minPositiveDistance = PHP_INT_MAX;
    $nextDay = null;

    foreach ($schedule as $day) {
        $currentDayIndex = array_search($day['value'], $daysOfWeek);
        $distance = ($currentDayIndex - $inputDayIndex + 7) % 7;

        if ($distance > 0 && $distance < $minPositiveDistance) {
            $minPositiveDistance = $distance;
            $nextDay = $day['value'];
        }
    }

    return $nextDay;
}

function hours_left($member_course_id, $type)
{
    if ($type == '1') {
        $classes = MemberCourseDetails::select('status', 'duration', 'member_course_id')->with('member_course')->whereIn('status', ['1', '4', '8'])->where('member_course_id', $member_course_id)->get(); # in mins
        $countPending = 0;
        $takenAbsent = 0;
        if ($classes->isNotEmpty()) {
            foreach ($classes as $class) {
                if ($class->status == "1") {
                    // is pending
                    $countPending += 1;
                }
                if ($class->status == "4" or $class->status == "8") {
                    // is taken or sAbsent
                    $takenAbsent += $class->duration;
                }
            }
            $sessionsHours = $takenAbsent / 60; #get

            $total_hours = $classes[0]->member_course->total_hours ?? 0;

            $diff = $total_hours - $sessionsHours;

            if ($diff > ($total_hours / 2)) {
                return '<div class="badge bg-label-primary">' . $diff . ' H (<span class="pendingClassess">' . $countPending . '</span>)</div>';
            } else if ($diff > 0) {
                return '<div class="badge bg-label-warning">' . $diff . ' H (<span class="pendingClassess">' . $countPending . '</span>)</div>';
            } else {
                return '<div class="badge bg-label-danger">' . 0 . ' H</div>';
            }
        } else {
            return '<div class="badge bg-label-danger">' . 0 . ' H</div>';
        }
    } else if ($type == "3") {
        return '<div class="badge bg-label-warning"> Group </div>';
    } else {
        return '<div class="badge bg-label-info"> Trial </div>';
    }

    // return $total_hours;
}

function status($status)
{
    // return $id;
    if ($status == 1) {
        $status = 'Pending';
    } elseif ($status == 2) {
        $status = 'Waiting';
    } elseif ($status == 3) {
        $status = 'Teacher Absent';
    } elseif ($status == 4) {
        $status = 'Student Absent';
    } elseif ($status == 5) {
        $status = 'Teacher Cancel';
    } elseif ($status == 6) {
        $status = 'Student Cancel';
    } elseif ($status == 7) {
        $status = 'Admin Cancel';
    } elseif ($status == 8) {
        $status = 'Attended';
    } elseif ($status == 9) {
        $status = 'Rescheduled';
    } elseif ($status == 10) {
        $status = 'Running';
    } elseif ($status == 11) {
        $status = 'Make-up';
    } else {
        $status = 'Un Known Status';
    }

    return $status;
}

function getStatusBadge($value)
{

    switch ($value) {
        case $value == '1':
            return '<span class="badge bg-label-primary">Pending</span>';
        case $value == '2':
            return '<span class="badge bg-label-info">Waiting</span>';
        case $value == '3':
            return '<span class="badge bg-label-danger">Teacher Absent</span>';
        case $value == '4':
            return '<span class="badge bg-label-danger">Student Absent</span>';
        case $value == '5':
            return '<span class="badge bg-label-warning">Teacher Cancel</span>';
        case $value == '6':
            return '<span class="badge bg-label-warning">Student Cancel</span>';
        case $value == '7':
            return '<span class="badge bg-label-warning">Admin Cancel</span>';
        case $value == '8':
            return '<span class="badge bg-label-success">Attended</span>';
        case $value == '9':
            return '<span class="badge bg-label-dark">Reschduled</span>';
        case $value == '10':
            return '<span class="badge bg-label-info">Running</span>';
        case $value == '11':
            return '<span class="badge bg-label-warning">Makeup</span>';
    }
}

function meating_link($id)
{
    $teacher_name = Teacher::select('zoom_meeting_link')->where('id', $id)->first();
    return $teacher_name->zoom_meeting_link;
}

function meating_link_from_session($id)
{
    $clas = MemberCourseDetails::select('teacher_id')->find($id);
    if (is_null($clas)) {
        $clas = GroupSessions::select('session_id')->find($id)->member_course_session;
    }
    $teacher_name = Teacher::select('zoom_meeting_link')->where('id', $clas->teacher_id)->first();
    return $teacher_name->zoom_meeting_link;
}

function category_library($id)
{
    return Libirary::where('id', $id)->first()->name;
}

function invoice_serial($id)
{
    $invoice = Invoice::select('serial')->find($id);
    return is_null($invoice) ? "Deleted Invoice" : $invoice->serial;
}

function getTeacherSchadule($teacher_id)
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
    if ($data->member_courses) {
        $member_courses = $data->member_courses()->whereIn('status', [0, 1, 2, 6, 7])->orderBy('status', 'DESC')->get();
        foreach ($member_courses as $member_course) {
            $schedule = $member_course->schedule;
            $schedule = json_decode($schedule);
            if ($schedule) {
                if (in_array($member_course->status, [6, 7])) {
                    $availability = $member_course->status == 6 ? ["badge bg-success", "Available"] : ["badge bg-danger", "Not Available"];
                    foreach ($schedule as $int) {
                        list($day, $time) = convertIntToDaytime($int);

                        $arry[$day][$time] = "<span class='d-block $availability[0]'>$availability[1]</span>";
                    }
                } else {
                    foreach ($schedule as $sched) {
                        foreach ($arry_of_days as $index => $arry_of_day) {
                            // return $index;
                            // return $arry_of_day;
                            // $new_sched_value= day_name_fun($sched->value);
                            if (day_name_fun($sched->value) == day_name_fun($index)) {
                                // $new_data = array(
                                //     'course_id'=>$member_course->course_id,
                                //     'course_name'=>$member_course->course->name,
                                //     'student_id'=>$member_course->family_member_id,
                                //     'student_name'=>$member_course->family_member->name,
                                //     'teacher_id'=>$member_course->teacher_id,
                                //     'teacher_name'=>$member_course->teacher->name,
                                // );
                                $new_data_v1 = "<a target='_blank' class='btn btn-label-primary' href='" . route('management.members.show', $member_course->family_member_id) . "'>" . $member_course->family_member->name . " <span class='badge ms-1 bg-label-info'> (" . $sched->duration . " min)</span></a>";

                                $timeParts = explode(':', $sched->time);

                                // Create a Carbon instance for the current date and set the time
                                $currentDate = Carbon::now(parent_tz($member_course->parent_id)); // Current date and time
                                $currentDate->setTime($timeParts[0], $timeParts[1], 0); // Set the time from $resq->time

                                // Convert the time to the desired timezone
                                $convertedTime = $currentDate->setTimezone(teacher_tz($member_course->teacher_id));

                                // Format the converted time as 'h:i a'
                                $formattedTime = $convertedTime->format('H:i');

                                if ($convertedTime->isSameDay()) {
                                    $arry[day_name_fun($index)][$formattedTime] = $new_data_v1;
                                } else if ($convertedTime->isNextDay()) {
                                    $newindex = (day_name_fun($index) + 8) % 7;
                                    $arry[$newindex][$formattedTime] = $new_data_v1;
                                } else {
                                    $newindex = (day_name_fun($index) + 6) % 7;
                                    $arry[$newindex][$formattedTime] = $new_data_v1;
                                }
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

function convertFloatToHours($originalHours)
{
    // Separate the whole part and decimal part
    $wholePart = floor($originalHours);
    $decimalPart = ($originalHours - $wholePart) * 60;

    if ($wholePart <= 9) {
        $wholePart = '0' . $wholePart;
    }
    // Format the output
    return $wholePart . ':' . str_pad($decimalPart, 2, '0', STR_PAD_LEFT);
}

function getClassTeacherReport($filter, $item, $status, $from, $to)
{
    if ($filter == 1) {
        // filter by student
        $results = MemberCourseDetails::where([['student_id', $item], ['status', $status]])->where('class_status', '!=', '0')->selectRaw('COUNT(*) as count, SUM(duration) as totalDuration')->whereBetween('teacher_date', [$from, $to])->first();

        return '(' . $results->count . ') ' . convertFloatToHours($results->totalDuration / 60);
    } elseif ($filter == 2) {
        // filter by date
        $results = MemberCourseDetails::where([['teacher_date', $item], ['status', $status]])->where('class_status', '!=', '0')->selectRaw('COUNT(*) as count, SUM(duration) as totalDuration')->whereBetween('teacher_date', [$from, $to])->first();

        return '(' . $results->count . ') ' . convertFloatToHours($results->totalDuration / 60);
    } elseif ($filter == 3) {
        // filter by parent
        $results = MemberCourseDetails::where([['parent_id', $item], ['status', $status]])->where('class_status', '!=', '0')->selectRaw('COUNT(*) as count, SUM(duration) as totalDuration')->whereBetween('teacher_date', [$from, $to])->first();

        return '(' . $results->count . ') ' . convertFloatToHours($results->totalDuration / 60);
    }
}

function getPaidTeacherReport($filter, $item, $from, $to)
{
    $results = [];
    $total_price = 0;
    $total_duration = 0;
    $currency = '';

    if ($filter == 1) {
        // filter by student
        $results = MemberCourseDetails::where('student_id', $item)->where('class_status', '!=', "0")->whereBetween('teacher_date', [$from, $to])->whereIn('status', ['8', '4'])->get();
    } elseif ($filter == 2) {
        // filter by date
        $results = MemberCourseDetails::whereDate('teacher_date', $item)->where('class_status', '!=', "0")->whereBetween('teacher_date', [$from, $to])->whereIn('status', ['8', '4'])->get();
    } elseif ($filter == 3) {
        // filter by date
        $results = MemberCourseDetails::where('parent_id', $item)->where('class_status', '!=', "0")->whereBetween('teacher_date', [$from, $to])->whereIn('status', ['8', '4'])->get();
    }


    // Calculate total price and duration
    foreach ($results as $session) {
        $duration_hours = $session->duration / 60;

        if (is_null($session->price)) {
            $teacher = Teacher::select('hour_rate', 'currency')->find($session->teacher_id);
            $hour_rate = $teacher->hour_rate;
            $currency = $teacher->currency;
            $total_price += $duration_hours * $hour_rate;
        } else {
            $total_price += $session->price;
        }

        $total_duration += $duration_hours;
    }

    return [$total_duration, $total_price, $currency];
}

function payment_mesthods($type, $parent_payment_method)
{
    // return $parent_payment_method;
    if ($type == 1) {
        $da = App\Models\Payment_mode::find($parent_payment_method);
        if (is_null($da)) {
            return false;
        }
        return $da->key1;
    }

    if ($type == 2) {
        $da = App\Models\Payment_mode::find($parent_payment_method);
        if (is_null($da)) {
            return false;
        }
        return [$da->key1, $da->key2];
    }
}

function getTrailCount()
{
    $parent_Trail=Student::where('status','Trial')->count();
    if($parent_Trail > 0){
        return  '<span class="badge badge-center rounded-pill bg-label-danger ms-auto">'.$parent_Trail.'</span>';
    }
}
function getUnConfirmedCount()
{
    $teacher_UnConfirmed=Teacher::where('status','Unconfirmed')->count();
    if($teacher_UnConfirmed > 0){
        return  '<span class="badge badge-center rounded-pill bg-label-danger ms-auto">'.$teacher_UnConfirmed.'</span>';
    }
}
function getpendingRequests()
{
    $pendingRequests = NewRequest::where('status', '0')->count();

    if($pendingRequests > 0){
        return  '<span class="badge badge-center rounded-pill bg-label-danger ms-auto">'.$pendingRequests.'</span>';
    }

}
