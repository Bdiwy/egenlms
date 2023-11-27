<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherSalary extends Model
{
    use HasFactory;
    protected $guarded = [];


    // public function getTotalSalaryAmountAttribute(){
    //    return $this->total_amount - $this->fine + $this->gift  + $this->fixed;

    // }
    public function getTotalPaiedHoursAttribute(){

        return $this->student_absent_hours_trial+$this->attended_hours_trial+$this->student_absent_hours+$this->attended_hours;
    }
    public function getTotalNumberSessionsAttribute(){

        return $this->student_absent_number_trial+$this->attended_number_trial+$this->student_absent_number+$this->attended_number;
    }
    // public function getTotalSalaryAmountAttribute(){

    //    return $this->gift  + $this->fixed + $this->;


    // }

    // $teacher_salary->total_amount - $teacher_salary->fine
    // $teacher_salary->gift  + $teacher_salary->fixed

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
