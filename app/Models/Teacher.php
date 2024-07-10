<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;
// import sanctum api
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

use Spatie\Activitylog\LogOptions;
// import sanctum api
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Facades\CauserResolver;




class Teacher extends Authenticatable implements JWTSubject
{
    use HasFactory, LogsActivity, HasApiTokens;
    use SoftDeletes;
    protected $guarded = [];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getCauser()
    {
        if (Auth::check()) {
            return Auth::user();
        } else {
            return Auth::guard('teacher')->user();
        }

        return null; // Return null if no valid guard is detected
    }


    public function getActivitylogOptions(): LogOptions
    {
        CauserResolver::setCauser($this->getCauser());
        return LogOptions::defaults()
            ->useLogName('Teacher')
            ->logOnly(['first_name', 'last_name', 'user_name', 'email', 'phone', 'first_name_ar','l_name_ar','alt_phone', 'age', 'gender', 'status', 'country', 'city', 'timezone', 'hour_rate']) // Replace with the attributes you want to log
            // ->performedOn(true)
            // ->causedBy(User::class)
            ->logOnlyDirty(true)
            ->dontSubmitEmptyLogs();
        /*return [
            'log_name' => 'Parents', // A custom log name (optional)
            // 'log_description' => 'YourModel activity', // A description for the log (optional)
            'log_attributes' => ['first_name','last_name','user_name','email','phone','alt_phone','age','gender','status','country','city','timezone','payment_method','invoice_type','currency','hour_rate','total_hour'], // Only these attributes will be logged (optional)
        ];*/
    }

    public function setPasswordAttribute($password)
    {

        if (!empty($password)) {

            $this->attributes['password'] = bcrypt($password);
        }
    }


    public function member_courses()
    {
        return $this->hasMany(MemberCourse::class, 'teacher_id');
    }
    public function counrty_object()
    {
        return $this->belongsTo(Country::class, 'country');
    }

    public function member_course_datails()
    {
        return $this->hasMany(MemberCourseDetails::class, 'teacher_id');
    }

    public function password()
    {
        return $this->hasOne(passwordsUpdate::class, 'password');
    }

    public function groups()
    {
        return $this->hasMany(GroupSessions::class, 'teacher_id');
    }

    public function bouns_fine()
    {
        return $this->hasMany(BounsFine::class, 'teacher_id');
    }
    public function teacher_salary()
    {
        return $this->hasMany(TeacherSalary::class, 'teacher_id');
    }

    public function tasks()
    {
        return $this->morphMany(Task::class, 'user');
    }


    public function user_notification_settings()
    {
        return $this->morphMany(UserSetting::class, 'user');
    }


    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}
