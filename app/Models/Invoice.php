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
        'status_value'
    ];

    public function getStatusValueAttribute(){
        if($this->status==0){
            return '<span class="badge bg-label-danger">Not Paid</span>';
        }elseif($this->status==1){
            return '<span class="badge bg-label-success">Paid</span>';
        }

    }

    protected $casts = [
        'member_course_id' => 'array',
    ];



    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function parent()
    {
        return $this->belongsTo(Student::class, 'parent_id');
    }

    public function family_member()
    {
        return $this->belongsTo(FamilyMembers::class, 'family_member_id');
    }





}
