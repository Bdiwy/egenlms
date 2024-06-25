<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
// import sanctum api
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Facades\CauserResolver;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Student extends Authenticatable implements JWTSubject
{
    use HasFactory, HasApiTokens,LogsActivity,SoftDeletes;

    protected $guarded = [];


    public function getActivitylogOptions(): LogOptions
    {
        CauserResolver::setCauser($this->getCauser());
        return LogOptions::defaults()
            ->useLogName('Parent')
            ->logOnly(['first_name','last_name','user_name','l_name_ar','first_name_ar','email','emails','phone','alt_phone','age','gender','status','country','city','timezone','payment_method','invoice_type','currency','hour_rate','total_hour', 'group_name']) // Replace with the attributes you want to log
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

    public function getCauser()
    {
        if (Auth::check()) {
            return Auth::user();
        } else  {
            return Auth::guard('student')->user();
        }

        return null; // Return null if no valid guard is detected
    }
    /*
    public function performActionAndLogActivity()
    {
        // Perform your action here

        // Log the activity with the associated user ID (causer_id)
        Activity::causedBy(auth()->user()) // Associate the activity with the authenticated user
            ->performedOn($this) // Specify the model instance on which the activity is performed (e.g., User)
            ->log('Activity description'); // Log the activity with a description
    }*/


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


    public function member_course_datails()
    {
        return $this->hasMany(MemberCourseDetails::class, 'parent_id');
    }



    public function familyMembers()
    {

        return $this->hasMany(FamilyMembers::class, 'parent_id','id');
    }

    public function payment_mode()
    {
        return $this->hasOne(Payment_mode::class, 'id','payment_method');
    }

    // member_course
    public function member_course()
    {
        return $this->hasMany(MemberCourse::class, 'parent_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'parent_id');
    }



    public function counrty_object()
    {
        return $this->belongsTo(Country::class, 'country');
    }


    public function city_object()
    {
        return $this->belongsTo(City::class, 'city');
    }


    public function tasks()
    {
        return $this->morphMany(Task::class,'user');
    }


    public function notes()
    {
        return $this->morphMany(Note::class,'user');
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
