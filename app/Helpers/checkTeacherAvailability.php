<?php
use App\Models\Admin;
use App\Models\Course;
use App\Models\Teacher;

function get_admin_teacher_date()
{
    $local_tz = new DateTimeZone('Asia/Riyadh');
    $local = new DateTime('now', $local_tz); # teacher

    $user_tz = new DateTimeZone('Europe/London'); # student
    // $user_tz = new DateTimeZone('America/Vancouver'); # student
    $user = new DateTime('now', $user_tz);

    $admin_tz = new DateTimeZone('Asia/Riyadh'); #admin
    $admin = new DateTime('now', $admin_tz);

    $local_offset = $local->getOffset() / 60; # teacher
    $user_offset = $user->getOffset() / 60; # student
    $admin_offset = $admin->getOffset() / 60; # admin

    $Sdiff = $local_offset - $user_offset;
    $Adiff = $admin_offset - $user_offset;

    $start_time = "20:00:00";
    $day = '0';
    $stud_startTime = date('H:i:s',strtotime($start_time));
    $tech_startTime = date('H:i:s',strtotime($Sdiff. 'minutes',strtotime($start_time)));
    $admin_startTime = date('H:i:s',strtotime($Adiff. 'minutes',strtotime($start_time)));

    $end_time = '20:30:00';
    $stud_startEnd = date('H:i:s',strtotime($end_time));
    $tech_startEnd = date('H:i:s',strtotime($Sdiff. 'minutes',strtotime($end_time)));
    $admin_startEnd = date('H:i:s',strtotime($Adiff. 'minutes',strtotime($end_time)));


    if ($Sdiff < 0 && $tech_startTime > $stud_startTime) {$a = $day-1; if ($a == 0) {$teacherDay = 7;} else {$teacherDay = $a;}}
    if ($Sdiff > 0 && $tech_startTime < $stud_startTime) {$a = $day+1; if ($a == 8) {$teacherDay = 1;} else {$teacherDay = $a;}}
    if ($Sdiff < 0 && $tech_startTime < $stud_startTime) {$teacherDay = $day;}
    if ($Sdiff > 0 && $tech_startTime > $stud_startTime) {$teacherDay = $day;}
    if ($Sdiff == 0) {$teacherDay = $day;}

    echo $teacherDay;
    /*
    if ($Adiff < 0 && $admin_startTime > $stud_startTime) {$a = $day-1; if ($a == 0) {$adminDay = 7;} else {$adminDay = $a;}}
    if ($Adiff > 0 && $admin_startTime < $stud_startTime) {$a = $day+1; if ($a == 8) {$adminDay = 1;} else {$adminDay = $a;}}
    if ($Adiff < 0 && $admin_startTime < $stud_startTime) {$adminDay = $day;}
    if ($Adiff > 0 && $admin_startTime > $stud_startTime) {$adminDay = $day;}
    if ($Adiff == 0) {$adminDay = $day;}
    */
}

function convertTimezone($datetime, $fromTimezone, $toTimezone)
{
    // Convert the datetime to a Carbon instance in the "from" timezone
    $carbonDatetime = Carbon::createFromFormat('Y-m-d H:i', $datetime, $fromTimezone);

    // Convert the datetime to the "to" timezone
    $carbonDatetime->setTimezone($toTimezone);

    return $carbonDatetime;
}

