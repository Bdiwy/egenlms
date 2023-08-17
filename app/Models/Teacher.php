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

class Teacher extends Authenticatable implements JWTSubject
{
    use HasFactory, HasApiTokens;
    use SoftDeletes;
    protected $guarded = [];


    protected $hidden = [
        'password',
        'remember_token',
    ];


    public function setPasswordAttribute($password){

        if(!empty($password)){

            $this->attributes['password'] = bcrypt($password);
        }
    }


    public function member_courses()
    {
        return $this->hasMany(MemberCourse::class, 'teacher_id');
    }

    public function member_course_datails()
    {
        return $this->hasMany(MemberCourseDetails::class, 'teacher_id');
    }

    public function teacher_salary()
    {
        return $this->hasMany(TeacherSalary::class, 'teacher_id');
    }

    public function tasks()
    {
        return $this->morphMany(Task::class,'user');
    }


    public function user_notification_settings()
    {
        return $this->morphMany(UserSetting::class,'user');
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
