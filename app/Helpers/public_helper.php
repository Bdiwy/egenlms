<?php
use Carbon\Carbon;
use App\Models\Admin;
use App\Models\State;
use App\Models\Course;
use App\Models\Country;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Libirary;
use App\Models\MemberCourse;
use App\Models\FamilyMembers;
use App\Models\MemberCourseDetails;

// function to add active class in active route by passing $var
function active_route($var,$type=false)
{
    if (strpos(Request::path(),$var) ) {
        return (!$type)?'active':'active open';
    }
    return '';
}
function course_name($id) {
    // return $id;
    $course_name = Course::select('name')->where('id',$id)->first();
    return $course_name->name;
}
function teacher_name($id) {
    // return $id;
    $teacher_name = Teacher::select('first_name','last_name')->where('id',$id)->first();
    return $teacher_name->first_name .' '.$teacher_name->last_name;
}
function teacher_tz($id) {
    // return $id;
    $teacher_name = Teacher::select('timezone')->where('id',$id)->first();
    return $teacher_name->timezone;
}
function parent_tz($id) {
    // return $id;
    $student_name = Student::select('timezone')->where('id',$id)->first();
    return $student_name->timezone;
}
function system_tz() {
    // return $id;
    $Setting_name = Setting::select('timezone')->first();
    return $Setting_name->timezone;
}
function system_details(){
    return Setting::first();
}
function admin_name ($id) {
    $admin_name = Admin::select('name')->where('id',$id)->first();
    return $admin_name->name;

}
function student_name ($id) {
    $admin_name = FamilyMembers::select('name')->where('id',$id)->first();
    return $admin_name->name;

}
function parent_name ($id) {
    $teacher_name = Student::select('first_name', 'last_name')->where('id', $id)->first();
    return $teacher_name->first_name . ' ' . $teacher_name->last_name;

}
function full_address ($city,$country,$state=null) {

    $address= State::select('name')->where('id', $city)->first()->name .' , '.Country::select('name')->where('id',$country)->first()->name;
    return $address;
}

function day_name_fun($shortDayName) {
    if($shortDayName=='Sat'){
        return 0;
    }elseif($shortDayName=='Sun'){
        return 1;
    }elseif($shortDayName=='Mon'){
        return 2;
    }elseif($shortDayName=='Tue'){
        return 3;
    }elseif($shortDayName=='Wed'){
        return 4;
    }elseif($shortDayName=='Thu'){
        return 5;
    }elseif($shortDayName=='Fri'){
        return 6;
    }else{
        return 7;
    }
}
function day_name($shortDayName,$type=null) {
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

function getCourseDefailsOfStudent ($id)
{
    return MemberCourse::select('id','teacher_id', 'total_hours','course_id')->whereIn('status',['0','1','2','3'])->where('family_member_id',$id)->get();
    // return $courses = MemberCourse::whereIn('status',['0','1','2','3'])->where('family_member_id',$id)->distinct()->pluck('teacher_id');
}
function getCourseDefailsOfStudent__parent_dashboard ($id)
{
    return MemberCourse::select('id','teacher_id', 'total_hours','course_id','status')->where('family_member_id',$id)->get();
    // return $courses = MemberCourse::whereIn('status',['0','1','2','3'])->where('family_member_id',$id)->distinct()->pluck('teacher_id');
}

function hours_left ($member_course_id,$type)
{
    if ($type == '1') {
        $duration = MemberCourseDetails::whereIn('status',['4','8'])->where('member_course_id',$member_course_id)->sum('duration'); # in mins
        $sessionsHours = $duration/60; #get
        $total_hours = MemberCourse::select('total_hours')->where('id', $member_course_id)->first()->total_hours;

        $diff = $total_hours-$sessionsHours;
        if ($diff > ($total_hours/2)) {
            return '<div class="badge bg-primary">'.$diff.' H</div>';
        } else {
            return '<div class="badge bg-danger">'.$diff.' H</div>';

        }
    } else {
        return '<div class="badge bg-info"> Trial </div>';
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
            return '<span class="badge bg-primary">Pending</span>';
        case $value == '2':
            return '<span class="badge bg-info">Wating</span>';
        case $value == '3':
            return '<span class="badge bg-danger">Teacher Absent</span>';
        case $value == '4':
            return '<span class="badge bg-danger">Student Absent</span>';
        case $value == '5':
            return '<span class="badge bg-warning">Teacher Cancel</span>';
        case $value == '6':
            return '<span class="badge bg-warning">Student Cancel</span>';
        case $value == '7':
            return '<span class="badge bg-warning">Admin Cancel</span>';
        case $value == '8':
            return '<span class="badge bg-success">Attended</span>';
        case $value == '9':
            return '<span class="badge bg-dark">Reschduled</span>';
        case $value == '10':
            return '<span class="badge bg-info">Running</span>';
        case $value == '11':
            return '<span class="badge bg-warning">Makeup</span>';
    }
}

function meating_link ($id){
    $teacher_name = Teacher::select('zoom_meeting_link')->where('id',$id)->first();
    return $teacher_name->zoom_meeting_link;
}
function meating_link_from_session ($id){
    $clas = MemberCourseDetails::select('teacher_id')->where('id',$id)->first()->teacher_id;
    $teacher_name = Teacher::select('zoom_meeting_link')->where('id', $clas)->first();
    return $teacher_name->zoom_meeting_link;
}

function getTeacherCalender($teacher_id,$time,$day) {

    $courses = MemberCourse::select('family_member_id', 'parent_id','schedule')->where('teacher_id',$teacher_id)->whereIn('status',['0','1','2','3'])->get();
    foreach ($courses as $session) {
        $parent_tz = parent_tz($session->parent_id);
        $student_name = student_name($session->family_member_id);
        foreach (json_decode($session->schedule, true) as $class) {
            $days_code = day_code($class['value']);
            $student__time = $class['time']; # student time
            $teacherTime = convertTimezone($student__time,$parent_tz, teacher_tz($teacher_id));
            if ($days_code == $day and date('H:i', strtotime($teacherTime)) == $time ) {
                echo "$student_name"." (".$class['duration']. ") ";
            }
        }
    }

        // $data = Teacher::find($teacher_id);
        // $arr_of_hours=[];
        // $startTime = strtotime('23:45');
        // for ($i=0;$i<96;$i++)
        // {

        //     $hour = date('H:i', $startTime = strtotime("+15 minutes", $startTime));
        //     $arr_of_hours []=$hour;
        // }
        // $arry_of_days=collect(['Sat'=>$arr_of_hours,'Sun'=>$arr_of_hours,'Mon'=>$arr_of_hours,
        // 'Tue'=>$arr_of_hours,'Wed'=>$arr_of_hours,'Thu'=>$arr_of_hours,'Fri'=>$arr_of_hours]);
        // // $arry_of_hours=collect(['Sat'=>null,'Sun'=>null,'Mon'=>null,'Tue'=>null,'Wed'=>null,'Thu'=>null,'Fri'=>null]);
        // $arry=array('Sat'=>$arr_of_hours,'Sun'=>$arr_of_hours,'Mon'=>$arr_of_hours,
        // 'Tue'=>$arr_of_hours,'Wed'=>$arr_of_hours,'Thu'=>$arr_of_hours,'Fri'=>$arr_of_hours);
        // if($data->member_courses){
        //      $member_courses = $data->member_courses;
        //     foreach($member_courses as $member_course){
        //          $schedule = $member_course->schedule;
        //          $schedule = json_decode($schedule);
        //          if($schedule){
        //             foreach($schedule as $sched){
        //                 foreach($arry_of_days as $index=>$arry_of_day){
        //                     // return $index;
        //                     // return $arry_of_day;
        //                     if($sched->value == $index ){
        //                         $new_data = array(
        //                             'course_id'=>$member_course->course_id,
        //                             'course_name'=>$member_course->course->name,
        //                             'student_id'=>$member_course->family_member_id,
        //                             'student_name'=>$member_course->family_member->name,
        //                             'teacher_id'=>$member_course->teacher_id,
        //                             'teacher_name'=>$member_course->teacher->name,
        //                         );
        //                         $arry[$index][$sched->time] = $new_data;
        //                     }else{

        //                     }
        //                 }

        //             }
        //          }

        //     }
        //     return $member_courses =$arry;

        // }else{
        //     $member_courses = null;

        // }



}

function category_library ($id)
{
    return Libirary::where('id', $id)->first()->name;
}
