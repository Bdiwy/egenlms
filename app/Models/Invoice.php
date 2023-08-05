<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Invoice extends Model
{
    use HasFactory;
    use softDeletes;
    public $table = 'invoices';
    protected $guarded = [];


    protected $appends = [
        'status_value' , 'type_value'
    ];

    public function getStatusValueAttribute(){
        if($this->status==0){
            return 'Not Paid';
        }elseif($this->status==1){
            return 'Paid';
        }
        
    }

    protected $casts = [
        'member_course_id' => 'array',
    ];

    public function getTypeValueAttribute(){
        if($this->type==0){
            return 'Compiend';
        }elseif($this->type==1){
            return 'For Every Child';
        }elseif($this->type==2){
            return 'Manual Invoice';
        }
        
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function parent()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function family_member()
    {
        return $this->belongsTo(FamilyMembers::class, 'family_member_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function member_course()
    {
        return $this->belongsTo(MemberCourse::class, 'member_course_id');
    }

}
