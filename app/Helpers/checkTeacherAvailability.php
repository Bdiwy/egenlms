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
    $carbonDatetime = Carbon::parse( $datetime, $fromTimezone);
    // $carbonDatetime = Carbon::createFromFormat('Y-m-d H:i', $datetime, $fromTimezone);

    // Convert the datetime to the "to" timezone
    $carbonDatetime->setTimezone($toTimezone);

    return $carbonDatetime->toDateTimeString();
}

function checkAvailablitiyTeacher($teacher_id, $newClassStartTime, $duration) {
    if (overlappingTrial($teacher_id, $newClassStartTime, $duration) 
            && 
        overlappingClasses($teacher_id, $newClassStartTime, $duration) ) {
        return true; # this is mean no classes found in this date and time according to teacher 
    } else {
        return false; # this is mean classes found in this date and time according to teacher 
    }
}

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
/*
        (($StudentMemberCourseDateTimeStart->gte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeStart->gte($MemberCourseStart)))
            ||
            (($StudentMemberCourseDateTimeEnd->lte($MemberCourseEnd)) && ($StudentMemberCourseDateTimeEnd->lte($MemberCourseStart)))
  */      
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
}
function overlappingClasses($teacher_id, $newClassStartTime, $duration) {

    $teacherTrialsTimes = MemberCourseDetails::where('teacher_id', $teacher_id)
        ->whereIn('status', [0, 1])
        ->select('teacher_date', 'teacher_time', 'duration')
        ->get();
    
                
    foreach ($teacherTrialsTimes as $tecTrials) {
    
        $existingClassStartTime = Carbon::parse("$tecTrials->teacher_date $tecTrials->teacher_time");
        $existingClassEndTime = $existingClassStartTime->copy()->addMinutes($tecTrials->duration);

        $newClassStartTime = Carbon::parse( $newClassStartTime);
        $newClassEndTime = $newClassStartTime->copy()->addMinutes($duration);

        if (
            $newClassStartTime->gte($existingClassEndTime) && $newClassStartTime->gte($existingClassStartTime)
            ||
            $newClassEndTime->lte($existingClassEndTime) && $newClassEndTime->lte($existingClassStartTime)
        ) {
            return true; // Overlapping class not found
        } else {
            return false; // Overlapping class found
        }

    }
    return true;

    
}
