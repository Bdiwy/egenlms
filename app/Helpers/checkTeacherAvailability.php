<?php

use Carbon\Carbon;

function convertTimezone($datetime, $fromTimezone, $toTimezone)
{
    // Convert the datetime to a Carbon instance in the "from" timezone
    $carbonDatetime = Carbon::parse($datetime, $fromTimezone);
    // $carbonDatetime = Carbon::createFromFormat('Y-m-d H:i', $datetime, $fromTimezone);

    // Convert the datetime to the "to" timezone
    $carbonDatetime->setTimezone($toTimezone);

    return $carbonDatetime->toDateTimeString();
}


function convertTimeByTimezone($datetime, $fromTimezone, $toTimezone)
{
    // Convert the datetime to a Carbon instance in the "from" timezone
    $carbonDatetime = Carbon::parse($datetime, $fromTimezone);
    // $carbonDatetime = Carbon::createFromFormat('Y-m-d H:i', $datetime, $fromTimezone);

    // Convert the datetime to the "to" timezone
    $carbonDatetime->setTimezone($toTimezone);

    return $carbonDatetime->toTimeString();
}

function checkAvailablitiyTeacher($newClassStartTime, $duration, $default_courses, $sessions)
{
    $newTime = date('Y-m-d H:i:s', strtotime($newClassStartTime));
    $endTime = date('Y-m-d H:i:s', strtotime($newClassStartTime) + ($duration * 60));

    $sessions_result = checkSessions($newTime, $endTime, $sessions);

    if (!$sessions_result[0]) {
        return $sessions_result;
    }

    $courses_result = checkCourses($newTime, $endTime, $default_courses);

    if (!$courses_result[0]) {
        return $courses_result;
    }

    return [true, 'No Overlapping'];
}

function checkSessions($newTime, $endTime, $sessions)
{
    $newTimeUnix = strtotime($newTime);
    $endTimeUnix = strtotime($endTime);

    foreach ($sessions as $session) {
        $existStartTime = date('Y-m-d H:i:s', strtotime("$session->teacher_date $session->teacher_time"));
        $endExistTime = date('Y-m-d H:i:s', strtotime("$session->teacher_date $session->teacher_time") + ($session->duration * 60));

        // تحويل الأوقات إلى الطابع الزمني Unix لسهولة المقارنة
        $existStartTimeUnix = strtotime($existStartTime);
        $endExistTimeUnix = strtotime($endExistTime);

        if (!($endTimeUnix <= $existStartTimeUnix || $newTimeUnix >= $endExistTimeUnix)) {
            $stu = '';
            if ($session->type == '1') {
                $type = "Class";
                $stu = "with <a target='_blank' href='" . route('management.members.show', $session->student_id) . "'>" . student_name($session->student_id) . "</a>";
            } else if ($session->type == '2') {
                $type = "Trial";
                $stu = "with <a target='_blank' href='" . route('management.members.show', $session->student_id) . "'>" . student_name($session->student_id) . "</a>";
            } else if ($session->type == '3') {
                $type = "Group session";
            }

            $message = "Teacher is not available he has a <b>$type</b> from <b>" . date('l h:i A', strtotime("$session->teacher_date $session->teacher_time")) . "</b> to <b>" . date('l h:i A', strtotime("$session->teacher_date $session->teacher_time") + ($session->duration * 60)) . "</b> (in teacher timezone) " . $stu;
            return [false, "$message"];
        }
    }
    return [true, 'no overlapping'];
}

function checkCourses($newTime, $endTime, $default_courses)
{
    foreach ($default_courses as $course) {
        $schedule = json_decode($course->schedule);

        foreach ($schedule as $schedule_day) {
            $studentScheduleStart = Carbon::createFromFormat('l H:i', date('l H:i', strtotime("$schedule_day->value $schedule_day->time")), $course->parent->timezone);

            $teacherScheduleStart = $studentScheduleStart->copy()->setTimezone($course->teacher->timezone);
            $teacherScheduleEnd = $teacherScheduleStart->copy()->addMinutes($schedule_day->duration);

            if (
                ($newTime < $teacherScheduleEnd && $endTime > $teacherScheduleStart)
                || ($newTime >= $teacherScheduleStart && $endTime <= $teacherScheduleEnd)
            ) {
                $message = "Teacher is not available he has a <b>Default Course Class</b> from <b>" . $teacherScheduleStart->format('l, H:i') . "</b> to <b>" . $teacherScheduleEnd->format('l, H:i') . "</b> (in teacher timezone) " . "with <a target='_blank' href='" . route('management.members.show', $course->family_member_id) . "'>" . student_name($course->family_member_id) . "</a>";
                return [false, "$message"];
            }
        }
    }
    return [true, 'no overlapping'];
}
