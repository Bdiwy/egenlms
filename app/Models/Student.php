<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
// import sanctum api
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class Student extends Authenticatable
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


//    public function getImageAttribute($value)
//    {
//        if ($value)
//        {
//            return asset(Storage::url($value));
//        }
//    }




    public function familyMembers()
    {

        return $this->hasMany(FamilyMembers::class, 'parent_id','id');
    }

    // member_course
    public function member_course()
    {
        return $this->hasMany(MemberCourse::class, 'parent_id');
    }

    public function counrty_object()
    {
        return $this->belongsTo(Country::class, 'counrty');
    }


    public function city_object()
    {
        return $this->belongsTo(City::class, 'city');
    }


}
