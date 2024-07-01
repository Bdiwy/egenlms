<?php

use Carbon\Carbon;
use App\Models\MemberCourse;
use App\Models\MemberCourseDetails;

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

function checkAvailablitiyTeacher($newClassStartTime, $duration, $default_courses, $sessions, $includeDate = true)
{
    $newTime = date('Y-m-d H:i:s', strtotime($newClassStartTime));
    $endTime = date('Y-m-d H:i:s', strtotime($newClassStartTime) + ($duration * 60));

    $sessions_result = checkSessions($newTime, $endTime, $sessions);
    $courses_result = checkCourses($newTime, $endTime, $default_courses, $includeDate);

    if (!$sessions_result["status"] || !$courses_result["status"]) {
        return [false, $sessions_result, $courses_result];
    }

    return [true, 'No Overlapping'];
}

function checkAvailability($newTime, $endTime, $days, $teacher_id)
{
    $endDateTime = Carbon::parse($endTime);
    $int_array = [];

    foreach ($days as $day) {
        $startDateTime = Carbon::parse($newTime);
        // Loop through the time range in 15-minute intervals
        while ($startDateTime < $endDateTime) {
            // Get the current time in 'H:i' format
            $currentTime = $startDateTime->format('H:i');

            $int = convertDaytimeToInt($day, $currentTime);
            $int_array[] = $int;
            $startDateTime->addMinutes(15);
        }
    }

    $existingAvailabilityCourse = MemberCourse::where([["teacher_id", $teacher_id], ["status", 7]])->first();

    if ($existingAvailabilityCourse) {
        $existingSchedule = json_decode($existingAvailabilityCourse->schedule);

        // Check for intersection
        $intersection = array_intersect($int_array, $existingSchedule);

        // Return false if there is an intersection
        if (!empty($intersection)) {
            return false;
        }
    }

    return true;
}

function checkSessions($newTime, $endTime, $sessions)
{
    $newTimeUnix = strtotime($newTime);
    $endTimeUnix = strtotime($endTime);

    $result = [
        "status" => true,
        "conflicted_sessions_number" => 0,
        "sessions" => []
    ];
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

            $message = "Teacher is not available he has a <b>$type</b> from <b>" . date('Y-m-d h:i A', strtotime("$session->teacher_date $session->teacher_time")) . "</b> to <b>" . date('Y-m-d h:i A', strtotime("$session->teacher_date $session->teacher_time") + ($session->duration * 60)) . "</b> (in teacher timezone) " . $stu;
            $result["status"] = false;
            $result["conflicted_sessions_number"] += 1;
            $result["sessions"][] = "$message";
        }
    }

    return $result;
}

function checkCourses($newTime, $endTime, $default_courses, $includeDate, $student_id = null)
{
    $result = [
        "status" => true,
        "conflicted_courses_number" => 0,
//        "conflict_teacher_schedule" => [],
        "courses" => []
    ];
    $conflicted_ids =[];

    foreach ($default_courses as $course) {
        $schedule = json_decode($course->schedule);
//        if (!is_null($student_id) && $course->family_member_id == $student_id ) {
//            continue;
//        }

        foreach ($schedule as $schedule_day) {
            // Parse the student's schedule start time
            $studentScheduleStart = Carbon::createFromFormat('l H:i', date('l H:i', strtotime("$schedule_day->value $schedule_day->time")), $course->parent->timezone);

            // Convert to teacher's timezone
            $teacherScheduleStart = $studentScheduleStart->copy()->setTimezone($course->teacher->timezone);
            $teacherScheduleEnd = $teacherScheduleStart->copy()->addMinutes($schedule_day->duration);

            if ($includeDate) {
                // Compare with date included
                $newTimeCarbon = Carbon::parse($newTime);
                $endTimeCarbon = Carbon::parse($endTime);
            } else {
                // Compare only the time parts
                $newTimeCarbon = Carbon::createFromFormat('H:i', Carbon::parse($newTime)->format('H:i'));
                $endTimeCarbon = Carbon::createFromFormat('H:i', Carbon::parse($endTime)->format('H:i'));

                $teacherScheduleStart = Carbon::createFromFormat('H:i', $teacherScheduleStart->format('H:i'));
                $teacherScheduleEnd = Carbon::createFromFormat('H:i', $teacherScheduleEnd->format('H:i'));
            }

            // Check for overlapping schedules
            if (
                ($newTimeCarbon < $teacherScheduleEnd && $endTimeCarbon > $teacherScheduleStart)
                || ($newTimeCarbon >= $teacherScheduleStart && $endTimeCarbon <= $teacherScheduleEnd)
            ) {
                $message = "Teacher is not available. He has a <b>Default Course Class</b> from <b>" . $teacherScheduleStart->format('l, H:i') . "</b> to <b>" . $teacherScheduleEnd->format('l, H:i') . "</b> (in teacher timezone) " . "with <a target='_blank' href='" . route('management.members.show', $course->family_member_id) . "'>" . student_name($course->family_member_id) . "</a>";
                $result["status"] = false;
                $result["conflicted_courses_number"] += 1;
//                if (!is_null($student_id)){
//                    $result["conflict_teacher_schedule"][] = [$student_id, $course->family_member_id, "There is a conflict from <b>" . $teacherScheduleStart->format('l, H:i') . "</b> to <b>" . $teacherScheduleEnd->format('l, H:i') . "</b> (in teacher timezone) " . "between <a target='_blank' href='" . route('management.members.show', $student_id) . "'>" . student_name($student_id) . "</a> and " . "<a target='_blank' href='" . route('management.members.show', $course->family_member_id) . "'>" . student_name($course->family_member_id) . "</a>"];
//
//                }
                $result["courses"][] = $message;
            }
        }
    }

    return $result;
}

function convertIntToDaytime($int)  // 90
{
    $day = (int)($int / 96);

    $initial_time = Carbon::parse("12:00 AM");
    $time = $initial_time->addMinutes(15 * ($int % 96))->format("H:i"); // will return time -2 hours   ^_^

    return [$day, $time];
}

function convertDaytimeToInt($day, $time) // "13:45" , [0, 1, ...]
{
    $index = 0;

    $index += $day * 96;

    $initial_time = Carbon::parse("12:00 AM");
    $index += $initial_time->diffInMinutes(Carbon::parse($time)) / 15;

    return $index;
}
