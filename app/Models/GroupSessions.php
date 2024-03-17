<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroupSessions extends Model
{
    use HasFactory, softDeletes;
    protected $guarded = [];

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function member_course_session()
    {
        return $this->belongsTo(MemberCourseDetails::class, 'session_id');
    }

    public function student()
    {
        return $this->belongsTo(FamilyMembers::class, 'student_id');
    }
    public function parent()
    {
        return $this->belongsTo(Student::class, 'parent_id');
    }
}
