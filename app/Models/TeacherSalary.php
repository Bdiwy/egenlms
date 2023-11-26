<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherSalary extends Model
{
    use HasFactory;
    protected $guarded = [];


    public function getTotalSalaryAmountAttribute(){
       return $this->total_amount - $this->fine + $this->gift  + $this->fixed;

    }

    // $teacher_salary->total_amount - $teacher_salary->fine
    // $teacher_salary->gift  + $teacher_salary->fixed

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
