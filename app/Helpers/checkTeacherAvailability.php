<?php


function TeacherFree($teacher_id,$day,$time)
{
    return $teacher_id.','.$day.','.$time;
}

// function to add active class in active route by passing $var
function active_route($var,$type=false)
{
    if (strpos(Request::path(),$var) ) {
        return (!$type)?'active':'active open';
    }
    return '';
}
