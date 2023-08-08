<?php
use Carbon\Carbon;
use App\Models\Admin;
use App\Models\State;
use App\Models\Course;
use App\Models\Country;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Teacher;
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
function day_name($id,$type=null) {
    // Carbon::setWeekStartsAt(Carbon::SATURDAY);
    if (is_null($type)) {
        # return full name
        return Carbon::now()->startOfWeek(Carbon::SATURDAY)->addDays($id)->format('l');
    }
    # return short name
    return Carbon::now()->startOfWeek(Carbon::SATURDAY)->addDays($id)->format('D');   
}
function day_code($shortDayName)
{

    // Create a Carbon instance representing the current date
    $currentDate = Carbon::now()->startOfWeek(Carbon::SUNDAY);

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

function hours_left ($member_course_id,$type)
{
    if ($type == '1') {
        $duration = MemberCourseDetails::whereIn('status',['4','8'])->where('member_course_id',$member_course_id)->sum('duration'); # in mins
        $sessionsHours = $duration/60; #get 
        $total_hours = MemberCourse::select('total_hours')->where('id', $member_course_id)->first()->total_hours;

        $diff = $total_hours-$sessionsHours;
        if ($diff > ($total_hours/2)) {
            return '<p class="badge bg-primary">'.$diff.' H</p>';
        } else {
            return '<p class="badge bg-danger">'.$diff.' H</p>';
            
        }       
    } else {
        return '<p class="badge bg-info"> Trial </p>';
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

function meating_link ($id){
    $teacher_name = Teacher::select('zoom_meeting_link')->where('id',$id)->first();
    return $teacher_name->zoom_meeting_link;
}