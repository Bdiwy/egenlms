<?php

namespace App\Models;

use App\Models\TeacherSalary ;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherSalaryClass extends Model
{
    use HasFactory;
    protected $guarded = [];




    public function teacher_salary()
    {
        return $this->belongsTo(TeacherSalary::class, 'teacher_salary_id');
    }

    public function member_course_detail()
    {
        return $this->belongsTo(MemberCourseDetails::class, 'member_course_detail_id');
    }
}
