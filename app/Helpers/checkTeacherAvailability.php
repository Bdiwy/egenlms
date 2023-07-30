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
/*
function overlappingTrial($teacher_id, $newClassStartTime, $duration) {

    $teacherTrialsTimes = Trial::where('teacher_id', $teacher_id)
                ->whereIn('status', [0, 1])
                ->select('teacher_date','teacher_time', 'duration')
                ->get();
                
    foreach ($teacherTrialsTimes as $tecTrials) {
    
        $existingClassStartTime = Carbon::parse( "$tecTrials->teacher_date $tecTrials->teacher_time");
        $existingClassEndTime = $existingClassStartTime->copy()->addMinutes($tecTrials->duration);
        
        $newClassStartTime = Carbon::parse( $newClassStartTime);
        $newClassEndTime = $newClassStartTime->copy()->addMinutes($duration);
    
       // (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)))
         //   ||
           // (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)))
   
        if ($newClassStartTime->gte($existingClassEndTime) && $newClassStartTime->gte($existingClassStartTime)
            ||
            $newClassEndTime->lte($existingClassEndTime) && $newClassEndTime->lte($existingClassStartTime))
        {
            return true; // Overlapping class not found
        } else {
            return false; // Overlapping class found
        }

    }
    return true;
}*/

function overlappingClasses($teacher_id, $newClassStartTime, $duration)
{
    $teacherTrialsTimes = MemberCourseDetails::where('teacher_id', $teacher_id)
        ->whereIn('class_status', ['0', '1', '2', '3'])
        ->select('teacher_date', 'teacher_time', 'duration','type', 'student_id')
        ->get();

    $teacherSessions = $teacherTrialsTimes->count();
    $i = 1;

    
    foreach ($teacherTrialsTimes as $tecTrials) {
        $newTime = date('Y-m-d H:i:s', strtotime($newClassStartTime));
        $endTime = date('Y-m-d H:i:s', strtotime($newClassStartTime) + ($duration * 60));
        
        $existStartTime = date('Y-m-d H:i:s', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time"));
        $endExistTime = date('Y-m-d H:i:s', strtotime("$tecTrials->teacher_date $tecTrials->teacher_time") + ($tecTrials->duration * 60));
        
        if ( (($existStartTime >= $endTime) && ($existStartTime >= $newTime))
        ||
        (($endExistTime <= $endTime) && ($endExistTime <= $newTime))) {
            
            # no lapping found.
            if ($i == $teacherSessions) {
                return [true,"No lapping"];
            } 
        } else {
            $type = ($tecTrials->type == '1')?'class':'trial';
            return [false, "Teacher is not available he has $type at ".date('l h:i a',strtotime($newTime))." (in teacher timezone) with <a target='_blank' href='". route('management.members.show',$tecTrials->student_id)."'>".student_name($tecTrials->student_id)."</a>"];
            $i++;
        }
    }
    return [true, "No lapping"];
    

}

