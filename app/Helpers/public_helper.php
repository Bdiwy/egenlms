<?php
use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Course;
use App\Models\Setting;
use App\Models\Student;
use App\Models\Teacher;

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
function admin_name ($id) {
    $admin_name = Admin::select('name')->where('id',$id)->first();
    return $admin_name->name;

}
function day_name($id,$type=null) {
    // Carbon::setWeekStartsAt(Carbon::SATURDAY);
    if (is_null($type)) {
        return Carbon::now()->startOfWeek(Carbon::SATURDAY)->addDays($id)->format('l');
    }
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
        // Handle the case where an invalid short name was provided
        // For example, return an error message or set a default day ID.
        // For this example, we'll set the default day ID to 0 (Sunday).
        return 0;
    }
}
