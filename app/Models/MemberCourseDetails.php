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
    use HasFactory,softDeletes;
    public $table = 'member_course_details';
    protected $guarded = [];
/*
    public function getActivitylogOptions(): LogOptions
    {
        CauserResolver::setCauser(Auth::guard('admin')->user());
        return LogOptions::defaults()
        ->useLogName('Classes')
        // ->logOnly(['first_name','last_name','user_name','email','phone','alt_phone','age','gender','status','country','city','timezone','payment_method','invoice_type','currency','hour_rate','total_hour'])
        // Replace with the attributes you want to log
        // ->performedOn(true)
        // ->causedBy(Admin::class)
        ->logOnlyDirty(true)
        ->dontSubmitEmptyLogs();
    
    }
*/
    public function getStatusAttribute($value)
    {

        switch ($value) {
            case $value == '1':
                return '<span class="badge bg-primary">Pending</span>';
            case $value == '2':
                return '<span class="badge bg-info">Wating</span>';
            case $value == '3':
                return '<span class="badge bg-danger">Teacher Absent</span>';
            case $value == '4':
                return '<span class="badge bg-danger">Student Absent</span>';
            case $value == '5':
                return '<span class="badge bg-warning">Teacher Cancel</span>';
            case $value == '6':
                return '<span class="badge bg-warning">Student Cancel</span>';
            case $value == '7':
                return '<span class="badge bg-warning">Admin Cancel</span>';
            case $value == '8':
                return '<span class="badge bg-success">Attended</span>';
            case $value == '9':
                return '<span class="badge bg-dark">Reschduled</span>';
            case $value == '10':
                return '<span class="badge bg-info">Running</span>';
            case $value == '11':
                return '<span class="badge bg-warning">Makeup</span>';
        }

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
