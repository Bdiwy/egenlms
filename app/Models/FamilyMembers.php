<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class FamilyMembers extends Model
{
    use HasFactory;
    use softDeletes;
    protected $guarded = [];



    public function parent()
    {
        return $this->belongsTo(Student::class, 'parent_id')->withTrashed();
    }

    public function languages()
    {
        return $this->belongsTo(Language::class, 'language');
    }

    public function active_course()
    {
        return $this->belongsTo(Course::class, 'active_course_id');
    }

    public function courses()
    {
        return $this->hasMany(MemberCourse::class, 'family_member_id');
    }

    public function additional_course()
    {
        return $this->belongsTo(Course::class, 'additional_course_id');
    }

    public function member_course_datails()
    {
        return $this->hasMany(MemberCourseDetails::class, 'student_id');
    }
}
