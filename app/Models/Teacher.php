<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
// import sanctum api
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class Teacher extends Authenticatable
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

    // public function member_courses()
    // {
    //     return $this->hasMany(MemberCourse::class, 'family_member_id');
    // }


}
