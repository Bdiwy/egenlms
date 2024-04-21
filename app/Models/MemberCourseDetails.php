<?php

namespace App\Models;

use App\Models\Course;
use Spatie\Activitylog\LogOptions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Traits\LogsActivity;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Facades\CauserResolver;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MemberCourseDetails extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;
    public $table = 'member_course_details';
    protected $guarded = [];


    public function getCauser()
    {
        // Detect the guard name based on your conditions (e.g., user roles)


        if (Auth::guard('teacher')->check()) {
            return Auth::guard('teacher')->user();
        } elseif (Auth::guard('student')->check()) {
            return Auth::guard('student')->user();
        } else {
            return Auth::user();
        }

        return null; // Return null if no valid guard is detected
    }

    public function getActivitylogOptions(): LogOptions
    {
        CauserResolver::setCauser($this->getCauser());
        return LogOptions::defaults()
            ->useLogName('Classes')
            ->logOnly(["student_id", "teacher_id", "admin_date", "student_date", "teacher_date", "admin_time", "student_time", "teacher_time", "day", "duration", "status", "class_status", "accounting_statement", "active_course_id", "summary", "homework", "note", "files", "notify_at", "started_at", "ended_at", "deleted_at"])

            ->logOnlyDirty(true)
            ->dontSubmitEmptyLogs();
    }



    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function student()
    {
        return $this->belongsTo(FamilyMembers::class, 'student_id');
    }
    public function parent()
    {
        return $this->belongsTo(Student::class, 'parent_id');
    }
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function groupSessions()
    {
        return $this->hasMany(GroupSessions::class, 'session_id');
    }

    public function member_course()
    {
        return $this->belongsTo(MemberCourse::class, 'member_course_id');
    }
    public function course_material()
    {
        return $this->belongsTo(Course::class, 'active_course_id');
    }

    public function returned_at()
    {
        return $this->belongsTo(Stopstudent::class, 'admin_date', 'returned_at');
    }

    public function default_course() {
        return $this->hasOne(DefaultMemberCourse::class, 'member_course_id', 'member_course_id');
    }

    // public function additional_course()
    // {
    //     return $this->belongsTo(Course::class, 'additional_course_id');
    // }

}
