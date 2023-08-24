<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Facades\CauserResolver;
use Illuminate\Support\Facades\Auth;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class MemberCourseDetails extends Model
{
    use HasFactory,softDeletes,LogsActivity;
    public $table = 'member_course_details';
    protected $guarded = [];


    public function getCauser()
    {
        // Detect the guard name based on your conditions (e.g., user roles)
        if (Auth::guard('admin')->check()) {
            return Auth::guard('admin')->user();
        } elseif (Auth::guard('teacher')->check()) {
            return Auth::guard('teacher')->user();
        } elseif (Auth::guard('student')->check()) {
            return Auth::guard('student')->user();
        }

        return null; // Return null if no valid guard is detected
    }

    public function getActivitylogOptions(): LogOptions
    {
        CauserResolver::setCauser($this->getCauser());
        return LogOptions::defaults()
        ->useLogName('Classes')
        ->logOnly(["student_id","teacher_id","admin_date","student_date","teacher_date","admin_time","student_time","teacher_time","day","duration","status","class_status","accounting_statement","active_course_id","summary","homework","note","files","notify_at","started_at","ended_at","deleted_at"])
        // Replace with the attributes you want to log
        // ->performedOn(true)
        // ->causedBy(Admin::class)
        ->logOnlyDirty(true)
        ->dontSubmitEmptyLogs();
    
    }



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
