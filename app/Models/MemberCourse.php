<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\Facades\CauserResolver;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class MemberCourse extends Model
{
    use HasFactory, HasApiTokens,LogsActivity,SoftDeletes;
    public $table = 'member_courses';
    protected $guarded = [];


    protected $appends = [
        'status_value', 'has_invoice_value'

    ];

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
            ->useLogName('MemberCourses')
            ->logOnly(["student_id", "teacher_id", "status",'laststatus', "accounting_statement", "active_course_id", "start_date", "total_hours", "price", "stop_at", "teacher_id", "parent_id", "family_member_id", "parent_hour_rate", "teacher_hour_rate", "course_id", "has_invoice", "schedule", "deleted_at"])
            ->logOnlyDirty(true)
            ->dontSubmitEmptyLogs();
    }

    public function getStatusValueAttribute()
    {
        if ($this->status == 1) {
            return 'Pendding';
        } elseif ($this->status == 2) {
            return 'Wating';
        } elseif ($this->status == 3) {
            return 'Absent';
        } elseif ($this->status == 4) {
            return 'Canceled by teacher';
        } elseif ($this->status == 5) {
            return 'Canceled by student';
        } elseif ($this->status == 6) {
            return 'Canceled by admin';
        } elseif ($this->status == 7) {
            return 'Taken';
        } elseif ($this->status == 8) {
            return 'Reschedule';
        }
    }

    public function getHasInvoiceValueAttribute()
    {
        if ($this->has_invoice == 0) {
            return 'NOt Yet';
        } elseif ($this->has_invoice == 1) {
            return 'Yes';
        }
    }


    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function family_member()
    {
        return $this->belongsTo(FamilyMembers::class, 'family_member_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function parent()
    {
        return $this->belongsTo(Student::class, 'parent_id');
    }

    public function additional_course()
    {
        return $this->belongsTo(Course::class, 'additional_course_id');
    }

    public function member_course_details()
    {
        return $this->hasMany(MemberCourseDetails::class, 'member_course_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'has_invoice', 'id');
    }

    public function default_course() {
        return $this->hasOne(DefaultMemberCourse::class, 'member_course_id', 'id');
    }
}
