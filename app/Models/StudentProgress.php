<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProgress extends Model
{
    use HasFactory;
    protected $fillable = [
        'family_member_id',
        'achievements',
        'learning_progress',
        'focus',
        'homework_completion',
        'punctuality',
        'rescheduled_sessions',
        'additional_support',
        'learning_objectives',
        'month',
        'course_name',
        'age',
        'student_name',
        'teacher_id',
        'seen',
    ];
}
