<?php

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Trial;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;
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

// function checkAvailablitiyTeacher($teacher_id, $newClassStartTime, $duration) {
//     if (overlappingClasses($teacher_id, $newClassStartTime, $duration) ) {
//         return true; # this is mean no classes found in this date and time according to teacher
//     } else {
//         return false; # this is mean classes found in this date and time according to teacher
//     }
// }
function checkAvailablitiyTeacher($teacher_id, $newClassStartTime, $duration)
{
    return overlappingClasses($teacher_id, $newClassStartTime, $duration);
}

function checkAvailablitiyTeacherOnUpdate($teacher_id, $newClassStartTime, $duration, $student_id)
{
    $teacherTrialsTimes = MemberCourseDetails::where([['teacher_id', $teacher_id], ['student_id', '!=', $student_id]])
        ->whereIn('class_status', ['0', '1', '2', '3'])
        ->select('teacher_date', 'teacher_time', 'duration', 'type', 'student_id')
        ->get();

    $newTime = date('Y-m-d H:i:s', strtotime($newClassStartTime));
    $endTime = date('Y-m-d H:i:s', strtotime($newClassStartTime) + ($duration * 60));

    foreach ($teacherTrialsTimes as $tecTrials) {

        $existStartTime = date('Y-m-d H:i:s', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time"));
        $endExistTime = date('Y-m-d H:i:s', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time") + ($tecTrials->duration * 60));

        // تحويل الأوقات إلى الطابع الزمني Unix لسهولة المقارنة
        $newTimeUnix = strtotime($newTime);
        $endTimeUnix = strtotime($endTime);
        $existStartTimeUnix = strtotime($existStartTime);
        $endExistTimeUnix = strtotime($endExistTime);

        if (!($endTimeUnix <= $existStartTimeUnix || $newTimeUnix >= $endExistTimeUnix)) {
            $stu = '';
            if ($tecTrials->type == '1') {
                $type = "Class";
                $stu = "with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
            } else if ($tecTrials->type == '2') {
                $type = "Trial";
                $stu = "with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
            } else if ($tecTrials->type == '3') {
                $type = "Group session";
            }

            $message = "Teacher is not available he has <b>$type</b> from <b>" . date('h:i A', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time")) . "</b> to <b>" . date('h:i A', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time") + ($tecTrials->duration * 60)) . "</b> (in teacher timezone) " . $stu;
            return [false, "$message"];
        }
    }
    return [true, "No lapping"];

}

function checkTeacherAvailabilityByDay($teacher_id, $newClassStartTime, $duration, $student_id, $day)
{
    $teacherTrialsTimes = MemberCourseDetails::where([['teacher_id', $teacher_id], ['student_id', '!=', $student_id]])
        ->whereIn('class_status', ['0', '1', '2', '3'])
        ->select('teacher_date', 'teacher_time', 'duration', 'type', 'student_id', 'day')
        ->get();
    $teacherSessions = $teacherTrialsTimes->count();
    $i = 1;

    // return 'here';
    foreach ($teacherTrialsTimes as $tecTrials) {
        if ($day == $tecTrials->day) {
            $newTime = date('Y-m-d H:i:s', strtotime($newClassStartTime));
            $endTime = date('Y-m-d H:i:s', strtotime($newClassStartTime) + ($duration * 60));

            $existStartTime = date('Y-m-d H:i:s', strtotime("$tecTrials->teacher_time"));
            $endExistTime = date('Y-m-d H:i:s', strtotime("$tecTrials->teacher_time") + ($tecTrials->duration * 60));

            // تحويل الأوقات إلى الطابع الزمني Unix لسهولة المقارنة
            $newTimeUnix = strtotime($newTime);
            $endTimeUnix = strtotime($endTime);
            $existStartTimeUnix = strtotime($existStartTime);
            $endExistTimeUnix = strtotime($endExistTime);

            if (($newTimeUnix > $existStartTimeUnix && $newTimeUnix < $endExistTimeUnix) ||
                ($endTimeUnix > $existStartTimeUnix && $endTimeUnix < $endExistTimeUnix) ||
                ($newTimeUnix < $existStartTimeUnix && $endTimeUnix > $endExistTimeUnix) ||
                ($newTimeUnix > $existStartTimeUnix && $endTimeUnix < $endExistTimeUnix) ||
                ($newTimeUnix < $existStartTimeUnix && $endTimeUnix > $existStartTimeUnix) ||
                ($newTimeUnix < $endExistTimeUnix && $endTimeUnix > $endExistTimeUnix) ||
                ($newTimeUnix == $existStartTimeUnix && $endTimeUnix == $endExistTimeUnix)) {
                // echo "الوقت محجوز بالفعل.";
                if ($tecTrials->type == '1') {
                    $type = "Class";
                    $message = "Teacher is not available he has $type at " . date('l h:i a', strtotime($newTime)) . " (in teacher timezone) with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
                } else if ($tecTrials->type == '2') {
                    $type = "Trial";
                    $message = "Teacher is not available he has $type at " . date('l h:i a', strtotime($newTime)) . " (in teacher timezone) with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
                } else if ($tecTrials->type == '3') {
                    $type = "Group";
                    $message = "Teacher is not available he has $type session at " . date('l h:i a', strtotime($newTime)) . " (in teacher timezone) </a>";
                }
                return [false, "$message"];
                $i++;
            } else {
                if ($i == $teacherSessions) {
                    return [true, "No lapping"];
                }
            }
        }
    }
    return [true, "No lapping"];
}


function overlappingClasses($teacher_id, $newClassStartTime, $duration)
{
    $teacherTrialsTimes = MemberCourseDetails::where('teacher_id', $teacher_id)
        ->whereIn('class_status', ['0', '1', '2', '3'])
        ->select('teacher_date', 'teacher_time', 'duration', 'type', 'student_id')
        ->get();

    $newTime = date('Y-m-d H:i:s', strtotime($newClassStartTime));
    $endTime = date('Y-m-d H:i:s', strtotime($newClassStartTime) + ($duration * 60));

    foreach ($teacherTrialsTimes as $tecTrials) {

        $existStartTime = date('Y-m-d H:i:s', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time"));
        $endExistTime = date('Y-m-d H:i:s', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time") + ($tecTrials->duration * 60));

        // تحويل الأوقات إلى الطابع الزمني Unix لسهولة المقارنة
        $newTimeUnix = strtotime($newTime);
        $endTimeUnix = strtotime($endTime);
        $existStartTimeUnix = strtotime($existStartTime);
        $endExistTimeUnix = strtotime($endExistTime);

        if (!($endTimeUnix <= $existStartTimeUnix || $newTimeUnix >= $endExistTimeUnix)) {
            $stu = '';
            if ($tecTrials->type == '1') {
                $type = "Class";
                $stu = "with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
            } else if ($tecTrials->type == '2') {
                $type = "Trial";
                $stu = "with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
            } else if ($tecTrials->type == '3') {
                $type = "Group session";
            }

            $message = "Teacher is not available he has <b>$type</b> from <b>" . date('h:i A', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time")) . "</b> to <b>" . date('h:i A', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time") + ($tecTrials->duration * 60)) . "</b> (in teacher timezone) " . $stu;
            return [false, "$message"];
        }


//        if (($newTimeUnix > $existStartTimeUnix && $newTimeUnix < $endExistTimeUnix) ||
//            ($endTimeUnix > $existStartTimeUnix && $endTimeUnix < $endExistTimeUnix) ||
//            ($newTimeUnix < $existStartTimeUnix && $endTimeUnix > $endExistTimeUnix) ||
//            ($newTimeUnix > $existStartTimeUnix && $endTimeUnix < $endExistTimeUnix) ||
//            ($newTimeUnix < $existStartTimeUnix && $endTimeUnix > $existStartTimeUnix) ||
//            ($newTimeUnix < $endExistTimeUnix && $endTimeUnix > $endExistTimeUnix) ||
//            ($newTimeUnix == $existStartTimeUnix && $endTimeUnix == $endExistTimeUnix)) {
//            // echo "الوقت محجوز بالفعل.";
//            if ($tecTrials->type == '1') {
//                $type = "Class";
//                $message = "Teacher is not available he has $type at " . date('l h:i a', strtotime($newTime)) . " (in teacher timezone) with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
//            } else if ($tecTrials->type == '2') {
//                $type = "Trial";
//                $message = "Teacher is not available he has $type at " . date('l h:i a', strtotime($newTime)) . " (in teacher timezone) with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
//            } else if ($tecTrials->type == '3') {
//                $type = "Group";
//                $message = "Teacher is not available he has $type session at " . date('l h:i a', strtotime($newTime)) . " (in teacher timezone) </a>";
//            }
//            return [false, "$message"];
//            $i++;
//        } else {
//            if ($i == $teacherSessions) {
//                return [true, "No lapping"];
//            }
//        }


        // if ( (($existStartTime >= $endTime) && ($existStartTime >= $newTime))
        // ||
        // (($endExistTime <= $endTime) && ($endExistTime <= $newTime))) {

        //     # no lapping found.
        //     if ($i == $teacherSessions) {
        //         return [true,"No lapping"];
        //     }
        // } else {
        //     $type = ($tecTrials->type == '1')?'class':'trial';
        //     return [false, "Teacher is not available he has $type at ".date('l h:i a',strtotime($newTime))." (in teacher timezone) with <a target='_blank' href='". route('management.members.show',$tecTrials->student_id)."'>".student_name($tecTrials->student_id)."</a>"];
        //     $i++;
        // }
    }
    return [true, "No lapping"];


}

function checkAvailabilityExcludeSession($teacher_id, $newClassStartTime, $duration, $session_id)
{
    $teacherTrialsTimes = MemberCourseDetails::where('teacher_id', $teacher_id)
        ->whereIn('class_status', ['0', '1', '2', '3'])
        ->where('id', '!=', $session_id)
        ->select('teacher_date', 'teacher_time', 'duration', 'type', 'student_id')
        ->get();

    $newTime = date('Y-m-d H:i:s', strtotime($newClassStartTime));
    $endTime = date('Y-m-d H:i:s', strtotime($newClassStartTime) + ($duration * 60));

    foreach ($teacherTrialsTimes as $tecTrials) {

        $existStartTime = date('Y-m-d H:i:s', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time"));
        $endExistTime = date('Y-m-d H:i:s', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time") + ($tecTrials->duration * 60));

        // تحويل الأوقات إلى الطابع الزمني Unix لسهولة المقارنة
        $newTimeUnix = strtotime($newTime);
        $endTimeUnix = strtotime($endTime);
        $existStartTimeUnix = strtotime($existStartTime);
        $endExistTimeUnix = strtotime($endExistTime);

        if (!($endTimeUnix <= $existStartTimeUnix || $newTimeUnix >= $endExistTimeUnix)) {
            $stu = '';
            if ($tecTrials->type == '1') {
                $type = "Class";
                $stu = "with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
            } else if ($tecTrials->type == '2') {
                $type = "Trial";
                $stu = "with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
            } else if ($tecTrials->type == '3') {
                $type = "Group session";
            }

            $message = "Teacher is not available he has <b>$type</b> from <b>" . date('h:i A', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time")) . "</b> to <b>" . date('h:i A', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time") + ($tecTrials->duration * 60)) . "</b> (in teacher timezone) " . $stu;
            return [false, "$message"];
        }


//        if (($newTimeUnix > $existStartTimeUnix && $newTimeUnix < $endExistTimeUnix) ||
//            ($endTimeUnix > $existStartTimeUnix && $endTimeUnix < $endExistTimeUnix) ||
//            ($newTimeUnix < $existStartTimeUnix && $endTimeUnix > $endExistTimeUnix) ||
//            ($newTimeUnix > $existStartTimeUnix && $endTimeUnix < $endExistTimeUnix) ||
//            ($newTimeUnix < $existStartTimeUnix && $endTimeUnix > $existStartTimeUnix) ||
//            ($newTimeUnix < $endExistTimeUnix && $endTimeUnix > $endExistTimeUnix) ||
//            ($newTimeUnix == $existStartTimeUnix && $endTimeUnix == $endExistTimeUnix)) {
//            // echo "الوقت محجوز بالفعل.";
//            if ($tecTrials->type == '1') {
//                $type = "Class";
//                $message = "Teacher is not available he has $type at " . date('l h:i a', strtotime($newTime)) . " (in teacher timezone) with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
//            } else if ($tecTrials->type == '2') {
//                $type = "Trial";
//                $message = "Teacher is not available he has $type at " . date('l h:i a', strtotime($newTime)) . " (in teacher timezone) with <a target='_blank' href='" . route('management.members.show', $tecTrials->student_id) . "'>" . student_name($tecTrials->student_id) . "</a>";
//            } else if ($tecTrials->type == '3') {
//                $type = "Group";
//                $message = "Teacher is not available he has $type session at " . date('l h:i a', strtotime($newTime)) . " (in teacher timezone) </a>";
//            }
//            return [false, "$message"];
//            $i++;
//        } else {
//            if ($i == $teacherSessions) {
//                return [true, "No lapping"];
//            }
//        }


        // if ( (($existStartTime >= $endTime) && ($existStartTime >= $newTime))
        // ||
        // (($endExistTime <= $endTime) && ($endExistTime <= $newTime))) {

        //     # no lapping found.
        //     if ($i == $teacherSessions) {
        //         return [true,"No lapping"];
        //     }
        // } else {
        //     $type = ($tecTrials->type == '1')?'class':'trial';
        //     return [false, "Teacher is not available he has $type at ".date('l h:i a',strtotime($newTime))." (in teacher timezone) with <a target='_blank' href='". route('management.members.show',$tecTrials->student_id)."'>".student_name($tecTrials->student_id)."</a>"];
        //     $i++;
        // }
    }
    return [true, "No lapping"];


}


