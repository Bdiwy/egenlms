<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class MemberCourseDetails extends Model
{
    use HasFactory;
    use softDeletes;
    public $table = 'member_course_details';
    protected $guarded = [];



    // public function teacher()
    // {
    //     return $this->belongsTo(Teacher::class, 'teacher_id');
    // }

    // public function family_member()
    // {
    //     return $this->belongsTo(FamilyMembers::class, 'family_member_id');
    // }

    public function member_course()
    {
        return $this->belongsTo(MemberCourse::class, 'member_course_id');
    }

    // public function additional_course()
    // {
    //     return $this->belongsTo(Course::class, 'additional_course_id');
    // }

}
